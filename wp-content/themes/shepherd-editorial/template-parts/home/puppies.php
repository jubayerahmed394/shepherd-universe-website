<?php
/**
 * Puppies: amber panel with a puppy lying on its top edge.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_posts = sue_posts( array( 'posts_per_page' => 3, 'category_name' => 'puppies' ) );
if ( ! $sue_posts ) {
	return;
}
?>
<section class="section puppies" aria-labelledby="puppies-title">
	<div class="container">
		<div class="panel panel--amber">
			<img class="panel__pup" src="<?php echo esc_url( SUE_URI . '/assets/img/puppy-lie.webp' ); ?>" alt="" loading="lazy" width="469" height="606">
			<?php sue_section_head( 'puppies-title', __( 'Eight weeks to twelve months', 'shepherd-editorial' ), __( 'The puppy year', 'shepherd-editorial' ), sue_url( 'puppies' ), __( 'All puppy guides', 'shepherd-editorial' ) ); ?>
			<div class="grid-3">
				<?php foreach ( $sue_posts as $sue_p ) : ?>
					<?php sue_card( $sue_p, 'card' ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
