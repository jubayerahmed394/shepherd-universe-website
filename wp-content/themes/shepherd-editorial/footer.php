<?php
/**
 * Site footer.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<footer class="footer">
	<div class="container footer__top">
		<div class="footer__brand">
			<?php sue_wordmark( 'wordmark--light' ); ?>
			<p><?php echo esc_html( sue_mod( 'footer_about', __( 'Shepherd Universe is an independent dog lifestyle magazine.', 'shepherd-editorial' ) ) ); ?></p>
			<?php echo sue_social_links(); // phpcs:ignore ?>
		</div>
		<nav class="footer__col" aria-label="<?php esc_attr_e( 'Explore', 'shepherd-editorial' ); ?>">
			<h2 class="footer__heading"><?php esc_html_e( 'Explore', 'shepherd-editorial' ); ?></h2>
			<?php sue_menu( 'footer_explore', 'footer__menu' ); ?>
		</nav>
		<nav class="footer__col" aria-label="<?php esc_attr_e( 'Shop and learn', 'shepherd-editorial' ); ?>">
			<h2 class="footer__heading"><?php esc_html_e( 'Shop & learn', 'shepherd-editorial' ); ?></h2>
			<?php sue_menu( 'footer_shop', 'footer__menu' ); ?>
		</nav>
		<nav class="footer__col" aria-label="<?php esc_attr_e( 'Company', 'shepherd-editorial' ); ?>">
			<h2 class="footer__heading"><?php esc_html_e( 'Shepherd Universe', 'shepherd-editorial' ); ?></h2>
			<?php sue_menu( 'footer_company', 'footer__menu' ); ?>
		</nav>
		<div class="footer__col footer__signup">
			<h2 class="footer__heading"><?php esc_html_e( 'The weekly letter', 'shepherd-editorial' ); ?></h2>
			<p><?php esc_html_e( 'Training, stories and honest gear picks. Free, and easy to leave.', 'shepherd-editorial' ); ?></p>
			<?php echo sue_shortcode( 'su_newsletter', 'source="footer" style="compact" button="Subscribe"' ); // phpcs:ignore ?>
		</div>
	</div>
	<div class="container footer__bottom">
		<p class="footer__legal-note"><?php esc_html_e( 'Some links on this site are affiliate links: we may earn a commission at no extra cost to you. Content is for general information and is not a substitute for advice from your veterinarian.', 'shepherd-editorial' ); ?></p>
		<div class="footer__bar">
			<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Shepherd Universe. <?php esc_html_e( 'All rights reserved.', 'shepherd-editorial' ); ?></p>
			<nav aria-label="<?php esc_attr_e( 'Legal', 'shepherd-editorial' ); ?>"><?php sue_menu( 'footer_legal', 'footer__legal' ); ?></nav>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
