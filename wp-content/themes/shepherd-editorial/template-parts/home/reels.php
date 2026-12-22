<?php
/**
 * Reels from the Facebook page. Edit them in Shepherd Universe → Reels.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_reels = get_posts( array( 'post_type' => 'su_reel', 'posts_per_page' => 4, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ), 'no_found_rows' => true, 'meta_key' => '_su_reel_url', 'meta_compare' => '!=', 'meta_value' => '' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
if ( ! $sue_reels ) {
	return;
}
$sue_fb = function_exists( 'su_setting' ) ? su_setting( 'social_facebook' ) : '';
?>
<section class="section section--espresso reels-band" aria-labelledby="reels-title">
	<div class="container">
		<?php sue_section_head( 'reels-title', __( 'Straight from our page', 'shepherd-editorial' ), __( 'Reels worth a <em>head tilt</em>', 'shepherd-editorial' ), $sue_fb, __( 'More on Facebook', 'shepherd-editorial' ) ); ?>
		<ul class="reels">
			<?php foreach ( $sue_reels as $sue_r ) : ?>
				<li>
					<a class="reel" href="<?php echo esc_url( get_post_meta( $sue_r->ID, '_su_reel_url', true ) ); ?>" target="_blank" rel="noopener">
						<span class="reel__media">
							<?php echo sue_image( $sue_r, 'full', array( 'alt' => '', 'sizes' => '(max-width: 700px) 62vw, 300px' ) ); // phpcs:ignore ?>
							<span class="reel__cta"><span class="reel__play" aria-hidden="true"><?php echo sue_icon( 'play' ); // phpcs:ignore ?></span><?php esc_html_e( 'Watch Reel', 'shepherd-editorial' ); ?></span>
						</span>
						<span class="reel__title"><?php echo esc_html( get_the_title( $sue_r ) ); ?></span>
						<span class="screen-reader-text"><?php esc_html_e( '(opens Facebook in a new tab)', 'shepherd-editorial' ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
