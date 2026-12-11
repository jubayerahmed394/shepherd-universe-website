<?php
/**
 * Title: Home: My Dog profiles
 * Slug: shepherd-universe/home-featured-dogs
 * Categories: shepherd-home
 * Description: Public dog profiles created by members.
 * Inserter: true
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:group {"tagName":"section","className":"su-section su-dogs su-requires-community","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-dogs su-requires-community" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"className":"su-section__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group su-section__head">
<!-- wp:group {"className":"su-section__titles","layout":{"type":"flow"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
<div class="wp-block-group su-section__titles"><!-- wp:paragraph {"className":"is-style-eyebrow"} --><p class="is-style-eyebrow">My Dog profiles</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Meet the dogs of Shepherd Universe</h2><!-- /wp:heading -->
<!-- wp:paragraph {"className":"su-section__intro"} --><p class="su-section__intro">Every member can create a profile for each of their dogs, and choose exactly who sees it.</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"su-more-link"} --><p class="su-more-link"><a href="/community/dogs/">All dog profiles <span aria-hidden="true">→</span></a></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:shepherd/dog-grid {"count":4} /-->
<!-- wp:buttons {"className":"su-dogs__cta"} --><div class="wp-block-buttons su-dogs__cta"><!-- wp:button {"className":"is-style-ghost"} --><div class="wp-block-button is-style-ghost"><a class="wp-block-button__link wp-element-button" href="/community/join/">Create your dog’s profile</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</section>
<!-- /wp:group -->
