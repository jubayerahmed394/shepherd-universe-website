<?php
/**
 * Latest articles grid with a "Start here" reading list.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_posts = sue_posts( array( 'posts_per_page' => 6 ) );
if ( ! $sue_posts ) {
	return;
}
if ( count( $sue_posts ) > 3 && count( $sue_posts ) < 6 ) {
	$sue_posts = array_slice( $sue_posts, 0, 3 );
}
$sue_start = get_posts( array( 'posts_per_page' => 5, 'tag' => 'start-here', 'no_found_rows' => true ) );
?>
<section class="section section--paper" aria-labelledby="latest-title">
	<div class="container">
		<?php sue_section_head( 'latest-title', __( 'Just published', 'shepherd-editorial' ), __( 'The <em>latest</em>', 'shepherd-editorial' ), sue_url( 'magazine' ), __( 'All articles', 'shepherd-editorial' ) ); ?>
		<div class="latest">
			<div class="grid-3">
				<?php foreach ( $sue_posts as $sue_p ) : ?>
					<?php sue_card( $sue_p, 'card' ); ?>
				<?php endforeach; ?>
			</div>
			<?php if ( $sue_start ) : ?>
				<aside class="reading-list" aria-labelledby="start-here-title">
					<h3 class="reading-list__title" id="start-here-title"><?php esc_html_e( 'New owner? Start here', 'shepherd-editorial' ); ?></h3>
					<ol>
						<?php foreach ( $sue_start as $sue_p ) : ?>
							<li><a href="<?php echo esc_url( get_permalink( $sue_p ) ); ?>"><?php echo esc_html( get_the_title( $sue_p ) ); ?></a></li>
						<?php endforeach; ?>
					</ol>
					<a class="link-arrow" href="<?php echo esc_url( sue_url( 'start-here' ) ); ?>"><?php esc_html_e( 'The full starter path', 'shepherd-editorial' ); ?><span aria-hidden="true">→</span></a>
				</aside>
			<?php endif; ?>
		</div>
	</div>
</section>
