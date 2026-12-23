<?php
/**
 * Academy: courses with lessons. A top-level entry is a course, its children are the lessons.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

/** Register the course type: /course/name/ and /course/name/lesson/. */
function sup_register_courses() {
	register_post_type(
		'su_course',
		array(
			'labels'       => array( 'name' => 'Academy', 'singular_name' => 'Course or lesson', 'add_new' => 'Add course or lesson', 'add_new_item' => 'Add course or lesson', 'edit_item' => 'Edit course or lesson', 'parent_item_colon' => 'Course:' ),
			'public'       => true,
			'show_in_rest' => true,
			'hierarchical' => true,
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
			'rewrite'      => array( 'slug' => 'course', 'with_front' => false ),
			'has_archive'  => false,
		)
	);
}
add_action( 'init', 'sup_register_courses' );

/** The course an entry belongs to (itself for a course). */
function sup_course_of( $id ) {
	$up = get_post_ancestors( $id );
	return $up ? (int) end( $up ) : (int) $id;
}

/** Published lessons of a course, in order. */
function sup_lessons( $course ) {
	return get_posts( array( 'post_type' => 'su_course', 'post_parent' => (int) $course, 'posts_per_page' => 100, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
}

/** Who can read a course: free, members or product. */
function sup_course_access( $course ) {
	$a = get_post_meta( $course, '_su_access', true );
	return in_array( $a, array( 'members', 'product' ), true ) ? $a : 'free';
}

/** Whether the current visitor can read this course, lesson or article. */
function sup_can_read( $id ) {
	if ( current_user_can( 'edit_post', $id ) ) {
		return true;
	}
	if ( 'post' === get_post_type( $id ) ) {
		return ! get_post_meta( $id, '_su_members_only', true ) || sup_is_member();
	}
	if ( 'su_course' !== get_post_type( $id ) || ! wp_get_post_parent_id( $id ) ) {
		return true; // Everybody can read what a course is about.
	}
	$course = sup_course_of( $id );
	$access = sup_course_access( $course );
	if ( 'free' === $access ) {
		return true;
	}
	if ( 'members' === $access ) {
		return sup_is_member();
	}
	return sup_owns_product( (int) get_post_meta( $course, '_su_course_product', true ) );
}

/** Whether the signed-in customer has a completed order with this product that wasn’t refunded. */
function sup_owns_product( $product, $user = 0 ) {
	$user = $user ?: get_current_user_id();
	if ( ! $user || ! $product || ! function_exists( 'wc_get_orders' ) ) {
		return false;
	}
	static $owned = array();
	if ( ! isset( $owned[ $user ] ) ) {
		$owned[ $user ] = array();
		foreach ( wc_get_orders( array( 'customer_id' => $user, 'status' => 'completed', 'limit' => -1 ) ) as $order ) {
			foreach ( $order->get_items() as $item ) {
				if ( $item->get_quantity() + $order->get_qty_refunded_for_item( $item->get_id() ) > 0 ) {
					$owned[ $user ][] = $item->get_product_id();
				}
			}
		}
	}
	return in_array( (int) $product, $owned[ $user ], true );
}

/** The box a visitor sees in place of a locked text. */
function sup_locked_box( $id ) {
	$course  = 'su_course' === get_post_type( $id ) ? sup_course_of( $id ) : 0;
	$product = $course && 'product' === sup_course_access( $course ) ? (int) get_post_meta( $course, '_su_course_product', true ) : 0;
	$login   = is_user_logged_in() ? '' : '<p>Already have access? <a href="' . esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url( get_permalink( $id ) ) ) . '">Sign in</a>.</p>';
	if ( $product ) {
		$p    = function_exists( 'wc_get_product' ) ? wc_get_product( $product ) : null;
		$open = $p && 'publish' === $p->get_status() && $p->is_purchasable();
		$body = '<h2>This lesson is part of the full course</h2><p>' . ( $open ? 'Get the course once and keep access to every lesson.' : 'The course isn’t on sale yet. Leave your email and we’ll tell you when it opens.' ) . '</p>' . ( $open ? '<a class="btn" href="' . esc_url( $p->get_permalink() ) . '">See the course</a>' : do_shortcode( '[su_newsletter lead="academy-waitlist" source="course" button="Join the waitlist"]' ) );
	} else {
		$body = '<h2>For Shepherd Club members</h2><p>This one is part of the Shepherd Club membership.</p>' . ( sup_club_open() ? '<a class="btn" href="' . esc_url( home_url( '/community/#membership' ) ) . '">See membership</a>' : '<p>Membership isn’t open yet. Leave your email and we’ll tell you when it does.</p>' . do_shortcode( '[su_newsletter lead="membership-waitlist" source="locked" button="Tell me when it opens"]' ) );
	}
	return '<div class="locked">' . $body . $login . '</div>';
}

/** Replace locked text everywhere it could appear: pages, feeds, excerpts, the REST API. */
add_filter(
	'the_content',
	static function ( $content ) {
		$id = get_the_ID();
		if ( ! $id || ! in_array( get_post_type( $id ), array( 'post', 'su_course' ), true ) || sup_can_read( $id ) ) {
			return $content;
		}
		$intro = 'post' === get_post_type( $id ) && has_excerpt( $id ) ? '<p>' . esc_html( get_post_field( 'post_excerpt', $id ) ) . '</p>' : '';
		return is_feed() || ! is_singular() ? $intro : $intro . sup_locked_box( $id );
	},
	99
);
foreach ( array( 'post', 'su_course' ) as $sup_type ) {
	add_filter(
		'rest_prepare_' . $sup_type,
		static function ( $res, $post ) {
			if ( ! sup_can_read( $post->ID ) ) {
				$data = $res->get_data();
				unset( $data['content'] );
				if ( ! has_excerpt( $post ) ) {
					unset( $data['excerpt'] );
				}
				$res->set_data( $data );
			}
			return $res;
		},
		10,
		2
	);
}

/** Locked pages are personal: search engines skip them and no cache keeps them. */
add_action(
	'template_redirect',
	static function () {
		$id = get_queried_object_id();
		if ( ! is_singular( array( 'post', 'su_course' ) ) || ! $id ) {
			return;
		}
		$paid = 'post' === get_post_type( $id ) ? get_post_meta( $id, '_su_members_only', true ) : ( wp_get_post_parent_id( $id ) && 'free' !== sup_course_access( sup_course_of( $id ) ) );
		if ( $paid ) {
			do_action( 'litespeed_control_set_nocache', 'members only' );
			nocache_headers();
			if ( 'su_course' === get_post_type( $id ) ) {
				header( 'X-Robots-Tag: noindex' );
			}
		}
	}
);

/* ---------- Editing ---------- */

add_action(
	'add_meta_boxes_su_course',
	static function () {
		add_meta_box(
			'su_course',
			'Who can read this course?',
			static function ( $post ) {
				wp_nonce_field( 'sup_course', 'sup_course_nonce' );
				if ( $post->post_parent ) {
					echo '<p>This is a lesson. It follows the setting of its course: <a href="' . esc_url( (string) get_edit_post_link( $post->post_parent ) ) . '">' . esc_html( get_the_title( $post->post_parent ) ) . '</a>.</p>';
					return;
				}
				$now = sup_course_access( $post->ID );
				foreach ( array( 'free' => 'Everyone, free', 'members' => 'Shepherd Club members', 'product' => 'Customers who bought this product:' ) as $k => $label ) {
					echo '<p><label><input type="radio" name="su_access" value="' . esc_attr( $k ) . '"' . checked( $now, $k, false ) . '> ' . esc_html( $label ) . '</label></p>';
				}
				echo '<select name="su_course_product" class="widefat"><option value="0">Choose a product</option>';
				foreach ( function_exists( 'wc_get_products' ) ? wc_get_products( array( 'limit' => 200, 'type' => 'simple', 'status' => array( 'publish', 'draft', 'private' ), 'orderby' => 'title', 'order' => 'ASC' ) ) : array() as $p ) {
					echo '<option value="' . (int) $p->get_id() . '"' . selected( (int) get_post_meta( $post->ID, '_su_course_product', true ), $p->get_id(), false ) . '>' . esc_html( $p->get_name() ) . '</option>';
				}
				echo '</select><p class="description">To add a lesson: Academy → Add new, write it, then choose this course as its <strong>Parent</strong>. <strong>Order</strong> sets the lesson number.</p>';
			},
			'su_course',
			'side',
			'high'
		);
	}
);
add_action(
	'save_post_su_course',
	static function ( $id ) {
		if ( ! isset( $_POST['sup_course_nonce'], $_POST['su_access'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sup_course_nonce'] ), 'sup_course' ) || ! current_user_can( 'edit_post', $id ) || wp_is_post_revision( $id ) ) {
			return;
		}
		$a = sanitize_key( $_POST['su_access'] );
		update_post_meta( $id, '_su_access', in_array( $a, array( 'members', 'product' ), true ) ? $a : 'free' );
		update_post_meta( $id, '_su_course_product', absint( $_POST['su_course_product'] ?? 0 ) );
		do_action( 'litespeed_purge_all' ); // Lessons of this course may have been cached while they were free.
	}
);
add_filter(
	'manage_su_course_posts_columns',
	static fn( $c ) => array_slice( $c, 0, 2, true ) + array( 'su_kind' => 'Type', 'su_access' => 'Who can read it' ) + $c
);
add_action(
	'manage_su_course_posts_custom_column',
	static function ( $col, $id ) {
		$parent = wp_get_post_parent_id( $id );
		if ( 'su_kind' === $col ) {
			echo $parent ? 'Lesson ' . (int) get_post_field( 'menu_order', $id ) : 'Course, ' . count( sup_lessons( $id ) ) . ' lessons';
		} elseif ( 'su_access' === $col ) {
			echo esc_html( array( 'free' => 'Everyone', 'members' => 'Club members', 'product' => 'Buyers' )[ sup_course_access( sup_course_of( $id ) ) ] );
		}
	},
	10,
	2
);

/** [su_courses]: every published course as a card. */
add_shortcode(
	'su_courses',
	static function () {
		$html = '';
		foreach ( get_posts( array( 'post_type' => 'su_course', 'post_parent' => 0, 'posts_per_page' => 50, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) ) as $c ) {
			$n      = count( sup_lessons( $c->ID ) );
			$label  = array( 'free' => 'Free course', 'members' => 'For Club members', 'product' => 'Course' )[ sup_course_access( $c->ID ) ];
			$html  .= '<article class="course-card"><a class="course-card__media" href="' . esc_url( get_permalink( $c ) ) . '" tabindex="-1" aria-hidden="true">' . get_the_post_thumbnail( $c, 'sue-card', array( 'loading' => 'lazy', 'alt' => '' ) ) . '</a><div class="course-card__body"><p class="pill-tag">' . esc_html( $label . ', ' . sprintf( _n( '%d lesson', '%d lessons', $n, 'shepherd-platform' ), $n ) ) . '</p><h3><a href="' . esc_url( get_permalink( $c ) ) . '">' . esc_html( get_the_title( $c ) ) . '</a></h3><p>' . esc_html( get_the_excerpt( $c ) ) . '</p><a class="btn" href="' . esc_url( get_permalink( $c ) ) . '">See the course</a></div></article>';
		}
		return $html ? '<div class="course-cards">' . $html . '</div>' : '';
	}
);
