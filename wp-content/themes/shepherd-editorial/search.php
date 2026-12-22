<?php
/**
 * Search results.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

get_header();
global $wp_query;
?>
<header class="page-hero">
	<div class="container">
		<p class="eyebrow"><?php esc_html_e( 'Search', 'shepherd-editorial' ); ?></p>
		<h1 class="page-hero__title">“<?php echo esc_html( get_search_query() ); ?>”</h1>
		<p class="page-hero__dek"><?php echo esc_html( sprintf( /* translators: %d: results */ _n( '%d result', '%d results', (int) $wp_query->found_posts, 'shepherd-editorial' ), (int) $wp_query->found_posts ) ); ?></p>
	</div>
</header>
<div class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="search-list">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php sue_card( get_post(), 'horizontal', array( 'dek' => true, 'tag' => 'h2' ) ); ?>
				<?php endwhile; ?>
			</div>
			<?php sue_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/sections/empty' ); ?>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
