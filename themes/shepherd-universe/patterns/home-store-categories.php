<?php
/**
 * Title: Home: Shop by category
 * Slug: shepherd-universe/home-store-categories
 * Categories: shepherd-home
 * Description: Photo tiles for the eight store categories.
 * Inserter: true
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:group {"tagName":"section","className":"su-section su-store-cats su-requires-store","backgroundColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-store-cats su-requires-store has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"className":"su-section__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group su-section__head">
<!-- wp:group {"className":"su-section__titles","layout":{"type":"flow"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
<div class="wp-block-group su-section__titles"><!-- wp:paragraph {"className":"is-style-eyebrow"} --><p class="is-style-eyebrow">The Dog Lifestyle Shop</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Shop by category</h2><!-- /wp:heading -->
<!-- wp:paragraph {"className":"su-section__intro"} --><p class="su-section__intro">Thoughtfully chosen gear for walks, play, travel and home, with honest notes on why we picked it.</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"su-more-link"} --><p class="su-more-link"><a href="/shop/">Visit the shop <span aria-hidden="true">→</span></a></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:html -->
<div class="su-photo-tiles">
<a class="su-photo-tile" href="/shop/category/walking-gear/"><img src="<?php echo $su_img( 'cat-walking-gear' ); ?>" alt="" loading="lazy" decoding="async" width="640" height="800"><span>Walking Gear</span></a>
<a class="su-photo-tile" href="/shop/category/harnesses/"><img src="<?php echo $su_img( 'cat-harnesses' ); ?>" alt="" loading="lazy" decoding="async" width="640" height="800"><span>Harnesses</span></a>
<a class="su-photo-tile" href="/shop/category/collars-leashes/"><img src="<?php echo $su_img( 'cat-collars-leashes' ); ?>" alt="" loading="lazy" decoding="async" width="640" height="800"><span>Collars &amp; Leashes</span></a>
<a class="su-photo-tile" href="/shop/category/toys-play/"><img src="<?php echo $su_img( 'cat-toys-play' ); ?>" alt="" loading="lazy" decoding="async" width="640" height="800"><span>Toys &amp; Play</span></a>
<a class="su-photo-tile" href="/shop/category/travel-outdoor/"><img src="<?php echo $su_img( 'cat-travel-outdoor' ); ?>" alt="" loading="lazy" decoding="async" width="640" height="800"><span>Travel &amp; Outdoor</span></a>
<a class="su-photo-tile" href="/shop/category/home-comfort/"><img src="<?php echo $su_img( 'cat-home-comfort' ); ?>" alt="" loading="lazy" decoding="async" width="640" height="800"><span>Home &amp; Comfort</span></a>
<a class="su-photo-tile" href="/shop/category/apparel/"><img src="<?php echo $su_img( 'cat-apparel' ); ?>" alt="" loading="lazy" decoding="async" width="640" height="800"><span>Apparel</span></a>
<a class="su-photo-tile" href="/shop/category/grooming/"><img src="<?php echo $su_img( 'cat-grooming' ); ?>" alt="" loading="lazy" decoding="async" width="640" height="800"><span>Grooming</span></a>
</div>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
