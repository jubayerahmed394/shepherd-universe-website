<?php
/**
 * Title: Home: The Universe Feed
 * Slug: shepherd-universe/home-feed
 * Categories: shepherd-home
 * Description: Latest stories across the magazine, with category shortcuts.
 * Inserter: true
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:group {"tagName":"section","className":"su-section su-feed su-auto-hide","backgroundColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-feed su-auto-hide has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"className":"su-section__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group su-section__head">
<!-- wp:group {"className":"su-section__titles","layout":{"type":"flow"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
<div class="wp-block-group su-section__titles"><!-- wp:paragraph {"className":"is-style-eyebrow"} --><p class="is-style-eyebrow">The Universe Feed</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Stories, facts and everyday joy</h2><!-- /wp:heading -->
<!-- wp:paragraph {"className":"su-section__intro"} --><p class="su-section__intro">Breed guides, practical advice and the moments that make life with dogs so good.</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"su-more-link"} --><p class="su-more-link"><a href="/magazine/">All stories <span aria-hidden="true">→</span></a></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:categories {"showPostCounts":false,"showEmpty":false,"className":"su-chips su-feed__chips"} /-->
<!-- wp:query {"queryId":32,"query":{"perPage":6,"pages":1,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false,"sticky":"exclude"},"align":"wide"} -->
<div class="wp-block-query alignwide">
<!-- wp:post-template {"className":"su-grid su-feed__grid","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<!-- wp:group {"className":"su-card su-card--article","layout":{"type":"default"}} -->
<div class="wp-block-group su-card su-card--article">
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","sizeSlug":"su-card","className":"su-card__media"} /-->
<!-- wp:post-terms {"term":"category","className":"su-eyebrow"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"lg"} /-->
<!-- wp:post-excerpt {"excerptLength":22} /-->
<!-- wp:group {"className":"su-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group su-meta"><!-- wp:post-date /--><!-- wp:post-time-to-read /--></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
</section>
<!-- /wp:group -->
