<?php
/**
 * Call to action at the foot of hub pages.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="section hub-cta">
	<div class="container">
		<div class="hub-cta__box">
			<div>
				<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Free PDF', 'shepherd-editorial' ); ?></p>
				<h2><?php esc_html_e( '10 Mistakes New Shepherd Owners Make', 'shepherd-editorial' ); ?></h2>
				<p><?php esc_html_e( 'The year-one errors that cost the most, and how to fix each one.', 'shepherd-editorial' ); ?></p>
			</div>
			<?php echo sue_shortcode( 'su_newsletter', 'source="hub" style="stacked" button="Send me the guide" lead="free-guide"' ); // phpcs:ignore ?>
		</div>
	</div>
</section>
