<?php
/**
 * Editorial workflow helpers for the Dog Magazine.
 *
 * - "Sources & references" meta box (edits su_sources, shown under articles).
 * - "Editorial checklist" side box: featured image + alt text, standfirst
 *   (excerpt), a real category, sources, and an affiliate-disclosure reminder
 *   when the article links to the shop.
 * Contributors already need an editor to publish (WordPress core roles).
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Editorial {

	public static function init(): void {
		add_action( 'add_meta_boxes_post', array( __CLASS__, 'add_boxes' ) );
		add_action( 'save_post_post', array( __CLASS__, 'save' ), 10, 2 );
	}

	public static function add_boxes(): void {
		add_meta_box( 'su-sources', __( 'Sources & references', 'shepherd-core' ), array( __CLASS__, 'render_sources' ), 'post', 'normal', 'default' );
		add_meta_box( 'su-checklist', __( 'Editorial checklist', 'shepherd-core' ), array( __CLASS__, 'render_checklist' ), 'post', 'side', 'high' );
	}

	public static function render_sources( \WP_Post $post ): void {
		wp_nonce_field( 'su_sources_save', 'su_sources_nonce' );
		printf(
			'<p>%s</p><textarea name="su_sources" rows="5" style="width:100%%" placeholder="%s">%s</textarea>',
			esc_html__( 'One source per line, as: Title | https://link. Shown at the end of the article.', 'shepherd-core' ),
			esc_attr__( 'American Kennel Club: German Shepherd Dog | https://www.akc.org/dog-breeds/german-shepherd-dog/', 'shepherd-core' ),
			esc_textarea( (string) get_post_meta( $post->ID, 'su_sources', true ) )
		);
	}

	public static function save( int $post_id, \WP_Post $post ): void {
		if ( ! isset( $_POST['su_sources_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['su_sources_nonce'] ) ), 'su_sources_save' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$value = isset( $_POST['su_sources'] ) ? sanitize_textarea_field( wp_unslash( $_POST['su_sources'] ) ) : '';
		update_post_meta( $post_id, 'su_sources', $value );
	}

	/**
	 * Checklist items for a post: label => passed (bool).
	 *
	 * @return array<string,bool>
	 */
	public static function checks( \WP_Post $post ): array {
		$thumb = (int) get_post_thumbnail_id( $post );
		$cats  = wp_get_post_categories( $post->ID, array( 'fields' => 'slugs' ) );
		$story = in_array( 'owner-stories', $cats, true );
		$items = array(
			__( 'Featured image set', 'shepherd-core' )            => (bool) $thumb,
			__( 'Featured image has alt text', 'shepherd-core' )   => $thumb && '' !== trim( (string) get_post_meta( $thumb, '_wp_attachment_image_alt', true ) ),
			__( 'Standfirst written (Excerpt)', 'shepherd-core' )  => '' !== trim( (string) $post->post_excerpt ),
			__( 'Category chosen (not Uncategorized)', 'shepherd-core' ) => (bool) array_diff( $cats, array( 'uncategorized' ) ),
		);
		if ( ! $story ) {
			$items[ __( 'Sources & references added', 'shepherd-core' ) ] = '' !== trim( (string) get_post_meta( $post->ID, 'su_sources', true ) );
		}
		if ( false !== strpos( (string) $post->post_content, '/shop/' ) ) {
			$items[ __( 'Links to the shop: affiliate disclosure is shown automatically on product pages; mention it in the article too', 'shepherd-core' ) ] = false !== stripos( (string) $post->post_content, 'affiliate' ) || false !== stripos( (string) $post->post_content, 'demo product' );
		}
		return $items;
	}

	public static function render_checklist( \WP_Post $post ): void {
		echo '<ul style="margin:0">';
		foreach ( self::checks( $post ) as $label => $ok ) {
			printf(
				'<li style="display:flex;gap:.5em;align-items:flex-start;margin:.4em 0"><span aria-hidden="true" style="font-weight:700;color:%s">%s</span><span>%s<span class="screen-reader-text"> (%s)</span></span></li>',
				$ok ? '#2e7d32' : '#a8432a',
				$ok ? '✓' : '○',
				esc_html( $label ),
				$ok ? esc_html__( 'done', 'shepherd-core' ) : esc_html__( 'to do', 'shepherd-core' )
			);
		}
		echo '</ul><p style="color:#6b5d52">' . esc_html__( 'Original writing only. No invented statistics or medical claims; health topics get a "talk to your vet" note.', 'shepherd-core' ) . '</p>';
	}
}
