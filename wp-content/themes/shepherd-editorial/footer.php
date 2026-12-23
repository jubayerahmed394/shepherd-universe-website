<?php
/**
 * Site footer.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<section class="standards" aria-labelledby="standards-title">
	<div class="container">
		<div class="standards__box">
			<div class="standards__intro">
				<h2 class="standards__title" id="standards-title"><?php esc_html_e( 'Our standards', 'shepherd-editorial' ); ?></h2>
				<p><?php esc_html_e( 'Independent dog media that grew from a Facebook page for German Shepherd owners.', 'shepherd-editorial' ); ?> <a href="<?php echo esc_url( sue_url( 'about' ) ); ?>"><?php esc_html_e( 'About us', 'shepherd-editorial' ); ?></a></p>
			</div>
			<ul class="standards__list">
				<li><?php echo sue_icon( 'book' ); // phpcs:ignore ?><span><?php esc_html_e( 'Health guides that name their sources', 'shepherd-editorial' ); ?></span></li>
				<li><?php echo sue_icon( 'check' ); // phpcs:ignore ?><span><?php esc_html_e( 'Sponsors never decide what we recommend', 'shepherd-editorial' ); ?></span></li>
				<li><?php echo sue_icon( 'heart' ); // phpcs:ignore ?><span><?php esc_html_e( 'Reader photos, only with permission', 'shepherd-editorial' ); ?></span></li>
			</ul>
			<a class="btn btn--line" href="<?php echo esc_url( sue_url( 'editorial-policy' ) ); ?>"><?php esc_html_e( 'Editorial policy', 'shepherd-editorial' ); ?></a>
		</div>
	</div>
</section>

<?php if ( ! is_front_page() ) : ?>
<nav class="topic-strip" aria-label="<?php esc_attr_e( 'Popular topics', 'shepherd-editorial' ); ?>">
	<ul class="container">
		<?php foreach ( array( 'puppies' => array( __( 'Puppies', 'shepherd-editorial' ), 'paw' ), 'training' => array( __( 'Training', 'shepherd-editorial' ), 'whistle' ), 'wellness' => array( __( 'Wellness', 'shepherd-editorial' ), 'heart' ), 'nutrition' => array( __( 'Nutrition', 'shepherd-editorial' ), 'bowl' ), 'rescue' => array( __( 'Rescue', 'shepherd-editorial' ), 'home' ), 'product-reviews' => array( __( 'Gear', 'shepherd-editorial' ), 'collar' ) ) as $sue_slug => $sue_t ) : ?>
			<li><a href="<?php echo esc_url( sue_url( $sue_slug ) ); ?>"><?php echo esc_html( $sue_t[0] ); ?><span class="dot-icon"><?php echo sue_icon( $sue_t[1] ); // phpcs:ignore ?></span></a></li>
		<?php endforeach; ?>
	</ul>
</nav>
<?php endif; ?>

<footer class="footer">
	<div class="container footer__top">
		<div class="footer__brand">
			<?php sue_wordmark( 'wordmark--light' ); ?>
			<p><?php echo esc_html( sue_mod( 'footer_about', __( 'Independent dog media covering lifestyle, care, sport and gear. Built around the German Shepherd, for dog people everywhere.', 'shepherd-editorial' ) ) ); ?></p>
			<?php $sue_mail = function_exists( 'su_setting' ) ? su_setting( 'public_email' ) : ''; ?>
			<?php if ( $sue_mail ) : ?>
				<p><a href="mailto:<?php echo esc_attr( antispambot( $sue_mail ) ); ?>"><?php echo esc_html( antispambot( $sue_mail ) ); ?></a></p>
			<?php endif; ?>
			<a class="fb-link" href="<?php echo esc_url( sue_facebook_url() ); ?>" target="_blank" rel="noopener me"><?php echo sue_icon( 'facebook' ); // phpcs:ignore ?><?php esc_html_e( 'Follow us on Facebook', 'shepherd-editorial' ); ?></a>
			<?php echo sue_social_links(); // phpcs:ignore ?>
		</div>
		<nav class="footer__col" aria-label="<?php esc_attr_e( 'Explore', 'shepherd-editorial' ); ?>">
			<h2 class="footer__heading"><?php esc_html_e( 'Explore', 'shepherd-editorial' ); ?></h2>
			<?php sue_menu( 'footer_explore', 'footer__menu' ); ?>
		</nav>
		<nav class="footer__col" aria-label="<?php esc_attr_e( 'Learn', 'shepherd-editorial' ); ?>">
			<h2 class="footer__heading"><?php esc_html_e( 'Learn', 'shepherd-editorial' ); ?></h2>
			<?php sue_menu( 'footer_shop', 'footer__menu' ); ?>
		</nav>
		<nav class="footer__col footer__col--wide" aria-label="<?php esc_attr_e( 'Company', 'shepherd-editorial' ); ?>">
			<h2 class="footer__heading"><?php esc_html_e( 'Company', 'shepherd-editorial' ); ?></h2>
			<?php sue_menu( 'footer_company', 'footer__menu' ); ?>
		</nav>
		<?php if ( ! is_front_page() && ! is_singular( array( 'post', 'su_breed' ) ) && ! is_page_template( 'page-templates/hub.php' ) ) : // Those pages already have a sign-up above. ?>
		<div class="footer__col footer__signup">
			<h2 class="footer__heading"><?php esc_html_e( 'The Shepherd Letter', 'shepherd-editorial' ); ?></h2>
			<p><?php esc_html_e( 'Training, health and gear, once a week. Free.', 'shepherd-editorial' ); ?></p>
			<?php echo sue_shortcode( 'su_newsletter', 'source="footer" style="compact" button="Subscribe"' ); // phpcs:ignore ?>
		</div>
		<?php endif; ?>
	</div>
	<div class="container footer__bottom">
		<p class="footer__legal-note"><?php if ( function_exists( 'su_setting' ) && su_setting( 'amazon_us' ) ) { esc_html_e( 'As an Amazon Associate we earn from qualifying purchases.', 'shepherd-editorial' ); echo ' '; } ?><?php esc_html_e( 'Some links are affiliate links: we may earn a commission at no extra cost to you. Paid placements are always labeled. Our content is general information, not a substitute for advice from your veterinarian.', 'shepherd-editorial' ); ?></p>
		<div class="footer__bar">
			<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Shepherd Universe. <?php esc_html_e( 'All rights reserved.', 'shepherd-editorial' ); ?></p>
			<nav aria-label="<?php esc_attr_e( 'Legal', 'shepherd-editorial' ); ?>"><?php sue_menu( 'footer_legal', 'footer__legal' ); ?></nav>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
