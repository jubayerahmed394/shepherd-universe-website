<?php
/**
 * Three big colored tiles: Puppies, Training, Rescue.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_tiles = array(
	array( 'puppies', __( 'Puppies', 'shepherd-editorial' ), __( 'Biting, sleep and the first year', 'shepherd-editorial' ), 'puppy-lie.webp', 'amber', 469, 606 ),
	array( 'training', __( 'Training', 'shepherd-editorial' ), __( 'Clear lessons, ten minutes a day', 'shepherd-editorial' ), 'dog-run.webp', 'olive', 466, 1128 ),
	array( 'rescue', __( 'Rescue', 'shepherd-editorial' ), __( 'Adopting, fostering and settling in', 'shepherd-editorial' ), 'dog-longcoat.webp', 'tomato', 560, 792 ),
);
?>
<section class="section section--tight" aria-labelledby="topics-title">
	<div class="container">
		<header class="collection-head">
			<h2 class="section-head__title" id="topics-title"><?php esc_html_e( 'Start where you are', 'shepherd-editorial' ); ?></h2>
			<p><?php esc_html_e( 'A new puppy, a strong-willed teenager or a rescue finding its feet: pick your stage.', 'shepherd-editorial' ); ?></p>
		</header>
		<ul class="topics">
			<?php foreach ( $sue_tiles as $sue_t ) : ?>
				<li>
					<a class="topic topic--<?php echo esc_attr( $sue_t[4] ); ?>" href="<?php echo esc_url( sue_url( $sue_t[0] ) ); ?>">
						<span class="topic__art"><img src="<?php echo esc_url( SUE_URI . '/assets/img/' . $sue_t[3] ); ?>" alt="" loading="lazy" width="<?php echo (int) $sue_t[5]; ?>" height="<?php echo (int) $sue_t[6]; ?>"></span>
						<span class="topic__name"><?php echo esc_html( $sue_t[1] ); ?></span>
						<span class="topic__text"><?php echo esc_html( $sue_t[2] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
