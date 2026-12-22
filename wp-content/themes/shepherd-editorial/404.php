<?php
/**
 * 404.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<header class="page-hero page-hero--center">
	<div class="container container--narrow">
		<p class="eyebrow"><?php esc_html_e( 'Error 404', 'shepherd-editorial' ); ?></p>
		<h1 class="page-hero__title"><?php esc_html_e( 'This page ran off after a squirrel.', 'shepherd-editorial' ); ?></h1>
		<p class="page-hero__dek"><?php esc_html_e( 'The page you’re looking for doesn’t exist or has moved. Let’s get you back on the trail.', 'shepherd-editorial' ); ?></p>
	</div>
</header>
<div class="section">
	<div class="container">
		<?php get_template_part( 'template-parts/sections/empty' ); ?>
		<div class="grid-3">
			<?php foreach ( get_posts( array( 'posts_per_page' => 3 ) ) as $sue_p ) : ?>
				<?php sue_card( $sue_p ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</div>
<?php
get_footer();
