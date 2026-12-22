<?php
/**
 * Product card (WooCommerce product).
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

/** @var WC_Product $sue_prod */
$sue_prod  = $args['product'];
$sue_cats  = wc_get_product_category_list( $sue_prod->get_id(), ', ' );
$sue_label = get_post_meta( $sue_prod->get_id(), '_su_badge', true );
$sue_url   = $sue_prod->is_type( 'external' ) ? $sue_prod->get_product_url() : $sue_prod->get_permalink();
?>
<li class="product-card">
	<a class="product-card__media" href="<?php echo esc_url( $sue_prod->get_permalink() ); ?>" tabindex="-1" aria-hidden="true">
		<?php echo $sue_prod->get_image( 'sue-square', array( 'loading' => 'lazy' ) ); // phpcs:ignore ?>
		<?php if ( $sue_label ) : ?><span class="badge"><?php echo esc_html( $sue_label ); ?></span><?php endif; ?>
	</a>
	<div class="product-card__body">
		<?php if ( $sue_cats ) : ?><p class="product-card__cat"><?php echo wp_strip_all_tags( $sue_cats ); // phpcs:ignore ?></p><?php endif; ?>
		<h3 class="product-card__title"><a href="<?php echo esc_url( $sue_prod->get_permalink() ); ?>"><?php echo esc_html( $sue_prod->get_name() ); ?></a></h3>
		<p class="product-card__text"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $sue_prod->get_short_description() ), 16 ) ); ?></p>
		<div class="product-card__foot">
			<?php if ( $sue_prod->get_price() ) : ?><span class="product-card__price"><?php echo wp_kses_post( $sue_prod->get_price_html() ); ?></span><?php endif; ?>
			<a class="link-arrow" href="<?php echo esc_url( $sue_url ); ?>"<?php echo ( $sue_prod->is_type( 'external' ) && false !== strpos( $sue_url, '/go/' ) ) ? ' rel="sponsored nofollow"' : ''; ?>><?php echo esc_html( $sue_prod->is_type( 'external' ) ? $sue_prod->get_button_text() : __( 'View', 'shepherd-editorial' ) ); ?><span aria-hidden="true">→</span></a>
		</div>
	</div>
</li>
