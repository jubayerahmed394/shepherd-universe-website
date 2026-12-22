<?php
/**
 * Wellness & nutrition: two editorial columns.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_cols = array(
	'wellness'  => array( __( 'Wellness', 'shepherd-editorial' ), sue_posts( array( 'posts_per_page' => 3, 'category_name' => 'wellness' ) ) ),
	'nutrition' => array( __( 'Nutrition', 'shepherd-editorial' ), sue_posts( array( 'posts_per_page' => 3, 'category_name' => 'nutrition' ) ) ),
);
if ( ! $sue_cols['wellness'][1] && ! $sue_cols['nutrition'][1] ) {
	return;
}
?>
<section class="section" aria-labelledby="wellness-title">
	<div class="container">
		<?php sue_section_head( 'wellness-title', __( 'Wellness & nutrition', 'shepherd-editorial' ), __( 'A healthier dog, <em>season by season</em>', 'shepherd-editorial' ) ); ?>
		<div class="columns-2">
			<?php foreach ( $sue_cols as $sue_slug => $sue_col ) : ?>
				<?php if ( ! $sue_col[1] ) { continue; } ?>
				<div class="column-block">
					<h3 class="column-block__title"><a href="<?php echo esc_url( sue_url( $sue_slug ) ); ?>"><?php echo esc_html( $sue_col[0] ); ?> <span aria-hidden="true">→</span></a></h3>
					<?php sue_card( array_shift( $sue_col[1] ), 'card', array( 'size' => 'sue-wide', 'dek' => true ) ); ?>
					<?php foreach ( $sue_col[1] as $sue_p ) : ?>
						<?php sue_card( $sue_p, 'text', array( 'dek' => false ) ); ?>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<p class="note"><?php esc_html_e( 'Health articles are general information, not veterinary advice. If your dog seems unwell, call your vet.', 'shepherd-editorial' ); ?></p>
	</div>
</section>
