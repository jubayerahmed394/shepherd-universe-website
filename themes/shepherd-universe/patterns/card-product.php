<?php
/**
 * Title: Product card (affiliate)
 * Slug: shepherd-universe/card-product
 * Categories: shepherd-cards
 * Description: Catalogue card for an affiliate product. Shows the retailer and an outbound "View at retailer" action; no ratings or prices that can go stale. Phase 4 binds it to WooCommerce data.
 * Inserter: true
 */
?>
<!-- wp:group {"className":"su-card su-card--product","layout":{"type":"default"}} -->
<div class="wp-block-group su-card su-card--product">
<!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"full","className":"su-card__media"} -->
<figure class="wp-block-image size-full su-card__media"><img src="<?php echo shepherd_universe_placeholder( 'square-a.webp' ); ?>" alt="Placeholder product image" style="aspect-ratio:1;object-fit:cover" loading="lazy" decoding="async"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"su-eyebrow"} --><p class="su-eyebrow">Retailer name</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"md"} --><h3 class="wp-block-heading has-md-font-size">Sample product name</h3><!-- /wp:heading -->
<!-- wp:paragraph {"className":"su-card__note"} --><p class="su-card__note"><span class="su-badge">Sample</span> <span class="su-affiliate-flag">Affiliate link</span></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
