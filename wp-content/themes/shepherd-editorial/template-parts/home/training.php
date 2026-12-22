<?php
/**
 * Training & behaviour.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_posts = sue_posts( array( 'posts_per_page' => 4, 'category_name' => 'training' ) );
if ( ! $sue_posts ) {
	return;
}
$sue_lead = array_shift( $sue_posts );
?>
<section class="section section--sand" aria-labelledby="training-title">
	<div class="container">
		<?php sue_section_head( 'training-title', __( 'Training & behaviour', 'shepherd-editorial' ), __( 'Calmer walks, <em>better manners</em>', 'shepherd-editorial' ), sue_url( 'training' ), __( 'All training', 'shepherd-editorial' ) ); ?>
		<div class="split">
			<div class="split__main"><?php sue_card( $sue_lead, 'overlay', array( 'size' => 'sue-wide' ) ); ?></div>
			<div class="split__side">
				<?php foreach ( $sue_posts as $sue_p ) : ?>
					<?php sue_card( $sue_p, 'horizontal', array( 'dek' => false, 'size' => 'sue-square' ) ); ?>
				<?php endforeach; ?>
				<aside class="promo promo--moss">
					<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Free 30-day challenge', 'shepherd-editorial' ); ?></p>
					<h3 class="promo__title"><?php esc_html_e( 'The 30-Day Shepherd Reset', 'shepherd-editorial' ); ?></h3>
					<p><?php esc_html_e( 'Ten minutes a day. A printable calendar and two short emails a week.', 'shepherd-editorial' ); ?></p>
					<a class="btn btn--light btn--sm" href="<?php echo esc_url( sue_url( 'reset' ) ); ?>"><?php esc_html_e( 'Join the Reset', 'shepherd-editorial' ); ?></a>
				</aside>
			</div>
		</div>
	</div>
</section>
