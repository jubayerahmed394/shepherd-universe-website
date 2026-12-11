<?php
/**
 * Title: Page: Dog Community
 * Slug: shepherd-universe/page-community
 * Categories: shepherd-home
 * Description: Community landing page (interface prototype until BuddyPress is connected in Phase 5).
 * Inserter: false
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:html -->
<section class="su-split-hero">
	<div class="su-split-hero__text">
		<p class="is-style-eyebrow">Dog Community</p>
		<h1 class="su-split-hero__title">Where every dog <em class="su-serif-accent">belongs.</em></h1>
		<p class="is-style-standfirst su-split-hero__standfirst">Create a profile for every dog in your life, share their stories, join groups for your breed and city, and learn from owners who have been there. Moderated with care, with privacy you control.</p>
		<div class="su-split-hero__actions"><a class="su-btn su-btn--accent" href="/community/join/">Join the community</a><a class="su-btn su-btn--ghost" href="/community/dogs/">Browse dog profiles</a></div>
		
	</div>
	<div class="su-split-hero__media"><img src="<?php echo $su_img( 'community-hero' ); ?>" alt="" fetchpriority="high" decoding="async"></div>
</section>
<!-- /wp:html -->
<!-- wp:group {"tagName":"section","className":"su-section su-community-page","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-community-page" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:html -->
<p class="su-prototype-note"><strong>Interface prototype.</strong> The feed, groups and discussions below show the planned design with example content. Dog profiles are real WordPress profiles (demo data). Posting, likes and groups arrive with member accounts in Phase 5.</p>
<!-- /wp:html -->
<!-- wp:html -->
<div class="su-section__head" id="feed"><div class="su-section__titles"><p class="is-style-eyebrow">Community Feed</p><h2>What the pack is sharing</h2></div></div>
<!-- /wp:html -->
<!-- wp:html -->
<div class="su-community-layout">
	<div class="su-feed-col">
		<article class="su-post">
		<header class="su-post__head"><img class="su-avatar" src="<?php echo $su_img( 'avatar-1' ); ?>" alt="" width="48" height="48" loading="lazy"><div><p class="su-post__who">Demo Member <span class="su-badge">Example</span></p><p class="su-post__when">Example post</p></div></header>
		<p class="su-post__text">First beach day of the year and she would not stop smiling. Any tips for rinsing sand out of a double coat?</p><img class="su-post__img" src="<?php echo $su_img( 'feed-beach' ); ?>" alt="" loading="lazy" decoding="async" width="800" height="800">
		<footer class="su-post__actions" aria-label="Post actions (preview)"><button type="button" disabled>Like</button><button type="button" disabled>Comment</button><button type="button" disabled>Share</button><button type="button" disabled>Report</button></footer>
	</article>
		<article class="su-post">
		<header class="su-post__head"><img class="su-avatar" src="<?php echo $su_img( 'avatar-2' ); ?>" alt="" width="48" height="48" loading="lazy"><div><p class="su-post__who">Demo Member <span class="su-badge">Example</span></p><p class="su-post__when">Example post</p></div></header>
		<p class="su-post__text">Our rescue just slept through the night for the first time. Week three, and it finally feels like home.</p>
		<footer class="su-post__actions" aria-label="Post actions (preview)"><button type="button" disabled>Like</button><button type="button" disabled>Comment</button><button type="button" disabled>Share</button><button type="button" disabled>Report</button></footer>
	</article>
		<article class="su-post">
		<header class="su-post__head"><img class="su-avatar" src="<?php echo $su_img( 'avatar-3' ); ?>" alt="" width="48" height="48" loading="lazy"><div><p class="su-post__who">Demo Member <span class="su-badge">Example</span></p><p class="su-post__when">Example post</p></div></header>
		<p class="su-post__text">Sunday reading club. He has opinions about the plot.</p><img class="su-post__img" src="<?php echo $su_img( 'feed-glasses' ); ?>" alt="" loading="lazy" decoding="async" width="800" height="800">
		<footer class="su-post__actions" aria-label="Post actions (preview)"><button type="button" disabled>Like</button><button type="button" disabled>Comment</button><button type="button" disabled>Share</button><button type="button" disabled>Report</button></footer>
	</article>
		<article class="su-post">
		<header class="su-post__head"><img class="su-avatar" src="<?php echo $su_img( 'avatar-4' ); ?>" alt="" width="48" height="48" loading="lazy"><div><p class="su-post__who">Demo Member <span class="su-badge">Example</span></p><p class="su-post__when">Example post</p></div></header>
		<p class="su-post__text">Park play date went brilliantly. Who else has a dog that only plays with one best friend?</p><img class="su-post__img" src="<?php echo $su_img( 'feed-park' ); ?>" alt="" loading="lazy" decoding="async" width="800" height="800">
		<footer class="su-post__actions" aria-label="Post actions (preview)"><button type="button" disabled>Like</button><button type="button" disabled>Comment</button><button type="button" disabled>Share</button><button type="button" disabled>Report</button></footer>
	</article>
	</div>
	<aside class="su-side-col">
		<section class="su-side-card" id="groups" aria-labelledby="su-groups-title"><h3 id="su-groups-title">Groups</h3><ul class="su-groups"><li class="su-group"><img src="<?php echo $su_img( 'group-gsd' ); ?>" alt="" loading="lazy" decoding="async" width="640" height="400"><div><p class="su-group__name">German Shepherd Owners</p><p class="su-group__text">Training, health and everyday life with shepherds.</p></div></li><li class="su-group"><img src="<?php echo $su_img( 'group-puppy' ); ?>" alt="" loading="lazy" decoding="async" width="640" height="400"><div><p class="su-group__name">Puppy Parents</p><p class="su-group__text">Support for the first year: sleep, training, teething.</p></div></li><li class="su-group"><img src="<?php echo $su_img( 'group-outdoor' ); ?>" alt="" loading="lazy" decoding="async" width="640" height="400"><div><p class="su-group__name">Outdoor Adventures</p><p class="su-group__text">Hikes, trails and travel with dogs.</p></div></li></ul><p class="su-note">Example groups. Group membership and posting arrive in Phase 5.</p></section>
		<section class="su-side-card" id="discussions" aria-labelledby="su-disc-title"><h3 id="su-disc-title">Discussions</h3><ol class="su-discussions"><li><a href="/community/#discussions">How do you introduce a new puppy to an older dog?</a></li><li><a href="/community/#discussions">Best long-line length for recall training?</a></li><li><a href="/community/#discussions">Coping with shedding season: share your routine</a></li><li><a href="/community/#discussions">Dog-friendly holiday ideas in the UK</a></li></ol><p class="su-note">Example topics.</p></section>
		<section class="su-side-card su-side-card--safety"><h3>Safe by design</h3><ul class="su-ticks su-ticks--dark"><li>Privacy controls for you and your dogs</li><li>Report and block tools</li><li>Human moderation for new members</li><li>Clear community guidelines</li></ul></section>
	</aside>
</div>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"su-section su-dogs-band","backgroundColor":"cream","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-dogs-band has-cream-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:html -->
<div class="su-section__head"><div class="su-section__titles"><p class="is-style-eyebrow">My Dog profiles</p><h2>Meet the dogs</h2><p class="su-section__intro">Each member can create profiles for all of their dogs, with breed, age, personality and photos, and choose whether each profile is public, members-only or private.</p></div></div>
<!-- /wp:html -->
<!-- wp:shepherd/dog-grid {"count":8} /-->
<!-- wp:html -->
<p class="su-more-link"><a href="/community/dogs/">All dog profiles <span aria-hidden="true">→</span></a></p>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
<!-- wp:group {"tagName":"section","className":"su-section su-stories-band","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-stories-band" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:html -->
<div class="su-section__head" id="stories"><div class="su-section__titles"><p class="is-style-eyebrow">Member Stories</p><h2>Every dog has a story. Share yours.</h2><p class="su-section__intro">From rescue journeys to everyday joy, member stories are moderated and shared with consent.</p></div></div>
<!-- /wp:html -->
<!-- wp:html -->
<div class="su-stories su-stories--row"><article class="su-story su-story--light"><img src="<?php echo $su_img( 'story-hug' ); ?>" alt="" loading="lazy" decoding="async" width="900" height="600"><div class="su-story__body"><p class="su-story__quote">“We thought we were rescuing her. Turns out she rescued us.”</p><p class="su-story__who"><span class="su-badge">Example</span> Member story layout</p></div></article><article class="su-story su-story--light"><img src="<?php echo $su_img( 'story-arms' ); ?>" alt="" loading="lazy" decoding="async" width="900" height="600"><div class="su-story__body"><p class="su-story__quote">“His first night home, he fell asleep in my arms and I didn’t move for an hour.”</p><p class="su-story__who"><span class="su-badge">Example</span> Member story layout</p></div></article><article class="su-story su-story--light"><img src="<?php echo $su_img( 'story-car' ); ?>" alt="" loading="lazy" decoding="async" width="900" height="600"><div class="su-story__body"><p class="su-story__quote">“Every road trip is better with a co-pilot who loves the wind.”</p><p class="su-story__who"><span class="su-badge">Example</span> Member story layout</p></div></article></div><div class="su-center"><a class="su-btn su-btn--accent" href="/community/join/">Share your dog’s story</a></div>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
