<?php
/**
 * Local author photos instead of Gravatar.
 *
 * Every avatar WordPress would load from gravatar.com (author boxes, comments,
 * admin screens, Rank Math's Person schema) is answered from this site instead,
 * so no visitor's IP address is sent to a third party.
 *
 * - An author's photo is an image from the Media Library, chosen on their
 *   profile screen (user meta su_author_photo = attachment ID).
 * - Anyone without one (including commenters) gets the stored Shepherd
 *   Universe monogram, never a Gravatar or a stand-in face.
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Avatars {

	public const META = 'su_author_photo';

	public static function init(): void {
		add_filter( 'pre_get_avatar_data', array( __CLASS__, 'avatar_data' ), 10, 2 );
		add_action( 'show_user_profile', array( __CLASS__, 'field' ) );
		add_action( 'edit_user_profile', array( __CLASS__, 'field' ) );
		add_action( 'personal_options_update', array( __CLASS__, 'save' ) );
		add_action( 'edit_user_profile_update', array( __CLASS__, 'save' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_assets' ) );
	}

	/** URL of the local fallback image (Shepherd Universe monogram). */
	public static function default_url(): string {
		return plugins_url( 'assets/avatar-default.svg', SU_CORE_FILE );
	}

	/**
	 * Short-circuits get_avatar_data() so WordPress never builds a Gravatar URL.
	 *
	 * @param array $args        Avatar arguments.
	 * @param mixed $id_or_email User ID, email, WP_User, WP_Post or WP_Comment.
	 */
	public static function avatar_data( array $args, $id_or_email ): array {
		$size  = max( 1, (int) ( $args['size'] ?? 96 ) );
		$photo = self::photo_id( self::user_id( $id_or_email ) );
		$url   = $photo ? wp_get_attachment_image_url( $photo, $size > 150 ? 'medium' : 'thumbnail' ) : '';

		$args['url']           = $url ? $url : self::default_url();
		$args['found_avatars'] = (bool) $url;
		return $args;
	}

	/** The registered user behind an avatar request, or 0 (guests, unknown emails). */
	private static function user_id( $id_or_email ): int {
		if ( $id_or_email instanceof \WP_User ) {
			return (int) $id_or_email->ID;
		}
		if ( $id_or_email instanceof \WP_Post ) {
			return (int) $id_or_email->post_author;
		}
		if ( $id_or_email instanceof \WP_Comment ) {
			if ( $id_or_email->user_id ) {
				return (int) $id_or_email->user_id;
			}
			$id_or_email = $id_or_email->comment_author_email;
		}
		if ( is_numeric( $id_or_email ) ) {
			return (int) $id_or_email;
		}
		if ( is_string( $id_or_email ) && is_email( $id_or_email ) ) {
			$user = get_user_by( 'email', $id_or_email );
			return $user ? (int) $user->ID : 0;
		}
		return 0;
	}

	/** Attachment ID of the user's photo, only if it still exists and is an image. */
	private static function photo_id( int $user_id ): int {
		if ( ! $user_id ) {
			return 0;
		}
		$id = (int) get_user_meta( $user_id, self::META, true );
		return ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
	}

	/* ------------------------------------------------------------ Profile screen */

	public static function admin_assets( string $hook ): void {
		if ( ! in_array( $hook, array( 'profile.php', 'user-edit.php' ), true ) || ! current_user_can( 'upload_files' ) ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_script( 'su-author-photo', plugins_url( 'assets/author-photo.js', SU_CORE_FILE ), array( 'jquery' ), SU_CORE_VERSION, true );
	}

	public static function field( \WP_User $user ): void {
		$id      = self::photo_id( (int) $user->ID );
		$preview = $id ? wp_get_attachment_image_url( $id, 'thumbnail' ) : self::default_url();
		?>
		<h2><?php esc_html_e( 'Author photo', 'shepherd-core' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Photo', 'shepherd-core' ); ?></th>
				<td>
					<?php wp_nonce_field( 'su_author_photo', 'su_author_photo_nonce' ); ?>
					<img id="su-author-photo-preview" src="<?php echo esc_url( $preview ); ?>" data-default="<?php echo esc_url( self::default_url() ); ?>" alt="" width="96" height="96" style="border-radius:50%;object-fit:cover;display:block;margin-bottom:8px">
					<input type="hidden" id="su-author-photo" name="su_author_photo" value="<?php echo esc_attr( (string) $id ); ?>">
					<?php if ( current_user_can( 'upload_files' ) ) : ?>
						<button type="button" class="button" id="su-author-photo-choose"><?php esc_html_e( 'Choose from Media Library', 'shepherd-core' ); ?></button>
						<button type="button" class="button-link" id="su-author-photo-remove" style="margin-left:12px;vertical-align:middle"<?php echo $id ? '' : ' hidden'; ?>><?php esc_html_e( 'Remove photo', 'shepherd-core' ); ?></button>
					<?php endif; ?>
					<p class="description"><?php esc_html_e( 'Shown in the author box on articles and in search results. Use a square photo of you, at least 300 × 300 px. Without one, the Shepherd Universe monogram is shown. Photos are served from this site; Gravatar is never used.', 'shepherd-core' ); ?></p>
				</td>
			</tr>
		</table>
		<?php
	}

	public static function save( int $user_id ): void {
		if ( ! isset( $_POST['su_author_photo_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['su_author_photo_nonce'] ) ), 'su_author_photo' ) ) {
			return;
		}
		if ( ! current_user_can( 'edit_user', $user_id ) || ! current_user_can( 'upload_files' ) ) {
			return;
		}
		$id = isset( $_POST['su_author_photo'] ) ? absint( $_POST['su_author_photo'] ) : 0;
		if ( $id && wp_attachment_is_image( $id ) ) {
			update_user_meta( $user_id, self::META, $id );
		} else {
			delete_user_meta( $user_id, self::META );
		}
	}
}
