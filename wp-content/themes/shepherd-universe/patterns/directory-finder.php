<?php
/**
 * Title: Directory finder
 * Slug: shepherd-universe/directory-finder
 * Categories: shepherd-cards
 * Inserter: true
 */
?>
<!-- wp:html -->
<form class="su-finder" action="/directory/" method="get" role="search" aria-label="Find pet services">
	<div class="su-finder__field"><label for="su-f-cat">Service</label>
		<select id="su-f-cat" name="category"><option value="">All services</option><option value="breeders">Breeders</option><option value="trainers">Trainers</option><option value="groomers">Groomers</option><option value="vets">Veterinary Clinics</option><option value="boarding">Boarding</option><option value="walking">Dog Walking</option></select></div>
	<div class="su-finder__field"><label for="su-f-country">Country</label>
		<select id="su-f-country" name="country"><option value="">All countries</option><option value="us">United States</option><option value="uk">United Kingdom</option><option value="ca">Canada</option><option value="au">Australia</option></select></div>
	<div class="su-finder__field"><label for="su-f-city">City</label><input id="su-f-city" name="city" type="text" placeholder="e.g. Austin" autocomplete="address-level2"></div>
	<button type="submit" class="wp-element-button">Search</button>
</form>
<!-- /wp:html -->
