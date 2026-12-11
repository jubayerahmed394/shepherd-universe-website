<?php
/**
 * Title: Directory listing card
 * Slug: shepherd-universe/card-directory
 * Categories: shepherd-cards
 * Description: Card for a pet-service listing. Status is "Listed" unless staff have actually verified the business — never "Verified" by default.
 * Inserter: true
 */
?>
<!-- wp:group {"className":"su-card su-card--directory","layout":{"type":"default"}} -->
<div class="wp-block-group su-card su-card--directory">
<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","className":"su-card__media"} -->
<figure class="wp-block-image size-full su-card__media"><img src="<?php echo shepherd_universe_placeholder( 'card-b.webp' ); ?>" alt="Placeholder business image" style="aspect-ratio:3/2;object-fit:cover" loading="lazy" decoding="async"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"su-eyebrow"} --><p class="su-eyebrow">Dog Trainers</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"md"} --><h3 class="wp-block-heading has-md-font-size">Sample business name</h3><!-- /wp:heading -->
<!-- wp:paragraph {"className":"su-card__meta"} --><p class="su-card__meta">City, Country · <span class="su-status su-status--listed">Listed</span> <span class="su-badge">Sample</span></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
