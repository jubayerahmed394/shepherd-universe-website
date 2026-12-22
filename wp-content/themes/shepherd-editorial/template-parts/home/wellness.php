<?php
/**
 * Wellness and nutrition.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_well = sue_posts( array( 'posts_per_page' => 3, 'category_name' => 'wellness' ) );
$sue_food = sue_posts( array( 'posts_per_page' => 2, 'category_name' => 'nutrition' ) );
if ( ! $sue_well ) {
	return;
}
$sue_lead = array_shift( $sue_well );
?>
<section class="section" aria-labelledby="wellness-title">
	<div class="container">
		<?php sue_section_head( 'wellness-title', __( 'Owner Care Guide', 'shepherd-editorial' ), __( 'Wellness for the <em>long haul</em>', 'shepherd-editorial' ), sue_url( 'wellness' ), __( 'View all Wellness', 'shepherd-editorial' ) ); ?>
		<div class="care">
			<div class="care__lead"><?php sue_card( $sue_lead, 'overlay', array( 'size' => 'sue-wide' ) ); ?></div>
			<div class="care__col">
				<?php foreach ( $sue_well as $sue_p ) : ?>
					<?php sue_card( $sue_p, 'horizontal', array( 'dek' => false ) ); ?>
				<?php endforeach; ?>
			</div>
			<?php if ( $sue_food ) : ?>
				<div class="care__food">
					<h3 class="care__food-title"><span class="dot-icon"><?php echo sue_icon( 'bowl' ); // phpcs:ignore ?></span><?php esc_html_e( 'Nutrition', 'shepherd-editorial' ); ?></h3>
					<?php foreach ( $sue_food as $sue_p ) : ?>
						<?php sue_card( $sue_p, 'card' ); ?>
					<?php endforeach; ?>
					<a class="link-line" href="<?php echo esc_url( sue_url( 'nutrition' ) ); ?>"><?php esc_html_e( 'View all Nutrition', 'shepherd-editorial' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
		<p class="note"><?php esc_html_e( 'Health articles are general information, not veterinary advice. If your dog seems unwell, call your vet.', 'shepherd-editorial' ); ?></p>
	</div>
</section>
