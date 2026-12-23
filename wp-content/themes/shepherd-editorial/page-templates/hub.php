<?php
/**
 * Template Name: Section hub
 * Description: Lists a category (set in "Shepherd page settings") with a branded header. The page content appears above the list.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

get_header();
the_post();
$sue_slug  = get_post_meta( get_the_ID(), '_sue_hub_category', true );
$sue_term  = $sue_slug ? get_category_by_slug( $sue_slug ) : null;
$sue_paged = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
$sue_kids  = $sue_term ? get_categories( array( 'parent' => $sue_term->term_id, 'hide_empty' => true ) ) : array();
$sue_sub   = get_post_meta( get_the_ID(), '_sue_subtitle', true ) ?: ( $sue_term ? $sue_term->description : '' );
$sue_accent = $sue_term ? sue_cat_accent( $sue_term->slug ) : 'sable';
?>
<header class="hub-hero hub-hero--<?php echo esc_attr( $sue_accent ); ?>">
	<div class="container hub-hero__grid">
		<div class="hub-hero__copy">
			<?php sue_breadcrumbs(); ?>
			<h1 class="hub-hero__title"><?php the_title(); ?></h1>
			<?php if ( $sue_sub ) : ?><p class="hub-hero__dek"><?php echo esc_html( $sue_sub ); ?></p><?php endif; ?>
			<?php if ( $sue_kids ) : ?>
				<ul class="chips">
					<?php foreach ( $sue_kids as $sue_kid ) : ?>
						<li><a href="<?php echo esc_url( get_category_link( $sue_kid ) ); ?>"><?php echo esc_html( $sue_kid->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="hub-hero__media"><?php the_post_thumbnail( 'sue-card', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></div>
		<?php endif; ?>
	</div>
</header>
<?php $sue_spot = function_exists( 'su_spot' ) ? su_spot( 'hub' ) : ''; ?>
<?php if ( $sue_spot ) : ?><div class="container spot-row spot-row--hub"><?php echo $sue_spot; // phpcs:ignore WordPress.Security.EscapeOutput ?></div><?php endif; ?>
<?php if ( get_the_content() && 1 === $sue_paged ) : ?>
	<div class="hub-content"><?php the_content(); ?></div>
<?php endif; ?>
<?php
if ( $sue_term ) :
	$sue_q = new WP_Query(
		array(
			'cat'                 => $sue_term->term_id,
			'posts_per_page'      => 13,
			'paged'               => $sue_paged,
			'ignore_sticky_posts' => true,
		)
	);
	?>
	<section class="section" aria-label="<?php echo esc_attr( $sue_term->name ); ?>">
		<div class="container">
			<?php if ( $sue_q->have_posts() ) : ?>
				<?php
				$sue_first = true;
				echo '<div class="hub-list">';
				while ( $sue_q->have_posts() ) :
					$sue_q->the_post();
					if ( $sue_first && 1 === $sue_paged ) {
						echo '<div class="hub-list__lead">';
						sue_card( get_post(), 'lead', array( 'size' => 'sue-wide', 'tag' => 'h2', 'loading' => 'eager' ) );
						echo '</div><div class="grid-3">';
					} elseif ( $sue_first ) {
						echo '<div class="grid-3">';
						sue_card( get_post(), 'card', array( 'dek' => true, 'tag' => 'h2' ) );
					} else {
						sue_card( get_post(), 'card', array( 'dek' => true, 'tag' => 'h2' ) );
					}
					$sue_first = false;
				endwhile;
				echo '</div></div>';
				sue_pagination( $sue_q );
				wp_reset_postdata();
				?>
			<?php elseif ( 'breeds' !== $sue_term->slug ) : ?>
				<?php get_template_part( 'template-parts/sections/empty' ); ?>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
<?php
if ( 'product-reviews' === $sue_slug && 1 === $sue_paged && function_exists( 'wc_get_products' ) ) :
	$sue_picks = array_filter( wc_get_products( array( 'status' => 'publish', 'type' => 'external', 'limit' => 24, 'orderby' => 'menu_order', 'order' => 'ASC' ) ), 'sue_is_affiliate_product' );
	if ( $sue_picks ) :
		?>
	<section class="section section--paper" id="picks" aria-labelledby="picks-title">
		<div class="container">
			<h2 class="lp-title" id="picks-title"><?php esc_html_e( 'Our shortlist, job by job', 'shepherd-editorial' ); ?></h2>
			<?php echo sue_gear_disclosure( __( 'We choose by type and size, and haven’t tested these ourselves yet.', 'shepherd-editorial' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<ul class="product-grid product-grid--picks">
				<?php foreach ( $sue_picks as $sue_prod ) : ?>
					<?php get_template_part( 'template-parts/cards/product', null, array( 'product' => $sue_prod ) ); ?>
				<?php endforeach; ?>
			</ul>
			<?php echo sue_gear_band( true ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</section>
		<?php
	endif;
endif;
get_template_part( 'template-parts/sections/hub-cta' );
get_footer();
