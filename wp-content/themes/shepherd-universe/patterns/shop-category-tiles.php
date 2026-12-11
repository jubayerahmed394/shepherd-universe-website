<?php
/**
 * Title: Shop category photo tiles
 * Slug: shepherd-universe/shop-category-tiles
 * Categories: shepherd-cards
 * Inserter: true
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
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
