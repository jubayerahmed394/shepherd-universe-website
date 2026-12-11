<?php
/**
 * Title: Home: Community stories
 * Slug: shepherd-universe/home-community
 * Categories: shepherd-home
 * Description: Member stories prototype. Example stories are clearly labelled until real members share theirs.
 * Inserter: true
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:group {"tagName":"section","className":"su-section su-community su-requires-community","backgroundColor":"navy","textColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-community su-requires-community has-navy-background-color has-background has-cream-color has-text-color" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:columns {"verticalAlignment":"center","className":"su-community__cols","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center su-community__cols"><!-- wp:column {"verticalAlignment":"center","width":"36%"} --><div class="wp-block-column is-vertically-aligned-center" style="flex-basis:36%">
<!-- wp:paragraph {"className":"is-style-eyebrow","textColor":"gold"} --><p class="is-style-eyebrow has-gold-color has-text-color">Dog Community</p><!-- /wp:paragraph -->
<!-- wp:heading {"level":2,"textColor":"white"} --><h2 class="wp-block-heading has-white-color has-text-color">Stories from the pack</h2><!-- /wp:heading -->
<!-- wp:paragraph {"fontSize":"md"} --><p class="has-md-font-size">Share your dog’s story, ask questions, join groups for your breed and city, and celebrate every milestone with people who understand. Moderated with care.</p><!-- /wp:paragraph -->
<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"is-style-accent"} --><div class="wp-block-button is-style-accent"><a class="wp-block-button__link wp-element-button" href="/community/">Explore the community</a></div><!-- /wp:button --><!-- wp:button {"className":"is-style-ghost-light"} --><div class="wp-block-button is-style-ghost-light"><a class="wp-block-button__link wp-element-button" href="/community/#stories">Share your story</a></div><!-- /wp:button --></div><!-- /wp:buttons -->
</div><!-- /wp:column -->
<!-- wp:column {"verticalAlignment":"center"} --><div class="wp-block-column is-vertically-aligned-center">
<!-- wp:html -->
<div class="su-stories">
<article class="su-story"><img src="<?php echo $su_img( 'story-hug' ); ?>" alt="" loading="lazy" decoding="async" width="900" height="600"><div class="su-story__body"><p class="su-story__quote">“We thought we were rescuing her. Turns out she rescued us.”</p><p class="su-story__who"><span class="su-badge">Example</span> Member story layout</p></div></article>
<article class="su-story"><img src="<?php echo $su_img( 'story-arms' ); ?>" alt="" loading="lazy" decoding="async" width="900" height="600"><div class="su-story__body"><p class="su-story__quote">“His first night home, he fell asleep in my arms and I didn’t move for an hour.”</p><p class="su-story__who"><span class="su-badge">Example</span> Member story layout</p></div></article>
<article class="su-story"><img src="<?php echo $su_img( 'story-car' ); ?>" alt="" loading="lazy" decoding="async" width="900" height="600"><div class="su-story__body"><p class="su-story__quote">“Every road trip is better with a co-pilot who loves the wind.”</p><p class="su-story__who"><span class="su-badge">Example</span> Member story layout</p></div></article>
</div>
<!-- /wp:html -->
</div><!-- /wp:column --></div>
<!-- /wp:columns -->
</section>
<!-- /wp:group -->
