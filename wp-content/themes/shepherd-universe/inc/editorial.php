<?php
/**
 * Editorial homepage sections (theme 0.6.0).
 *
 * Server-rendered blocks that lay out real content in magazine spreads. Each
 * section renders nothing when it has no real content to show, except the
 * cover, which falls back to a brand cover with genuine destinations.
 * Stories shown in one section are not repeated further down the page.
 *
 * @package ShepherdUniverse
 */

defined( 'ABSPATH' ) || exit;

final class Shepherd_Universe_Editorial {

	/** @var int[] Post IDs already placed on this page. */
	private static array $shown = array();

	/** The story reserved for the long read, chosen before the latest list so it is not used up there. */
	private static ?WP_Post $feature = null;
	private static bool $feature_done = false;

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_filter( 'render_block_core/group', array( __CLASS__, 'drop_empty_band' ), 10, 2 );
	}

	/** A homepage band whose section block found nothing to show renders nothing (no empty gap). */
	public static function drop_empty_band( string $html, array $block ): string {
		$class = (string) ( $block['attrs']['className'] ?? '' );
		if ( ! preg_match( '/(^|\s)su-band(\s|$)/', $class ) ) {
			return $html;
		}
		$text = trim( wp_strip_all_tags( preg_replace( '/<(img|iframe|video|form|input)\b/i', 'x<$1', $html ) ) );
		return '' === $text ? '' : $html;
	}

	public static function register(): void {
		$blocks = array(
			'cover-story'        => array( 'cover', array() ),
			'latest-stories'     => array( 'latest', array( 'count' => array( 'type' => 'number', 'default' => 7 ) ) ),
			'long-read'          => array( 'long_read', array() ),
			'breed-index'        => array( 'breed_index', array( 'count' => array( 'type' => 'number', 'default' => 9 ) ) ),
			'living-with-dogs'   => array( 'living', array() ),
			'community-stories'  => array( 'community', array( 'count' => array( 'type' => 'number', 'default' => 4 ) ) ),
		);
		foreach ( $blocks as $name => list( $cb, $attrs ) ) {
			register_block_type(
				'shepherd-universe/' . $name,
				array(
					'api_version'     => 3,
					'title'           => 'Editorial: ' . ucwords( str_replace( '-', ' ', $name ) ),
					'category'        => 'theme',
					'attributes'      => $attrs,
					'render_callback' => array( __CLASS__, $cb ),
				)
			);
		}
	}

	/* ------------------------------------------------------------------ Helpers */

	/** Note: WP_Query ignores post__not_in when post__in is set, so callers using post__in pre-filter it. */
	private static function posts( array $args ): array {
		$q = new WP_Query(
			array_merge(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'ignore_sticky_posts' => true,
					'no_found_rows'       => true,
					'post__not_in'        => self::$shown,
				),
				$args
			)
		);
		return $q->posts;
	}

	private static function mark( array $posts ): void {
		foreach ( $posts as $p ) {
			self::$shown[] = (int) $p->ID;
		}
	}

	private static function img( WP_Post $p, string $size, string $sizes, bool $eager = false ): string {
		$id = (int) get_post_thumbnail_id( $p );
		if ( ! $id ) {
			return '<span class="su-ed-noimg" aria-hidden="true"></span>';
		}
		return wp_get_attachment_image(
			$id,
			$size,
			false,
			array_filter(
				array(
					'alt'           => '', // Decorative: the linked headline next to it names the story.
					'sizes'         => $sizes,
					'loading'       => $eager ? 'eager' : 'lazy',
					'fetchpriority' => $eager ? 'high' : null,
					'decoding'      => 'async',
				)
			)
		);
	}

	private static function category( WP_Post $p ): string {
		$cats = get_the_category( $p->ID );
		if ( ! $cats ) {
			return '';
		}
		return '<a class="su-ed-cat" href="' . esc_url( get_category_link( $cats[0] ) ) . '">' . esc_html( $cats[0]->name ) . '</a>';
	}

	private static function minutes( WP_Post $p ): int {
		return max( 1, (int) round( str_word_count( wp_strip_all_tags( $p->post_content ) ) / 220 ) );
	}

	private static function byline( WP_Post $p, bool $author = true ): string {
		$bits = array();
		if ( $author ) {
			$bits[] = esc_html( sprintf( /* translators: %s author name */ __( 'By %s', 'shepherd-universe' ), get_the_author_meta( 'display_name', (int) $p->post_author ) ) );
		}
		$bits[] = '<time datetime="' . esc_attr( get_the_date( 'c', $p ) ) . '">' . esc_html( get_the_date( 'F j, Y', $p ) ) . '</time>';
		$bits[] = esc_html( sprintf( /* translators: %d minutes */ _n( '%d min read', '%d min read', self::minutes( $p ), 'shepherd-universe' ), self::minutes( $p ) ) );
		return '<p class="su-ed-byline">' . implode( '<span aria-hidden="true"> · </span>', $bits ) . '</p>';
	}

	private static function dek( WP_Post $p, int $words = 32 ): string {
		$text = has_excerpt( $p ) ? get_the_excerpt( $p ) : wp_trim_words( wp_strip_all_tags( $p->post_content ), $words );
		return esc_html( wp_trim_words( $text, $words ) );
	}

	private static function head( string $kicker, string $title, string $link = '', string $link_label = '' ): string {
		$more = $link ? '<a class="su-ed-more" href="' . esc_url( $link ) . '">' . esc_html( $link_label ) . '<span aria-hidden="true"> →</span></a>' : '';
		return '<header class="su-ed-head"><p class="su-ed-kicker">' . esc_html( $kicker ) . '</p><h2 class="su-ed-title">' . $title . '</h2>' . $more . '</header>';
	}

	private static function theme_img( string $name ): string {
		return esc_url( get_theme_file_uri( 'assets/img/demo/' . $name . '.webp' ) );
	}

	/* ------------------------------------------------------------------ 1. Cover story */

	public static function cover(): string {
		$sticky = array_map( 'intval', (array) get_option( 'sticky_posts', array() ) );
		$posts  = $sticky ? self::posts( array( 'post__in' => $sticky, 'posts_per_page' => 1, 'orderby' => 'date' ) ) : array();
		if ( ! $posts ) {
			$posts = self::posts( array( 'posts_per_page' => 1 ) );
		}

		if ( ! $posts ) {
			// No stories yet: a brand cover with real destinations, no invented headline.
			return '<section class="su-cover su-cover--brand alignfull" aria-labelledby="su-cover-title"><div class="su-cover__media"><img src="' . self::theme_img( 'hero-2400' ) . '" srcset="' . self::theme_img( 'hero-800' ) . ' 800w, ' . self::theme_img( 'hero-1400' ) . ' 1400w, ' . self::theme_img( 'hero-2400' ) . ' 2400w" sizes="(min-width: 1000px) 60vw, 100vw" alt="A German Shepherd standing in tall grass" width="2400" height="1600" fetchpriority="high" decoding="async"></div>'
				. '<div class="su-cover__body"><p class="su-ed-kicker">' . esc_html__( 'Shepherd Universe', 'shepherd-universe' ) . '</p>'
				. '<h1 id="su-cover-title" class="su-cover__title">' . esc_html__( 'Life with dogs,', 'shepherd-universe' ) . ' <em>' . esc_html__( 'told beautifully.', 'shepherd-universe' ) . '</em></h1>'
				. '<p class="su-cover__dek">' . esc_html__( 'A magazine about dogs and the people who love them: stories, breed knowledge, care and community. For American readers first, and dog lovers everywhere.', 'shepherd-universe' ) . '</p>'
				. '<p class="su-cover__links"><a class="su-ed-button" href="/magazine/">' . esc_html__( 'Read the magazine', 'shepherd-universe' ) . '</a><a class="su-ed-textlink" href="/about/">' . esc_html__( 'About Shepherd Universe', 'shepherd-universe' ) . '</a></p></div></section>';
		}

		$p = $posts[0];
		self::mark( $posts );
		$url = esc_url( get_permalink( $p ) );
		return '<section class="su-cover alignfull" aria-labelledby="su-cover-title">'
			. '<a class="su-cover__media" href="' . $url . '" tabindex="-1" aria-hidden="true">' . self::img( $p, 'full', '(min-width: 1000px) 60vw, 100vw', true ) . '</a>'
			. '<div class="su-cover__body"><p class="su-ed-kicker">' . esc_html__( 'The Cover Story', 'shepherd-universe' ) . '</p>'
			. '<p class="su-cover__cat">' . self::category( $p ) . '</p>'
			. '<h1 id="su-cover-title" class="su-cover__title"><a href="' . $url . '">' . esc_html( get_the_title( $p ) ) . '</a></h1>'
			. '<p class="su-cover__dek">' . self::dek( $p, 36 ) . '</p>'
			. self::byline( $p )
			. '<p class="su-cover__links"><a class="su-ed-button" href="' . $url . '">' . esc_html__( 'Read the story', 'shepherd-universe' ) . '</a></p></div></section>';
	}

	/* ------------------------------------------------------------------ 2. The latest */

	public static function latest( array $attrs ): string {
		$feature = self::feature();
		$exclude = $feature ? array_merge( self::$shown, array( $feature->ID ) ) : self::$shown;
		$posts   = self::posts( array( 'posts_per_page' => max( 2, (int) $attrs['count'] ), 'post__not_in' => $exclude ) );
		if ( ! $posts ) {
			return '';
		}
		self::mark( $posts );
		$lead  = array_shift( $posts );
		$stack = array_splice( $posts, 0, 3 );
		$list  = $posts;

		$url  = esc_url( get_permalink( $lead ) );
		$html = '<article class="su-latest__lead"><a class="su-ed-media su-ed-media--32" href="' . $url . '" tabindex="-1" aria-hidden="true">' . self::img( $lead, 'large', '(min-width: 1000px) 56vw, 100vw' ) . '</a>'
			. '<div class="su-latest__lead-body">' . self::category( $lead ) . '<h3 class="su-latest__lead-title"><a href="' . $url . '">' . esc_html( get_the_title( $lead ) ) . '</a></h3><p class="su-ed-dek">' . self::dek( $lead, 30 ) . '</p>' . self::byline( $lead ) . '</div></article>';

		$side = '';
		foreach ( $stack as $p ) {
			$u     = esc_url( get_permalink( $p ) );
			$side .= '<article class="su-latest__item"><a class="su-ed-media su-ed-media--32" href="' . $u . '" tabindex="-1" aria-hidden="true">' . self::img( $p, 'su-card', '(min-width: 1000px) 14vw, 40vw' ) . '</a><div>' . self::category( $p ) . '<h3 class="su-latest__title"><a href="' . $u . '">' . esc_html( get_the_title( $p ) ) . '</a></h3>' . self::byline( $p, false ) . '</div></article>';
		}

		$more = '';
		foreach ( $list as $i => $p ) {
			$more .= '<li><span class="su-latest__num" aria-hidden="true">' . sprintf( '%02d', $i + 1 ) . '</span><div>' . self::category( $p ) . '<a class="su-latest__list-title" href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></div></li>';
		}

		return '<div class="su-latest">' . self::head( __( 'The Latest', 'shepherd-universe' ), esc_html__( 'New in the magazine', 'shepherd-universe' ), '/magazine/', __( 'All stories', 'shepherd-universe' ) )
			. '<div class="su-latest__grid">' . $html . ( $side ? '<div class="su-latest__stack">' . $side . '</div>' : '' ) . '</div>'
			. ( $more ? '<div class="su-latest__more"><h3 class="su-ed-subhead">' . esc_html__( 'More stories', 'shepherd-universe' ) . '</h3><ol class="su-latest__list" role="list">' . $more . '</ol></div>' : '' )
			. '</div>';
	}

	/* ------------------------------------------------------------------ 3. The long read */

	private static function feature(): ?WP_Post {
		if ( ! self::$feature_done ) {
			self::$feature_done = true;
			$sticky = array_values( array_diff( array_map( 'intval', (array) get_option( 'sticky_posts', array() ) ), self::$shown ) );
			$posts  = $sticky ? self::posts( array( 'post__in' => $sticky, 'posts_per_page' => 1 ) ) : array();
			if ( ! $posts ) {
				$posts = self::posts( array( 'posts_per_page' => 1, 'category_name' => 'owner-stories,rescue-adoption,senior-dogs,german-shepherds' ) );
			}
			self::$feature = $posts[0] ?? null;
		}
		return self::$feature && ! in_array( (int) self::$feature->ID, self::$shown, true ) ? self::$feature : null;
	}

	public static function long_read(): string {
		$posts = array_filter( array( self::feature() ) );
		if ( ! $posts ) {
			return '';
		}
		$p = $posts[0];
		self::mark( $posts );
		$url = esc_url( get_permalink( $p ) );
		return '<article class="su-longread">'
			. '<a class="su-longread__media su-ed-media" href="' . $url . '" tabindex="-1" aria-hidden="true">' . self::img( $p, 'large', '(min-width: 1000px) 55vw, 100vw' ) . '</a>'
			. '<div class="su-longread__body"><p class="su-ed-kicker">' . esc_html__( 'The Long Read', 'shepherd-universe' ) . '</p>' . self::category( $p )
			. '<h2 class="su-longread__title"><a href="' . $url . '">' . esc_html( get_the_title( $p ) ) . '</a></h2>'
			. '<p class="su-longread__dek">' . self::dek( $p, 45 ) . '</p>' . self::byline( $p )
			. '<a class="su-ed-textlink" href="' . $url . '">' . esc_html__( 'Read the long read', 'shepherd-universe' ) . '<span aria-hidden="true"> →</span></a></div></article>';
	}

	/* ------------------------------------------------------------------ 4. Breed Universe */

	public static function breed_index( array $attrs ): string {
		$terms = get_terms( array( 'taxonomy' => 'su_breed', 'hide_empty' => false ) );
		if ( is_wp_error( $terms ) || ! $terms ) {
			return '';
		}
		$order = static fn( WP_Term $t ): int => 'german-shepherd' === $t->slug ? -1 : (int) ( get_term_meta( $t->term_id, 'su_order', true ) ?: 999 );
		usort( $terms, static fn( $a, $b ) => $order( $a ) <=> $order( $b ) ?: strcmp( $a->name, $b->name ) );
		$terms = array_slice( $terms, 0, max( 2, (int) $attrs['count'] ) );
		$lead  = array_shift( $terms );

		$lead_img = (int) get_term_meta( $lead->term_id, 'su_image', true );
		$lead_html = '<a class="su-breeds__lead" href="' . esc_url( get_term_link( $lead ) ) . '">'
			. '<span class="su-breeds__lead-media su-ed-media">' . ( $lead_img ? wp_get_attachment_image( $lead_img, 'large', false, array( 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async', 'sizes' => '(min-width: 1000px) 40vw, 100vw' ) ) : '<span class="su-ed-noimg" aria-hidden="true"></span>' ) . '</span>'
			. '<span class="su-breeds__lead-body"><span class="su-ed-kicker">' . esc_html__( 'Breed in focus', 'shepherd-universe' ) . '</span><span class="su-breeds__lead-name">' . esc_html( $lead->name ) . '</span>'
			. '<span class="su-breeds__lead-tag">' . esc_html( (string) get_term_meta( $lead->term_id, 'su_tagline', true ) ) . '</span></span></a>';

		$list = '';
		foreach ( $terms as $i => $t ) {
			$img   = (int) get_term_meta( $t->term_id, 'su_image', true );
			$list .= '<li><a href="' . esc_url( get_term_link( $t ) ) . '"><span class="su-breeds__thumb">' . ( $img ? wp_get_attachment_image( $img, 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy', 'decoding' => 'async' ) ) : '' ) . '</span><span class="su-breeds__name">' . esc_html( $t->name ) . '</span><span class="su-breeds__tag">' . esc_html( (string) get_term_meta( $t->term_id, 'su_tagline', true ) ) . '</span><span class="su-breeds__arrow" aria-hidden="true">→</span></a></li>';
		}

		return '<div class="su-breeds">' . self::head( __( 'Breed Universe', 'shepherd-universe' ), esc_html__( 'Every breed has a story', 'shepherd-universe' ), '/breeds/', __( 'All breeds', 'shepherd-universe' ) )
			. '<div class="su-breeds__grid">' . $lead_html . ( $list ? '<ol class="su-breeds__list" role="list">' . $list . '</ol>' : '' ) . '</div></div>';
	}

	/* ------------------------------------------------------------------ 5. Living with dogs */

	public static function living(): string {
		$pillars = array(
			array( __( 'Lifestyle', 'shepherd-universe' ), __( 'Travel, home, play and the everyday rituals of life with a dog.', 'shepherd-universe' ), array( 'lifestyle', 'product-reviews' ) ),
			array( __( 'Care', 'shepherd-universe' ), __( 'Health, nutrition and comfort at every age, from first puppy days to the senior years.', 'shepherd-universe' ), array( 'health', 'nutrition', 'senior-dogs', 'news' ) ),
			array( __( 'Training', 'shepherd-universe' ), __( 'Calm, kind and practical guidance on behaviour, manners and building trust.', 'shepherd-universe' ), array( 'training', 'behaviour', 'puppies' ) ),
		);
		$cols = '';
		foreach ( $pillars as list( $title, $intro, $slugs ) ) {
			$slugs = array_values( array_filter( $slugs, static fn( $s ) => (bool) get_category_by_slug( $s ) ) );
			$posts = $slugs ? self::posts( array( 'posts_per_page' => 3, 'category_name' => implode( ',', $slugs ) ) ) : array();
			self::mark( $posts );
			$link  = $slugs ? get_category_link( get_category_by_slug( $slugs[0] ) ) : home_url( '/magazine/' );
			$body  = '';
			if ( $posts ) {
				$lead  = array_shift( $posts );
				$u     = esc_url( get_permalink( $lead ) );
				$body .= '<a class="su-ed-media su-ed-media--45" href="' . $u . '" tabindex="-1" aria-hidden="true">' . self::img( $lead, 'su-portrait', '(min-width: 1000px) 28vw, 100vw' ) . '</a><h4 class="su-living__lead"><a href="' . $u . '">' . esc_html( get_the_title( $lead ) ) . '</a></h4>';
				if ( $posts ) {
					$body .= '<ul class="su-living__more" role="list">';
					foreach ( $posts as $p ) {
						$body .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
					}
					$body .= '</ul>';
				}
			}
			$cols .= '<section class="su-living__col"><h3 class="su-living__title">' . esc_html( $title ) . '</h3><p class="su-living__intro">' . esc_html( $intro ) . '</p>' . $body
				. '<a class="su-ed-textlink" href="' . esc_url( $link ) . '">' . esc_html( sprintf( /* translators: %s pillar */ __( 'Explore %s', 'shepherd-universe' ), $title ) ) . '<span aria-hidden="true"> →</span></a></section>';
		}
		return '<div class="su-living">' . self::head( __( 'Living With Dogs', 'shepherd-universe' ), esc_html__( 'Lifestyle, care and training', 'shepherd-universe' ) ) . '<div class="su-living__grid">' . $cols . '</div></div>';
	}

	/* ------------------------------------------------------------------ 6. Community */

	public static function community( array $attrs ): string {
		$dogs = array();
		if ( post_type_exists( 'su_dog' ) ) {
			$dogs = get_posts(
				array(
					'post_type'      => 'su_dog',
					'posts_per_page' => (int) $attrs['count'],
					'meta_query'     => array( array( 'key' => 'su_visibility', 'value' => 'public' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
				)
			);
		}
		$strip = '';
		foreach ( $dogs as $d ) {
			$breeds = get_the_terms( $d->ID, 'su_breed' );
			$demo   = get_post_meta( $d->ID, '_su_demo', true ) ? '<span class="su-ed-demo">' . esc_html__( 'Example profile', 'shepherd-universe' ) . '</span>' : '';
			$strip .= '<li><a href="' . esc_url( get_permalink( $d ) ) . '"><span class="su-ed-media su-ed-media--45">' . self::img( $d, 'su-portrait', '(min-width: 1000px) 18vw, 45vw' ) . '</span><span class="su-community__name">' . esc_html( get_the_title( $d ) ) . '</span><span class="su-community__breed">' . esc_html( $breeds && ! is_wp_error( $breeds ) ? $breeds[0]->name : '' ) . '</span>' . $demo . '</a></li>';
		}
		$invite = '<div class="su-community__invite"><p class="su-ed-kicker">' . esc_html__( 'Community', 'shepherd-universe' ) . '</p><h2 class="su-ed-title">' . esc_html__( 'Your dog’s story belongs here.', 'shepherd-universe' ) . '</h2>'
			. '<p class="su-community__text">' . esc_html__( 'Create a profile for your dog, share the moments that matter and meet people who understand. Every post is moderated with care.', 'shepherd-universe' ) . '</p>'
			. '<p class="su-cover__links"><a class="su-ed-button su-ed-button--light" href="/community/join/">' . esc_html__( 'Share your dog’s story', 'shepherd-universe' ) . '</a><a class="su-ed-textlink" href="/community/">' . esc_html__( 'Visit the community', 'shepherd-universe' ) . '</a></p></div>';
		if ( ! $strip ) {
			return '<div class="su-community su-community--solo"><div class="su-community__photo su-ed-media su-ed-media--45"><img src="' . self::theme_img( 'join' ) . '" alt="" loading="lazy" decoding="async" width="900" height="1125"></div>' . $invite . '</div>';
		}
		return '<div class="su-community">' . $invite . '<div class="su-community__dogs"><h3 class="su-ed-subhead">' . esc_html__( 'Dogs of the Universe', 'shepherd-universe' ) . '</h3><ul class="su-community__strip" role="list">' . $strip . '</ul><a class="su-ed-textlink" href="/community/dogs/">' . esc_html__( 'Meet all the dogs', 'shepherd-universe' ) . '<span aria-hidden="true"> →</span></a></div></div>';
	}
}

Shepherd_Universe_Editorial::init();
