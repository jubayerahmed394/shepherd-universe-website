<?php
/**
 * Brand partnership band.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

$sue_stats = array(
	array( sue_mod( 'stat_followers', '396K' ), sue_mod( 'stat_followers_label', __( 'Facebook followers', 'shepherd-editorial' ) ) ),
	array( sue_mod( 'stat_two', '4' ), sue_mod( 'stat_two_label', __( 'core markets: US, UK, Canada, Australia', 'shepherd-editorial' ) ) ),
	array( sue_mod( 'stat_three', 'US' ), sue_mod( 'stat_three_label', __( 'our largest audience', 'shepherd-editorial' ) ) ),
);
?>
<section class="partner" aria-labelledby="partner-title">
	<div class="container partner__grid">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'For brands', 'shepherd-editorial' ); ?></p>
			<h2 class="partner__title" id="partner-title"><?php esc_html_e( 'Reach owners who treat their dogs like family.', 'shepherd-editorial' ); ?></h2>
			<p><?php esc_html_e( 'Sponsored stories, product reviews, giveaways and long-term ambassador work, always clearly labelled and always a fit for our readers.', 'shepherd-editorial' ); ?></p>
			<div class="btn-row">
				<a class="btn btn--forest" href="<?php echo esc_url( sue_url( 'partners' ) ); ?>"><?php esc_html_e( 'Partner with us', 'shepherd-editorial' ); ?></a>
				<a class="link-arrow" href="<?php echo esc_url( sue_url( 'partners' ) . '#media-kit' ); ?>"><?php esc_html_e( 'Request the media kit', 'shepherd-editorial' ); ?><span aria-hidden="true">→</span></a>
			</div>
		</div>
		<dl class="stats">
			<?php foreach ( $sue_stats as $sue_s ) : ?>
				<div><dt><?php echo esc_html( $sue_s[1] ); ?></dt><dd><?php echo esc_html( $sue_s[0] ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>
