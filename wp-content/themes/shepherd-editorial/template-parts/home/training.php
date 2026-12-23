<?php
/**
 * Training and behavior.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_posts = sue_posts( array( 'posts_per_page' => 3, 'category_name' => 'training', 'category__not_in' => array_filter( array( (int) ( get_category_by_slug( 'puppies' )->term_id ?? 0 ) ) ) ) );
if ( ! $sue_posts ) {
	return;
}
?>
<section class="section section--oat" aria-labelledby="training-title">
	<div class="container">
		<?php sue_section_head( 'training-title', sue_text( 'training_label' ), sue_text( 'training_title' ), sue_url( 'training' ), __( 'All training', 'shepherd-editorial' ) ); ?>
		<div class="grid-3">
			<?php foreach ( $sue_posts as $sue_p ) : ?>
				<?php sue_card( $sue_p, 'card', array( 'dek' => true ) ); ?>
			<?php endforeach; ?>
		</div>
		<aside class="strip-card">
			<img class="strip-card__dog" src="<?php echo esc_url( SUE_URI . '/assets/img/dog-stand.webp' ); ?>" alt="" loading="lazy" width="760" height="548">
			<div>
				<p class="strip-card__tag"><?php esc_html_e( 'Free 30-day program', 'shepherd-editorial' ); ?></p>
				<h3 class="strip-card__title"><?php echo sue_text( 'reset_title' ); ?></h3>
				<p><?php echo sue_text( 'reset_text' ); ?></p>
			</div>
			<a class="btn" href="<?php echo esc_url( sue_url( 'reset' ) ); ?>"><?php esc_html_e( 'Start the Reset', 'shepherd-editorial' ); ?></a>
		</aside>
	</div>
</section>
