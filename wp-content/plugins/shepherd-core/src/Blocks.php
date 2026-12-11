<?php
/**
 * Server-rendered blocks used by the theme templates.
 *
 * They are PHP-only (no editor script yet): the Site Editor shows them as
 * placeholders, and they render on the front end. Phase 3+ can add editor UI.
 *
 * Also filters core/post-content to add an article table of contents and a
 * "Sources & references" list (post meta su_sources).
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Blocks {

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'init', array( __CLASS__, 'register_meta' ) );
		add_filter( 'render_block_core/post-content', array( __CLASS__, 'article_extras' ), 10, 2 );
	}

	public static function register_meta(): void {
		register_post_meta(
			'post',
			'su_sources',
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'description'       => 'One source per line: Title | https://url',
				'sanitize_callback' => 'sanitize_textarea_field',
				'auth_callback'     => static fn( $allowed, $key, $post_id ) => current_user_can( 'edit_post', $post_id ),
			)
		);
		register_term_meta(
			'su_breed',
			'su_image',
			array(
				'type'              => 'integer',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'absint',
				'auth_callback'     => static fn() => current_user_can( 'manage_categories' ),
			)
		);
		register_term_meta(
			'su_breed',
			'su_tagline',
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => static fn() => current_user_can( 'manage_categories' ),
			)
		);
	}

	public static function register(): void {
		$blocks = array(
			'breed-grid'       => array( 'render_breed_grid', array( 'count' => array( 'type' => 'number', 'default' => 10 ) ) ),
			'breed-hero'       => array( 'render_breed_hero', array() ),
			'dog-facts'        => array( 'render_dog_facts', array() ),
			'dog-grid'         => array( 'render_dog_grid', array( 'count' => array( 'type' => 'number', 'default' => 4 ) ) ),
			'related-posts'    => array( 'render_related', array( 'count' => array( 'type' => 'number', 'default' => 3 ) ) ),
			'share-save'       => array( 'render_share_save', array() ),
			'demo-notice'      => array( 'render_demo_notice', array() ),
			'breed-items'      => array(
				'render_breed_items',
				array(
					'type'  => array( 'type' => 'string', 'default' => 'post' ),
					'count' => array( 'type' => 'number', 'default' => 4 ),
					'title' => array( 'type' => 'string', 'default' => '' ),
				),
			),
			'saved-list'       => array( 'render_saved_list', array() ),
			'editors-picks'    => array( 'render_editors_picks', array( 'count' => array( 'type' => 'number', 'default' => 4 ), 'title' => array( 'type' => 'string', 'default' => "Editors' Picks" ) ) ),
			'filter-bar'       => array( 'render_filter_bar', array() ),
			'product-problem'  => array( 'render_product_problem', array( 'part' => array( 'type' => 'string', 'default' => 'eyebrow' ) ) ),
			'problem-chips'    => array( 'render_problem_chips', array() ),
			'product-retailer' => array( 'render_product_retailer', array( 'part' => array( 'type' => 'string', 'default' => 'eyebrow' ) ) ),
			// Modules (callbacks live in their own classes).
			'breed-profile'    => array( Breeds::class . '::render_profile', array() ),
			'product-proscons' => array( Affiliate::class . '::render_proscons', array() ),
			'product-compare'  => array( Affiliate::class . '::render_compare', array( 'category' => array( 'type' => 'string', 'default' => '' ), 'count' => array( 'type' => 'number', 'default' => 6 ), 'title' => array( 'type' => 'string', 'default' => 'Compare at a glance' ) ) ),
			'trending'         => array( Trending::class . '::render', array( 'count' => array( 'type' => 'number', 'default' => 5 ) ) ),
			'film-grid'        => array( Films::class . '::render_grid', array( 'count' => array( 'type' => 'number', 'default' => 6 ), 'category' => array( 'type' => 'string', 'default' => '' ), 'playlist' => array( 'type' => 'string', 'default' => '' ), 'related' => array( 'type' => 'boolean', 'default' => false ), 'skipFeatured' => array( 'type' => 'boolean', 'default' => false ) ) ),
			'film-feature'     => array( Films::class . '::render_feature', array( 'id' => array( 'type' => 'number', 'default' => 0 ) ) ),
			'film-player'      => array( Films::class . '::render_player', array() ),
			'film-nav'         => array( Films::class . '::render_nav', array() ),
			'course-grid'      => array( Academy::class . '::render_grid', array( 'count' => array( 'type' => 'number', 'default' => 6 ), 'category' => array( 'type' => 'string', 'default' => '' ) ) ),
			'course-topics'    => array( Academy::class . '::render_topics', array() ),
			'course-details'   => array( Academy::class . '::render_details', array() ),
			'directory-search' => array( Directory::class . '::render_search', array( 'count' => array( 'type' => 'number', 'default' => 12 ) ) ),
			'listing-details'  => array( Directory::class . '::render_details', array() ),
			'partner-form'     => array( Partnerships::class . '::render_form', array() ),
			'newsletter-form'  => array( Newsletter::class . '::render_form', array() ),
		);
		foreach ( $blocks as $name => list( $cb, $attrs ) ) {
			register_block_type(
				'shepherd/' . $name,
				array(
					'api_version'     => 3,
					'title'           => 'Shepherd: ' . ucwords( str_replace( '-', ' ', $name ) ),
					'category'        => 'theme',
					'attributes'      => $attrs,
					'uses_context'    => array( 'postId', 'postType' ),
					'render_callback' => str_contains( $cb, '::' ) ? $cb : array( __CLASS__, $cb ),
				)
			);
		}
	}

	/* ---------------------------------------------------------------- Helpers */

	private static function context_post_id( $block ): int {
		return $block instanceof \WP_Block && ! empty( $block->context['postId'] ) ? (int) $block->context['postId'] : (int) get_the_ID();
	}

	private static function img( int $attachment_id, string $size, string $class = '', bool $eager = false ): string {
		if ( ! $attachment_id ) {
			return '';
		}
		return wp_get_attachment_image(
			$attachment_id,
			$size,
			false,
			array_filter(
				array(
					'class'         => $class,
					'loading'       => $eager ? 'eager' : 'lazy',
					'fetchpriority' => $eager ? 'high' : null,
					'decoding'      => 'async',
				)
			)
		);
	}

	/** Article card markup shared with the theme's Query Loop cards. */
	public static function article_card( \WP_Post $post, int $heading = 3 ): string {
		$cats = get_the_category( $post->ID );
		$cat  = $cats ? '<p class="su-eyebrow"><a href="' . esc_url( get_category_link( $cats[0] ) ) . '">' . esc_html( $cats[0]->name ) . '</a></p>' : '';
		return sprintf(
			'<article class="su-card su-card--article"><a class="su-card__media" href="%1$s" tabindex="-1" aria-hidden="true">%2$s</a>%3$s<h%4$d class="su-card__title"><a href="%1$s">%5$s</a></h%4$d><p class="su-card__excerpt">%6$s</p><p class="su-meta"><span>%7$s</span></p></article>',
			esc_url( get_permalink( $post ) ),
			self::img( (int) get_post_thumbnail_id( $post ), 'su-card' ),
			$cat,
			$heading,
			esc_html( get_the_title( $post ) ),
			esc_html( wp_trim_words( get_the_excerpt( $post ), 22 ) ),
			esc_html( get_the_date( '', $post ) )
		);
	}

	/* ---------------------------------------------------------------- Breeds */

	public static function render_breed_grid( array $attrs ): string {
		$terms = get_terms(
			array(
				'taxonomy'   => 'su_breed',
				'hide_empty' => false,
				'number'     => (int) $attrs['count'],
				'meta_key'   => 'su_order', // phpcs:ignore WordPress.DB.SlowDBQuery -- set in the breed profile; flagship first.
				'orderby'    => 'meta_value_num',
				'order'      => 'ASC',
			)
		);
		if ( is_wp_error( $terms ) || ! $terms ) {
			return '';
		}
		// Flagship breed first.
		usort( $terms, static fn( $a, $b ) => ( 'german-shepherd' === $b->slug ) <=> ( 'german-shepherd' === $a->slug ) );
		$out = '';
		foreach ( $terms as $t ) {
			$out .= sprintf(
				'<li class="su-breed-card"><a href="%1$s"><span class="su-breed-card__media">%2$s</span><span class="su-breed-card__body"><span class="su-breed-card__name">%3$s</span><span class="su-breed-card__tagline">%4$s</span></span></a></li>',
				esc_url( get_term_link( $t ) ),
				self::img( (int) get_term_meta( $t->term_id, 'su_image', true ), 'su-portrait' ),
				esc_html( $t->name ),
				esc_html( (string) get_term_meta( $t->term_id, 'su_tagline', true ) )
			);
		}
		return '<ul class="su-breed-grid" role="list">' . $out . '</ul>';
	}

	public static function render_breed_hero(): string {
		$term = get_queried_object();
		if ( ! $term instanceof \WP_Term || 'su_breed' !== $term->taxonomy ) {
			return '';
		}
		$image = (int) get_term_meta( $term->term_id, 'su_image', true );
		return sprintf(
			'<section class="su-breed-hero">%1$s<div class="su-breed-hero__inner"><p class="is-style-eyebrow">%2$s</p><h1 class="su-breed-hero__title">%3$s</h1><p class="su-breed-hero__tagline">%4$s</p><div class="su-breed-hero__desc">%5$s</div></div></section>',
			$image ? '<div class="su-breed-hero__media">' . self::img( $image, 'full', '', true ) . '</div>' : '',
			esc_html__( 'Breed Universe', 'shepherd-core' ),
			esc_html( $term->name ),
			esc_html( (string) get_term_meta( $term->term_id, 'su_tagline', true ) ),
			wp_kses_post( wpautop( $term->description ) )
		);
	}

	/** Articles, dogs or products for the breed being viewed (breed hub pages). */
	public static function render_breed_items( array $attrs ): string {
		$term = get_queried_object();
		if ( ! $term instanceof \WP_Term || 'su_breed' !== $term->taxonomy ) {
			return '';
		}
		$type = in_array( $attrs['type'], array( 'post', 'su_dog', 'product' ), true ) ? $attrs['type'] : 'post';
		if ( 'product' === $type && ! post_type_exists( 'product' ) ) {
			return '';
		}
		$args = array(
			'post_type'      => $type,
			'posts_per_page' => (int) $attrs['count'],
			'no_found_rows'  => true,
			'tax_query'      => array( array( 'taxonomy' => 'su_breed', 'terms' => $term->term_id ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		);
		if ( Dogs::POST_TYPE === $type ) {
			$args['meta_query'] = array( array( 'key' => 'su_visibility', 'value' => 'public' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		$posts = get_posts( $args );
		if ( ! $posts ) {
			return '';
		}
		$cards = array_map(
			static function ( \WP_Post $p ) use ( $type ): string {
				if ( 'post' === $type ) {
					return self::article_card( $p, 3 );
				}
				$size = Dogs::POST_TYPE === $type ? 'su-portrait' : 'su-square';
				$meta = Dogs::POST_TYPE === $type ? Dogs::age_label( $p->ID ) : (string) get_post_meta( $p->ID, Store::META_RETAILER, true );
				return sprintf(
					'<article class="su-card su-card--%5$s"><a class="su-card__media" href="%1$s" tabindex="-1" aria-hidden="true">%2$s</a><h3 class="su-card__title"><a href="%1$s">%3$s</a></h3><p class="su-card__meta">%4$s</p></article>',
					esc_url( get_permalink( $p ) ),
					self::img( (int) get_post_thumbnail_id( $p ), $size ),
					esc_html( get_the_title( $p ) ),
					esc_html( $meta ),
					Dogs::POST_TYPE === $type ? 'dog' : 'product'
				);
			},
			$posts
		);
		$title = $attrs['title'] ? str_replace( '%s', $term->name, $attrs['title'] ) : '';
		return '<section class="su-breed-items su-breed-items--' . esc_attr( $type ) . '">' . ( $title ? '<h2 class="su-band-title">' . esc_html( $title ) . '</h2>' : '' ) . '<div class="su-breed-items__grid">' . implode( '', $cards ) . '</div></section>';
	}

	/* ---------------------------------------------------------------- Dogs */

	public static function render_dog_facts( array $attrs, string $content, $block ): string {
		$id = self::context_post_id( $block );
		if ( Dogs::POST_TYPE !== get_post_type( $id ) || ! Dogs::can_view( $id ) ) {
			return '';
		}
		$rows   = array();
		$breeds = get_the_terms( $id, 'su_breed' );
		if ( $breeds && ! is_wp_error( $breeds ) ) {
			$rows[ __( 'Breed', 'shepherd-core' ) ] = implode( ', ', array_map( static fn( $t ) => '<a href="' . esc_url( get_term_link( $t ) ) . '">' . esc_html( $t->name ) . '</a>', $breeds ) );
		}
		if ( $age = Dogs::age_label( $id ) ) {
			$rows[ __( 'Age', 'shepherd-core' ) ] = esc_html( $age );
		}
		$gender = (string) get_post_meta( $id, 'su_gender', true );
		if ( $gender && 'undisclosed' !== $gender ) {
			$rows[ __( 'Gender', 'shepherd-core' ) ] = esc_html( ucfirst( $gender ) );
		}
		if ( $loc = (string) get_post_meta( $id, 'su_location', true ) ) {
			$rows[ __( 'Home', 'shepherd-core' ) ] = esc_html( $loc );
		}
		$owner                                   = get_userdata( (int) get_post_field( 'post_author', $id ) );
		$rows[ __( 'Family', 'shepherd-core' ) ] = esc_html( $owner ? $owner->display_name : '' );

		$dl = '';
		foreach ( $rows as $k => $v ) {
			$dl .= '<div><dt>' . esc_html( $k ) . '</dt><dd>' . $v . '</dd></div>';
		}
		$traits = get_the_terms( $id, 'su_temperament' );
		$chips  = $traits && ! is_wp_error( $traits ) ? '<ul class="su-chips su-chips--static" aria-label="' . esc_attr__( 'Personality', 'shepherd-core' ) . '">' . implode( '', array_map( static fn( $t ) => '<li><span>' . esc_html( $t->name ) . '</span></li>', $traits ) ) . '</ul>' : '';
		$vis    = (string) get_post_meta( $id, 'su_visibility', true );
		$labels = array(
			'public'  => __( 'Public profile', 'shepherd-core' ),
			'members' => __( 'Visible to members', 'shepherd-core' ),
			'private' => __( 'Private profile', 'shepherd-core' ),
		);
		return '<div class="su-dog-facts"><dl>' . $dl . '</dl>' . $chips . '<p class="su-note su-dog-facts__vis">' . esc_html( $labels[ $vis ] ?? '' ) . '</p></div>';
	}

	public static function render_dog_grid( array $attrs ): string {
		$q = new \WP_Query(
			array(
				'post_type'      => Dogs::POST_TYPE,
				'posts_per_page' => (int) $attrs['count'],
				'no_found_rows'  => true,
				'meta_query'     => array( array( 'key' => 'su_visibility', 'value' => 'public' ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		if ( ! $q->have_posts() ) {
			return '';
		}
		$out = '';
		foreach ( $q->posts as $dog ) {
			$breeds = get_the_terms( $dog->ID, 'su_breed' );
			$out   .= sprintf(
				'<li class="su-card su-card--dog"><a class="su-card__media" href="%1$s" tabindex="-1" aria-hidden="true">%2$s</a><h3 class="su-card__title"><a href="%1$s">%3$s</a></h3><p class="su-card__meta">%4$s</p></li>',
				esc_url( get_permalink( $dog ) ),
				self::img( (int) get_post_thumbnail_id( $dog ), 'su-portrait' ),
				esc_html( get_the_title( $dog ) ),
				esc_html( implode( ' · ', array_filter( array( $breeds && ! is_wp_error( $breeds ) ? $breeds[0]->name : '', Dogs::age_label( $dog->ID ) ) ) ) )
			);
		}
		return '<ul class="su-dog-grid" role="list">' . $out . '</ul>';
	}

	/* ---------------------------------------------------------------- Articles */

	public static function render_related( array $attrs, string $content, $block ): string {
		$id   = self::context_post_id( $block );
		$cats = wp_get_post_categories( $id );
		$q    = new \WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => (int) $attrs['count'],
				'post__not_in'        => array( $id ),
				'category__in'        => $cats,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
		$posts = $q->posts;
		if ( count( $posts ) < (int) $attrs['count'] ) { // Top up with recent stories.
			$more  = get_posts(
				array(
					'numberposts'  => (int) $attrs['count'] - count( $posts ),
					'post__not_in' => array_merge( array( $id ), wp_list_pluck( $posts, 'ID' ) ),
				)
			);
			$posts = array_merge( $posts, $more );
		}
		if ( ! $posts ) {
			return '';
		}
		return '<section class="su-related" aria-labelledby="su-related-title"><h2 id="su-related-title" class="su-related__title">' . esc_html__( 'Keep reading', 'shepherd-core' ) . '</h2><div class="su-related__grid">' .
			implode( '', array_map( static fn( $p ) => self::article_card( $p, 3 ), $posts ) ) . '</div></section>';
	}

	public static function render_share_save( array $attrs, string $content, $block ): string {
		$id    = self::context_post_id( $block );
		$url   = rawurlencode( get_permalink( $id ) );
		$title = rawurlencode( get_the_title( $id ) );
		$links = array(
			'Facebook' => "https://www.facebook.com/sharer/sharer.php?u={$url}",
			'X'        => "https://x.com/intent/post?url={$url}&text={$title}",
			'Pinterest' => "https://pinterest.com/pin/create/button/?url={$url}&description={$title}",
			'Email'    => "mailto:?subject={$title}&body={$url}",
		);
		$out = '';
		foreach ( $links as $label => $href ) {
			$out .= sprintf(
				'<li><a href="%s"%s>%s<span class="screen-reader-text"> %s</span></a></li>',
				esc_url( $href, array( 'https', 'mailto' ) ),
				'Email' === $label ? '' : ' target="_blank" rel="noopener"',
				esc_html( $label ),
				esc_html__( '(share this article)', 'shepherd-core' )
			);
		}
		if ( is_user_logged_in() ) {
			$saved = Saved::is_saved( get_current_user_id(), $id );
			// Disabled until saved.js loads, so it never looks clickable without working.
			$save = sprintf(
				'<button type="button" class="su-save" data-post="%d" aria-pressed="%s" disabled aria-disabled="true">%s</button>',
				$id,
				$saved ? 'true' : 'false',
				$saved ? esc_html__( 'Saved', 'shepherd-core' ) : esc_html__( 'Save article', 'shepherd-core' )
			);
		} else {
			$save = '<a class="su-save" href="' . esc_url( wp_login_url( get_permalink( $id ) ) ) . '">' . esc_html__( 'Log in to save', 'shepherd-core' ) . '</a>';
		}
		return '<div class="su-share"><span class="su-share__label">' . esc_html__( 'Share', 'shepherd-core' ) . '</span><ul>' . $out . '</ul>' . $save . '</div>';
	}

	/** Adds heading anchors + table of contents, and the sources list, to articles. */
	public static function article_extras( $html, $block ): string {
		if ( ! is_singular( 'post' ) || ! in_the_loop() && get_queried_object_id() !== get_the_ID() ) {
			return (string) $html;
		}
		$html  = (string) $html;
		$items = array();
		$used  = array();
		$html  = preg_replace_callback(
			'#<h2([^>]*)>(.*?)</h2>#s',
			static function ( $m ) use ( &$items, &$used ) {
				$text = trim( wp_strip_all_tags( $m[2] ) );
				if ( preg_match( '/\sid="([^"]+)"/', $m[1], $idm ) ) {
					$slug = $idm[1];
				} else {
					$base = sanitize_title( $text ) ?: 'section';
					$slug = $base;
					for ( $i = 2; isset( $used[ $slug ] ); $i++ ) {
						$slug = $base . '-' . $i;
					}
					$m[1] .= ' id="' . esc_attr( $slug ) . '"';
				}
				$used[ $slug ] = true;
				$items[]       = '<li><a href="#' . esc_attr( $slug ) . '">' . esc_html( $text ) . '</a></li>';
				return '<h2' . $m[1] . '>' . $m[2] . '</h2>';
			},
			$html
		);

		$toc = count( $items ) >= 3
			? '<nav class="su-toc" aria-labelledby="su-toc-title"><p id="su-toc-title" class="su-toc__title">' . esc_html__( 'In this article', 'shepherd-core' ) . '</p><ol>' . implode( '', $items ) . '</ol></nav>'
			: '';

		$sources = '';
		$raw     = (string) get_post_meta( get_the_ID(), 'su_sources', true );
		if ( $raw ) {
			$li = '';
			foreach ( array_filter( array_map( 'trim', explode( "\n", $raw ) ) ) as $line ) {
				$parts = array_map( 'trim', explode( '|', $line, 2 ) );
				$li   .= isset( $parts[1] ) && wp_http_validate_url( $parts[1] )
					? '<li><a href="' . esc_url( $parts[1] ) . '" rel="noopener" target="_blank">' . esc_html( $parts[0] ) . '</a></li>'
					: '<li>' . esc_html( $parts[0] ) . '</li>';
			}
			$sources = '<aside class="su-sources" aria-labelledby="su-sources-title"><h2 id="su-sources-title" class="su-sources__title">' . esc_html__( 'Sources & references', 'shepherd-core' ) . '</h2><ol>' . $li . '</ol><p class="su-note">' . esc_html__( 'Information is general and educational. For health concerns, always consult your veterinarian.', 'shepherd-core' ) . '</p></aside>';
		}

		return $toc . $html . $sources;
	}

	/* ---------------------------------------------------------------- Saved, picks, filter bar */

	public static function render_saved_list(): string {
		if ( ! is_user_logged_in() ) {
			return '<div class="su-empty"><p>' . esc_html__( 'Log in to see the articles you have saved.', 'shepherd-core' ) . '</p><p><a class="su-save" href="' . esc_url( wp_login_url( get_permalink() ) ) . '">' . esc_html__( 'Log in', 'shepherd-core' ) . '</a></p></div>';
		}
		$ids = Saved::get( get_current_user_id() );
		$posts = $ids ? get_posts( array( 'post__in' => $ids, 'orderby' => 'post__in', 'numberposts' => count( $ids ) ) ) : array();
		if ( ! $posts ) {
			return '<div class="su-empty"><p>' . esc_html__( 'No saved articles yet. Tap "Save article" on any story to keep it here.', 'shepherd-core' ) . '</p></div>';
		}
		return '<div class="su-related__grid su-saved-grid">' . implode( '', array_map( static fn( $p ) => self::article_card( $p, 2 ), $posts ) ) . '</div>';
	}

	/** Numbered, editor-curated list: articles tagged "editors-pick" (newest first). */
	public static function render_editors_picks( array $attrs ): string {
		$posts = get_posts(
			array(
				'numberposts'         => (int) $attrs['count'],
				'tag'                 => 'editors-pick',
				'ignore_sticky_posts' => true,
				'post__not_in'        => get_option( 'sticky_posts' ) ?: array(),
			)
		);
		if ( ! $posts ) {
			return '';
		}
		$items = '';
		foreach ( $posts as $p ) {
			$cats   = get_the_category( $p->ID );
			$items .= sprintf(
				'<li><a href="%s"><span class="su-picks__cat">%s</span><span class="su-picks__title">%s</span></a></li>',
				esc_url( get_permalink( $p ) ),
				esc_html( $cats ? $cats[0]->name : '' ),
				esc_html( get_the_title( $p ) )
			);
		}
		return '<aside class="su-picks" aria-labelledby="su-picks-title"><h2 id="su-picks-title" class="su-picks__heading">' . esc_html( $attrs['title'] ) . '</h2><ol>' . $items . '</ol></aside>';
	}

	/** Category chips + search, for the magazine. Highlights the current category. */
	public static function render_filter_bar(): string {
		$current = is_category() ? get_queried_object_id() : 0;
		$hub     = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' );
		$terms   = get_categories(
			array(
				'hide_empty' => true,
				'exclude'    => array_filter( array( (int) get_option( 'default_category' ) ) ),
			)
		);
		$chip  = static fn( $url, $label, $active ) => sprintf( '<li><a class="su-fchip" href="%s"%s>%s</a></li>', esc_url( $url ), $active ? ' aria-current="page"' : '', esc_html( $label ) );
		$chips = $chip( $hub, __( 'All stories', 'shepherd-core' ), ! $current && ( is_home() || is_front_page() ) );
		foreach ( $terms as $t ) {
			if ( 'latest' === $t->slug ) {
				continue;
			}
			$chips .= $chip( get_category_link( $t ), $t->name, $current === $t->term_id );
		}
		$form = sprintf(
			'<form class="su-fsearch" role="search" method="get" action="%1$s"><label class="screen-reader-text" for="su-fsearch-q">%2$s</label><input id="su-fsearch-q" type="search" name="s" value="%3$s" placeholder="%4$s"><button type="submit">%5$s</button></form>',
			esc_url( home_url( '/' ) ),
			esc_html__( 'Search stories and guides', 'shepherd-core' ),
			esc_attr( get_search_query() ),
			esc_attr__( 'Search "crate", "biting", "shedding"…', 'shepherd-core' ),
			esc_html__( 'Search', 'shepherd-core' )
		);
		return '<nav class="su-filterbar" aria-label="' . esc_attr__( 'Magazine categories', 'shepherd-core' ) . '"><ul class="su-fchips">' . $chips . '</ul>' . $form . '</nav>';
	}

	/** part="eyebrow": "Solves: …" link. part="good": "Good to know" line. */
	public static function render_product_problem( array $attrs, string $content, $block ): string {
		$id = self::context_post_id( $block );
		if ( 'product' !== get_post_type( $id ) ) {
			return '';
		}
		if ( 'good' === ( $attrs['part'] ?? '' ) ) {
			$good = (string) get_post_meta( $id, Store::META_GOOD, true );
			return $good ? '<p class="su-good"><strong>' . esc_html__( 'Good to know:', 'shepherd-core' ) . '</strong> ' . esc_html( $good ) . '</p>' : '';
		}
		$terms = get_the_terms( $id, Store::TAX_PROBLEM );
		if ( ! $terms || is_wp_error( $terms ) ) {
			return '';
		}
		return '<p class="su-eyebrow su-solves">' . esc_html__( 'Solves:', 'shepherd-core' ) . ' <a href="' . esc_url( get_term_link( $terms[0] ) ) . '">' . esc_html( $terms[0]->name ) . '</a></p>';
	}

	/** Shop: chips to browse gear by the problem it solves. */
	public static function render_problem_chips(): string {
		if ( ! taxonomy_exists( Store::TAX_PROBLEM ) ) {
			return '';
		}
		$terms = get_terms( array( 'taxonomy' => Store::TAX_PROBLEM, 'hide_empty' => true ) );
		if ( is_wp_error( $terms ) || ! $terms ) {
			return '';
		}
		$current = is_tax( Store::TAX_PROBLEM ) ? get_queried_object_id() : 0;
		$shop    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
		$out     = sprintf( '<li><a class="su-fchip" href="%s"%s>%s</a></li>', esc_url( $shop ), $current ? '' : ' aria-current="page"', esc_html__( 'All gear', 'shepherd-core' ) );
		foreach ( $terms as $t ) {
			$out .= sprintf( '<li><a class="su-fchip" href="%s"%s>%s</a></li>', esc_url( get_term_link( $t ) ), $current === $t->term_id ? ' aria-current="page"' : '', esc_html( $t->name ) );
		}
		return '<nav class="su-problem-chips" aria-label="' . esc_attr__( 'Shop by problem', 'shepherd-core' ) . '"><p class="su-eyebrow">' . esc_html__( 'Shop by problem', 'shepherd-core' ) . '</p><ul class="su-fchips">' . $out . '</ul></nav>';
	}

	/* ---------------------------------------------------------------- Demo & products */

	public static function render_demo_notice( array $attrs, string $content, $block ): string {
		$id = self::context_post_id( $block );
		if ( ! $id || ! ( get_post_meta( $id, '_su_sample_content', true ) || get_post_meta( $id, Store::META_DEMO, true ) ) ) {
			return '';
		}
		$what = array(
			'post'         => __( 'This article is demonstration content written for the website preview. It will be replaced or reviewed before launch.', 'shepherd-core' ),
			'product'      => __( 'Demo product for the website preview. Name, copy and photo are illustrative; it is not an actual product for sale.', 'shepherd-core' ),
			Dogs::POST_TYPE => __( 'Demo dog profile for the website preview. Real profiles will be created by members.', 'shepherd-core' ),
			Films::POST_TYPE   => __( 'Planned film for the website preview. It is not available to watch yet.', 'shepherd-core' ),
			Academy::POST_TYPE => __( 'Sample course outline for the website preview. It is not open for enrolment.', 'shepherd-core' ),
		);
		return '<p class="su-demo-notice" role="note"><span class="su-badge">' . esc_html__( 'Demo', 'shepherd-core' ) . '</span> ' . esc_html( $what[ get_post_type( $id ) ] ?? __( 'Demonstration content.', 'shepherd-core' ) ) . '</p>';
	}

	/** part="eyebrow": "Sold by {retailer}" line. part="why": the "Why we picked it" panel. */
	public static function render_product_retailer( array $attrs, string $content, $block ): string {
		$id = self::context_post_id( $block );
		if ( 'product' !== get_post_type( $id ) ) {
			return '';
		}
		if ( 'why' === ( $attrs['part'] ?? '' ) ) {
			$why = (string) get_post_meta( $id, Store::META_WHY, true );
			return $why ? '<div class="su-why"><p class="su-why__title">' . esc_html__( 'Why we picked it', 'shepherd-core' ) . '</p>' . wp_kses_post( wpautop( $why ) ) . '</div>' : '';
		}
		$retailer = (string) get_post_meta( $id, Store::META_RETAILER, true );
		return $retailer ? '<p class="su-eyebrow su-retailer">' . esc_html( $retailer ) . '</p>' : '';
	}
}
