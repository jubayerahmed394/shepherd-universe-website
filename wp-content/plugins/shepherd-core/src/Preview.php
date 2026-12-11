<?php
/**
 * Local design-preview helpers: a slim "Website preview" bar above the header so
 * nobody mistakes the preview for the live site. Active only when
 * Modules::design_preview() is true (local environment + option on).
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Preview {

	public static function init(): void {
		add_action( 'wp_body_open', array( __CLASS__, 'badge' ), 1 );
		add_filter( 'body_class', static fn( $c ) => Modules::design_preview() ? array_merge( $c, array( 'su-is-preview' ) ) : $c );
	}

	public static function badge(): void {
		if ( ! Modules::design_preview() ) {
			return;
		}
		echo '<p class="su-preview-bar" role="note"><strong>' . esc_html__( 'Website preview', 'shepherd-core' ) . '</strong> · ' . esc_html__( 'includes demonstration content and interface prototypes. Not yet live.', 'shepherd-core' ) . '</p>';
	}
}
