<?php
/**
 * Shepherd Universe Films.
 *
 * - Post type su_film (/films/{slug}/), with categories (su_film_cat,
 *   /films/category/{slug}/) and playlists (su_playlist, /films/playlist/{slug}/).
 * - A film is playable only when it has a valid YouTube or Vimeo URL. The
 *   player is a "click to load" facade: no request goes to the video host
 *   until the visitor presses play (privacy, speed). YouTube embeds use the
 *   youtube-nocookie.com domain.
 * - Films without a video show an honest "In production" state, never a fake
 *   player.
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Films {

	public const POST_TYPE = 'su_film';
	public const TAX_CAT   = 'su_film_cat';
	public const TAX_LIST  = 'su_playlist';
	public const META_URL  = 'su_video_url';
	public const META_LEN  = 'su_duration';

	public const CATEGORIES = array(
		'working-dogs'      => 'Working Dogs',
		'gsd-stories'       => 'German Shepherd Stories',
		'rescue-journeys'   => 'Rescue Journeys',
		'puppy-diaries'     => 'Puppy Diaries',
		'training-stories'  => 'Training Stories',
		'documentaries'     => 'Dog Documentaries',
		'funny-emotional'   => 'Funny & Emotional Moments',
	);

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'add_meta_boxes_' . self::POST_TYPE, array( __CLASS__, 'add_box' ) );
		add_action( 'save_post_' . self::POST_TYPE, array( __CLASS__, 'save_box' ) );
	}

	public static function register(): void {
		// Taxonomies first: their films/category and films/playlist rules must precede the post type's attachment rule.
		register_taxonomy(
			self::TAX_CAT,
			self::POST_TYPE,
			array(
				'labels'            => array( 'name' => __( 'Film categories', 'shepherd-core' ), 'singular_name' => __( 'Film category', 'shepherd-core' ) ),
				'public'            => true,
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'films/category', 'with_front' => false ),
			)
		);
		register_taxonomy(
			self::TAX_LIST,
			self::POST_TYPE,
			array(
				'labels'            => array( 'name' => __( 'Playlists', 'shepherd-core' ), 'singular_name' => __( 'Playlist', 'shepherd-core' ) ),
				'public'            => true,
				'hierarchical'      => false,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'films/playlist', 'with_front' => false ),
			)
		);
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'        => array(
					'name'          => __( 'Films', 'shepherd-core' ),
					'singular_name' => __( 'Film', 'shepherd-core' ),
					'add_new_item'  => __( 'Add new film', 'shepherd-core' ),
					'edit_item'     => __( 'Edit film', 'shepherd-core' ),
					'all_items'     => __( 'All films', 'shepherd-core' ),
				),
				'public'        => true,
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-video-alt3',
				'menu_position' => 6,
				'has_archive'   => 'films',
				'rewrite'       => array( 'slug' => 'films', 'with_front' => false ),
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions', 'custom-fields' ),
			)
		);
		register_taxonomy_for_object_type( 'su_breed', self::POST_TYPE );
		foreach ( array( self::META_URL => 'esc_url_raw', self::META_LEN => 'sanitize_text_field' ) as $key => $cb ) {
			register_post_meta( self::POST_TYPE, $key, array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => $cb, 'auth_callback' => static fn( $a, $k, $id ) => current_user_can( 'edit_post', $id ) ) );
		}
	}

	public static function seed_terms(): void {
		foreach ( self::CATEGORIES as $slug => $name ) {
			if ( ! term_exists( $slug, self::TAX_CAT ) ) {
				wp_insert_term( $name, self::TAX_CAT, array( 'slug' => $slug ) );
			}
		}
	}

	/**
	 * Parse a supported video URL.
	 *
	 * @return array{provider:string,id:string,embed:string,watch:string}|null
	 */
	public static function video( string $url ): ?array {
		$url = trim( $url );
		if ( preg_match( '#^https://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})#', $url, $m ) ) {
			return array( 'provider' => 'YouTube', 'id' => $m[1], 'embed' => 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?autoplay=1&rel=0', 'watch' => 'https://www.youtube.com/watch?v=' . $m[1] );
		}
		if ( preg_match( '#^https://(?:www\.)?vimeo\.com/(\d{6,12})#', $url, $m ) ) {
			return array( 'provider' => 'Vimeo', 'id' => $m[1], 'embed' => 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1&dnt=1', 'watch' => 'https://vimeo.com/' . $m[1] );
		}
		return null;
	}

	public static function film_video( int $id ): ?array {
		return self::video( (string) get_post_meta( $id, self::META_URL, true ) );
	}

	/* ---------------------------------------------------------------- Admin */

	public static function add_box(): void {
		add_meta_box( 'su-film', __( 'Video', 'shepherd-core' ), array( __CLASS__, 'render_box' ), self::POST_TYPE, 'side', 'high' );
	}

	public static function render_box( \WP_Post $post ): void {
		wp_nonce_field( 'su_film_save', 'su_film_nonce' );
		$url = (string) get_post_meta( $post->ID, self::META_URL, true );
		echo '<p><label>' . esc_html__( 'YouTube or Vimeo URL', 'shepherd-core' ) . '<br><input class="widefat" type="url" name="su_video_url" value="' . esc_attr( $url ) . '" placeholder="https://www.youtube.com/watch?v=…"></label></p>';
		echo '<p><label>' . esc_html__( 'Running time (e.g. 6:30)', 'shepherd-core' ) . '<br><input class="widefat" name="su_duration" value="' . esc_attr( (string) get_post_meta( $post->ID, self::META_LEN, true ) ) . '"></label></p>';
		if ( $url && ! self::video( $url ) ) {
			echo '<p style="color:#b32d2e">' . esc_html__( 'This URL is not a supported YouTube or Vimeo link, so no player will be shown.', 'shepherd-core' ) . '</p>';
		}
		echo '<p class="description">' . esc_html__( 'Without a video URL the film is shown as "In production" with no player. Only publish videos you own or are licensed to use.', 'shepherd-core' ) . '</p>';
	}

	public static function save_box( int $post_id ): void {
		if ( ! isset( $_POST['su_film_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['su_film_nonce'] ) ), 'su_film_save' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		update_post_meta( $post_id, self::META_URL, esc_url_raw( wp_unslash( $_POST['su_video_url'] ?? '' ) ) );
		update_post_meta( $post_id, self::META_LEN, sanitize_text_field( wp_unslash( $_POST['su_duration'] ?? '' ) ) );
	}

	/* ---------------------------------------------------------------- Rendering */

	private static function card( \WP_Post $p, string $size = 'su-card' ): string {
		$video = self::film_video( $p->ID );
		$cats  = get_the_terms( $p->ID, self::TAX_CAT );
		$len   = (string) get_post_meta( $p->ID, self::META_LEN, true );
		$badge = $video
			? '<span class="su-film-card__badge su-film-card__badge--play"><span aria-hidden="true">▶</span> ' . esc_html( $len ?: __( 'Watch', 'shepherd-core' ) ) . '</span>'
			: '<span class="su-film-card__badge">' . esc_html__( 'In production', 'shepherd-core' ) . '</span>';
		return sprintf(
			'<article class="su-film-card"><a class="su-film-card__media" href="%1$s">%2$s%3$s</a><p class="su-eyebrow">%4$s</p><h3 class="su-film-card__title"><a href="%1$s">%5$s</a></h3></article>',
			esc_url( get_permalink( $p ) ),
			get_the_post_thumbnail( $p, $size, array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => '' ) ),
			$badge,
			esc_html( $cats && ! is_wp_error( $cats ) ? $cats[0]->name : __( 'Films', 'shepherd-core' ) ),
			esc_html( get_the_title( $p ) )
		);
	}

	private static function query( array $args ): array {
		return get_posts( array_merge( array( 'post_type' => self::POST_TYPE, 'numberposts' => 6, 'orderby' => 'menu_order date', 'order' => 'ASC' ), $args ) );
	}

	/**
	 * Film grid. attrs: count, category (slug), playlist (slug), exclude_current.
	 * On a film category or playlist archive, shows that term.
	 */
	public static function render_grid( array $attrs ): string {
		$args = array( 'numberposts' => (int) ( $attrs['count'] ?? 6 ) );
		$tax  = array();
		$obj  = get_queried_object();
		if ( ! empty( $attrs['category'] ) ) {
			$tax[] = array( 'taxonomy' => self::TAX_CAT, 'field' => 'slug', 'terms' => sanitize_title( $attrs['category'] ) );
		} elseif ( ! empty( $attrs['playlist'] ) ) {
			$tax[] = array( 'taxonomy' => self::TAX_LIST, 'field' => 'slug', 'terms' => sanitize_title( $attrs['playlist'] ) );
		} elseif ( $obj instanceof \WP_Term && in_array( $obj->taxonomy, array( self::TAX_CAT, self::TAX_LIST ), true ) ) {
			$tax[] = array( 'taxonomy' => $obj->taxonomy, 'terms' => $obj->term_id );
		}
		if ( $tax ) {
			$args['tax_query'] = $tax; // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		if ( ! empty( $attrs['related'] ) && is_singular( self::POST_TYPE ) ) {
			$cats              = wp_get_post_terms( get_the_ID(), self::TAX_CAT, array( 'fields' => 'ids' ) );
			$args['exclude']   = array( get_the_ID() );
			$args['tax_query'] = $cats ? array( array( 'taxonomy' => self::TAX_CAT, 'terms' => $cats ) ) : array(); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		if ( ! empty( $attrs['skipFeatured'] ) && empty( $tax ) ) {
			$args['offset'] = 1; // The newest film is already shown by the film-feature block above.
		}
		$films = self::query( $args );
		if ( ! $films && ! empty( $attrs['related'] ) && is_singular( self::POST_TYPE ) ) {
			$films = self::query( array( 'numberposts' => $args['numberposts'], 'exclude' => array( get_the_ID() ) ) ); // No same-category films yet: show the newest others.
		}
		if ( ! $films ) {
			return ! empty( $attrs['related'] ) ? '' : '<div class="su-empty"><p>' . esc_html__( 'No films here yet. New films are added as they are finished.', 'shepherd-core' ) . '</p></div>';
		}
		return '<div class="su-film-grid">' . implode( '', array_map( array( __CLASS__, 'card' ), $films ) ) . '</div>';
	}

	/** Featured film (sticky via menu_order 0 or attrs.id) with a large poster. */
	public static function render_feature( array $attrs ): string {
		$film = ! empty( $attrs['id'] ) ? get_post( (int) $attrs['id'] ) : ( self::query( array( 'numberposts' => 1 ) )[0] ?? null );
		if ( ! $film instanceof \WP_Post || self::POST_TYPE !== $film->post_type || 'publish' !== $film->post_status ) {
			return '';
		}
		$video = self::film_video( $film->ID );
		return sprintf(
			'<article class="su-film-feature"><a class="su-film-feature__media" href="%1$s">%2$s<span class="su-film-feature__state">%3$s</span></a><div class="su-film-feature__body"><p class="su-eyebrow">%4$s</p><h3 class="su-film-feature__title"><a href="%1$s">%5$s</a></h3><p>%6$s</p></div></article>',
			esc_url( get_permalink( $film ) ),
			get_the_post_thumbnail( $film, 'large', array( 'loading' => 'lazy', 'alt' => '' ) ),
			$video ? '<span aria-hidden="true">▶</span> ' . esc_html__( 'Watch the film', 'shepherd-core' ) : esc_html__( 'In production', 'shepherd-core' ),
			esc_html__( 'Featured film', 'shepherd-core' ),
			esc_html( get_the_title( $film ) ),
			esc_html( get_the_excerpt( $film ) )
		);
	}

	/** Player for the current film: click-to-load facade, or an honest "in production" panel. */
	public static function render_player( array $attrs, string $content, $block ): string {
		$id = $block instanceof \WP_Block && ! empty( $block->context['postId'] ) ? (int) $block->context['postId'] : (int) get_the_ID();
		if ( self::POST_TYPE !== get_post_type( $id ) ) {
			return '';
		}
		$poster = get_the_post_thumbnail( $id, 'full', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'alt' => '' ) );
		$video  = self::film_video( $id );
		if ( ! $video ) {
			return '<div class="su-player su-player--pending">' . $poster . '<div class="su-player__msg"><p class="su-player__state">' . esc_html__( 'In production', 'shepherd-core' ) . '</p><p>' . esc_html__( 'This film is not available to watch yet. The story below tells you what it is about.', 'shepherd-core' ) . '</p></div></div>';
		}
		$title = get_the_title( $id );
		return sprintf(
			'<div class="su-player" data-embed="%1$s" data-title="%2$s">%3$s<button type="button" class="su-player__play" aria-label="%4$s"><span aria-hidden="true">▶</span></button><p class="su-player__consent">%5$s <a href="%6$s" rel="noopener" target="_blank">%7$s</a></p></div>',
			esc_url( $video['embed'] ),
			esc_attr( $title ),
			$poster,
			/* translators: %s: film title */
			esc_attr( sprintf( __( 'Play film: %s', 'shepherd-core' ), $title ) ),
			/* translators: %s: YouTube or Vimeo */
			esc_html( sprintf( __( 'Playing loads the video from %s.', 'shepherd-core' ), $video['provider'] ) ),
			esc_url( $video['watch'] ),
			/* translators: %s: YouTube or Vimeo */
			esc_html( sprintf( __( 'Watch on %s', 'shepherd-core' ), $video['provider'] ) )
		);
	}

	/** Category and playlist chips for the films hub. */
	public static function render_nav(): string {
		$current = get_queried_object();
		$cur_id  = $current instanceof \WP_Term ? $current->term_id : 0;
		$chip    = static fn( $url, $label, $on ) => sprintf( '<li><a class="su-fchip" href="%s"%s>%s</a></li>', esc_url( $url ), $on ? ' aria-current="page"' : '', esc_html( $label ) );
		$out     = $chip( get_post_type_archive_link( self::POST_TYPE ), __( 'All films', 'shepherd-core' ), is_post_type_archive( self::POST_TYPE ) );
		foreach ( get_terms( array( 'taxonomy' => self::TAX_CAT, 'hide_empty' => false, 'orderby' => 'term_id' ) ) as $t ) {
			$out .= $chip( get_term_link( $t ), $t->name, $cur_id === $t->term_id );
		}
		$lists = get_terms( array( 'taxonomy' => self::TAX_LIST, 'hide_empty' => true ) );
		$pl    = '';
		foreach ( is_wp_error( $lists ) ? array() : $lists as $t ) {
			$pl .= $chip( get_term_link( $t ), $t->name, $cur_id === $t->term_id );
		}
		return '<nav class="su-filterbar su-film-nav" aria-label="' . esc_attr__( 'Film categories', 'shepherd-core' ) . '"><ul class="su-fchips">' . $out . '</ul>' .
			( $pl ? '<p class="su-eyebrow">' . esc_html__( 'Playlists', 'shepherd-core' ) . '</p><ul class="su-fchips">' . $pl . '</ul>' : '' ) . '</nav>';
	}
}
