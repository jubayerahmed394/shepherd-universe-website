<?php
/**
 * Homepage: dog sports.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_posts = sue_posts( array( 'posts_per_page' => 3, 'category_name' => 'sports' ) );
if ( ! $sue_posts ) {
	return;
}
?>
<section class="section section--oat" aria-labelledby="sports-title">
	<div class="container">
		<?php sue_section_head( 'sports-title', __( 'Dog sports', 'shepherd-editorial' ), __( 'Every dog needs <em>a job</em>', 'shepherd-editorial' ), sue_url( 'sports' ), __( 'View all Sports', 'shepherd-editorial' ) ); ?>
		<div class="grid-3">
			<?php foreach ( $sue_posts as $sue_p ) : ?>
				<?php sue_card( $sue_p, 'card', array( 'dek' => true ) ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
