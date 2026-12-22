<?php
/**
 * Hero: cover story, with three more headlines.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_cover = null;
$sue_id    = (int) sue_mod( 'hero_post', 0 );
if ( $sue_id && 'publish' === get_post_status( $sue_id ) ) {
	$sue_cover = get_post( $sue_id );
}
if ( ! $sue_cover ) {
	$sue_sticky = get_option( 'sticky_posts' );
	if ( $sue_sticky ) {
		$sue_cover = sue_posts( array( 'post__in' => $sue_sticky, 'posts_per_page' => 1 ), false )[0] ?? null;
	}
}
if ( ! $sue_cover ) {
	$sue_cover = sue_posts( array( 'posts_per_page' => 1 ), false )[0] ?? null;
}
if ( ! $sue_cover ) {
	return;
}
sue_shown( array( $sue_cover->ID ) );
$sue_more = array();
foreach ( array( 'breeds', 'stories', 'nutrition' ) as $sue_c ) {
	$sue_more = array_merge( $sue_more, sue_posts( array( 'posts_per_page' => 1, 'category_name' => $sue_c ) ) );
}
if ( count( $sue_more ) < 3 ) {
	$sue_more = array_merge( $sue_more, sue_posts( array( 'posts_per_page' => 3 - count( $sue_more ) ) ) );
}
?>
<section class="hero" aria-labelledby="hero-title">
	<div class="hero__grid">
		<div class="hero__panel">
			<div class="hero__copy">
				<p class="eyebrow eyebrow--light"><?php echo esc_html( sue_mod( 'hero_eyebrow', __( 'Cover story', 'shepherd-editorial' ) ) ); ?> · <?php sue_kicker( $sue_cover, false ); ?></p>
				<h1 class="hero__title" id="hero-title"><a href="<?php echo esc_url( get_permalink( $sue_cover ) ); ?>"><?php echo esc_html( get_the_title( $sue_cover ) ); ?></a></h1>
				<p class="hero__dek"><?php echo esc_html( sue_dek( $sue_cover, 36 ) ); ?></p>
				<div class="hero__meta">
					<?php sue_byline( $sue_cover ); ?>
					<a class="btn btn--sable" href="<?php echo esc_url( get_permalink( $sue_cover ) ); ?>"><?php esc_html_e( 'Read the story', 'shepherd-editorial' ); ?> <?php echo sue_icon( 'arrow' ); // phpcs:ignore ?></a>
				</div>
			</div>
		</div>
		<a class="hero__media" href="<?php echo esc_url( get_permalink( $sue_cover ) ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo sue_image( $sue_cover, 'sue-hero', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(max-width: 900px) 100vw, 58vw' ) ); // phpcs:ignore ?>
		</a>
	</div>
	<?php if ( $sue_more ) : ?>
		<div class="container hero__more">
			<p class="hero__more-label"><?php esc_html_e( 'Also in this issue', 'shepherd-editorial' ); ?></p>
			<ol class="hero__more-list">
				<?php foreach ( $sue_more as $sue_p ) : ?>
					<li><?php sue_card( $sue_p, 'mini', array( 'size' => 'sue-square', 'tag' => 'h2' ) ); ?></li>
				<?php endforeach; ?>
			</ol>
		</div>
	<?php endif; ?>
</section>
