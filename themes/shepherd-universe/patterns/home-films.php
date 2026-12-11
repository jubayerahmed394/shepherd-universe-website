<?php
/**
 * Title: Home: Video storytelling
 * Slug: shepherd-universe/home-films
 * Categories: shepherd-home
 * Description: Concept band for future original video series. Preview only: shows planned series, never fake videos.
 * Inserter: true
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:group {"tagName":"section","className":"su-section su-films su-preview-only","backgroundColor":"navy","textColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-films su-preview-only has-navy-background-color has-background has-cream-color has-text-color" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"className":"su-section__head","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group su-section__head">
<!-- wp:group {"className":"su-section__titles","layout":{"type":"flow"},"style":{"spacing":{"blockGap":"0.75rem"}}} -->
<div class="wp-block-group su-section__titles"><!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"gold"} --><p class="is-style-eyebrow has-gold-color has-text-color">Shepherd Universe Films</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"textColor":"white"} --><h2 class="wp-block-heading has-white-color has-text-color">Stories worth watching. Coming soon.</h2><!-- /wp:heading -->
<!-- wp:paragraph {"className":"su-section__intro"} --><p class="su-section__intro">We are developing original video series about working dogs, rescue journeys and life with a new puppy. Nothing to play yet: here is what is in development.</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"su-films__grid","layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"15rem"}} -->
<div class="wp-block-group su-films__grid">
<!-- wp:html -->
<article class="su-film"><img src="<?php echo $su_img( 'film-work' ); ?>" alt="" loading="lazy" decoding="async" width="720" height="900"><div class="su-film__body"><p class="su-film__label">Planned series</p><h3 class="su-film__title">Born to Work</h3><p class="su-film__text">Herding, search and rescue, sled teams: the dogs who love a job.</p></div></article>
<!-- /wp:html -->
<!-- wp:html -->
<article class="su-film"><img src="<?php echo $su_img( 'film-rescue' ); ?>" alt="" loading="lazy" decoding="async" width="720" height="900"><div class="su-film__body"><p class="su-film__label">Planned series</p><h3 class="su-film__title">Second Chances</h3><p class="su-film__text">Following rescue dogs from shelter to sofa, at their own pace.</p></div></article>
<!-- /wp:html -->
<!-- wp:html -->
<article class="su-film"><img src="<?php echo $su_img( 'film-puppy' ); ?>" alt="" loading="lazy" decoding="async" width="720" height="900"><div class="su-film__body"><p class="su-film__label">Planned series</p><h3 class="su-film__title">The First Year</h3><p class="su-film__text">Real puppy milestones, from first night home to first birthday.</p></div></article>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
