<?php
/**
 * Title: Page: Pet Directory
 * Slug: shepherd-universe/page-directory
 * Categories: shepherd-home
 * Description: Directory landing (interface prototype until GeoDirectory is connected in Phase 7).
 * Inserter: false
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:html -->
<section class="su-dir-hero"><img class="su-dir-hero__img" src="<?php echo $su_img( 'directory-hero' ); ?>" alt="" fetchpriority="high" decoding="async"><div class="su-dir-hero__inner"><p class="is-style-eyebrow">Pet Directory</p><h1 class="su-dir-hero__title">Find trusted care for your dog.</h1><p class="is-style-standfirst">Trainers, groomers, vets, boarding, walkers, rescues and pet-friendly places across the United States, United Kingdom, Canada and Australia.</p></div></section>
<!-- /wp:html -->
<!-- wp:group {"tagName":"section","className":"su-section su-directory-page","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-directory-page" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:shepherd/directory-search {"count":24} /-->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"su-section su-verify-band","backgroundColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-verify-band has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:html -->
<div class="su-verify"><div><p class="is-style-eyebrow">Trust &amp; verification</p><h2>Listed or Verified: always honest.</h2><p>Every listing is reviewed before it appears. The <span class="su-status">Listed</span> badge means a business has passed our basic review. <span class="su-status su-status--verified">Verified</span> appears only after our team has confirmed its details. We never mark a business as verified automatically.</p></div><div class="su-verify__cta"><h3>Run a pet business?</h3><p>Listing submissions open soon.</p><a class="su-btn su-btn--accent" href="/community/join/">Register interest</a></div></div>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
