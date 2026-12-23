<?php
/**
 * Template helpers used across the theme.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

/**
 * Post IDs already shown on the current page, so homepage sections never repeat a story.
 *
 * @param int[]|null $add IDs to add.
 * @return int[]
 */
function sue_shown( $add = null ) {
	static $shown = array();
	if ( $add ) {
		$shown = array_unique( array_merge( $shown, array_map( 'intval', (array) $add ) ) );
	}
	return $shown;
}

/**
 * Query posts for a section, excluding ones already shown.
 *
 * @param array $args WP_Query args.
 * @param bool  $mark Whether to mark the results as shown.
 * @return WP_Post[]
 */
function sue_posts( array $args, $mark = true ) {
	$args = wp_parse_args(
		$args,
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'post__not_in'        => sue_shown(),
		)
	);
	$posts = get_posts( $args );
	if ( $mark ) {
		sue_shown( wp_list_pluck( $posts, 'ID' ) );
	}
	return $posts;
}

/** Theme option with default (Customizer). */
function sue_mod( $key, $default = '' ) {
	$val = get_theme_mod( 'sue_' . $key, null );
	return ( null === $val || '' === $val ) ? $default : $val;
}

/** URL of a page by path, else the category with that slug, else the home URL. */
function sue_url( $path ) {
	$page = get_page_by_path( $path );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page );
	}
	$term = get_category_by_slug( $path );
	if ( $term ) {
		return get_category_link( $term );
	}
	return home_url( '/' . trim( $path, '/' ) . '/' );
}

/** The post's primary category (Rank Math primary if set, else first top-level, else first). */
function sue_primary_cat( $post = null ) {
	$post    = get_post( $post );
	$primary = (int) get_post_meta( $post->ID, 'rank_math_primary_category', true );
	if ( $primary ) {
		$term = get_term( $primary, 'category' );
		if ( $term && ! is_wp_error( $term ) ) {
			return $term;
		}
	}
	$cats = get_the_category( $post->ID );
	if ( ! $cats ) {
		return null;
	}
	foreach ( $cats as $cat ) {
		if ( 0 === (int) $cat->parent && 'uncategorized' !== $cat->slug ) {
			return $cat;
		}
	}
	return $cats[0];
}

/** Link to the section hub page for a category (hub page if it exists). */
function sue_cat_url( $term ) {
	$page = get_page_by_path( $term->slug );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : get_category_link( $term );
}

/** Kicker label (category) for a post. */
function sue_kicker( $post = null, $link = true ) {
	$cat = sue_primary_cat( $post );
	if ( ! $cat ) {
		return;
	}
	$accent = sue_cat_accent( $cat->slug );
	if ( $link ) {
		printf( '<a class="kicker kicker--%s" href="%s">%s</a>', esc_attr( $accent ), esc_url( sue_cat_url( $cat ) ), esc_html( $cat->name ) );
	} else {
		printf( '<span class="kicker kicker--%s">%s</span>', esc_attr( $accent ), esc_html( $cat->name ) );
	}
}

/** Accent color name per section so each section is recognisable. */
function sue_cat_accent( $slug ) {
	$map = array(
		'german-shepherd' => 'sable',
		'german-shepherds' => 'sable',
		'training'        => 'moss',
		'behavior'        => 'moss',
		'puppies'         => 'ember',
		'rescue'          => 'moss',
		'wellness'        => 'slate',
		'health'          => 'slate',
		'nutrition'       => 'ember',
		'stories'         => 'ember',
		'breeds'          => 'sable',
		'lifestyle'       => 'slate',
		'sports'          => 'moss',
		'product-reviews' => 'moss',
	);
	return $map[ $slug ] ?? 'sable';
}

/** Estimated reading time in minutes. */
function sue_reading_time( $post = null ) {
	$post  = get_post( $post );
	$words = str_word_count( wp_strip_all_tags( $post->post_content ) );
	return max( 1, (int) round( $words / 230 ) );
}

/** Featured image or a branded fallback. */
function sue_image( $post = null, $size = 'sue-card', $attr = array() ) {
	$post = get_post( $post );
	$fit  = array(
		'sue-wide'     => '(max-width: 900px) 92vw, 800px',
		'sue-card'     => '(max-width: 700px) 92vw, 420px',
		'sue-square'   => '(max-width: 700px) 45vw, 300px',
		'sue-portrait' => '(max-width: 700px) 60vw, 330px',
	);
	$attr = wp_parse_args( $attr, array( 'loading' => 'lazy', 'decoding' => 'async' ) + ( isset( $fit[ $size ] ) ? array( 'sizes' => $fit[ $size ] ) : array() ) );
	if ( $post && has_post_thumbnail( $post ) ) {
		return get_the_post_thumbnail( $post, $size, $attr );
	}
	$alt = $post ? get_the_title( $post ) : '';
	return sprintf( '<img src="%s" alt="%s" loading="%s" decoding="async" class="is-fallback">', esc_url( SUE_URI . '/assets/img/fallback.svg' ), esc_attr( $alt ), esc_attr( $attr['loading'] ) );
}

/** Section heading with optional "see all" link. */
function sue_section_head( $id, $eyebrow, $title, $link = '', $link_text = '', $tag = 'h2' ) {
	echo '<header class="section-head">';
	echo '<div class="section-head__text">';
	if ( $eyebrow ) {
		printf( '<p class="eyebrow">%s</p>', esc_html( $eyebrow ) );
	}
	printf( '<%1$s class="section-head__title" id="%3$s">%2$s</%1$s>', tag_escape( $tag ), wp_kses( $title, array( 'em' => array(), 'br' => array() ) ), esc_attr( $id ) );
	echo '</div>';
	if ( $link ) {
		printf( '<a class="btn btn--line section-head__all" href="%s">%s<span aria-hidden="true">→</span></a>', esc_url( $link ), esc_html( $link_text ?: __( 'See all', 'shepherd-editorial' ) ) );
	}
	echo '</header>';
}

/** Byline: author, date, reading time. */
function sue_byline( $post = null, $show_author = true ) {
	$post = get_post( $post );
	echo '<p class="byline">';
	if ( $show_author ) {
		printf( '<span class="byline__author">%s</span>', esc_html( get_the_author_meta( 'display_name', $post->post_author ) ) );
	}
	printf( '<time datetime="%s">%s</time>', esc_attr( get_the_date( 'c', $post ) ), esc_html( get_the_date( 'M j, Y', $post ) ) );
	/* translators: %d: minutes */
	printf( '<span>%s</span>', esc_html( sprintf( __( '%d min read', 'shepherd-editorial' ), sue_reading_time( $post ) ) ) );
	echo '</p>';
}

/** Short dek: custom excerpt or trimmed content. */
function sue_dek( $post = null, $words = 24 ) {
	$post = get_post( $post );
	$text = has_excerpt( $post ) ? $post->post_excerpt : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	$limit = $words + 12; // A little slack lets a second sentence in.
	if ( str_word_count( $text ) <= $limit ) {
		return $text;
	}
	// End on a full sentence when one fits, so teasers never stop mid-thought.
	$dek = '';
	foreach ( preg_split( '/(?<=[.!?])\s+/u', $text ) as $sentence ) {
		if ( str_word_count( $dek . ' ' . $sentence ) > $limit ) {
			break;
		}
		$dek = trim( $dek . ' ' . $sentence );
	}
	return $dek ? $dek : preg_replace( '/[\s,;:–—-]+…$/u', '…', wp_trim_words( $text, $words, '…' ) );
}

/**
 * Render a story card.
 *
 * @param WP_Post|int $post    Post.
 * @param string      $variant card|lead|horizontal|mini|text.
 * @param array       $opts    size, heading tag, show dek.
 */
function sue_card( $post, $variant = 'card', $opts = array() ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return;
	}
	$opts = wp_parse_args(
		$opts,
		array(
			'size'   => 'sue-card',
			'tag'    => 'h3',
			'dek'    => in_array( $variant, array( 'lead', 'horizontal' ), true ),
			'loading' => 'lazy',
		)
	);
	get_template_part( 'template-parts/cards/card', null, array( 'post' => $post, 'variant' => $variant, 'opts' => $opts ) );
}

/** Pagination in the editorial style. */
function sue_pagination( $query = null ) {
	$links = paginate_links(
		array(
			'total'     => $query ? $query->max_num_pages : $GLOBALS['wp_query']->max_num_pages,
			'current'   => max( 1, get_query_var( 'paged' ) ),
			'prev_text' => '← ' . __( 'Newer', 'shepherd-editorial' ),
			'next_text' => __( 'Older', 'shepherd-editorial' ) . ' →',
			'type'      => 'list',
		)
	);
	if ( $links ) {
		echo '<nav class="pagination" aria-label="' . esc_attr__( 'Pages', 'shepherd-editorial' ) . '">' . $links . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

/** Simple breadcrumbs (Rank Math's are used when enabled). */
function sue_breadcrumbs() {
	if ( function_exists( 'rank_math_the_breadcrumbs' ) && class_exists( '\RankMath\Helper' ) && \RankMath\Helper::is_breadcrumbs_enabled() ) {
		echo '<nav class="breadcrumbs" aria-label="Breadcrumb">';
		rank_math_the_breadcrumbs();
		echo '</nav>';
		return;
	}
	$items = array( '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'shepherd-editorial' ) . '</a>' );
	if ( is_singular( 'post' ) ) {
		$cat = sue_primary_cat();
		if ( $cat ) {
			$items[] = '<a href="' . esc_url( sue_cat_url( $cat ) ) . '">' . esc_html( $cat->name ) . '</a>';
		}
	} elseif ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $anc ) {
			$items[] = '<a href="' . esc_url( get_permalink( $anc ) ) . '">' . esc_html( get_the_title( $anc ) ) . '</a>';
		}
	} elseif ( is_singular( 'su_breed' ) ) {
		$items[] = '<a href="' . esc_url( sue_url( 'breeds' ) ) . '">' . esc_html__( 'Dog Breeds', 'shepherd-editorial' ) . '</a>';
	} elseif ( is_singular( 'su_course' ) ) {
		$items[] = '<a href="' . esc_url( sue_url( 'academy' ) ) . '">' . esc_html__( 'Academy', 'shepherd-editorial' ) . '</a>';
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $anc ) {
			$items[] = '<a href="' . esc_url( get_permalink( $anc ) ) . '">' . esc_html( get_the_title( $anc ) ) . '</a>';
		}
	}
	echo '<nav class="breadcrumbs" aria-label="Breadcrumb">' . implode( '<span aria-hidden="true">/</span>', $items ) . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/** Inline SVG icons. */
function sue_icon( $name ) {
	$icons = array(
		'search'    => '<path d="M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Zm5.3-2.2L21 21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'menu'      => '<path d="M3 7h18M3 12h18M3 17h18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'close'     => '<path d="M5 5l14 14M19 5L5 19" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>',
		'arrow'     => '<path d="M4 12h15m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'paw'       => '<path d="M12 13.2c-2.8 0-5.6 3.1-5.6 5.2 0 1.6 1.3 2.1 2.6 2.1 1.2 0 1.9-.6 3-.6s1.8.6 3 .6c1.3 0 2.6-.5 2.6-2.1 0-2.1-2.8-5.2-5.6-5.2ZM6 12.5c1.2 0 2-1.3 2-2.8S7.1 7 6 7 4 8.2 4 9.7s.8 2.8 2 2.8Zm12 0c1.2 0 2-1.3 2-2.8S19.1 7 18 7s-2 1.2-2 2.7.8 2.8 2 2.8ZM9.3 8.6c1.3 0 2.1-1.4 2.1-3s-.8-3-2.1-3-2.1 1.4-2.1 3 .8 3 2.1 3Zm5.4 0c1.3 0 2.1-1.4 2.1-3s-.8-3-2.1-3-2.1 1.4-2.1 3 .8 3 2.1 3Z" fill="currentColor"/>',
		'facebook'  => '<path d="M14 8h3V4h-3c-2.8 0-4.5 1.8-4.5 4.6V11H7v4h2.5v6h4v-6h3l.5-4h-3.5V9c0-.6.4-1 1-1Z" fill="currentColor"/>',
		'instagram' => '<rect x="3.5" y="3.5" width="17" height="17" rx="5" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.8"/><circle cx="17.3" cy="6.7" r="1.1" fill="currentColor"/>',
		'youtube'   => '<path d="M21.6 7.2a2.6 2.6 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4A2.6 2.6 0 0 0 2.4 7.2 27 27 0 0 0 2 12a27 27 0 0 0 .4 4.8 2.6 2.6 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.6 2.6 0 0 0 1.8-1.8A27 27 0 0 0 22 12a27 27 0 0 0-.4-4.8ZM10 15V9l5.2 3Z" fill="currentColor"/>',
		'tiktok'    => '<path d="M16.6 3c.4 2.3 1.9 3.8 4.2 4v3.2a7.6 7.6 0 0 1-4.2-1.3v6.4A5.8 5.8 0 1 1 10.8 9.6v3.3a2.6 2.6 0 1 0 2.5 2.6V3Z" fill="currentColor"/>',
		'pinterest' => '<path d="M12 2.5a9.5 9.5 0 0 0-3.5 18.3c-.1-.8-.2-2 0-2.9l1.2-5s-.3-.6-.3-1.5c0-1.4.8-2.5 1.9-2.5.9 0 1.3.7 1.3 1.5 0 .9-.6 2.2-.9 3.5-.2 1 .5 1.9 1.6 1.9 1.9 0 3.3-2 3.3-4.9 0-2.6-1.8-4.4-4.5-4.4-3 0-4.8 2.3-4.8 4.6 0 .9.4 1.9.8 2.4l.1.4-.3 1.2c0 .2-.2.3-.4.2-1.3-.6-2.2-2.6-2.2-4.2 0-3.4 2.5-6.5 7.1-6.5 3.7 0 6.6 2.7 6.6 6.2 0 3.7-2.3 6.7-5.6 6.7-1.1 0-2.1-.6-2.4-1.2l-.7 2.5c-.2.9-.9 2.1-1.3 2.8A9.5 9.5 0 1 0 12 2.5Z" fill="currentColor"/>',
		'check'     => '<path d="m5 12.5 4.2 4L19 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
		'play'      => '<path d="M8 5.2v13.6c0 .8.9 1.3 1.6.8l10-6.8c.6-.4.6-1.2 0-1.6l-10-6.8c-.7-.5-1.6 0-1.6.8Z" fill="currentColor"/>',
		'bone'      => '<path d="M17.2 3.6a2.9 2.9 0 0 0-2.8 3.7L7.3 14.4a2.9 2.9 0 1 0-2.6 4.9 2.9 2.9 0 1 0 4.9-2.6l7.1-7.1a2.9 2.9 0 1 0 2.6-4.9 2.9 2.9 0 0 0-2.1-1.1Z" fill="currentColor"/>',
		'bowl'      => '<path d="M3 12h18l-1.7 6.2a2 2 0 0 1-1.9 1.5H6.6a2 2 0 0 1-1.9-1.5ZM7 9.5c0-1.5 1.2-2.7 2.7-2.7.5-1.1 1.4-1.8 2.6-1.8 1.4 0 2.6 1 2.8 2.4 1.1.1 1.9 1 1.9 2.1" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" stroke-linecap="round"/>',
		'heart'     => '<path d="M12 20s-7.5-4.6-7.5-10A4.3 4.3 0 0 1 12 7.3a4.3 4.3 0 0 1 7.5 2.700c0 5.4-7.5 10-7.5 10Z" fill="currentColor"/>',
		'home'      => '<path d="M4 11.5 12 5l8 6.500V19a1 1 0 0 1-1 1h-4.500v-5h-5v5H5a1 1 0 0 1-1-1Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
		'whistle'   => '<path d="M3.5 8.500h10l6.5-2v3.500h-4.200a5.8 5.8 0 1 1-10.6 2.700H3.500Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="10.5" cy="13.5" r="1.8" fill="currentColor"/>',
		'collar'    => '<ellipse cx="12" cy="9.5" rx="8.5" ry="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="18" r="2.6" fill="currentColor"/>',
		'camera'    => '<path d="M4 8h3.500l1.3-2.300h6.400L16.5 8H20a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="12" cy="13" r="3.3" fill="none" stroke="currentColor" stroke-width="1.8"/>',
		'book'      => '<path d="M12 6.500C10 5 7 4.7 4 5v13c3-.3 6 0 8 1.5 2-1.5 5-1.8 8-1.500V5c-3-.3-6 0-8 1.500Zm0 0v13" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>',
		'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.8"/>',
	);
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon icon--' . esc_attr( $name ) . '" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">' . $icons[ $name ] . '</svg>';
}

/** Sixteen-point sticker badge with an icon in the middle. */
function sue_burst( $icon ) {
	$star = '';
	foreach ( array( 0, 22.5, 45, 67.5 ) as $deg ) {
		$star .= '<rect x="14" y="14" width="72" height="72" rx="4" transform="rotate(' . $deg . ' 50 50)"/>';
	}
	return '<svg class="burst" viewBox="0 0 100 100" aria-hidden="true" focusable="false"><g fill="currentColor">' . $star . '</g></svg>' . sue_icon( $icon );
}

/** The paid guide: price, sales page, checkout address and whether that checkout is open. */
function sue_guide() {
	$url = function_exists( 'su_guide_url' ) ? su_guide_url() : '';
	return array(
		'price' => function_exists( 'su_setting' ) ? su_setting( 'guide_price', '$27' ) : '$27',
		'page'  => sue_url( 'owners-guide' ),
		'url'   => $url,
		'live'  => $url && su_guide_live(),
	);
}

/** Address of our Facebook page, from the platform plugin settings. */
function sue_facebook_url() {
	$url = function_exists( 'su_setting' ) ? su_setting( 'social_facebook' ) : '';
	return $url ? $url : 'https://www.facebook.com/ShepherdUniverseOfficial';
}

/** Social profile links from the platform plugin settings (or Customizer). */
function sue_social_links() {
	$networks = array( 'facebook', 'instagram', 'youtube', 'tiktok', 'pinterest' );
	$out      = '';
	foreach ( $networks as $net ) {
		if ( 'facebook' === $net ) {
			continue; // The footer has its own labeled Facebook link.
		}
		$url = function_exists( 'su_setting' ) ? su_setting( 'social_' . $net ) : '';
		if ( $url ) {
			$out .= sprintf( '<a href="%s" rel="noopener me" target="_blank" aria-label="%s">%s</a>', esc_url( $url ), esc_attr( ucfirst( $net ) ), sue_icon( $net ) );
		}
	}
	return $out ? '<div class="social">' . $out . '</div>' : '';
}

/** Brand wordmark (custom logo if uploaded). */
function sue_wordmark( $class = '' ) {
	if ( has_custom_logo() ) {
		echo '<div class="wordmark ' . esc_attr( $class ) . '">' . get_custom_logo() . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	printf(
		'<a class="wordmark %1$s" href="%2$s" rel="home"><span class="wordmark__mark" aria-hidden="true">%3$s</span><span class="wordmark__text">Shepherd <em>Universe</em></span></a>',
		esc_attr( $class ),
		esc_url( home_url( '/' ) ),
		sue_icon( 'paw' ) // phpcs:ignore WordPress.Security.EscapeOutput
	);
}

/** Render a platform-plugin shortcode if available, else a fallback string. */
function sue_shortcode( $tag, $atts = '', $fallback = '' ) {
	if ( shortcode_exists( $tag ) ) {
		return do_shortcode( '[' . $tag . ( $atts ? ' ' . $atts : '' ) . ']' );
	}
	return $fallback;
}

/** Give every H2 in article content an ID, so the table of contents can link to it. */
add_filter(
	'the_content',
	static function ( $content ) {
		if ( ! is_singular( array( 'post', 'page' ) ) ) {
			return $content;
		}
		return preg_replace_callback(
			'/<h2(\s[^>]*)?>(.*?)<\/h2>/is',
			static function ( $m ) {
				$attrs = $m[1] ?? '';
				if ( preg_match( '/\sid=/i', $attrs ) ) {
					return $m[0];
				}
				return '<h2' . $attrs . ' id="' . esc_attr( sanitize_title( wp_strip_all_tags( $m[2] ) ) ) . '">' . $m[2] . '</h2>';
			},
			$content
		);
	},
	20
);

/** Table of contents HTML from H2 headings (only for longer articles). */
function sue_toc( $html ) {
	if ( ! preg_match_all( '/<h2[^>]*\sid="([^"]+)"[^>]*>(.*?)<\/h2>/is', $html, $m, PREG_SET_ORDER ) || count( $m ) < 3 ) {
		return '';
	}
	$out = '<ol class="toc__list">';
	foreach ( $m as $h ) {
		$out .= '<li><a href="#' . esc_attr( $h[1] ) . '">' . esc_html( wp_strip_all_tags( $h[2] ) ) . '</a></li>';
	}
	return $out . '</ol>';
}
