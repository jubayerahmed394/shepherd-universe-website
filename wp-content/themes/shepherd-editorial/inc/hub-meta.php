<?php
/**
 * Page settings box: which category a "Section hub" page lists, and an optional subtitle.
 * Also sends visitors from a category archive to its hub page, so there is one URL per section.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'add_meta_boxes_page',
	static function () {
		add_meta_box( 'sue_page_opts', __( 'Shepherd page settings', 'shepherd-editorial' ), 'sue_page_opts_box', 'page', 'side' );
	}
);

/** Meta box markup. */
function sue_page_opts_box( $post ) {
	wp_nonce_field( 'sue_page_opts', 'sue_page_opts_nonce' );
	$cat = get_post_meta( $post->ID, '_sue_hub_category', true );
	$sub = get_post_meta( $post->ID, '_sue_subtitle', true );
	echo '<p><label for="sue_subtitle"><strong>' . esc_html__( 'Subtitle (shown under the title)', 'shepherd-editorial' ) . '</strong></label>';
	echo '<textarea id="sue_subtitle" name="sue_subtitle" rows="3" style="width:100%">' . esc_textarea( $sub ) . '</textarea></p>';
	echo '<p><label for="sue_hub_category"><strong>' . esc_html__( 'Section hub: category to list', 'shepherd-editorial' ) . '</strong></label>';
	wp_dropdown_categories(
		array(
			'show_option_none'  => __( '— none —', 'shepherd-editorial' ),
			'option_none_value' => '',
			'hide_empty'        => false,
			'hierarchical'      => true,
			'name'              => 'sue_hub_category',
			'id'                => 'sue_hub_category',
			'value_field'       => 'slug',
			'selected'          => $cat,
		)
	);
	echo '<br><span class="description">' . esc_html__( 'Used by the “Section hub” template.', 'shepherd-editorial' ) . '</span></p>';
}

add_action(
	'save_post_page',
	static function ( $post_id ) {
		if ( ! isset( $_POST['sue_page_opts_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['sue_page_opts_nonce'] ), 'sue_page_opts' ) || ! current_user_can( 'edit_page', $post_id ) ) {
			return;
		}
		update_post_meta( $post_id, '_sue_hub_category', sanitize_title( wp_unslash( $_POST['sue_hub_category'] ?? '' ) ) );
		update_post_meta( $post_id, '_sue_subtitle', sanitize_textarea_field( wp_unslash( $_POST['sue_subtitle'] ?? '' ) ) );
	}
);

/** Category archive → its hub page (keeps page number). */
add_action(
	'template_redirect',
	static function () {
		if ( ! is_category() || is_feed() ) {
			return;
		}
		$term = get_queried_object();
		$hubs = get_posts(
			array(
				'post_type'      => 'page',
				'posts_per_page' => 1,
				'meta_key'       => '_sue_hub_category', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => $term->slug, // phpcs:ignore WordPress.DB.SlowDBQuery
				'fields'         => 'ids',
			)
		);
		if ( $hubs ) {
			$url   = get_permalink( $hubs[0] );
			$paged = (int) get_query_var( 'paged' );
			if ( $paged > 1 ) {
				$url = trailingslashit( $url ) . 'page/' . $paged . '/';
			}
			wp_safe_redirect( $url, 301 );
			exit;
		}
	}
);

/** Category links point straight at the hub page. */
add_filter(
	'term_link',
	static function ( $url, $term, $taxonomy ) {
		if ( 'category' !== $taxonomy ) {
			return $url;
		}
		static $map = null;
		if ( null === $map ) {
			$map = array();
			global $wpdb;
			$rows = $wpdb->get_results( "SELECT p.ID, m.meta_value FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE m.meta_key = '_sue_hub_category' AND m.meta_value <> '' AND p.post_status = 'publish' AND p.post_type = 'page'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			foreach ( $rows as $row ) {
				$map[ $row->meta_value ] = (int) $row->ID;
			}
		}
		return isset( $map[ $term->slug ] ) ? get_permalink( $map[ $term->slug ] ) : $url;
	},
	10,
	3
);
