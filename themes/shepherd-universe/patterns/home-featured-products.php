<?php
/**
 * Title: Home: Featured products
 * Slug: shepherd-universe/home-featured-products
 * Categories: shepherd-home
 * Description: Featured products. Currently a design-preview layout with sample cards; Phase 4 connects it to WooCommerce.
 * Inserter: true
 */
?>
<!-- wp:group {"tagName":"section","className":"su-section su-products su-requires-store su-preview-only","backgroundColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group su-section su-products su-requires-store su-preview-only has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"className":"su-section__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group su-section__head">
<!-- wp:group {"layout":{"type":"flow"},"style":{"spacing":{"blockGap":"0.5rem"}}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} --><p class="is-style-eyebrow">Editor-selected</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Featured products</h2><!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"su-more-link"} --><p class="su-more-link"><a href="/shop/">See all products <span aria-hidden="true">→</span></a></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"su-grid","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"13rem"}} -->
<div class="wp-block-group su-grid">
<!-- wp:pattern {"slug":"shepherd-universe/card-product"} /-->
<!-- wp:pattern {"slug":"shepherd-universe/card-product"} /-->
<!-- wp:pattern {"slug":"shepherd-universe/card-product"} /-->
<!-- wp:pattern {"slug":"shepherd-universe/card-product"} /-->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"su-disclosure"} --><p class="su-disclosure">Some links in our store are affiliate links: if you buy through them, Shepherd Universe may earn a commission at no extra cost to you. <a href="/about/affiliate-disclosure/">How this works</a>.</p><!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
