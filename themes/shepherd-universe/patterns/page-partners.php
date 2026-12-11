<?php
/**
 * Title: Page: Brand Partnerships
 * Slug: shepherd-universe/page-partners
 * Categories: shepherd-home
 * Description: Partnership landing page with inquiry form preview.
 * Inserter: false
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:html -->
<section class="su-split-hero">
	<div class="su-split-hero__text">
		<p class="is-style-eyebrow">Brand Partnerships</p>
		<h1 class="su-split-hero__title">Build something dog lovers will <em class="su-serif-accent">genuinely value.</em></h1>
		<p class="is-style-standfirst su-split-hero__standfirst">Partner with Shepherd Universe across editorial, commerce, community and education, with transparency and our readers’ trust at the heart of everything.</p>
		<div class="su-split-hero__actions"><a class="su-btn su-btn--accent" href="#inquire">Start a conversation</a><a class="su-btn su-btn--ghost" href="#principles">Our principles</a></div>
		
	</div>
	<div class="su-split-hero__media"><img src="<?php echo $su_img( 'partners' ); ?>" alt="" fetchpriority="high" decoding="async"></div>
</section>
<!-- /wp:html -->
<!-- wp:group {"tagName":"section","className":"su-section su-opps-band","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-opps-band" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:html -->
<div class="su-section__head"><div class="su-section__titles"><p class="is-style-eyebrow">Opportunities</p><h2>Ways to work together</h2></div></div>
<!-- /wp:html -->
<!-- wp:html -->
<ul class="su-opps"><li><span>01</span><h3>Advertising</h3><p>Considered placements that fit naturally into our editorial pages.</p></li><li><span>02</span><h3>Sponsored content</h3><p>Original stories created with brands, always clearly labelled as sponsored.</p></li><li><span>03</span><h3>Affiliate partnerships</h3><p>Product recommendations with transparent affiliate disclosure.</p></li><li><span>04</span><h3>Product campaigns</h3><p>Launches and seasonal campaigns across magazine, shop and community.</p></li><li><span>05</span><h3>UGC campaigns</h3><p>Invite our community to share real moments with your products, with consent.</p></li><li><span>06</span><h3>Brand collaborations</h3><p>Bespoke projects, from Academy courses to breed initiatives.</p></li></ul>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"su-section su-principles-band","backgroundColor":"navy","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-principles-band has-navy-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:html -->
<div class="su-principles" id="principles"><div><p class="is-style-eyebrow">Our principles</p><h2>Trust is the product.</h2></div><ul class="su-ticks su-ticks--dark"><li>Sponsored and affiliate content is always clearly labelled</li><li>Editorial independence: we only recommend what fits our readers</li><li>No fabricated reviews, testimonials or statistics, ever</li><li>Health claims are reviewed and responsibly sourced</li></ul></div>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"su-section su-inquiry-band","backgroundColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-inquiry-band has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:html -->
<div class="su-mediakit"><div><p class="is-style-eyebrow">Media kit</p><h2>Audience figures, published when verified.</h2><p>We are a new platform. Rather than quote estimates, we will publish audience and engagement figures in our media kit once they are independently measured. Ask us for the latest numbers when you get in touch.</p></div></div>
<!-- /wp:html -->
<!-- wp:html -->
<form class="su-form" id="inquire" aria-labelledby="su-inq-title" onsubmit="return false">
	<h2 id="su-inq-title">Start a conversation</h2>
	<p class="su-prototype-note"><strong>Form preview.</strong> This form is not connected yet. It will be built with Fluent Forms in Phase 8, with spam protection and lead management.</p>
	<div class="su-form__grid">
		<label>Company<input type="text" name="company" autocomplete="organization" disabled></label>
		<label>Your name<input type="text" name="name" autocomplete="name" disabled></label>
		<label>Work email<input type="email" name="email" autocomplete="email" disabled></label>
		<label>Interested in<select name="interest" disabled><option>Sponsored content</option><option>Affiliate partnership</option><option>Product campaign</option><option>UGC campaign</option><option>Advertising</option><option>Something else</option></select></label>
		<label class="su-form__full">Tell us about your brand and goals<textarea name="message" rows="5" disabled></textarea></label>
	</div>
	<button type="submit" class="su-btn su-btn--accent" disabled>Send inquiry</button>
</form>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
