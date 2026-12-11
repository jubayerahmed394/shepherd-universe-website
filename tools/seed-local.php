<?php
/**
 * Local seed data for design review. LOCAL ENVIRONMENT ONLY.
 *
 *   tools/wp eval-file tools/seed-local.php          create/repair (idempotent)
 *   tools/wp eval-file tools/seed-local.php remove   delete all sample posts + images
 *
 * Sample articles are labelled "Sample" in their titles and flagged with the
 * _su_sample_content meta key so they can never be confused with real content.
 * Pages are structural (About, Partners, legal stubs) and contain no invented
 * facts, figures, or legal text.
 *
 * @package ShepherdCore
 */

if ( 'local' !== wp_get_environment_type() ) {
	WP_CLI::error( 'Refusing to seed: this script only runs when WP_ENV=local.' );
}

$mode  = $args[0] ?? 'create';
$media = dirname( __DIR__ ) . '/tools/sample-media';

if ( 'remove' === $mode ) {
	$ids = get_posts(
		array(
			'post_type'   => array( 'post', 'attachment' ),
			'post_status' => 'any',
			'numberposts' => -1,
			'fields'      => 'ids',
			'meta_key'    => '_su_sample_content', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	foreach ( $ids as $id ) {
		'attachment' === get_post_type( $id ) ? wp_delete_attachment( $id, true ) : wp_delete_post( $id, true );
	}
	delete_option( 'su_design_preview' );
	WP_CLI::success( sprintf( 'Removed %d sample items.', count( $ids ) ) );
	return;
}

ShepherdCore\Taxonomies::seed_terms();

/** Create a page once (matched by path); returns its ID. */
$page = static function ( string $path, string $title, string $content, int $parent = 0, string $template = '' ): int {
	$existing = get_page_by_path( $path );
	if ( $existing ) {
		return (int) $existing->ID;
	}
	$id = wp_insert_post(
		array(
			'post_type'     => 'page',
			'post_status'   => 'publish',
			'post_title'    => $title,
			'post_name'     => basename( $path ),
			'post_parent'   => $parent,
			'post_content'  => $content,
			'page_template' => $template,
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id->get_error_message() );
	}
	update_post_meta( $id, '_su_seeded', 1 );
	WP_CLI::log( "  page /$path/" );
	return (int) $id;
};

$p = static fn( string $text ): string => "<!-- wp:paragraph -->\n<p>$text</p>\n<!-- /wp:paragraph -->";
$pending = $p( 'This page is being prepared and will be reviewed by the owner before launch.' );

$soon = static fn( string $name, string $what ): string =>
	"<!-- wp:paragraph {\"className\":\"is-style-standfirst\",\"fontSize\":\"lg\"} -->\n<p class=\"is-style-standfirst has-lg-font-size\">$what</p>\n<!-- /wp:paragraph -->\n" .
	"<!-- wp:paragraph -->\n<p>The $name is being built and will open here soon.</p>\n<!-- /wp:paragraph -->";

WP_CLI::log( 'Pages:' );
$home = $page( 'home', 'Home', '' );
$mag  = $page( 'magazine', 'Dog Magazine', '' );

$about = $page(
	'about',
	'About Shepherd Universe',
	$p( 'Shepherd Universe is a global destination for dog lovers, dog owners, professionals, educators and pet brands — bringing together a dog magazine, an online store, a community, an academy, a pet directory and brand partnerships under one roof.' ) . "\n" .
	$p( 'German Shepherds are our flagship breed, and every breed is welcome.' )
);
$page( 'about/editorial-policy', 'Editorial Policy', $pending, $about );
$page( 'about/affiliate-disclosure', 'Affiliate Disclosure', $pending, $about );
$page( 'about/contact', 'Contact', $pending, $about );
$page( 'terms', 'Terms of Use', $pending );
$page( 'community-guidelines', 'Community Guidelines', $pending );

$page( 'shop', 'Online Store', $soon( 'Online Store', 'Thoughtfully chosen gear for life with dogs — walking gear, harnesses, toys, travel, home comforts and more.' ) );
$page( 'community', 'Dog Community', $soon( 'Dog Community', 'Profiles for you and your dogs, photos, groups and conversations, moderated with care.' ) );
$page( 'academy', 'Dog Academy', $soon( 'Dog Academy', 'Structured courses on training, behaviour, health and responsible ownership.' ) );
$page( 'directory', 'Pet Directory', $soon( 'Pet Directory', 'Breeders, trainers, groomers, vets, boarding, walkers, photographers, pet shops and rescues — reviewed before they are listed.' ) );
$page( 'partners', 'Brand Partnerships', $soon( 'Brand Partnerships area', 'Sponsored content, affiliate partnerships, product and UGC campaigns, and brand collaborations — always clearly labelled.' ) );

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
update_option( 'page_for_posts', $mag );

// ---------- Sample media ----------
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

$import = static function ( string $file ) use ( $media ): int {
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_query'  => array( array( 'key' => '_su_sample_content', 'value' => $file ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}
	$tmp = wp_tempnam( $file );
	copy( "$media/$file", $tmp );
	$id = media_handle_sideload( array( 'name' => "su-sample-$file", 'tmp_name' => $tmp ), 0, 'Placeholder image (sample)' );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id->get_error_message() );
	}
	update_post_meta( $id, '_su_sample_content', $file );
	update_post_meta( $id, '_wp_attachment_image_alt', 'Placeholder image' );
	return (int) $id;
};

// ---------- Sample articles ----------
$body = implode(
	"\n",
	array(
		$p( 'This is sample text used only to review the article layout. It will be replaced by original, sourced editorial content before anything is published.' ),
		"<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">A sample section heading</h2>\n<!-- /wp:heading -->",
		$p( 'Body copy is set in DM Sans at a comfortable reading size, with a maximum line length of about 68 characters. Headings use Manrope; quotes and standfirsts use Source Serif 4.' ),
		"<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><!-- wp:paragraph -->\n<p>A sample pull quote, set in the editorial serif.</p>\n<!-- /wp:paragraph --></blockquote>\n<!-- /wp:quote -->",
		"<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">Another sample section</h2>\n<!-- /wp:heading -->",
		$p( 'Lists, images, captions and source references will be styled in Phase 3 (Magazine).' ),
		"<!-- wp:list -->\n<ul class=\"wp-block-list\"><!-- wp:list-item --><li>Sample list item one</li><!-- /wp:list-item --><!-- wp:list-item --><li>Sample list item two</li><!-- /wp:list-item --></ul>\n<!-- /wp:list -->",
		$p( str_repeat( 'Additional sample paragraph text to give the layout a realistic length for reading-time and spacing checks. ', 6 ) ),
	)
);

$samples = array(
	array( 'breed-guides', 'Sample article: Breed Guides layout', 'card-a.jpg', true ),
	array( 'news', 'Sample article: Dog News layout', 'card-b.jpg', true ),
	array( 'lifestyle', 'Sample article: Dog Lifestyle layout', 'card-c.jpg', true ),
	array( 'rescue-adoption', 'Sample article: Rescue & Adoption layout', 'card-a.jpg', true ),
	array( 'dog-facts', 'Sample article: Dog Facts layout', 'card-b.jpg', false ),
	array( 'owner-stories', 'Sample article: Dog Owner Stories layout', 'card-c.jpg', false ),
);

$author = get_user_by( 'login', 'su_admin' );
WP_CLI::log( 'Sample articles:' );
foreach ( $samples as $i => list( $cat, $title, $img, $trending ) ) {
	$exists = new WP_Query(
		array(
			'post_type'      => 'post',
			'post_status'    => 'any',
			'title'          => $title,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	if ( $exists->posts ) {
		continue;
	}
	$id = wp_insert_post(
		array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $title,
			'post_excerpt'  => 'Sample standfirst used to review card and article layouts. Real articles will have an original summary here.',
			'post_content'  => $body,
			'post_author'   => $author ? $author->ID : 1,
			'post_date'     => gmdate( 'Y-m-d H:i:s', time() - ( $i + 1 ) * DAY_IN_SECONDS ),
			'post_category' => array( (int) get_category_by_slug( $cat )->term_id ),
			'tags_input'    => $trending ? array( 'trending' ) : array(),
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id->get_error_message() );
	}
	update_post_meta( $id, '_su_sample_content', 1 );
	set_post_thumbnail( $id, $import( $img ) );
	wp_set_object_terms( $id, array( 'german-shepherd' ), 'su_breed' );
	WP_CLI::log( "  $title" );
}

wp_delete_post( 1, true ); // WordPress's default "Hello world!" post.
update_option( 'su_design_preview', 1 );
flush_rewrite_rules( false );
WP_CLI::success( 'Local seed complete. Design preview is ON (local only).' );
