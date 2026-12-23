<?php
/**
 * Three desks side by side: Rescue, Sports and Lifestyle.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_desks = array(
	'rescue'    => array( __( 'Rescue', 'shepherd-editorial' ), __( 'Adoption, foster and second chances', 'shepherd-editorial' ) ),
	'sports'    => array( __( 'Sports', 'shepherd-editorial' ), __( 'Give a clever dog a job', 'shepherd-editorial' ) ),
	'lifestyle' => array( __( 'Lifestyle', 'shepherd-editorial' ), __( 'Home, travel and life together', 'shepherd-editorial' ) ),
);
?>
<section class="section section--olive" aria-label="<?php esc_attr_e( 'Rescue, Sports and Lifestyle', 'shepherd-editorial' ); ?>">
	<div class="container desks">
		<?php
		foreach ( $sue_desks as $sue_slug => $sue_d ) :
			$sue_posts = sue_posts( array( 'posts_per_page' => 3, 'category_name' => $sue_slug ) );
			if ( ! $sue_posts ) {
				continue;
			}
			?>
			<div class="desk">
				<h2 class="desk__title"><a href="<?php echo esc_url( sue_url( $sue_slug ) ); ?>"><?php echo esc_html( $sue_d[0] ); ?><span aria-hidden="true">→</span></a></h2>
				<p class="desk__text"><?php echo esc_html( $sue_d[1] ); ?></p>
				<?php sue_card( array_shift( $sue_posts ), 'card' ); ?>
				<?php if ( $sue_posts ) : ?>
					<ul class="desk__list">
						<?php foreach ( $sue_posts as $sue_p ) : ?>
							<li><a href="<?php echo esc_url( get_permalink( $sue_p ) ); ?>"><?php echo esc_html( get_the_title( $sue_p ) ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>
