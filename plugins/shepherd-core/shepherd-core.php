<?php
/**
 * Plugin Name:       Shepherd Core
 * Description:       Platform logic for SHEPHERD UNIVERSE: roles, shared taxonomies, module flags, moderation and privacy. Presentation lives in the shepherd-universe theme.
 * Version:           0.2.0
 * Requires at least: 6.8
 * Requires PHP:      8.1
 * Author:            Shepherd Universe
 * License:           GPL-2.0-or-later
 * Text Domain:       shepherd-core
 *
 * @package ShepherdCore
 */

defined( 'ABSPATH' ) || exit;

define( 'SU_CORE_VERSION', '0.2.0' );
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

ShepherdCore\Roles::init();
ShepherdCore\Taxonomies::init();
ShepherdCore\SectionVisibility::init();
ShepherdCore\MagazineRoutes::init();

register_activation_hook(
	__FILE__,
	static function () {
		ShepherdCore\Roles::sync();
		ShepherdCore\Taxonomies::register();
		ShepherdCore\Taxonomies::seed_terms();
		ShepherdCore\MagazineRoutes::add_rules();
		flush_rewrite_rules();
	}
);
