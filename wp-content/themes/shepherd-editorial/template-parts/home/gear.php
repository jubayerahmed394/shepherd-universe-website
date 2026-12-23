<?php
/**
 * Recommended Gear & Tools: the guide bundle, the ShepherdGear store, the shop waitlist and tool picks.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_guide = sue_guide();
$sue_store = function_exists( 'su_setting' ) ? su_setting( 'store_url', SUP_STORE ) : '';
$sue_open  = $sue_store && function_exists( 'su_link_live' ) && su_link_live( $sue_store );
$sue_tools = function_exists( 'wc_get_products' ) ? wc_get_products( array( 'status' => 'publish', 'limit' => 4, 'tag' => array( 'recommended' ), 'orderby' => 'menu_order', 'order' => 'ASC' ) ) : array();
?>
<section class="section" id="gear" aria-labelledby="gear-title">
	<div class="container">
		<?php sue_section_head( 'gear-title', __( 'Gear', 'shepherd-editorial' ), __( 'Kit that <em>earns its place</em>', 'shepherd-editorial' ), sue_url( 'product-reviews' ), __( 'All gear guides', 'shepherd-editorial' ) ); ?>
		<div class="gear">
			<article class="bundle">
				<div class="bundle__covers" aria-hidden="true">
					<img src="<?php echo esc_url( SUE_URI . '/assets/img/cover-land-shark.webp' ); ?>" alt="" loading="lazy" width="420" height="630">
					<img src="<?php echo esc_url( SUE_URI . '/assets/img/cover-calm-leash.webp' ); ?>" alt="" loading="lazy" width="420" height="630">
				</div>
				<div class="bundle__body">
					<p class="eyebrow"><?php esc_html_e( 'Guide bundle', 'shepherd-editorial' ); ?></p>
					<h3 class="bundle__title"><?php esc_html_e( 'The German Shepherd Bundle', 'shepherd-editorial' ); ?></h3>
					<ul class="ticks">
						<li><?php echo sue_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Land Shark to Best Friend: 4 weeks to a gentler puppy', 'shepherd-editorial' ); ?></li>
						<li><?php echo sue_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Calm on the Leash: 8 weeks for barking and lunging', 'shepherd-editorial' ); ?></li>
						<li><?php echo sue_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Printable PDFs', 'shepherd-editorial' ); ?></li>
					</ul>
					<div class="bundle__buy">
						<span class="bundle__price"><?php echo esc_html( $sue_guide['price'] ); ?></span>
						<a class="btn" href="<?php echo esc_url( $sue_guide['live'] ? $sue_guide['url'] : $sue_guide['page'] . '#buy' ); ?>"><?php echo esc_html( $sue_guide['live'] ? __( 'Buy the bundle', 'shepherd-editorial' ) : __( 'Tell me when it opens', 'shepherd-editorial' ) ); ?></a>
					</div>
				</div>
			</article>
			<?php if ( $sue_open ) : ?>
			<article class="store-card">
				<span class="dot-icon"><?php echo sue_icon( 'collar' ); // phpcs:ignore ?></span>
				<h3><?php esc_html_e( 'ShepherdGear', 'shepherd-editorial' ); ?></h3>
				<p><?php esc_html_e( 'Our own store for big-dog gear. Checkout, shipping and returns are handled there.', 'shepherd-editorial' ); ?></p>
				<a class="btn btn--espresso" href="<?php echo esc_url( $sue_store ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Visit ShepherdGear', 'shepherd-editorial' ); ?><span aria-hidden="true">→</span></a>
			</article>
			<?php else : ?>
			<article class="soon-card" id="shop-launch">
				<p class="pill-tag"><?php esc_html_e( 'Coming soon', 'shepherd-editorial' ); ?></p>
				<h3><?php esc_html_e( 'ShepherdGear', 'shepherd-editorial' ); ?></h3>
				<p><?php esc_html_e( 'Our own store for big-dog gear is on its way. Be the first to know when it opens.', 'shepherd-editorial' ); ?></p>
				<?php echo sue_shortcode( 'su_newsletter', 'lead="shop-waitlist" source="home-shop" style="stacked" button="Notify me"' ); // phpcs:ignore ?>
			</article>
			<?php endif; ?>
		</div>
		<?php if ( $sue_tools ) : ?>
			<h3 class="tools-title"><?php esc_html_e( 'The starter shortlist', 'shepherd-editorial' ); ?></h3>
			<ul class="product-grid">
				<?php foreach ( $sue_tools as $sue_prod ) : ?>
					<?php get_template_part( 'template-parts/cards/product', null, array( 'product' => $sue_prod ) ); ?>
				<?php endforeach; ?>
			</ul>
			<p class="note"><?php esc_html_e( 'We may earn a commission when you buy through these links, at no extra cost to you. It never changes what we recommend.', 'shepherd-editorial' ); ?> <a href="<?php echo esc_url( sue_url( 'affiliate-disclosure' ) ); ?>"><?php esc_html_e( 'How we choose', 'shepherd-editorial' ); ?></a></p>
		<?php endif; ?>
	</div>
</section>
