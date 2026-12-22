<?php
/**
 * Popular breeds: horizontal rail of breed profiles.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_breeds = get_posts(
	array(
		'post_type'      => 'su_breed',
		'posts_per_page' => 10,
		'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
		'no_found_rows'  => true,
	)
);
if ( ! $sue_breeds ) {
	return;
}
?>
<section class="section" aria-labelledby="breeds-title">
	<div class="container">
		<?php sue_section_head( 'breeds-title', __( 'Breed guides', 'shepherd-editorial' ), __( 'Popular <em>breeds</em>', 'shepherd-editorial' ), sue_url( 'breeds' ), __( 'View all breeds', 'shepherd-editorial' ) ); ?>
	</div>
	<div class="rail" data-rail>
		<ul class="rail__track">
			<?php foreach ( $sue_breeds as $sue_b ) : ?>
				<li class="breed-tile">
					<a href="<?php echo esc_url( get_permalink( $sue_b ) ); ?>">
						<span class="breed-tile__media"><?php echo sue_image( $sue_b, 'sue-portrait' ); // phpcs:ignore ?></span>
						<span class="breed-tile__group"><?php echo esc_html( get_post_meta( $sue_b->ID, 'su_breed_group', true ) ); ?></span>
						<span class="breed-tile__name"><?php echo esc_html( get_the_title( $sue_b ) ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<div class="container rail__controls">
			<button class="icon-btn icon-btn--line" type="button" data-rail-prev aria-label="<?php esc_attr_e( 'Previous breeds', 'shepherd-editorial' ); ?>"><span aria-hidden="true">←</span></button>
			<button class="icon-btn icon-btn--line" type="button" data-rail-next aria-label="<?php esc_attr_e( 'More breeds', 'shepherd-editorial' ); ?>"><span aria-hidden="true">→</span></button>
		</div>
	</div>
</section>
