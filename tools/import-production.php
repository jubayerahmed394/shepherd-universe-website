<?php
/**
 * Production content importer (WP-CLI). Safe to run more than once.
 *
 *   wp eval-file tools/import-production.php            import
 *   wp eval-file tools/import-production.php dry-run    report only, change nothing
 *
 * What it does, and the rules it keeps:
 * - Articles (tools/data/articles.json, built by tools/build-production-content.js)
 *   are created as **Pending Review**, never published. An article that already
 *   exists (same slug, any status) is left alone, so edits made in WordPress
 *   are never overwritten.
 * - Breed profiles (tools/data/breeds.php) are created as su_breed terms. A field
 *   that already has a value is left alone. Goldendoodle is skipped (a crossbreed,
 *   not a breed).
 * - WooCommerce product categories are created if missing. No products are created.
 * - Images are CC0 files from the repository. Each one is imported once, with
 *   alt text and a credit caption.
 * - Everything created is tagged with the meta/term meta `_su_import`, so it can
 *   be listed or reviewed later. Nothing is ever deleted.
 *
 * @package ShepherdCore
 */

defined( 'WP_CLI' ) || exit;

$dry  = in_array( 'dry-run', $args ?? array(), true );
$root = dirname( __DIR__ );
$tag  = '2026-12-18';
$log  = static fn( string $m ) => WP_CLI::log( ( $dry ? '[dry-run] ' : '' ) . $m );

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

$articles = json_decode( (string) file_get_contents( "$root/tools/data/articles.json" ), true );
$breeds   = require "$root/tools/data/breeds.php";
$licensed = json_decode( (string) file_get_contents( "$root/tools/sample-media/licensed/credits.json" ), true );
if ( ! is_array( $articles ) || ! is_array( $breeds ) || ! is_array( $licensed ) ) {
	WP_CLI::error( 'Content data missing or unreadable.' );
}

/** Import one image file once. $c = [alt, creator, source, link]. Returns attachment ID (0 in dry-run). */
$media = static function ( string $path, string $key, array $c ) use ( $dry, $tag, $log ): int {
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_query'  => array( array( 'key' => '_su_media_key', 'value' => $key ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}
	if ( ! is_readable( $path ) ) {
		WP_CLI::warning( "Missing image file $path" );
		return 0;
	}
	if ( $dry ) {
		$log( "  would import image $key" );
		return 0;
	}
	$tmp = wp_tempnam( $key );
	copy( $path, $tmp );
	$id = media_handle_sideload( array( 'name' => 'su-' . basename( $path ), 'tmp_name' => $tmp ), 0, $c['alt'] );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( "$key: " . $id->get_error_message() );
	}
	update_post_meta( $id, '_su_media_key', $key );
	update_post_meta( $id, '_su_import', $tag );
	update_post_meta( $id, '_su_media_source', $c['link'] );
	update_post_meta( $id, '_wp_attachment_image_alt', $c['alt'] );
	$who = '' !== $c['creator'] ? $c['creator'] . ', ' : '';
	wp_update_post( array( 'ID' => $id, 'post_excerpt' => sprintf( 'Photo: %s%s (CC0)', $who, ucfirst( $c['source'] ) ) ) );
	$log( "  imported image $key (#$id)" );
	return (int) $id;
};

/* ------------------------------------------------------------ Block helpers */
$e  = static fn( string $t ): string => esc_html( $t );
$p  = static fn( string $t, string $class = '' ): string => '' === $class
	? "<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->"
	: "<!-- wp:paragraph {\"className\":\"$class\"} -->\n<p class=\"$class\">$t</p>\n<!-- /wp:paragraph -->";
$h  = static fn( string $t, int $lvl = 2 ): string => ( 2 === $lvl ? '<!-- wp:heading -->' : "<!-- wp:heading {\"level\":$lvl} -->" ) . "\n<h$lvl class=\"wp-block-heading\">$t</h$lvl>\n<!-- /wp:heading -->";
$ul = static fn( array $items, bool $ordered = false ): string => ( $ordered ? "<!-- wp:list {\"ordered\":true} -->\n<ol class=\"wp-block-list\">" : "<!-- wp:list -->\n<ul class=\"wp-block-list\">" )
	. implode( '', array_map( static fn( $i ) => "<!-- wp:list-item -->\n<li>$i</li>\n<!-- /wp:list-item -->", $items ) )
	. ( $ordered ? "</ol>\n<!-- /wp:list -->" : "</ul>\n<!-- /wp:list -->" );
$image = static function ( int $id, string $alt, string $caption ) use ( $e ): string {
	if ( ! $id ) {
		return '';
	}
	$src = esc_url( (string) wp_get_attachment_image_url( $id, 'large' ) );
	$cap = '' !== $caption ? '<figcaption class="wp-element-caption">' . $e( $caption ) . '</figcaption>' : '';
	return "<!-- wp:image {\"id\":$id,\"sizeSlug\":\"large\",\"linkDestination\":\"none\"} -->\n<figure class=\"wp-block-image size-large\"><img src=\"$src\" alt=\"" . esc_attr( $alt ) . "\" class=\"wp-image-$id\"/>$cap</figure>\n<!-- /wp:image -->";
};
$credit_of = static fn( array $m ): array => array( 'alt' => $m['alt'], 'creator' => (string) $m['credit'], 'source' => (string) $m['source'], 'link' => (string) $m['link'] );

/* ------------------------------------------------------------ Product categories */
WP_CLI::log( 'Product categories:' );
if ( taxonomy_exists( 'product_cat' ) ) {
	$product_cats = array(
		'walking-essentials'       => 'Walking Essentials',
		'harnesses-leashes'        => 'Harnesses & Leashes',
		'grooming-products'        => 'Grooming Products',
		'dog-toys'                 => 'Dog Toys',
		'dog-apparel'              => 'Dog Apparel',
		'travel-accessories'       => 'Travel Accessories',
		'beds-comfort'             => 'Beds & Comfort',
		'german-shepherd-products' => 'German Shepherd Products',
	);
	foreach ( $product_cats as $slug => $name ) {
		if ( term_exists( $slug, 'product_cat' ) ) {
			continue;
		}
		if ( ! $dry ) {
			$t = wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
			if ( ! is_wp_error( $t ) ) {
				update_term_meta( $t['term_id'], '_su_import', $tag );
			}
		}
		$log( "  + $name" );
	}
} else {
	WP_CLI::warning( 'WooCommerce is not active: product categories skipped.' );
}

/* ------------------------------------------------------------ Breed profiles */
WP_CLI::log( 'Breed profiles:' );
$fact_keys = array_keys( ShepherdCore\Breeds::FACTS );
$akc       = static fn( string $slug, string $name ): string => '<a href="https://www.akc.org/dog-breeds/' . $slug . '/">American Kennel Club: ' . $name . ' breed information</a>';
$common    = array(
	'<a href="https://ofa.org/">Orthopedic Foundation for Animals (OFA): health screening databases</a>',
	'<a href="https://www.royalkennelclub.com/health-and-dog-care/health-dog-care/health/getting-started-with-health-testing-and-screening/">The Royal Kennel Club (UK): getting started with health testing and screening</a>',
);
$order = 0;
foreach ( $breeds as $slug => $b ) {
	if ( 'goldendoodle' === $slug ) {
		continue;
	}
	++$order;
	$existing = term_exists( $slug, 'su_breed' );
	if ( $dry ) {
		$log( '  ' . ( $existing ? 'fill empty fields of ' : 'create ' ) . $b['name'] );
		continue;
	}
	$t  = $existing ?: wp_insert_term( $b['name'], 'su_breed', array( 'slug' => $slug, 'description' => $b['text']['overview'] ) );
	$id = (int) ( is_array( $t ) ? $t['term_id'] : $t );
	if ( ! $existing ) {
		update_term_meta( $id, '_su_import', $tag );
	}
	$set = static function ( string $key, $value ) use ( $id ): void {
		if ( '' === (string) get_term_meta( $id, $key, true ) && '' !== (string) $value ) {
			update_term_meta( $id, $key, $value );
		}
	};
	if ( '' !== $b['image'] && isset( $licensed[ $b['image'] ] ) ) {
		$c = $licensed[ $b['image'] ];
		$set( 'su_image', $media( "$root/tools/sample-media/licensed/{$b['image']}.jpg", $b['image'], array( 'alt' => (string) $c['alt'], 'creator' => (string) ( $c['creator'] ?? '' ), 'source' => (string) $c['source'], 'link' => (string) $c['foreign_landing_url'] ) ) );
	}
	$set( 'su_tagline', $b['tag'] );
	$set( 'su_order', $order );
	foreach ( $b['facts'] as $i => $v ) {
		$set( 'su_fact_' . $fact_keys[ $i ], $v );
	}
	foreach ( $b['text'] as $k => $v ) {
		$set( 'su_breed_' . $k, $v );
	}
	$src = array( $akc( ...$b['src'] ) );
	if ( isset( $b['src2'] ) ) {
		$src[] = $akc( ...$b['src2'] );
	}
	$set( 'su_breed_sources', '<ul><li>' . implode( '</li><li>', array_merge( $src, $common ) ) . '</li></ul>' );
	$log( '  ' . ( $existing ? 'checked ' : 'created ' ) . $b['name'] . ( '' === $b['image'] ? ' (no photo yet)' : '' ) );
}

/* ------------------------------------------------------------ Articles */
WP_CLI::log( 'Articles (Pending Review):' );
$admins = get_users( array( 'role' => 'administrator', 'number' => 1, 'orderby' => 'ID', 'fields' => 'ID' ) );
$author = (int) ( $admins[0] ?? 0 );
// Act as that editor: WordPress drops the slug of a Pending post created by a user who cannot publish.
wp_set_current_user( $author );
$created = 0;
foreach ( $articles as $a ) {
	$exists = get_posts( array( 'name' => $a['slug'], 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) )
		?: get_posts( array( 'post_type' => 'post', 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_su_article', 'meta_value' => $a['slug'] ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( $exists ) {
		$log( "  exists, left alone: {$a['slug']}" );
		continue;
	}
	$cat = get_category_by_slug( $a['category'] );
	if ( ! $cat ) {
		WP_CLI::warning( "Category {$a['category']} missing; skipped {$a['slug']}" );
		continue;
	}
	if ( $dry ) {
		$log( "  would create: {$a['title']} [{$a['category']}]" );
		continue;
	}
	$feat   = $media( "$root/client-preview/media/{$a['image']['file']}.webp", $a['image']['file'], $credit_of( $a['image'] ) );
	$blocks = array(); // The standfirst is the excerpt; the theme prints it under the title.
	$is_med = false;
	foreach ( $a['body'] as $b ) {
		if ( is_string( $b ) ) {
			$blocks[] = $p( $e( $b ) );
		} elseif ( isset( $b['h'] ) ) {
			$blocks[] = $h( $e( $b['h'] ) );
		} elseif ( isset( $b['list'] ) ) {
			$blocks[] = $ul( array_map( $e, $b['list'] ) );
		} elseif ( isset( $b['steps'] ) ) {
			$blocks[] = $ul( array_map( static fn( $s ) => '<strong>' . esc_html( $s['title'] ) . '.</strong> ' . esc_html( $s['text'] ), $b['steps'] ), true );
		} elseif ( isset( $b['tip'] ) ) {
			$blocks[] = $p( '<strong>Good to know:</strong> ' . $e( $b['tip'] ), 'su-callout su-callout-tip' );
		} elseif ( isset( $b['vet'] ) ) {
			$is_med   = true;
			$blocks[] = $p( '<strong>When to call your vet:</strong> ' . $e( $b['vet'] ), 'su-callout su-callout-vet' );
		} elseif ( isset( $b['img'] ) ) {
			$iid      = $media( "$root/client-preview/media/{$b['img']['file']}.webp", $b['img']['file'], $credit_of( $b['img'] ) );
			$blocks[] = $image( $iid, $b['img']['alt'], (string) ( $b['caption'] ?? '' ) );
		}
	}
	$text = implode( ' ', array_filter( $a['body'], 'is_string' ) );
	if ( ( $is_med || 'health' === $a['category'] ) && false === stripos( $text, 'not veterinary' ) ) {
		$blocks[] = $p( '<em>This article is general educational information for dog owners, not veterinary medical advice for your dog. If you are worried about your dog’s health, contact your veterinarian.</em>', 'su-disclaimer' );
	}
	// Related articles: the theme's single-post template lists them, so none are added here.
	$id = wp_insert_post(
		array(
			'post_type'     => 'post',
			'post_status'   => 'pending',
			'post_author'   => $author,
			'post_title'    => $a['title'],
			'post_name'     => $a['slug'],
			'post_excerpt'  => $a['dek'],
			'post_content'  => implode( "\n\n", array_filter( $blocks ) ),
			'post_category' => array( $cat->term_id ),
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		WP_CLI::warning( "{$a['slug']}: " . $id->get_error_message() );
		continue;
	}
	if ( $feat ) {
		set_post_thumbnail( $id, $feat );
	}
	update_post_meta( $id, 'su_sources', implode( "\n", array_map( static fn( $s ) => $s[0] . ' | ' . $s[1], $a['sources'] ) ) );
	update_post_meta( $id, 'rank_math_title', $a['seo']['title'] . ' %sep% %sitename%' );
	update_post_meta( $id, 'rank_math_description', $a['seo']['description'] );
	update_post_meta( $id, '_su_import', $tag );
	update_post_meta( $id, '_su_article', $a['slug'] );
	++$created;
	$log( "  + {$a['title']} (#$id, {$a['category']})" );
}
WP_CLI::success( $dry ? 'Dry run finished; nothing was changed.' : "Done. $created article(s) created as Pending Review." );
