<?php
/**
 * Rescue: adoption and fostering guides, plus an invitation to share a rescue story.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_posts = sue_posts( array( 'posts_per_page' => 3, 'category_name' => 'rescue' ) );
if ( ! $sue_posts ) {
	return;
}
?>
<section class="section section--olive" aria-labelledby="rescue-title">
	<div class="container">
		<?php sue_section_head( 'rescue-title', __( 'Second chances', 'shepherd-editorial' ), __( 'Rescue', 'shepherd-editorial' ), sue_url( 'rescue' ), __( 'View all Rescue', 'shepherd-editorial' ) ); ?>
		<div class="grid-3">
			<?php foreach ( $sue_posts as $sue_p ) : ?>
				<?php sue_card( $sue_p, 'card', array( 'dek' => true ) ); ?>
			<?php endforeach; ?>
		</div>
		<p class="rescue__share"><?php esc_html_e( 'Did your Shepherd come from a shelter or rescue?', 'shepherd-editorial' ); ?> <a href="<?php echo esc_url( sue_url( 'dog-of-the-week' ) ); ?>"><?php esc_html_e( 'Tell us their story', 'shepherd-editorial' ); ?></a></p>
	</div>
</section>
