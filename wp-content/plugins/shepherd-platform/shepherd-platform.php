<?php
/**
 * Plugin Name:       Shepherd Universe Platform
 * Description:       Newsletter and contact forms, subscriber inbox, affiliate and campaign links, breed profiles, Academy courses, Club membership, quiz, Reels, sponsored placements, guide checkout, cookie consent and owner settings for Shepherd Universe.
 * Version: 1.7.5
 * Requires at least: 6.6
 * Requires PHP:      8.1
 * Author:            Shepherd Universe
 * License:           GPL-2.0-or-later
 * Text Domain:       shepherd-platform
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

define( 'SUP_VERSION', '1.7.5' );
define( 'SUP_DIR', plugin_dir_path( __FILE__ ) );
define( 'SUP_URL', plugin_dir_url( __FILE__ ) );

foreach ( array( 'settings', 'mail', 'types', 'links', 'providers', 'store', 'forms', 'ads', 'shortcodes', 'quiz', 'weight', 'insurance', 'consent', 'shop', 'academy', 'club', 'launch', 'indexing', 'cache' ) as $sup_file ) {
	require_once SUP_DIR . 'inc/' . $sup_file . '.php';
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_script( 'su-platform', SUP_URL . 'assets/platform.js', array(), SUP_VERSION . '.' . (int) filemtime( SUP_DIR . 'assets/platform.js' ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
);

register_activation_hook(
	__FILE__,
	static function () {
		sup_register_types();
		sup_register_courses();
		sup_link_rules();
		flush_rewrite_rules();
	}
);
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
