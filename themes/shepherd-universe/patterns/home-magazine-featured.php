<?php
/**
 * Title: Home: Featured magazine articles
 * Slug: shepherd-universe/home-magazine-featured
 * Categories: shepherd-home
 * Description: Latest three articles, lead story large. Hidden automatically when there are no published articles.
 * Inserter: true
 */
?>
<!-- wp:group {"tagName":"section","className":"su-section su-mag-featured su-auto-hide","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group su-section su-mag-featured su-auto-hide" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"className":"su-section__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group su-section__head">
<!-- wp:group {"layout":{"type":"flow"},"style":{"spacing":{"blockGap":"0.5rem"}}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} --><p class="is-style-eyebrow">Dog Magazine</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Featured stories</h2><!-- /wp:heading --></div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"su-more-link"} --><p class="su-more-link"><a href="/magazine/">All stories <span aria-hidden="true">→</span></a></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":1,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false,"sticky":""},"align":"wide"} -->
<div class="wp-block-query alignwide">
<!-- wp:post-template {"className":"su-grid su-grid--feature","layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"className":"su-card su-card--article","layout":{"type":"default"}} -->
<div class="wp-block-group su-card su-card--article">
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"su-card","className":"su-card__media"} /-->
<!-- wp:post-terms {"term":"category","className":"su-eyebrow"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"lg"} /-->
<!-- wp:post-excerpt {"excerptLength":24} /-->
<!-- wp:group {"className":"su-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group su-meta"><!-- wp:post-author-name /--><!-- wp:post-date /--><!-- wp:post-time-to-read /--></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
</section>
<!-- /wp:group -->
