<?php
/**
 * Featured stories: editor's picks (tag "editors-pick"), else the newest stories.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_posts = sue_posts( array( 'posts_per_page' => 5, 'tag' => 'editors-pick' ) );
if ( count( $sue_posts ) < 5 ) {
	$sue_posts = array_merge( $sue_posts, sue_posts( array( 'posts_per_page' => 5 - count( $sue_posts ) ) ) );
}
if ( count( $sue_posts ) < 3 ) {
	return;
}
$sue_lead = array_shift( $sue_posts );
?>
<section class="section section--paper" aria-labelledby="featured-title">
	<div class="container">
		<?php sue_section_head( 'featured-title', __( 'Editor’s picks', 'shepherd-editorial' ), __( 'Featured <em>stories</em>', 'shepherd-editorial' ), sue_url( 'stories' ), __( 'All stories', 'shepherd-editorial' ) ); ?>
		<div class="featured">
			<div class="featured__lead"><?php sue_card( $sue_lead, 'lead', array( 'size' => 'sue-wide', 'tag' => 'h3' ) ); ?></div>
			<div class="featured__side">
				<?php foreach ( $sue_posts as $sue_p ) : ?>
					<?php sue_card( $sue_p, 'horizontal', array( 'size' => 'sue-card', 'dek' => false ) ); ?>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
