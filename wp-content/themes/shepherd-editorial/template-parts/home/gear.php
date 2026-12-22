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
		<?php sue_section_head( 'gear-title', __( 'Shepherd-sized', 'shepherd-editorial' ), __( 'Recommended <em>Gear & Tools</em>', 'shepherd-editorial' ), sue_url( 'product-reviews' ), __( 'View all gear guides', 'shepherd-editorial' ) ); ?>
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
						<li><?php echo sue_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Land Shark to Best Friend: a 4-week biting plan', 'shepherd-editorial' ); ?></li>
						<li><?php echo sue_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'Calm on the Leash: an 8-week plan for barking and lunging', 'shepherd-editorial' ); ?></li>
						<li><?php echo sue_icon( 'check' ); // phpcs:ignore ?><?php esc_html_e( 'PDF downloads you can print', 'shepherd-editorial' ); ?></li>
					</ul>
					<div class="bundle__buy">
						<span class="bundle__price"><?php echo esc_html( $sue_guide['price'] ); ?></span>
						<a class="btn" href="<?php echo esc_url( $sue_guide['live'] ? $sue_guide['url'] : $sue_guide['page'] . '#buy' ); ?>"><?php echo esc_html( $sue_guide['live'] ? __( 'Buy the bundle', 'shepherd-editorial' ) : __( 'Get the bundle', 'shepherd-editorial' ) ); ?></a>
					</div>
				</div>
			</article>
			<article class="store-card">
				<span class="dot-icon"><?php echo sue_icon( 'collar' ); // phpcs:ignore ?></span>
				<h3><?php esc_html_e( 'ShepherdGear', 'shepherd-editorial' ); ?></h3>
				<?php if ( $sue_open ) : ?>
					<p><?php esc_html_e( 'Shop dog gear at the ShepherdGear store. Checkout, shipping and returns are handled there.', 'shepherd-editorial' ); ?></p>
					<a class="btn btn--espresso" href="<?php echo esc_url( $sue_store ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Visit ShepherdGear', 'shepherd-editorial' ); ?><span aria-hidden="true">→</span></a>
				<?php else : ?>
					<p><?php esc_html_e( 'The ShepherdGear store is getting ready to open. Until then, use our buying guides to work out what your dog needs.', 'shepherd-editorial' ); ?></p>
					<a class="btn btn--espresso" href="<?php echo esc_url( sue_url( 'product-reviews' ) ); ?>"><?php esc_html_e( 'Read the gear guides', 'shepherd-editorial' ); ?></a>
				<?php endif; ?>
			</article>
			<article class="soon-card" id="shop-launch">
				<p class="pill-tag"><?php esc_html_e( 'Shop · Coming Soon', 'shepherd-editorial' ); ?></p>
				<h3><?php echo esc_html( $sue_open ? __( 'More Shepherd gear is on the way', 'shepherd-editorial' ) : __( 'Be first through the door', 'shepherd-editorial' ) ); ?></h3>
				<p><?php echo esc_html( $sue_open ? __( 'Leave your email and we’ll tell you when new gear arrives at ShepherdGear.', 'shepherd-editorial' ) : __( 'Leave your email and we’ll tell you the day ShepherdGear opens.', 'shepherd-editorial' ) ); ?></p>
				<?php echo sue_shortcode( 'su_newsletter', 'lead="shop-waitlist" source="home-shop" style="stacked" button="Get notified at launch"' ); // phpcs:ignore ?>
			</article>
		</div>
		<?php if ( $sue_tools ) : ?>
			<h3 class="tools-title"><?php esc_html_e( 'Four tools we’d look at first', 'shepherd-editorial' ); ?></h3>
			<ul class="product-grid">
				<?php foreach ( $sue_tools as $sue_prod ) : ?>
					<?php get_template_part( 'template-parts/cards/product', null, array( 'product' => $sue_prod ) ); ?>
				<?php endforeach; ?>
			</ul>
			<p class="note"><?php esc_html_e( 'We may earn a commission when you buy through these links, at no extra cost to you. It never changes what we recommend.', 'shepherd-editorial' ); ?> <a href="<?php echo esc_url( sue_url( 'affiliate-disclosure' ) ); ?>"><?php esc_html_e( 'How we choose', 'shepherd-editorial' ); ?></a></p>
		<?php endif; ?>
	</div>
</section>
