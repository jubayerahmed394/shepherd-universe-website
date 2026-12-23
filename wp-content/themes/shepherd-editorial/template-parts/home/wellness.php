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
		<?php sue_section_head( 'wellness-title', __( 'Wellness & nutrition', 'shepherd-editorial' ), __( 'Health, <em>explained clearly</em>', 'shepherd-editorial' ), sue_url( 'wellness' ), __( 'All wellness', 'shepherd-editorial' ) ); ?>
		<div class="latest latest--flip">
			<?php sue_card( $sue_lead, 'lead', array( 'size' => 'sue-wide' ) ); ?>
			<div class="latest__side">
				<?php foreach ( array_merge( $sue_well, $sue_food ) as $sue_p ) : ?>
					<?php sue_card( $sue_p, 'horizontal', array( 'dek' => false ) ); ?>
				<?php endforeach; ?>
			</div>
		</div>
		<p class="note"><?php esc_html_e( 'General information, not veterinary advice. If your dog seems unwell, call your vet.', 'shepherd-editorial' ); ?></p>
	</div>
</section>
