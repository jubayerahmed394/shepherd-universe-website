<?php
/**
 * Breed profile.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

get_header();
the_post();
$sue_id     = get_the_ID();
$sue_fields = array(
	'su_breed_size'     => __( 'Size', 'shepherd-editorial' ),
	'su_breed_height'   => __( 'Height', 'shepherd-editorial' ),
	'su_breed_weight'   => __( 'Weight', 'shepherd-editorial' ),
	'su_breed_life'     => __( 'Life span', 'shepherd-editorial' ),
	'su_breed_energy'   => __( 'Energy', 'shepherd-editorial' ),
	'su_breed_coat'     => __( 'Coat', 'shepherd-editorial' ),
	'su_breed_goodwith' => __( 'Good with', 'shepherd-editorial' ),
	'su_breed_bestfor'  => __( 'Best for', 'shepherd-editorial' ),
);
$sue_rel = get_posts( array( 'posts_per_page' => 3, 'tag' => get_post_field( 'post_name', $sue_id ), 'no_found_rows' => true ) );
?>
<article <?php post_class( 'breed' ); ?>>
	<header class="hub-hero hub-hero--sable">
		<div class="container hub-hero__grid">
			<div class="hub-hero__copy">
				<?php sue_breadcrumbs(); ?>
				<p class="eyebrow eyebrow--light"><?php echo esc_html( get_post_meta( $sue_id, 'su_breed_group', true ) ); ?></p>
				<h1 class="hub-hero__title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?><p class="hub-hero__dek"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
			</div>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="hub-hero__media"><?php the_post_thumbnail( 'sue-card', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></div>
			<?php endif; ?>
		</div>
	</header>
	<div class="container breed__layout">
		<aside class="breed__facts" aria-label="<?php esc_attr_e( 'At a glance', 'shepherd-editorial' ); ?>">
			<h2><?php esc_html_e( 'At a glance', 'shepherd-editorial' ); ?></h2>
			<dl>
				<?php foreach ( $sue_fields as $sue_key => $sue_label ) : ?>
					<?php $sue_val = get_post_meta( $sue_id, $sue_key, true ); ?>
					<?php if ( $sue_val ) : ?><div><dt><?php echo esc_html( $sue_label ); ?></dt><dd><?php echo esc_html( $sue_val ); ?></dd></div><?php endif; ?>
				<?php endforeach; ?>
			</dl>
		</aside>
		<div class="prose"><?php the_content(); ?></div>
	</div>
</article>
<?php if ( $sue_rel ) : ?>
<section class="section section--paper">
	<div class="container">
		<header class="section-head"><div class="section-head__text"><p class="eyebrow"><?php esc_html_e( 'Keep reading', 'shepherd-editorial' ); ?></p><h2 class="section-head__title"><?php echo esc_html( sprintf( /* translators: %s: breed */ __( 'More on the %s', 'shepherd-editorial' ), get_the_title() ) ); ?></h2></div></header>
		<div class="grid-3"><?php foreach ( $sue_rel as $sue_p ) { sue_card( $sue_p ); } ?></div>
	</div>
</section>
<?php endif; ?>
<?php
get_template_part( 'template-parts/sections/hub-cta' );
get_footer();
