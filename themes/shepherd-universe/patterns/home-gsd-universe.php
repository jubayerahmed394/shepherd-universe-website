<?php
/**
 * Title: Home: German Shepherd Universe
 * Slug: shepherd-universe/home-gsd-universe
 * Categories: shepherd-home
 * Description: The flagship breed hub: one cinematic photo and five ways in.
 * Inserter: true
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:group {"tagName":"section","className":"su-section su-gsd","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group su-section su-gsd" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)">
<!-- wp:html -->
<div class="su-gsd__grid">
	<figure class="su-gsd__media"><img src="<?php echo $su_img( 'gsd-feature' ); ?>" alt="German Shepherd running through long grass in a forest clearing" loading="lazy" decoding="async" width="900" height="1100"></figure>
	<div class="su-gsd__body">
		<p class="is-style-eyebrow">German Shepherd Universe</p>
		<h2 class="su-gsd__title">Everything for life with a <em class="su-serif-accent">German Shepherd.</em></h2>
		<p class="su-gsd__intro">Our flagship breed, from the land-shark puppy weeks to the grey-muzzled years. Start with the guide, then go wherever your shepherd needs you.</p>
		<ul class="su-gsd__links" role="list">
			<li><a href="/breeds/german-shepherd/"><span class="su-gsd__k">Breed profile</span><span class="su-gsd__v">History, temperament, exercise, grooming and health</span></a></li>
			<li><a href="/magazine/german-shepherds/"><span class="su-gsd__k">Stories &amp; guides</span><span class="su-gsd__v">Articles written for shepherd owners</span></a></li>
			<li><a href="/films/category/gsd-stories/"><span class="su-gsd__k">Films</span><span class="su-gsd__v">German Shepherd stories on screen</span></a></li>
			<li><a href="/academy/courses/"><span class="su-gsd__k">Academy</span><span class="su-gsd__v">The German Shepherd Owner’s Course and more</span></a></li>
			<li><a href="/shop/problem/shedding/"><span class="su-gsd__k">Gear</span><span class="su-gsd__v">Tools for the shedding seasons and beyond</span></a></li>
		</ul>
	</div>
</div>
<!-- /wp:html -->
</section>
<!-- /wp:group -->
