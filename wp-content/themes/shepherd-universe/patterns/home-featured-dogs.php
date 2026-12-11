<?php
/**
 * Title: Home: Featured dog profiles
 * Slug: shepherd-universe/home-featured-dogs
 * Categories: shepherd-home
 * Description: Featured public dog profiles. Currently a design-preview layout; Phase 5 connects it to su_dog profiles (public only).
 * Inserter: true
 */
?>
<!-- wp:group {"tagName":"section","className":"su-section su-dogs su-requires-community su-preview-only","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group su-section su-dogs su-requires-community su-preview-only" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"className":"su-section__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group su-section__head">
<!-- wp:group {"layout":{"type":"flow"},"style":{"spacing":{"blockGap":"0.5rem"}}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} --><p class="is-style-eyebrow">Meet the pack</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Featured dogs</h2><!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"su-more-link"} --><p class="su-more-link"><a href="/community/dogs/">All dog profiles <span aria-hidden="true">→</span></a></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"su-grid","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"12rem"}} -->
<div class="wp-block-group su-grid">
<!-- wp:pattern {"slug":"shepherd-universe/card-dog"} /-->
<!-- wp:pattern {"slug":"shepherd-universe/card-dog"} /-->
<!-- wp:pattern {"slug":"shepherd-universe/card-dog"} /-->
<!-- wp:pattern {"slug":"shepherd-universe/card-dog"} /-->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
