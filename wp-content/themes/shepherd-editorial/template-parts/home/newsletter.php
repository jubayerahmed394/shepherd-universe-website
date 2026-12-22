<?php
/**
 * Newsletter band.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section section--tight" aria-labelledby="newsletter-title">
	<div class="container">
		<div class="newsletter">
			<div class="newsletter__cover" aria-hidden="true">
				<img src="<?php echo esc_url( SUE_URI . '/assets/img/guide-cover.jpg' ); ?>" alt="" loading="lazy" width="560" height="740">
			</div>
			<div class="newsletter__body">
				<p class="eyebrow"><?php esc_html_e( 'Free · weekly · no spam', 'shepherd-editorial' ); ?></p>
				<h2 class="newsletter__title" id="newsletter-title"><?php echo esc_html( sue_mod( 'news_title', __( 'The Shepherd letter. Start with the free guide.', 'shepherd-editorial' ) ) ); ?></h2>
				<p class="newsletter__text"><?php echo esc_html( sue_mod( 'news_text', __( 'One useful email a week: training that works, real owner stories and honest gear picks. Start with our free PDF, “10 Mistakes New Shepherd Owners Make”.', 'shepherd-editorial' ) ) ); ?></p>
				<?php echo sue_shortcode( 'su_newsletter', 'source="home" style="inline" button="Send me the guide" lead="free-guide"' ); // phpcs:ignore ?>
			</div>
		</div>
	</div>
</section>
