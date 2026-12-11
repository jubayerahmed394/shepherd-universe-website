<?php
/**
 * Runs only when an administrator deletes the plugin from the Plugins screen.
 *
 * Removes custom roles and settings. Content (dog profiles, breeds, reports,
 * leads) is NOT deleted here: deleting member data must be a deliberate,
 * backed-up operation, never a side effect of removing code.
 *
 * @package ShepherdCore
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

require_once __DIR__ . '/src/Roles.php';
ShepherdCore\Roles::remove_all();
delete_option( 'su_design_preview' );
