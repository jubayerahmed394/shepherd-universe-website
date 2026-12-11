<?php
/**
 * Which platform divisions are currently available.
 *
 * Divisions are switched on phase by phase. A division counts as active only
 * when the plugin that powers it is loaded, so templates never link to
 * features that do not exist yet.
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Modules {

	/**
	 * Module slug => human label. Slugs are used in CSS class names (su-requires-{slug}).
	 */
	public const LABELS = array(
		'magazine'   => 'Dog Magazine',
		'films'      => 'Shepherd Universe Films',
		'store'      => 'Online Store',
		'community'  => 'Dog Community',
		'academy'    => 'Dog Academy',
		'directory'  => 'Pet Directory',
		'partners'   => 'Brand Partnerships',
		'newsletter' => 'Newsletter',
	);

	public static function is_active( string $module ): bool {
		switch ( $module ) {
			case 'magazine':
				$active = true; // Core WordPress posts.
				break;
			case 'store':
				$active = class_exists( 'WooCommerce' );
				break;
			case 'community':
				$active = function_exists( 'buddypress' );
				break;
			case 'films':
				$active = post_type_exists( Films::POST_TYPE );
				break;
			case 'academy':
				// Course catalogue (enrolment arrives with an LMS later).
				$active = post_type_exists( Academy::POST_TYPE ) || function_exists( 'tutor' );
				break;
			case 'directory':
				$active = post_type_exists( Directory::POST_TYPE ) || defined( 'GEODIRECTORY_VERSION' );
				break;
			case 'partners':
				$active = true; // Landing pages are plain WordPress pages.
				break;
			case 'newsletter':
				// Built-in consent-based signup (Newsletter); Fluent Forms can replace it later.
				$active = defined( 'FLUENTFORM' ) || class_exists( Newsletter::class );
				break;
			default:
				$active = false;
		}

		/**
		 * Filter whether a platform module is active.
		 *
		 * @param bool   $active
		 * @param string $module
		 */
		return (bool) apply_filters( 'shepherd_core_module_active', $active, $module );
	}

	public static function checkout_enabled(): bool {
		return (bool) SU_CHECKOUT_ENABLED;
	}

	/**
	 * Local-only design preview: shows placeholder versions of sections whose
	 * module is not built yet, so the owner can review the full homepage layout.
	 * Can never be on outside the local environment.
	 */
	public static function design_preview(): bool {
		return 'local' === wp_get_environment_type() && (bool) get_option( 'su_design_preview', false );
	}
}
