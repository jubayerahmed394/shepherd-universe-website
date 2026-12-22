<?php
/**
 * German Shepherd spotlight: dark band with breed facts and the newest Shepherd stories.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_posts = sue_posts( array( 'posts_per_page' => 3, 'category_name' => 'german-shepherd', 'tag' => 'start-here', 'order' => 'ASC', 'post__not_in' => array() ), false ); // Evergreen reading, oldest first.
$sue_img   = (int) sue_mod( 'spot_image', 0 );
$sue_facts = array(
	__( 'Life span', 'shepherd-editorial' )  => __( '9–13 years', 'shepherd-editorial' ),
	__( 'Height', 'shepherd-editorial' )     => __( '22–26 in', 'shepherd-editorial' ),
	__( 'Exercise', 'shepherd-editorial' )   => __( '1–2 hours a day', 'shepherd-editorial' ),
	__( 'Coat', 'shepherd-editorial' )       => __( 'Double, sheds year-round', 'shepherd-editorial' ),
);
?>
<section class="spotlight" aria-labelledby="spotlight-title">
	<div class="container spotlight__grid">
		<figure class="spotlight__portrait">
			<?php
			if ( $sue_img ) {
				echo wp_get_attachment_image( $sue_img, 'sue-portrait', false, array( 'loading' => 'lazy' ) );
			} else {
				echo '<img src="' . esc_url( SUE_URI . '/assets/img/spotlight.jpg' ) . '" alt="' . esc_attr__( 'A German Shepherd smiling in front of a wooden fence', 'shepherd-editorial' ) . '" loading="lazy" width="640" height="820">';
			}
			?>
			<figcaption><?php esc_html_e( 'The breed that started it all', 'shepherd-editorial' ); ?></figcaption>
		</figure>
		<div class="spotlight__body">
			<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Breed spotlight', 'shepherd-editorial' ); ?></p>
			<h2 class="spotlight__title" id="spotlight-title"><?php echo esc_html( sue_mod( 'spot_title', __( 'The German Shepherd, decoded', 'shepherd-editorial' ) ) ); ?></h2>
			<p class="spotlight__text"><?php echo esc_html( sue_mod( 'spot_text', '' ) ); ?></p>
			<dl class="facts">
				<?php foreach ( $sue_facts as $sue_k => $sue_v ) : ?>
					<div><dt><?php echo esc_html( $sue_k ); ?></dt><dd><?php echo esc_html( $sue_v ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
			<?php if ( $sue_posts ) : ?>
				<ul class="spotlight__list">
					<?php foreach ( $sue_posts as $sue_p ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $sue_p ) ); ?>"><span><?php echo esc_html( get_the_title( $sue_p ) ); ?></span><?php echo sue_icon( 'arrow' ); // phpcs:ignore ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<div class="btn-row">
				<a class="btn btn--sable" href="<?php echo esc_url( sue_url( 'german-shepherd' ) ); ?>"><?php esc_html_e( 'Explore the Shepherd hub', 'shepherd-editorial' ); ?></a>
				<a class="btn btn--ghost-light" href="<?php echo esc_url( sue_url( 'owners-guide' ) ); ?>"><?php esc_html_e( 'The Owner’s Guide', 'shepherd-editorial' ); ?></a>
			</div>
		</div>
	</div>
</section>
