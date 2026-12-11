<?php
/**
 * Hides template sections that would otherwise show empty or fake content.
 *
 * Add these classes to a Group block (Advanced → Additional CSS class):
 *  - su-requires-{module}   Hidden unless that division is active (see Modules).
 *  - su-auto-hide           Hidden when the Query Loop inside it finds no posts.
 *  - su-preview-only        Shown only in the local design preview.
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class SectionVisibility {

	public static function init(): void {
		add_filter( 'render_block_core/group', array( __CLASS__, 'filter' ), 10, 2 );
	}

	/**
	 * @param string $html  Rendered block.
	 * @param array  $block Parsed block.
	 */
	public static function filter( $html, $block ): string {
		$classes = preg_split( '/\s+/', (string) ( $block['attrs']['className'] ?? '' ), -1, PREG_SPLIT_NO_EMPTY );
		if ( ! $classes ) {
			return (string) $html;
		}

		$preview = Modules::design_preview();

		foreach ( $classes as $class ) {
			if ( 'su-preview-only' === $class && ! $preview ) {
				return '';
			}
			if ( str_starts_with( $class, 'su-requires-' ) ) {
				$module = substr( $class, strlen( 'su-requires-' ) );
				if ( ! Modules::is_active( $module ) && ! $preview ) {
					return '';
				}
			}
		}

		// A Query Loop renders list items with class "wp-block-post" only when it found posts.
		if ( in_array( 'su-auto-hide', $classes, true ) && ! preg_match( '/class="[^"]*\bwp-block-post\b/', (string) $html ) ) {
			return '';
		}

		return (string) $html;
	}
}
