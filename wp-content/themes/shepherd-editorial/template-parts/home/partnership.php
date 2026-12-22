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
		<h2 class="partner__title" id="partner-title"><?php esc_html_e( 'Have a product a Shepherd would approve of?', 'shepherd-editorial' ); ?></h2>
		<p><?php esc_html_e( 'We work with a few brands at a time, always clearly labeled.', 'shepherd-editorial' ); ?></p>
		<a class="btn btn--line" href="<?php echo esc_url( sue_url( 'partners' ) ); ?>"><?php esc_html_e( 'Partner with us', 'shepherd-editorial' ); ?></a>
	</div>
</section>
