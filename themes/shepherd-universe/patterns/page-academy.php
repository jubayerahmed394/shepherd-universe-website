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
		<div class="su-split-hero__actions"><a class="su-btn su-btn--accent" href="#training">Browse courses</a><a class="su-btn su-btn--ghost" href="#how">How it works</a></div>
		<nav class="su-anchor-nav" aria-label="Academy topics"><a href="#training">Training</a><a href="#behaviour">Behaviour</a><a href="#puppy">Puppy Guides</a><a href="#care">Care &amp; Education</a></nav>
	</div>
	<div class="su-split-hero__media"><img src="<?php echo $su_img( 'academy-hero' ); ?>" alt="" fetchpriority="high" decoding="async"></div>
</section>
<!-- /wp:html -->
<!-- wp:group {"tagName":"section","className":"su-section su-academy-page","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-academy-page" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:html -->
<p class="su-prototype-note"><strong>Interface prototype.</strong> Courses shown are sample outlines to demonstrate the layout. Real courses, instructors, lessons, quizzes and progress tracking arrive with Tutor LMS in Phase 6. Course content will be developed with qualified professionals; health topics are general education, not veterinary advice.</p>
<!-- /wp:html -->
<!-- wp:html -->
<div class="su-section__head" id="training"><div class="su-section__titles"><p class="is-style-eyebrow">Training</p><h2>Everyday skills</h2></div></div>
<!-- /wp:html -->
<!-- wp:html -->
<div class="su-course-grid"><article class="su-card su-card--course"><img class="su-card__img" src="<?php echo $su_img( 'course-walking' ); ?>" alt="" loading="lazy" decoding="async" width="900" height="600"><p class="su-eyebrow">Training · Beginner</p><h3 class="su-card__title">Calm, Loose-Lead Walking</h3><p class="su-card__excerpt">Turn pulling into pleasant walks with clear, kind techniques.</p><p class="su-card__meta">5 lessons · <span class="su-badge">Sample course</span></p></article><article class="su-card su-card--course"><img class="su-card__img" src="<?php echo $su_img( 'course-recall' ); ?>" alt="" loading="lazy" decoding="async" width="900" height="600"><p class="su-eyebrow">Training · Beginner</p><h3 class="su-card__title">Recall That Works</h3><p class="su-card__excerpt">Build a reliable come-when-called, from home to the park.</p><p class="su-card__meta">6 lessons · <span class="su-badge">Sample course</span></p></article></div>
<!-- /wp:html -->
<!-- wp:html -->
<div class="su-section__head" id="behaviour"><div class="su-section__titles"><p class="is-style-eyebrow">Behaviour</p><h2>Understand your dog</h2></div></div>
<!-- /wp:html -->
<!-- wp:html -->
<div class="su-course-grid"><article class="su-card su-card--course"><img class="su-card__img" src="<?php echo $su_img( 'course-body' ); ?>" alt="" loading="lazy" decoding="async" width="900" height="600"><p class="su-eyebrow">Behaviour · All levels</p><h3 class="su-card__title">Reading Your Dog’s Body Language</h3><p class="su-card__excerpt">Learn the signals dogs use to communicate comfort and stress.</p><p class="su-card__meta">4 lessons · <span class="su-badge">Sample course</span></p></article></div>
<!-- /wp:html -->
<!-- wp:html -->
<div class="su-section__head" id="puppy"><div class="su-section__titles"><p class="is-style-eyebrow">Puppy Guides</p><h2>A confident start</h2></div></div>
<!-- /wp:html -->
<!-- wp:html -->
<div class="su-course-grid"><article class="su-card su-card--course"><img class="su-card__img" src="<?php echo $su_img( 'course-puppy' ); ?>" alt="" loading="lazy" decoding="async" width="900" height="600"><p class="su-eyebrow">Puppy Guides · Beginner</p><h3 class="su-card__title">Puppy Foundations</h3><p class="su-card__excerpt">Routines, socialisation and first training games for new puppies.</p><p class="su-card__meta">6 lessons · <span class="su-badge">Sample course</span></p></article></div>
<!-- /wp:html -->
<!-- wp:html -->
<div class="su-section__head" id="care"><div class="su-section__titles"><p class="is-style-eyebrow">Care &amp; Education</p><h2>Responsible ownership</h2></div></div>
<!-- /wp:html -->
<!-- wp:html -->
<div class="su-course-grid"><article class="su-card su-card--course"><img class="su-card__img" src="<?php echo $su_img( 'course-senior' ); ?>" alt="" loading="lazy" decoding="async" width="900" height="600"><p class="su-eyebrow">Care · All levels</p><h3 class="su-card__title">Caring for Your Senior Dog</h3><p class="su-card__excerpt">Comfort, enrichment and routines for the later years.</p><p class="su-card__meta">4 lessons · <span class="su-badge">Sample course</span></p></article><article class="su-card su-card--course"><img class="su-card__img" src="<?php echo $su_img( 'course-breed' ); ?>" alt="" loading="lazy" decoding="async" width="900" height="600"><p class="su-eyebrow">Breed Education</p><h3 class="su-card__title">Know Your Shepherd</h3><p class="su-card__excerpt">History, needs and enrichment ideas for German Shepherd owners.</p><p class="su-card__meta">5 lessons · <span class="su-badge">Sample course</span></p></article></div>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"su-section su-how","backgroundColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-how has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:html -->
<div class="su-section__head" id="how"><div class="su-section__titles"><p class="is-style-eyebrow">How it works</p><h2>Learning that fits your life</h2></div></div>
<!-- /wp:html -->
<!-- wp:html -->
<ol class="su-steps"><li><span>01</span><h3>Choose a course</h3><p>Pick a topic that fits your dog and your goals.</p></li><li><span>02</span><h3>Learn at your pace</h3><p>Short lessons, practical exercises and downloadable guides.</p></li><li><span>03</span><h3>Track your progress</h3><p>Your dashboard keeps your place and celebrates milestones.</p></li></ol>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
