<?php
/**
 * Three big colored tiles: Puppies, Training, Rescue.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_tiles = array(
	array( 'puppies', __( 'Puppies', 'shepherd-editorial' ), sue_text( 'tile_puppies' ), 'puppy-lie.webp', 'amber', 469, 606 ),
	array( 'training', __( 'Training', 'shepherd-editorial' ), sue_text( 'tile_training' ), 'dog-run.webp', 'olive', 466, 1128 ),
	array( 'rescue', __( 'Rescue', 'shepherd-editorial' ), sue_text( 'tile_rescue' ), 'dog-longcoat.webp', 'tomato', 560, 792 ),
);
?>
<section class="section section--tight" aria-labelledby="topics-title">
	<div class="container">
		<header class="collection-head">
			<h2 class="section-head__title" id="topics-title"><?php echo sue_text( 'topics_title' ); ?></h2>
			<p><?php echo sue_text( 'topics_text' ); ?></p>
		</header>
		<ul class="topics">
			<?php foreach ( $sue_tiles as $sue_t ) : ?>
				<li>
					<a class="topic topic--<?php echo esc_attr( $sue_t[4] ); ?>" href="<?php echo esc_url( sue_url( $sue_t[0] ) ); ?>">
						<span class="topic__art"><img src="<?php echo esc_url( SUE_URI . '/assets/img/' . $sue_t[3] ); ?>" alt="" loading="lazy" width="<?php echo (int) $sue_t[5]; ?>" height="<?php echo (int) $sue_t[6]; ?>"></span>
						<span class="topic__name"><?php echo esc_html( $sue_t[1] ); ?></span>
						<span class="topic__text"><?php echo $sue_t[2]; // phpcs:ignore ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
