<?php
/**
 * Title: Home: Newsletter signup
 * Slug: shepherd-universe/home-newsletter
 * Categories: shepherd-home
 * Description: Newsletter signup. Design preview only until a consent-based form (Fluent Forms) and an approved email service are connected.
 * Inserter: true
 */
?>
<!-- wp:group {"tagName":"section","className":"su-section su-newsletter su-requires-newsletter su-preview-only","backgroundColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1240px"}} -->
<section class="wp-block-group su-section su-newsletter su-requires-newsletter su-preview-only has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:group {"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"align":"center","className":"is-style-eyebrow"} --><p class="has-text-align-center is-style-eyebrow">Newsletter</p><!-- /wp:paragraph -->
<!-- wp:heading {"textAlign":"center","level":2} --><h2 class="wp-block-heading has-text-align-center">Stories worth waking up for.</h2><!-- /wp:heading -->
<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center">A weekly letter with our best stories, practical guides and dogs worth meeting. No spam, and you can unsubscribe at any time.</p><!-- /wp:paragraph -->
<!-- wp:html -->
<div class="su-newsletter-preview" role="group" aria-label="Newsletter signup (preview)">
	<label class="screen-reader-text" for="su-nl-email">Email address</label>
	<input id="su-nl-email" type="email" placeholder="you@example.com" disabled>
	<button type="button" class="wp-element-button" disabled>Subscribe</button>
	<p class="su-note">Preview only — signup is not connected yet.</p>
</div>
<!-- /wp:html -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
