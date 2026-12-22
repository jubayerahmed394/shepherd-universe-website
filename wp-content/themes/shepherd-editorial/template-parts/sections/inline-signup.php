<?php
/**
 * Signup box at the end of articles.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="inline-signup" aria-label="<?php esc_attr_e( 'Newsletter', 'shepherd-editorial' ); ?>">
	<div class="inline-signup__text">
		<p class="eyebrow eyebrow--light"><?php esc_html_e( 'Free PDF', 'shepherd-editorial' ); ?></p>
		<h2><?php esc_html_e( 'Get “10 Mistakes New Shepherd Owners Make”', 'shepherd-editorial' ); ?></h2>
		<p><?php esc_html_e( 'Plus one practical email a week. Unsubscribe any time.', 'shepherd-editorial' ); ?></p>
	</div>
	<?php echo sue_shortcode( 'su_newsletter', 'source="article-' . (int) get_the_ID() . '" style="stacked" button="Send me the guide" lead="free-guide"' ); // phpcs:ignore ?>
</section>
