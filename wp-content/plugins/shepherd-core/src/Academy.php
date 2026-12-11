<?php
/**
 * Dog Academy: course catalogue.
 *
 * A lightweight, modular catalogue (post type su_course) so courses can be
 * planned, outlined and shown now. Enrolment, payments and lesson progress
 * are deliberately NOT built here: they belong to an LMS (Tutor LMS is in the
 * plugin plan) once the owner approves it. Every course shows its real status.
 *
 * URLs: /academy/courses/ (all), /academy/courses/{slug}/, /academy/topic/{slug}/.
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Academy {

	public const POST_TYPE = 'su_course';
	public const TAX       = 'su_course_cat';

	public const CATEGORIES = array(
		'puppy-foundations'    => 'Puppy Foundations',
		'basic-obedience'      => 'Basic Obedience',
		'advanced-training'    => 'Advanced Training',
		'behaviour-confidence' => 'Behaviour & Confidence',
		'german-shepherd'      => 'German Shepherd Training',
		'senior-care'          => 'Senior Dog Care',
		'responsible-owner'    => 'Responsible Ownership',
	);

	public const LEVELS   = array( 'beginner' => 'Beginner', 'intermediate' => 'Intermediate', 'advanced' => 'Advanced' );
	public const STATUSES = array( 'development' => 'In development', 'waitlist' => 'Opening soon', 'open' => 'Open for enrolment' );

	/** Meta key => sanitizer. */
	private const META = array(
		'su_level'         => 'sanitize_key',
		'su_course_status' => 'sanitize_key',
		'su_length'        => 'sanitize_text_field',
		'su_lessons'       => 'sanitize_textarea_field',
		'su_outcomes'      => 'sanitize_textarea_field',
	);

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'add_meta_boxes_' . self::POST_TYPE, static fn() => add_meta_box( 'su-course', __( 'Course details', 'shepherd-core' ), array( __CLASS__, 'render_box' ), self::POST_TYPE, 'normal', 'high' ) );
		add_action( 'save_post_' . self::POST_TYPE, array( __CLASS__, 'save_box' ) );
	}

	public static function register(): void {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'        => array( 'name' => __( 'Courses', 'shepherd-core' ), 'singular_name' => __( 'Course', 'shepherd-core' ), 'add_new_item' => __( 'Add new course', 'shepherd-core' ), 'edit_item' => __( 'Edit course', 'shepherd-core' ) ),
				'public'        => true,
				'show_in_rest'  => true,
				'menu_icon'     => 'dashicons-welcome-learn-more',
				'menu_position' => 7,
				'has_archive'   => 'academy/courses',
				'rewrite'       => array( 'slug' => 'academy/courses', 'with_front' => false ),
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields' ),
			)
		);
		register_taxonomy(
			self::TAX,
			self::POST_TYPE,
			array(
				'labels'            => array( 'name' => __( 'Course topics', 'shepherd-core' ), 'singular_name' => __( 'Course topic', 'shepherd-core' ) ),
				'public'            => true,
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'academy/topic', 'with_front' => false ),
			)
		);
		register_taxonomy_for_object_type( 'su_breed', self::POST_TYPE );
		foreach ( self::META as $key => $cb ) {
			register_post_meta( self::POST_TYPE, $key, array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => $cb, 'auth_callback' => static fn( $a, $k, $id ) => current_user_can( 'edit_post', $id ) ) );
		}
	}

	public static function seed_terms(): void {
		foreach ( self::CATEGORIES as $slug => $name ) {
			if ( ! term_exists( $slug, self::TAX ) ) {
				wp_insert_term( $name, self::TAX, array( 'slug' => $slug ) );
			}
		}
	}

	public static function render_box( \WP_Post $post ): void {
		wp_nonce_field( 'su_course_save', 'su_course_nonce' );
		$v      = static fn( $k ) => (string) get_post_meta( $post->ID, $k, true );
		$select = static function ( string $name, array $opts, string $cur ): string {
			$o = '';
			foreach ( $opts as $k => $l ) {
				$o .= sprintf( '<option value="%s"%s>%s</option>', esc_attr( $k ), selected( $cur, $k, false ), esc_html( $l ) );
			}
			return '<select name="' . esc_attr( $name ) . '">' . $o . '</select>';
		};
		echo '<p><label>' . esc_html__( 'Status', 'shepherd-core' ) . ' ' . $select( 'su_course_status', self::STATUSES, $v( 'su_course_status' ) ?: 'development' ) . '</label> '; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
		echo '<label>' . esc_html__( 'Level', 'shepherd-core' ) . ' ' . $select( 'su_level', self::LEVELS, $v( 'su_level' ) ?: 'beginner' ) . '</label> '; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<label>' . esc_html__( 'Planned length', 'shepherd-core' ) . ' <input name="su_length" value="' . esc_attr( $v( 'su_length' ) ) . '" placeholder="6 short lessons"></label></p>';
		echo '<p><label><strong>' . esc_html__( 'Lesson outline (one per line)', 'shepherd-core' ) . '</strong><textarea class="widefat" rows="6" name="su_lessons">' . esc_textarea( $v( 'su_lessons' ) ) . '</textarea></label></p>';
		echo '<p><label><strong>' . esc_html__( 'What you will be able to do (one per line)', 'shepherd-core' ) . '</strong><textarea class="widefat" rows="4" name="su_outcomes">' . esc_textarea( $v( 'su_outcomes' ) ) . '</textarea></label></p>';
		echo '<p class="description">' . esc_html__( 'Enrolment is not built yet. Keep the status honest; name the instructor only once they have agreed and their credentials are confirmed.', 'shepherd-core' ) . '</p>';
	}

	public static function save_box( int $post_id ): void {
		if ( ! isset( $_POST['su_course_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['su_course_nonce'] ) ), 'su_course_save' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		foreach ( self::META as $key => $cb ) {
			$val = call_user_func( $cb, wp_unslash( $_POST[ $key ] ?? '' ) );
			if ( 'su_level' === $key && ! isset( self::LEVELS[ $val ] ) ) {
				$val = 'beginner';
			}
			if ( 'su_course_status' === $key && ! isset( self::STATUSES[ $val ] ) ) {
				$val = 'development';
			}
			update_post_meta( $post_id, $key, $val );
		}
	}

	public static function status( int $id ): string {
		$s = (string) get_post_meta( $id, 'su_course_status', true );
		return self::STATUSES[ $s ] ?? self::STATUSES['development'];
	}

	private static function lines( int $id, string $key ): array {
		return array_values( array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $id, $key, true ) ) ) ) );
	}

	private static function card( \WP_Post $p ): string {
		$cats  = get_the_terms( $p->ID, self::TAX );
		$level = self::LEVELS[ (string) get_post_meta( $p->ID, 'su_level', true ) ] ?? '';
		$len   = (string) get_post_meta( $p->ID, 'su_length', true );
		return sprintf(
			'<article class="su-course-card"><a class="su-course-card__media" href="%1$s" tabindex="-1" aria-hidden="true">%2$s<span class="su-course-card__status">%3$s</span></a><p class="su-eyebrow">%4$s</p><h3 class="su-course-card__title"><a href="%1$s">%5$s</a></h3><p class="su-course-card__excerpt">%6$s</p><p class="su-meta">%7$s</p></article>',
			esc_url( get_permalink( $p ) ),
			get_the_post_thumbnail( $p, 'su-card', array( 'loading' => 'lazy', 'alt' => '' ) ),
			esc_html( self::status( $p->ID ) ),
			esc_html( $cats && ! is_wp_error( $cats ) ? $cats[0]->name : __( 'Dog Academy', 'shepherd-core' ) ),
			esc_html( get_the_title( $p ) ),
			esc_html( wp_trim_words( get_the_excerpt( $p ), 20 ) ),
			esc_html( implode( ' · ', array_filter( array( $level, $len ) ) ) )
		);
	}

	/** Course grid. attrs: count, category. On a topic archive, shows that topic. */
	public static function render_grid( array $attrs ): string {
		$args = array( 'post_type' => self::POST_TYPE, 'numberposts' => (int) ( $attrs['count'] ?? 6 ), 'orderby' => 'menu_order title', 'order' => 'ASC' );
		$obj  = get_queried_object();
		if ( ! empty( $attrs['category'] ) ) {
			$args['tax_query'] = array( array( 'taxonomy' => self::TAX, 'field' => 'slug', 'terms' => sanitize_title( $attrs['category'] ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		} elseif ( $obj instanceof \WP_Term && self::TAX === $obj->taxonomy ) {
			$args['tax_query'] = array( array( 'taxonomy' => self::TAX, 'terms' => $obj->term_id ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		$courses = get_posts( $args );
		if ( ! $courses ) {
			return '<div class="su-empty"><p>' . esc_html__( 'Courses for this topic are being planned.', 'shepherd-core' ) . '</p></div>';
		}
		return '<div class="su-course-grid">' . implode( '', array_map( array( __CLASS__, 'card' ), $courses ) ) . '</div>';
	}

	/** Topic chips for the Academy. */
	public static function render_topics(): string {
		$obj = get_queried_object();
		$cur = $obj instanceof \WP_Term ? $obj->term_id : 0;
		$out = sprintf( '<li><a class="su-fchip" href="%s"%s>%s</a></li>', esc_url( get_post_type_archive_link( self::POST_TYPE ) ), is_post_type_archive( self::POST_TYPE ) ? ' aria-current="page"' : '', esc_html__( 'All courses', 'shepherd-core' ) );
		foreach ( get_terms( array( 'taxonomy' => self::TAX, 'hide_empty' => false, 'orderby' => 'term_id' ) ) as $t ) {
			$out .= sprintf( '<li><a class="su-fchip" href="%s"%s>%s</a></li>', esc_url( get_term_link( $t ) ), $cur === $t->term_id ? ' aria-current="page"' : '', esc_html( $t->name ) );
		}
		return '<nav class="su-filterbar" aria-label="' . esc_attr__( 'Course topics', 'shepherd-core' ) . '"><ul class="su-fchips">' . $out . '</ul></nav>';
	}

	/** Single course: status notice, facts, outline and outcomes. */
	public static function render_details( array $attrs, string $content, $block ): string {
		$id = $block instanceof \WP_Block && ! empty( $block->context['postId'] ) ? (int) $block->context['postId'] : (int) get_the_ID();
		if ( self::POST_TYPE !== get_post_type( $id ) ) {
			return '';
		}
		$status   = (string) get_post_meta( $id, 'su_course_status', true ) ?: 'development';
		$lessons  = self::lines( $id, 'su_lessons' );
		$outcomes = self::lines( $id, 'su_outcomes' );
		$facts    = array_filter(
			array(
				__( 'Status', 'shepherd-core' ) => self::status( $id ),
				__( 'Level', 'shepherd-core' )  => self::LEVELS[ (string) get_post_meta( $id, 'su_level', true ) ] ?? '',
				__( 'Length', 'shepherd-core' ) => (string) get_post_meta( $id, 'su_length', true ),
			)
		);
		$dl = '';
		foreach ( $facts as $k => $v ) {
			$dl .= '<div><dt>' . esc_html( $k ) . '</dt><dd>' . esc_html( $v ) . '</dd></div>';
		}
		$notice = 'open' === $status ? '' : '<p class="su-demo-notice" role="note"><span class="su-badge">' . esc_html( self::status( $id ) ) . '</span> ' . esc_html__( 'This course is not open for enrolment yet. The outline below shows what we are building; it may change before launch.', 'shepherd-core' ) . '</p>';
		$list   = static fn( array $i, string $tag ) => '<' . $tag . '>' . implode( '', array_map( static fn( $x ) => '<li>' . esc_html( $x ) . '</li>', $i ) ) . '</' . $tag . '>';
		return '<div class="su-course-details">' . $notice . '<dl class="su-breed-facts">' . $dl . '</dl>' .
			( $outcomes ? '<section><h2>' . esc_html__( 'What you will be able to do', 'shepherd-core' ) . '</h2>' . $list( $outcomes, 'ul' ) . '</section>' : '' ) .
			( $lessons ? '<section><h2>' . esc_html__( 'Course outline', 'shepherd-core' ) . '</h2>' . $list( $lessons, 'ol' ) . '</section>' : '' ) . '</div>';
	}
}
