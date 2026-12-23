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
		<h2 class="partner__title" id="partner-title"><?php esc_html_e( 'Advertise with us', 'shepherd-editorial' ); ?></h2>
		<p><?php esc_html_e( 'Billboards, display, sponsored stories and newsletter partnerships. Always clearly labeled.', 'shepherd-editorial' ); ?></p>
		<div class="partner__links">
			<a class="btn" href="<?php echo esc_url( sue_url( 'advertise' ) ); ?>"><?php esc_html_e( 'See ad options', 'shepherd-editorial' ); ?></a>
		</div>
	</div>
</section>
