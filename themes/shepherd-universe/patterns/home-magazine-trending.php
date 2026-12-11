<?php
/**
 * Title: Home: Trending stories
 * Slug: shepherd-universe/home-magazine-trending
 * Categories: shepherd-home
 * Description: Editor-curated list: articles tagged 'trending'. Hidden when none are tagged. (No view-count claims.)
 * Inserter: true
 */
?>
<?php
$su_trending = get_term_by( 'slug', 'trending', 'post_tag' );
$su_trending_id = $su_trending ? (int) $su_trending->term_id : -1; // -1 never matches: section hides itself.
?>
<!-- wp:group {"tagName":"section","className":"su-section su-trending su-auto-hide","backgroundColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group su-section su-trending su-auto-hide has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"className":"su-section__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group su-section__head">
<!-- wp:group {"layout":{"type":"flow"},"style":{"spacing":{"blockGap":"0.5rem"}}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-eyebrow"} --><p class="is-style-eyebrow">Editors' picks</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Trending now</h2><!-- /wp:heading --></div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:query {"queryId":12,"query":{"perPage":4,"pages":1,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false,"taxQuery":{"post_tag":[<?php echo $su_trending_id; ?>]}},"align":"wide"} -->
<div class="wp-block-query alignwide">
<!-- wp:post-template {"className":"su-trending__list","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"14rem"}} -->
<!-- wp:group {"className":"su-trending__item","layout":{"type":"flow"},"style":{"spacing":{"blockGap":"0.5rem"}}} -->
<div class="wp-block-group su-trending__item">
<!-- wp:post-terms {"term":"category","className":"su-eyebrow"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"md"} /-->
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
