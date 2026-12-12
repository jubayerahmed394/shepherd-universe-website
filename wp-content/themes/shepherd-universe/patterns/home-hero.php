<?php
/**
 * Title: Home: Hero
 * Slug: shepherd-universe/home-hero
 * Categories: shepherd-home
 * Description: Cinematic hero with the brand headline and the six divisions.
 * Inserter: true
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:cover {"url":"<?php echo $su_img( 'hero-2400' ); ?>","dimRatio":0,"minHeight":88,"minHeightUnit":"vh","contentPosition":"bottom left","isDark":true,"className":"su-hero","layout":{"type":"constrained","contentSize":"1320px"}} -->
<div class="wp-block-cover is-dark has-custom-content-position is-position-bottom-left su-hero" style="min-height:88vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo $su_img( 'hero-2400' ); ?>" srcset="<?php echo $su_img( 'hero-800' ); ?> 800w, <?php echo $su_img( 'hero-1400' ); ?> 1400w, <?php echo $su_img( 'hero-2400' ); ?> 2400w" sizes="100vw" data-object-fit="cover" fetchpriority="high"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim su-hero__scrim"></span><div class="wp-block-cover__inner-container">
<!-- wp:group {"className":"su-hero__content","layout":{"type":"constrained","contentSize":"700px","justifyContent":"left"}} -->
<div class="wp-block-group su-hero__content">
<!-- wp:heading {"level":1,"textColor":"white","fontSize":"display"} --><h1 class="wp-block-heading has-white-color has-text-color has-display-font-size">Life With Dogs. Stories Worth Sharing.</h1><!-- /wp:heading -->
<!-- wp:paragraph {"className":"is-style-standfirst","textColor":"cream","fontSize":"lg"} --><p class="is-style-standfirst has-cream-color has-text-color has-lg-font-size">Discover expert guidance, remarkable dog stories, trusted products and a community built around the dogs we love.</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"is-style-accent"} --><div class="wp-block-button is-style-accent"><a class="wp-block-button__link wp-element-button" href="/magazine/">Explore Stories</a></div><!-- /wp:button -->
<!-- wp:button {"className":"is-style-ghost-light"} --><div class="wp-block-button is-style-ghost-light"><a class="wp-block-button__link wp-element-button" href="/shop/">Discover Products</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:html -->
<nav class="su-hero__divisions" aria-label="Shepherd Universe divisions">
	<a href="/magazine/">Dog Magazine</a>
	<a href="/films/">Films</a>
	<a href="/shop/">Shop</a>
	<a href="/community/">Community</a>
	<a href="/academy/">Dog Academy</a>
	<a href="/directory/">Pet Directory</a>
	<a href="/partners/">Partnerships</a>
</nav>
<!-- /wp:html -->
</div></div>
<!-- /wp:cover -->
