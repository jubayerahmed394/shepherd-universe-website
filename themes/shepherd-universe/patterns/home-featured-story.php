<?php
/**
 * Title: Home: Featured dog story
 * Slug: shepherd-universe/home-featured-story
 * Categories: shepherd-home
 * Description: The editor-chosen featured (sticky) article, presented large.
 * Inserter: true
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:group {"tagName":"section","className":"su-section su-featured su-auto-hide","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-featured su-auto-hide" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
<!-- wp:group {"className":"su-featured-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group su-featured-wrap">
<!-- wp:query {"queryId":31,"query":{"perPage":1,"pages":1,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false,"sticky":"only"},"align":"wide"} -->
<div class="wp-block-query alignwide">
<!-- wp:post-template {"className":"su-featured__list","layout":{"type":"default"}} -->
<!-- wp:group {"className":"su-featured__card","layout":{"type":"default"}} -->
<div class="wp-block-group su-featured__card">
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","sizeSlug":"large","className":"su-featured__media"} /-->
<!-- wp:group {"className":"su-featured__body","layout":{"type":"flow"}} -->
<div class="wp-block-group su-featured__body">
<!-- wp:paragraph {"className":"is-style-eyebrow"} --><p class="is-style-eyebrow">Featured story</p><!-- /wp:paragraph -->
<!-- wp:post-title {"isLink":true,"level":2,"fontSize":"xxl"} /-->
<!-- wp:post-excerpt {"className":"su-featured__dek"} /-->
<!-- wp:group {"className":"su-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group su-meta"><!-- wp:post-terms {"term":"category"} /--><!-- wp:post-date /--><!-- wp:post-time-to-read /--></div>
<!-- /wp:group -->
<!-- wp:read-more {"content":"Read the story","className":"su-read-more"} /-->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
<!-- wp:group {"tagName":"aside","className":"su-featured__aside","layout":{"type":"default"}} -->
<aside class="wp-block-group su-featured__aside"><!-- wp:heading {"level":2,"className":"su-trend__heading"} --><h2 class="wp-block-heading su-trend__heading">Trending stories</h2><!-- /wp:heading --><!-- wp:shepherd/trending {"count":5} /--></aside>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
