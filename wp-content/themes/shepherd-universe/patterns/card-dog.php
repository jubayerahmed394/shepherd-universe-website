<?php
/**
 * Title: Dog profile card
 * Slug: shepherd-universe/card-dog
 * Categories: shepherd-cards
 * Description: Portrait card for a member's dog. Phase 5 binds it to su_dog profiles and respects each dog's visibility setting.
 * Inserter: true
 */
?>
<!-- wp:group {"className":"su-card su-card--dog","layout":{"type":"default"}} -->
<div class="wp-block-group su-card su-card--dog">
<!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"full","className":"su-card__media"} -->
<figure class="wp-block-image size-full su-card__media"><img src="<?php echo shepherd_universe_placeholder( 'portrait-a.webp' ); ?>" alt="Placeholder dog photo" style="aspect-ratio:4/5;object-fit:cover" loading="lazy" decoding="async"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3,"fontSize":"md"} --><h3 class="wp-block-heading has-md-font-size">Sample dog</h3><!-- /wp:heading -->
<!-- wp:paragraph {"className":"su-card__meta"} --><p class="su-card__meta">German Shepherd · <span class="su-badge">Sample</span></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
