<?php
/**
 * Related articles: same primary category, newest first.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_cat = sue_primary_cat();
$sue_rel = get_posts(
	array(
		'posts_per_page'      => 3,
		'post__not_in'        => array( get_the_ID() ),
		'cat'                 => $sue_cat ? $sue_cat->term_id : 0,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);
if ( count( $sue_rel ) < 3 ) {
	$sue_rel = array_merge( $sue_rel, get_posts( array( 'posts_per_page' => 3 - count( $sue_rel ), 'post__not_in' => array_merge( array( get_the_ID() ), wp_list_pluck( $sue_rel, 'ID' ) ), 'no_found_rows' => true ) ) );
}
if ( ! $sue_rel ) {
	return;
}
?>
<section class="section section--paper related" aria-labelledby="related-title">
	<div class="container">
		<header class="section-head"><div class="section-head__text"><p class="eyebrow"><?php esc_html_e( 'Keep reading', 'shepherd-editorial' ); ?></p><h2 class="section-head__title" id="related-title"><?php esc_html_e( 'More like this', 'shepherd-editorial' ); ?></h2></div></header>
		<div class="grid-3">
			<?php foreach ( $sue_rel as $sue_p ) : ?>
				<?php sue_card( $sue_p ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
