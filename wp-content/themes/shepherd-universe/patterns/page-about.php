<?php
/**
 * Title: Page: About
 * Slug: shepherd-universe/page-about
 * Categories: shepherd-home
 * Description: About Shepherd Universe.
 * Inserter: false
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:html -->
<section class="su-about-hero"><img src="<?php echo $su_img( 'about' ); ?>" alt="" fetchpriority="high" decoding="async"><div class="su-about-hero__inner"><p class="is-style-eyebrow">About us</p><h1>A universe built around dogs.</h1></div></section>
<!-- /wp:html -->
<!-- wp:group {"tagName":"section","className":"su-section su-about-band","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1100px"}} -->
<section class="wp-block-group su-section su-about-band" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:html -->
<div class="su-about-intro"><p class="is-style-standfirst su-about-lede">Shepherd Universe is a global home for dog lovers, owners, professionals and pet brands, bringing together a magazine, a shop, a community, an academy, a pet directory and brand partnerships under one roof.</p><div class="su-about-copy"><p>We started with a simple belief: every dog has a story, and every owner deserves trustworthy information, good products and a kind community. German Shepherds are our flagship breed and our first love, but every breed, and every mixed breed, is welcome here.</p><p>We are building Shepherd Universe for dog people in the United States, the United Kingdom, Canada and Australia first, with more to come.</p></div></div>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"su-section su-what","backgroundColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-what has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:html -->
<div class="su-section__head"><div class="su-section__titles"><p class="is-style-eyebrow">What we do</p><h2>Six ways into one universe</h2></div></div>
<!-- /wp:html -->
<!-- wp:html -->
<ul class="su-opps"><li><span>01</span><h3><a href="/magazine/">Dog Magazine</a></h3><p>Original, sourced stories and guides.</p></li><li><span>02</span><h3><a href="/shop/">Shop</a></h3><p>Thoughtfully chosen gear with honest notes.</p></li><li><span>03</span><h3><a href="/community/">Community</a></h3><p>Profiles, stories and groups for owners and their dogs.</p></li><li><span>04</span><h3><a href="/academy/">Dog Academy</a></h3><p>Structured, reward-based learning.</p></li><li><span>05</span><h3><a href="/directory/">Pet Directory</a></h3><p>Trusted, reviewed pet services.</p></li><li><span>06</span><h3><a href="/partners/">Brand Partnerships</a></h3><p>Transparent collaborations with pet brands.</p></li></ul>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"su-section su-principles-band","backgroundColor":"navy","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-principles-band has-navy-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:html -->
<div class="su-principles"><div><p class="is-style-eyebrow">Our standards</p><h2>Honest, careful, dog-first.</h2><p><a class="su-light-link" href="/about/editorial-policy/">Read our editorial policy</a></p></div><ul class="su-ticks su-ticks--dark"><li>Original content, attributed and dated, with sources</li><li>No fabricated reviews, statistics or testimonials</li><li>Sponsored content and affiliate links clearly labelled</li><li>No unsupported veterinary or medical claims</li></ul></div>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
