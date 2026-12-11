<?php
/**
 * Platform roles (least privilege).
 *
 * Administrator, Contributor, WooCommerce "customer" and Tutor LMS's instructor
 * role are provided by WordPress and those plugins; everything else is defined here.
 * See docs/SECURITY_PLAN.md §2.
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Roles {

	/** Bump when role definitions change so existing sites re-sync. */
	public const SCHEMA_VERSION = 2;

	/** Custom capabilities used by shepherd-core features. */
	public const CAPS = array(
		'su_manage_own_dogs',     // Create/edit/delete own dog profiles.
		'su_moderate_community',  // Review reports, hide content, suspend members.
		'su_submit_listings',     // Submit/edit own directory listings (always reviewed).
		'su_manage_listings',     // Approve/verify any directory listing.
		'su_manage_leads',        // View and update partnership leads.
	);

	/** Every primitive capability of the su_dog post type (administrators get all). */
	public const DOG_CAPS = array(
		'edit_su_dogs', 'edit_others_su_dogs', 'publish_su_dogs', 'read_private_su_dogs',
		'delete_su_dogs', 'delete_private_su_dogs', 'delete_published_su_dogs', 'delete_others_su_dogs',
		'edit_private_su_dogs', 'edit_published_su_dogs',
	);

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'maybe_sync' ), 5 );
		add_filter( 'pre_option_default_role', array( __CLASS__, 'default_role' ) );
	}

	/** New registrations always become plain members. */
	public static function default_role(): string {
		return 'su_member';
	}

	public static function maybe_sync(): void {
		if ( (int) get_option( 'su_roles_version' ) !== self::SCHEMA_VERSION ) {
			self::sync();
		}
	}

	/**
	 * Role slug => [ display name, capabilities ].
	 *
	 * @return array<string, array{0:string,1:array<string,bool>}>
	 */
	public static function definitions(): array {
		$post_editing = array(
			'read'                   => true,
			'upload_files'           => true,
			'edit_posts'             => true,
			'edit_others_posts'      => true,
			'edit_published_posts'   => true,
			'edit_private_posts'     => true,
			'publish_posts'          => true,
			'read_private_posts'     => true,
			'delete_posts'           => true,
			'delete_others_posts'    => true,
			'delete_published_posts' => true,
			'delete_private_posts'   => true,
			'manage_categories'      => true,
			'moderate_comments'      => true,
		);

		$page_editing = array(
			'edit_pages'             => true,
			'edit_others_pages'      => true,
			'edit_published_pages'   => true,
			'edit_private_pages'     => true,
			'publish_pages'          => true,
			'read_private_pages'     => true,
			'delete_pages'           => true,
			'delete_others_pages'    => true,
			'delete_published_pages' => true,
			'delete_private_pages'   => true,
		);

		// Dog profiles: members manage only their own (map_meta_cap checks ownership).
		$own_dogs = array(
			'edit_su_dogs'             => true,
			'publish_su_dogs'          => true,
			'edit_published_su_dogs'   => true,
			'delete_su_dogs'           => true,
			'delete_published_su_dogs' => true,
		);
		$all_dogs = array_merge(
			$own_dogs,
			array(
				'edit_others_su_dogs'    => true,
				'delete_others_su_dogs'  => true,
				'read_private_su_dogs'   => true,
				'edit_private_su_dogs'   => true,
				'delete_private_su_dogs' => true,
			)
		);

		return array(
			'su_platform_manager'    => array(
				'Platform Manager',
				array_merge(
					$post_editing,
					$page_editing,
					array(
						'list_users'            => true, // View only: no create/edit/promote.
						'su_moderate_community' => true,
						'su_manage_listings'    => true,
						'su_manage_leads'       => true,
					),
					$all_dogs
				),
			),
			'su_magazine_editor'     => array( 'Magazine Editor', $post_editing ),
			'su_community_moderator' => array(
				'Community Moderator',
				array(
					'read'                  => true,
					'su_moderate_community' => true,
				),
			),
			'su_member'              => array(
				'Member',
				array_merge(
					array(
						'read'               => true,
						'su_manage_own_dogs' => true,
					),
					$own_dogs
				),
			),
			'su_directory_pro'       => array(
				'Directory Professional',
				array_merge(
					array(
						'read'               => true,
						'su_manage_own_dogs' => true,
						'su_submit_listings' => true,
					),
					$own_dogs
				),
			),
			'su_partnership_manager' => array(
				'Partnership Manager',
				array(
					'read'            => true,
					'su_manage_leads' => true,
				),
			),
		);
	}

	/** (Re)create custom roles and give administrators every custom cap. */
	public static function sync(): void {
		foreach ( self::definitions() as $slug => list( $name, $caps ) ) {
			remove_role( $slug );
			add_role( $slug, $name, $caps );
		}

		$admin = get_role( 'administrator' );
		if ( $admin ) {
			foreach ( array_merge( self::CAPS, self::DOG_CAPS ) as $cap ) {
				$admin->add_cap( $cap );
			}
		}

		update_option( 'su_roles_version', self::SCHEMA_VERSION );
	}

	/** Used by uninstall.php. Users keep their accounts; they fall back to no role. */
	public static function remove_all(): void {
		foreach ( array_keys( self::definitions() ) as $slug ) {
			remove_role( $slug );
		}
		$admin = get_role( 'administrator' );
		if ( $admin ) {
			foreach ( array_merge( self::CAPS, self::DOG_CAPS ) as $cap ) {
				$admin->remove_cap( $cap );
			}
		}
		delete_option( 'su_roles_version' );
	}
}
