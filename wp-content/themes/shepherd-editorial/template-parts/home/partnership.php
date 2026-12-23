<?php
/**
 * Brand partnership line.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="partner" aria-labelledby="partner-title">
	<div class="container partner__row">
		<h2 class="partner__title" id="partner-title"><?php esc_html_e( 'Reach people who love their dogs', 'shepherd-editorial' ); ?></h2>
		<p><?php esc_html_e( 'Sponsored stories, billboard ads and long-term partnerships. Always clearly labeled.', 'shepherd-editorial' ); ?></p>
		<div class="partner__links">
			<a class="btn" href="<?php echo esc_url( sue_url( 'advertise' ) ); ?>"><?php esc_html_e( 'Book an ad', 'shepherd-editorial' ); ?></a>
			<a class="btn btn--line" href="<?php echo esc_url( sue_url( 'partners' ) ); ?>"><?php esc_html_e( 'Partner with us', 'shepherd-editorial' ); ?></a>
		</div>
	</div>
</section>
