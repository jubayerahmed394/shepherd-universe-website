<?php
/**
 * Search engines: one address per page, clean page numbers, retired addresses answered properly.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

/** Requested path without slashes at the ends. */
function sup_request_path() {
	return trim( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ), PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
}

/** Last real page number of a page: hub pages list 13 articles at a time, all others have one page. */
function sup_last_page_number( $id ) {
	$slug = 'page-templates/hub.php' === get_page_template_slug( $id ) ? get_post_meta( $id, '_sue_hub_category', true ) : '';
	$term = $slug ? get_category_by_slug( $slug ) : null;
	if ( ! $term ) {
		return 1;
	}
	$q = new WP_Query( array( 'cat' => $term->term_id, 'posts_per_page' => 13, 'fields' => 'ids', 'ignore_sticky_posts' => true ) );
	return max( 1, (int) $q->max_num_pages );
}

/** /about/page/2/ showed the About page again. Page numbers that don't exist go back to the first page. */
add_action(
	'template_redirect',
	static function () {
		$n = (int) get_query_var( 'paged' );
		if ( $n < 2 && is_front_page() ) {
			$n = (int) get_query_var( 'page' );
		}
		if ( $n > 1 && is_page() && ! is_preview() && ! is_feed() && $n > sup_last_page_number( get_queried_object_id() ) ) {
			wp_safe_redirect( get_permalink( get_queried_object_id() ), 301 );
			exit;
		}
	},
	3
);

/** Page 2 of a hub lists other articles than page 1, so it is its own canonical address. */
add_filter(
	'rank_math/frontend/canonical',
	static function ( $url ) {
		$n = (int) get_query_var( 'paged' );
		return is_page() && ! is_front_page() && $n > 1 ? trailingslashit( get_permalink( get_queried_object_id() ) ) . user_trailingslashit( 'page/' . $n, 'paged' ) : $url;
	}
);
add_filter(
	'rank_math/frontend/description',
	static function ( $text ) {
		$n = (int) get_query_var( 'paged' );
		return $text && $n > 1 ? 'Page ' . $n . '. ' . $text : $text;
	}
);

/** Gear categories repeat the shop with one to four products, so only the shop itself is indexed. */
add_filter(
	'rank_math/frontend/robots',
	static function ( $robots ) {
		if ( function_exists( 'is_product_category' ) && is_product_category() ) {
			$robots['index']  = 'noindex';
			$robots['follow'] = 'follow';
		}
		return $robots;
	}
);

/** Feeds are for readers, not for search results. */
add_action(
	'template_redirect',
	static function () {
		if ( is_feed() && ! headers_sent() ) {
			header( 'X-Robots-Tag: noindex, follow', true );
		}
	},
	0
);

/** Pages of the first site version. Those without a successor answer 410, so search engines drop them. */
add_action(
	'template_redirect',
	static function () {
		if ( ! is_404() ) {
			return;
		}
		$path  = sup_request_path();
		$rules = array(
			'#^magazine/(behaviour|behavior)$#'                    => 'training',
			'#^magazine/health$#'                                  => 'wellness',
			'#^magazine/german-shepherds$#'                        => 'german-shepherd',
			'#^magazine/rescue-adoption$#'                         => 'rescue',
			'#^academy/(courses|topic(/[a-z0-9-]+)?)$#'            => 'academy',
			'#^shop/(category|problem)(/[a-z0-9-]+)?$#'            => 'shop',
			'#^films(/.*)?$#'                                      => 'stories',
			'#^(join|community/join|the-club)$#'                   => 'community',
			'#^community/dogs$#'                                   => 'dog-of-the-week',
			'#^refund_returns$#'                                   => 'refund-policy',
			'#^personality-quiz$#'                                 => 'quiz',
			'#^(guide-bundle|german-shepherd-owners-guide|product/guide-bundle|product/owners-guide)$#' => 'owners-guide',
			'#^free-guide-10-mistakes$#'                           => 'free-guide',
			'#^(reset-calendar|30-day-reset)$#'                    => 'reset',
			'#^gear-guides$#'                                      => 'product-reviews',
			'#^shepherds$#'                                        => 'german-shepherd',
			'#^(about|academy|training)-2$#'                       => '$1',
			'#^category/(health|senior-dogs)/page/\d+$#'           => 'wellness',
		);
		foreach ( $rules as $from => $to ) {
			if ( preg_match( $from, $path ) ) {
				wp_safe_redirect( home_url( '/' . preg_replace( $from, $to, $path ) . '/' ), 301 );
				exit;
			}
		}
		if ( preg_match( '#^(directory(/.*)?|saved-articles|sample-page|hello-world|uncategorized/hello-world)$#', $path ) ) {
			status_header( 410 );
		}
	},
	5
);
