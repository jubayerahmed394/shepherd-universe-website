<?php
/**
 * Title: Home: Pet Directory
 * Slug: shepherd-universe/home-directory
 * Categories: shepherd-home
 * Description: Directory discovery: finder plus service categories.
 * Inserter: true
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:group {"tagName":"section","className":"su-section su-directory su-requires-directory","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-directory su-requires-directory" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"className":"su-section__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group su-section__head">
<!-- wp:group {"className":"su-section__titles","layout":{"type":"flow"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
<div class="wp-block-group su-section__titles"><!-- wp:paragraph {"className":"is-style-eyebrow"} --><p class="is-style-eyebrow">Pet Directory</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Discover trusted pet services</h2><!-- /wp:heading -->
<!-- wp:paragraph {"className":"su-section__intro"} --><p class="su-section__intro">Trainers, groomers, vets, boarding, walkers and responsible breeders across the US, UK, Canada and Australia. Every listing is reviewed before it appears.</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"su-more-link"} --><p class="su-more-link"><a href="/directory/">Open the directory <span aria-hidden="true">→</span></a></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:pattern {"slug":"shepherd-universe/directory-finder"} /-->
<!-- wp:html -->
<div class="su-services">
<a class="su-service" href="/directory/?category=trainers"><img src="<?php echo $su_img( 'dir-trainer' ); ?>" alt="" loading="lazy" decoding="async" width="720" height="480"><span>Trainers</span></a>
<a class="su-service" href="/directory/?category=groomers"><img src="<?php echo $su_img( 'dir-groomer' ); ?>" alt="" loading="lazy" decoding="async" width="720" height="480"><span>Groomers</span></a>
<a class="su-service" href="/directory/?category=vets"><img src="<?php echo $su_img( 'dir-vet' ); ?>" alt="" loading="lazy" decoding="async" width="720" height="480"><span>Veterinary Clinics</span></a>
<a class="su-service" href="/directory/?category=boarding"><img src="<?php echo $su_img( 'dir-boarding' ); ?>" alt="" loading="lazy" decoding="async" width="720" height="480"><span>Boarding</span></a>
<a class="su-service" href="/directory/?category=walking"><img src="<?php echo $su_img( 'dir-walker' ); ?>" alt="" loading="lazy" decoding="async" width="720" height="480"><span>Dog Walking</span></a>
<a class="su-service" href="/directory/?category=breeders"><img src="<?php echo $su_img( 'dir-breeder' ); ?>" alt="" loading="lazy" decoding="async" width="720" height="480"><span>Breeders</span></a>
</div>
<!-- /wp:html -->
<!-- wp:paragraph {"className":"su-note","fontSize":"sm"} --><p class="su-note has-sm-font-size">A business is marked <strong>Verified</strong> only after our team has checked its details, never automatically.</p><!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
