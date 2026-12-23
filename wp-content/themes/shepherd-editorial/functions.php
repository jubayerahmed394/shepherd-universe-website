<?php
/**
 * Shepherd Editorial theme bootstrap.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

define( 'SUE_VERSION', '1.5.1' );
define( 'SUE_DIR', get_template_directory() );
define( 'SUE_URI', get_template_directory_uri() );

require_once SUE_DIR . '/inc/setup.php';
require_once SUE_DIR . '/inc/assets.php';
require_once SUE_DIR . '/inc/template-tags.php';
require_once SUE_DIR . '/inc/navigation.php';
require_once SUE_DIR . '/inc/customizer.php';
require_once SUE_DIR . '/inc/hub-meta.php';
require_once SUE_DIR . '/inc/focus.php';
require_once SUE_DIR . '/inc/share-image.php';

if ( class_exists( 'WooCommerce' ) ) {
	require_once SUE_DIR . '/inc/woocommerce.php';
}
