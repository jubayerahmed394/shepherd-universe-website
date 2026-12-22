<?php
/**
 * Recommended products (WooCommerce products tagged "recommended", else featured products).
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}
$sue_products = wc_get_products( array( 'status' => 'publish', 'limit' => 4, 'tag' => array( 'recommended' ), 'orderby' => 'menu_order', 'order' => 'ASC' ) );
if ( ! $sue_products ) {
	$sue_products = wc_get_products( array( 'status' => 'publish', 'limit' => 4, 'featured' => true ) );
}
if ( ! $sue_products ) {
	return;
}
?>
<section class="section section--forest" aria-labelledby="products-title">
	<div class="container">
		<?php sue_section_head( 'products-title', __( 'Shepherd-sized gear', 'shepherd-editorial' ), __( 'Gear we <em>recommend</em>', 'shepherd-editorial' ), sue_url( 'shop' ), __( 'Visit the shop', 'shepherd-editorial' ) ); ?>
		<ul class="product-grid">
			<?php foreach ( $sue_products as $sue_prod ) : ?>
				<?php get_template_part( 'template-parts/cards/product', null, array( 'product' => $sue_prod ) ); ?>
			<?php endforeach; ?>
		</ul>
		<p class="note note--light"><?php esc_html_e( 'We may earn a commission when you buy through these links, at no extra cost to you. It never changes what we recommend.', 'shepherd-editorial' ); ?> <a href="<?php echo esc_url( sue_url( 'affiliate-disclosure' ) ); ?>"><?php esc_html_e( 'How we choose', 'shepherd-editorial' ); ?></a></p>
	</div>
</section>
