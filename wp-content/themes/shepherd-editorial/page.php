<?php
/**
 * Default page: headline, optional subtitle, readable text column.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	$sue_sub = get_post_meta( get_the_ID(), '_sue_subtitle', true );
	?>
	<article <?php post_class( 'page-article' ); ?>>
		<header class="page-hero">
			<div class="container container--narrow">
				<?php sue_breadcrumbs(); ?>
				<h1 class="page-hero__title"><?php the_title(); ?></h1>
				<?php if ( $sue_sub ) : ?><p class="page-hero__dek"><?php echo esc_html( $sue_sub ); ?></p><?php endif; ?>
			</div>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="article__hero container container--wide"><?php the_post_thumbnail( 'sue-wide', array( 'loading' => 'eager' ) ); ?></figure>
		<?php endif; ?>
		<div class="container container--narrow prose page-body">
			<?php the_content(); ?>
		</div>
	</article>
	<?php
endwhile;
get_footer();
