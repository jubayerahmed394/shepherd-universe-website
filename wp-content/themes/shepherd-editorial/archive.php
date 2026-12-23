<?php
/**
 * Category, tag, author, date and blog archives.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

get_header();
$sue_title = is_home() ? ( get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'All articles', 'shepherd-editorial' ) ) : wp_strip_all_tags( get_the_archive_title() );
$sue_title = preg_replace( '/^[^:]+:\s*/', '', $sue_title );
?>
<header class="page-hero">
	<div class="container">
		<?php sue_breadcrumbs(); ?>
		<h1 class="page-hero__title"><?php echo esc_html( $sue_title ); ?></h1>
		<?php if ( get_the_archive_description() ) : ?><div class="page-hero__dek"><?php echo wp_kses_post( get_the_archive_description() ); ?></div><?php endif; ?>
	</div>
</header>
<?php $sue_spot = function_exists( 'su_spot' ) ? su_spot( 'hub' ) : ''; ?>
<?php if ( $sue_spot ) : ?><div class="container spot-row spot-row--hub"><?php echo $sue_spot; // phpcs:ignore WordPress.Security.EscapeOutput ?></div><?php endif; ?>
<div class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="grid-3">
				<?php while ( have_posts() ) : the_post(); ?>
					<?php sue_card( get_post(), 'card', array( 'dek' => true, 'tag' => 'h2' ) ); ?>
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
