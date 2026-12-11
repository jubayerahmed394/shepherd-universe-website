<?php
/**
 * Title: Home: Hero
 * Slug: shepherd-universe/home-hero
 * Categories: shepherd-home
 * Description: Full-bleed hero with the brand headline. Replace the placeholder with an owner-supplied photograph.
 * Inserter: true
 */
?>
<!-- wp:cover {"url":"<?php echo shepherd_universe_placeholder( 'hero.webp' ); ?>","dimRatio":50,"overlayColor":"navy","minHeight":78,"minHeightUnit":"vh","contentPosition":"bottom left","isDark":true,"className":"su-hero","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<div class="wp-block-cover is-dark has-custom-content-position is-position-bottom-left su-hero" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80);min-height:78vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo shepherd_universe_placeholder( 'hero.webp' ); ?>" data-object-fit="cover" fetchpriority="high"/><span aria-hidden="true" class="wp-block-cover__background has-navy-background-color has-background-dim-50 has-background-dim"></span><div class="wp-block-cover__inner-container">
<!-- wp:group {"className":"su-hero__content","layout":{"type":"constrained","contentSize":"760px","justifyContent":"left"}} -->
<div class="wp-block-group su-hero__content">
<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"gold"} --><p class="is-style-eyebrow has-gold-color has-text-color">Shepherd Universe</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":1,"textColor":"white","fontSize":"display"} --><h1 class="wp-block-heading has-white-color has-text-color has-display-font-size">A Universe Built Around <em class="su-serif-accent">Dogs.</em></h1><!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-standfirst","textColor":"cream","fontSize":"lg"} --><p class="is-style-standfirst has-cream-color has-text-color has-lg-font-size">Stories, products, learning and community for people who share their lives with dogs — with the German Shepherd at heart and every breed welcome.</p><!-- /wp:paragraph -->
<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}}} -->
<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--40)"><!-- wp:button {"className":"is-style-accent"} --><div class="wp-block-button is-style-accent"><a class="wp-block-button__link wp-element-button" href="/magazine/">Read the Magazine</a></div><!-- /wp:button -->
<!-- wp:button {"className":"is-style-ghost-light"} --><div class="wp-block-button is-style-ghost-light"><a class="wp-block-button__link wp-element-button" href="/about/">About Shepherd Universe</a></div><!-- /wp:button --></div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div></div>
<!-- /wp:cover -->
