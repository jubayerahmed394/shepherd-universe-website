<?php
/**
 * Hero: cover story on an espresso panel with a cut-out German Shepherd in an amber arch,
 * then two offers (free guide and the paid bundle).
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
$sue_img   = SUE_URI . '/assets/img/';
$sue_guide = sue_guide();
?>
<section class="hero" aria-labelledby="hero-title">
	<div class="container container--hero">
		<div class="hero__panel">
			<svg class="hero__wave" viewBox="0 0 1200 600" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M0 520C150 330 330 300 520 350s360 60 480-60 150-180 200-200v510H0Z" fill="currentColor"/></svg>
			<div class="hero__copy">
				<p class="hero__about"><?php esc_html_e( 'The magazine for German Shepherd owners', 'shepherd-editorial' ); ?></p>
				<p class="eyebrow"><?php echo esc_html( sue_mod( 'hero_eyebrow', __( 'Cover story', 'shepherd-editorial' ) ) ); ?> · <?php sue_kicker( $sue_cover, false ); ?></p>
				<h1 class="hero__title" id="hero-title"><a href="<?php echo esc_url( get_permalink( $sue_cover ) ); ?>"><?php echo esc_html( get_the_title( $sue_cover ) ); ?></a></h1>
				<p class="hero__dek"><?php echo esc_html( sue_dek( $sue_cover, 36 ) ); ?></p>
				<div class="btn-row">
					<a class="btn btn--olive btn--split" href="<?php echo esc_url( get_permalink( $sue_cover ) ); ?>"><span><?php esc_html_e( 'Read full story', 'shepherd-editorial' ); ?> <span aria-hidden="true">→</span></span><?php echo sue_icon( 'paw' ); // phpcs:ignore ?></a>
					<?php sue_byline( $sue_cover, false ); ?>
				</div>
			</div>
			<div class="hero__art">
				<span class="hero__arch" aria-hidden="true"></span>
				<img class="hero__dog" src="<?php echo esc_url( $sue_img . 'dog-hero.webp' ); ?>" srcset="<?php echo esc_url( $sue_img . 'dog-hero-s.webp' ); ?> 440w, <?php echo esc_url( $sue_img . 'dog-hero.webp' ); ?> 715w" sizes="(max-width: 900px) 70vw, 420px" width="715" height="961" alt="<?php esc_attr_e( 'A smiling black and tan German Shepherd with both ears up', 'shepherd-editorial' ); ?>" fetchpriority="high" decoding="async">
				<span class="hero__burst" aria-hidden="true"><?php echo sue_burst( 'paw' ); // phpcs:ignore ?></span>
				<span class="hero__bone" aria-hidden="true"><?php echo sue_icon( 'bone' ); // phpcs:ignore ?></span>
				<a class="ticket-label" href="<?php echo esc_url( sue_url( 'german-shepherd' ) ); ?>"><span><?php esc_html_e( 'German Shepherd', 'shepherd-editorial' ); ?></span></a>
			</div>
		</div>
		<div class="offers">
			<div class="offer">
				<img class="offer__cover" src="<?php echo esc_url( $sue_img . 'guide-cover.jpg' ); ?>" alt="" loading="lazy" width="560" height="740">
				<div class="offer__body">
					<p class="offer__tag"><?php esc_html_e( 'New owner?', 'shepherd-editorial' ); ?></p>
					<h2 class="offer__title"><?php esc_html_e( '10 mistakes new Shepherd owners make', 'shepherd-editorial' ); ?></h2>
					<a class="link-line" href="<?php echo esc_url( sue_url( 'free-guide' ) ); ?>"><?php esc_html_e( 'Get the free PDF', 'shepherd-editorial' ); ?></a>
				</div>
				<p class="offer__price"><?php esc_html_e( 'Free', 'shepherd-editorial' ); ?></p>
			</div>
			<div class="offer">
				<img class="offer__cover" src="<?php echo esc_url( $sue_img . 'cover-land-shark.webp' ); ?>" alt="" loading="lazy" width="420" height="630">
				<div class="offer__body">
					<p class="offer__tag"><?php esc_html_e( 'Guide bundle', 'shepherd-editorial' ); ?></p>
					<h2 class="offer__title"><?php esc_html_e( 'From puppy biting to calm walks', 'shepherd-editorial' ); ?></h2>
					<a class="link-line" href="<?php echo esc_url( $sue_guide['page'] ); ?>"><?php echo esc_html( $sue_guide['live'] ? __( 'See what’s inside', 'shepherd-editorial' ) : __( 'Coming soon: see what’s inside', 'shepherd-editorial' ) ); ?></a>
				</div>
				<p class="offer__price"><?php echo esc_html( $sue_guide['price'] ); ?></p>
			</div>
		</div>
	</div>
</section>
