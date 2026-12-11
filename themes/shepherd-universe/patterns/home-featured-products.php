<?php
/**
 * Title: Home: Featured products
 * Slug: shepherd-universe/home-featured-products
 * Categories: shepherd-home
 * Description: Featured products from the store (WooCommerce featured flag).
 * Inserter: true
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:group {"tagName":"section","className":"su-section su-products su-requires-store","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-products su-requires-store" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"className":"su-section__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group su-section__head">
<!-- wp:group {"className":"su-section__titles","layout":{"type":"flow"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
<div class="wp-block-group su-section__titles"><!-- wp:paragraph {"className":"is-style-eyebrow"} --><p class="is-style-eyebrow">Editor-selected</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Featured products</h2><!-- /wp:heading -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"su-more-link"} --><p class="su-more-link"><a href="/shop/">See all products <span aria-hidden="true">→</span></a></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:woocommerce/product-collection {"queryId":33,"query":{"perPage":4,"pages":1,"offset":0,"postType":"product","order":"asc","orderBy":"title","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":true,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[]},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"queryContextIncludes":["collection"],"align":"wide"} -->
<div class="wp-block-woocommerce-product-collection alignwide">
<!-- wp:woocommerce/product-template {"className":"su-product-grid"} -->
<!-- wp:group {"className":"su-card su-card--product","layout":{"type":"default"}} -->
<div class="wp-block-group su-card su-card--product">
<!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"single","isDescendentOfQueryLoop":true,"className":"su-card__media"} /-->
<!-- wp:shepherd/product-problem /-->
<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"md","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->
<!-- wp:post-excerpt {"excerptLength":14,"className":"su-card__excerpt","__woocommerceNamespace":"woocommerce/product-collection/product-summary"} /-->
<!-- wp:shepherd/product-problem {"part":"good"} /-->
<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true} /-->
</div>
<!-- /wp:group -->
<!-- /wp:woocommerce/product-template -->
</div>
<!-- /wp:woocommerce/product-collection -->
<!-- wp:paragraph {"className":"su-disclosure"} --><p class="su-disclosure">Shop links are affiliate links: if you buy through them, Shepherd Universe may earn a commission at no extra cost to you. <a href="/about/affiliate-disclosure/">How this works</a>. Products in this preview are demos.</p><!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
