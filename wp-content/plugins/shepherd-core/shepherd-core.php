<?php
/**
 * Plugin Name:       Shepherd Core
 * Description:       Platform logic for SHEPHERD UNIVERSE: roles, shared taxonomies, module flags, moderation and privacy. Presentation lives in the shepherd-universe theme.
 * Version:           0.6.0
 * Requires at least: 6.8
 * Requires PHP:      8.1
 * Author:            Shepherd Universe
 * License:           GPL-2.0-or-later
 * Text Domain:       shepherd-core
 *
 * @package ShepherdCore
 */

defined( 'ABSPATH' ) || exit;

define( 'SU_CORE_VERSION', '0.6.0' );
define( 'SU_CORE_FILE', __FILE__ );
define( 'SU_CORE_DIR', plugin_dir_path( __FILE__ ) );

if ( ! defined( 'SU_CHECKOUT_ENABLED' ) ) {
	// Commerce checkout stays OFF until the owner approves payments, fulfilment and refunds.
	define( 'SU_CHECKOUT_ENABLED', false );
}

require_once SU_CORE_DIR . 'src/Modules.php';
require_once SU_CORE_DIR . 'src/Roles.php';
require_once SU_CORE_DIR . 'src/Taxonomies.php';
require_once SU_CORE_DIR . 'src/SectionVisibility.php';
require_once SU_CORE_DIR . 'src/MagazineRoutes.php';
require_once SU_CORE_DIR . 'src/Store.php';
require_once SU_CORE_DIR . 'src/Dogs.php';
require_once SU_CORE_DIR . 'src/Blocks.php';
require_once SU_CORE_DIR . 'src/Preview.php';
require_once SU_CORE_DIR . 'src/Editorial.php';
require_once SU_CORE_DIR . 'src/Saved.php';
require_once SU_CORE_DIR . 'src/Affiliate.php';
require_once SU_CORE_DIR . 'src/Breeds.php';
require_once SU_CORE_DIR . 'src/Films.php';
require_once SU_CORE_DIR . 'src/Trending.php';
require_once SU_CORE_DIR . 'src/Academy.php';
require_once SU_CORE_DIR . 'src/Directory.php';
require_once SU_CORE_DIR . 'src/Partnerships.php';
require_once SU_CORE_DIR . 'src/Newsletter.php';
require_once SU_CORE_DIR . 'src/Seo.php';
require_once SU_CORE_DIR . 'src/Avatars.php';

ShepherdCore\Roles::init();
ShepherdCore\Taxonomies::init();
ShepherdCore\SectionVisibility::init();
ShepherdCore\MagazineRoutes::init();
ShepherdCore\Dogs::init();
ShepherdCore\Blocks::init();
ShepherdCore\Preview::init();
ShepherdCore\Editorial::init();
ShepherdCore\Saved::init();
ShepherdCore\Breeds::init();
ShepherdCore\Films::init();
ShepherdCore\Trending::init();
ShepherdCore\Academy::init();
ShepherdCore\Directory::init();
ShepherdCore\Partnerships::init();
ShepherdCore\Newsletter::init();
ShepherdCore\Seo::init();
ShepherdCore\Avatars::init();
add_action(
	'plugins_loaded',
	static function () {
		if ( class_exists( 'WooCommerce' ) ) {
			ShepherdCore\Store::init();
			ShepherdCore\Affiliate::init();
		}
	}
);

/**
 * Content upgrades for sites where the plugin is already active: create new
 * terms (never overwriting existing ones) and refresh URL rules once per version.
 */
add_action(
	'init',
	static function () {
		if ( get_option( 'su_core_content_version' ) === SU_CORE_VERSION ) {
			return;
		}
		ShepherdCore\Taxonomies::seed_terms();
		flush_rewrite_rules( false );
		update_option( 'su_core_content_version', SU_CORE_VERSION, true );
	},
	99
);

register_activation_hook(
	__FILE__,
	static function () {
		ShepherdCore\Roles::sync();
		ShepherdCore\Taxonomies::register();
		ShepherdCore\Films::register();
		ShepherdCore\Academy::register();
		ShepherdCore\Directory::register();
		ShepherdCore\Taxonomies::seed_terms();
		ShepherdCore\MagazineRoutes::add_rules();
		flush_rewrite_rules();
	}
);
