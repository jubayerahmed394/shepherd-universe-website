<?php
/**
 * Title: Course card
 * Slug: shepherd-universe/card-course
 * Categories: shepherd-cards
 * Description: Card for an Academy course. Phase 6 binds it to Tutor LMS courses.
 * Inserter: true
 */
?>
<!-- wp:group {"className":"su-card su-card--course","layout":{"type":"default"}} -->
<div class="wp-block-group su-card su-card--course">
<!-- wp:image {"aspectRatio":"3/2","scale":"cover","sizeSlug":"full","className":"su-card__media"} -->
<figure class="wp-block-image size-full su-card__media"><img src="<?php echo shepherd_universe_placeholder( 'card-c.webp' ); ?>" alt="Placeholder course image" style="aspect-ratio:3/2;object-fit:cover" loading="lazy" decoding="async"/></figure>
<!-- /wp:image -->
<!-- wp:paragraph {"className":"su-eyebrow"} --><p class="su-eyebrow">Puppy Training · Beginner</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":3,"fontSize":"md"} --><h3 class="wp-block-heading has-md-font-size">Sample course title</h3><!-- /wp:heading -->
<!-- wp:paragraph {"className":"su-card__meta"} --><p class="su-card__meta">Instructor name · <span class="su-badge">Sample</span></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
