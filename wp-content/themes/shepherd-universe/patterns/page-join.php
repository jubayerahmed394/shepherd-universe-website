<?php
/**
 * Title: Page: Join
 * Slug: shepherd-universe/page-join
 * Categories: shepherd-home
 * Description: Membership sign-up (preview).
 * Inserter: false
 */
$su_img = static fn( string $n ): string => esc_url( get_theme_file_uri( 'assets/img/demo/' . $n . '.webp' ) );
?>
<!-- wp:html -->
<section class="su-join"><div class="su-join__media"><img src="<?php echo $su_img( 'join' ); ?>" alt="" fetchpriority="high" decoding="async"></div><div class="su-join__panel">
	<p class="is-style-eyebrow">Membership</p>
	<h1 class="su-join__title">Join Shepherd Universe</h1>
	<p class="is-style-standfirst">One free account for everything: dog profiles, community, saved articles and courses.</p>
	<ul class="su-ticks su-ticks--dark"><li>Create profiles for each of your dogs</li><li>Share stories and join groups</li><li>Save articles and track courses</li><li>Control exactly what is public</li></ul>
	<form class="su-form su-form--compact" onsubmit="return false" aria-labelledby="su-join-form">
		<p id="su-join-form" class="su-prototype-note"><strong>Registration opens soon.</strong> This is a preview of the sign-up form; accounts with email verification arrive in Phase 5.</p>
		<label>Your name<input type="text" autocomplete="name" disabled></label>
		<label>Email<input type="email" autocomplete="email" disabled></label>
		<label>Password<input type="password" autocomplete="new-password" disabled></label>
		<button type="submit" class="su-btn su-btn--accent" disabled>Create account</button>
	</form>
	<p class="su-note">Already a member? <a href="/wp-login.php">Log in</a></p>
</div></section>
<!-- /wp:html -->
