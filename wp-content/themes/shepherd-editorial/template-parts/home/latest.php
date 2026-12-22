<?php
/**
 * Latest articles: one lead story and four more. Puppies and Rescue have their own sections.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_skip = array_filter( array_map( static fn( $s ) => (int) ( get_category_by_slug( $s )->term_id ?? 0 ), array( 'puppies', 'rescue', 'training', 'wellness', 'nutrition' ) ) );
$sue_posts = sue_posts( array( 'posts_per_page' => 5, 'category__not_in' => $sue_skip ) );
if ( ! $sue_posts ) {
	return;
}
$sue_lead = array_shift( $sue_posts );
?>
<section class="section" aria-labelledby="latest-title">
	<div class="container">
		<?php sue_section_head( 'latest-title', __( 'Stories, breeds and gear', 'shepherd-editorial' ), __( 'Fresh from <em>the pack</em>', 'shepherd-editorial' ), sue_url( 'magazine' ), __( 'View all articles', 'shepherd-editorial' ) ); ?>
		<div class="latest">
			<?php sue_card( $sue_lead, 'lead', array( 'size' => 'sue-wide' ) ); ?>
			<div class="latest__side">
				<?php foreach ( $sue_posts as $sue_p ) : ?>
					<?php sue_card( $sue_p, 'horizontal', array( 'size' => 'sue-card', 'dek' => false ) ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
