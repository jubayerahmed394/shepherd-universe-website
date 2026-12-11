<?php
/**
 * Title: Home: Dog Academy
 * Slug: shepherd-universe/home-academy
 * Categories: shepherd-home
 * Description: Academy highlights. Sample courses are labelled until real courses are published.
 * Inserter: true
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:group {"tagName":"section","className":"su-section su-academy su-requires-academy","backgroundColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-academy su-requires-academy has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"className":"su-section__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group su-section__head">
<!-- wp:group {"className":"su-section__titles","layout":{"type":"flow"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
<div class="wp-block-group su-section__titles"><!-- wp:paragraph {"className":"is-style-eyebrow"} --><p class="is-style-eyebrow">Dog Academy</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Learn together, one step at a time</h2><!-- /wp:heading -->
<!-- wp:paragraph {"className":"su-section__intro"} --><p class="su-section__intro">Structured, reward-based courses on training, behaviour, puppy life and everyday care. Health topics are general education, not a substitute for your veterinarian.</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:paragraph {"className":"su-more-link"} --><p class="su-more-link"><a href="/academy/">Browse the Academy <span aria-hidden="true">→</span></a></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:html -->
<div class="su-course-grid">
<article class="su-card su-card--course"><img class="su-card__img" src="<?php echo $su_img( 'course-puppy' ); ?>" alt="" loading="lazy" decoding="async" width="900" height="600"><p class="su-eyebrow">Puppy Guides</p><h3 class="su-card__title">Puppy Foundations</h3><p class="su-card__meta">6 lessons · <span class="su-badge">Sample course</span></p></article>
<article class="su-card su-card--course"><img class="su-card__img" src="<?php echo $su_img( 'course-walking' ); ?>" alt="" loading="lazy" decoding="async" width="900" height="600"><p class="su-eyebrow">Training</p><h3 class="su-card__title">Calm, Loose-Lead Walking</h3><p class="su-card__meta">5 lessons · <span class="su-badge">Sample course</span></p></article>
<article class="su-card su-card--course"><img class="su-card__img" src="<?php echo $su_img( 'course-body' ); ?>" alt="" loading="lazy" decoding="async" width="900" height="600"><p class="su-eyebrow">Behaviour</p><h3 class="su-card__title">Reading Your Dog’s Body Language</h3><p class="su-card__meta">4 lessons · <span class="su-badge">Sample course</span></p></article>
</div>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
