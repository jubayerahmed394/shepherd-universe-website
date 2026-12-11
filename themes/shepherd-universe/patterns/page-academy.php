<?php
/**
 * Title: Page: Dog Academy
 * Slug: shepherd-universe/page-academy
 * Categories: shepherd-home
 * Description: Academy landing (interface prototype until Tutor LMS is connected in Phase 6).
 * Inserter: false
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:html -->
<section class="su-split-hero">
	<div class="su-split-hero__text">
		<p class="is-style-eyebrow">Dog Academy</p>
		<h1 class="su-split-hero__title">Learn together, <em class="su-serif-accent">step by step.</em></h1>
		<p class="is-style-standfirst su-split-hero__standfirst">Structured, reward-based courses on training, behaviour, puppy life and everyday care, designed to fit around real life with your dog.</p>
		<div class="su-split-hero__actions"><a class="su-btn su-btn--accent" href="/academy/courses/">Browse courses</a><a class="su-btn su-btn--ghost" href="#how">How it works</a></div>
		<nav class="su-anchor-nav" aria-label="Academy topics"><a href="/academy/topic/puppy-foundations/">Puppy Foundations</a><a href="/academy/topic/basic-obedience/">Basic Obedience</a><a href="/academy/topic/advanced-training/">Advanced Training</a><a href="/academy/topic/german-shepherd/">German Shepherds</a></nav>
	</div>
	<div class="su-split-hero__media"><img src="<?php echo $su_img( 'academy-hero' ); ?>" alt="" fetchpriority="high" decoding="async"></div>
</section>
<!-- /wp:html -->
<!-- wp:group {"tagName":"section","className":"su-section su-academy-page","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-academy-page" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:shepherd/course-topics /-->
<!-- wp:shepherd/course-grid {"count":12} /-->
<!-- wp:paragraph {"className":"su-more-link"} --><p class="su-more-link"><a href="/academy/courses/">All courses <span aria-hidden="true">→</span></a></p><!-- /wp:paragraph -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"su-section su-how","backgroundColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-how has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:html -->
<div class="su-section__head" id="how"><div class="su-section__titles"><p class="is-style-eyebrow">How it works</p><h2>Learning that fits your life</h2></div></div>
<!-- /wp:html -->
<!-- wp:html -->
<ol class="su-steps"><li><span>01</span><h3>Choose a course</h3><p>Pick a topic that fits your dog and your goals.</p></li><li><span>02</span><h3>Opening in stages</h3><p>Courses are in development. Each one opens when its lessons are written and reviewed.</p></li><li><span>03</span><h3>Learn at your pace</h3><p>Short lessons and practical exercises you can fit around everyday life with your dog.</p></li></ol>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
