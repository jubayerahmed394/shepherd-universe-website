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
		<h2 class="partner__title" id="partner-title"><?php echo sue_text( 'partner_title' ); ?></h2>
		<p><?php echo sue_text( 'partner_text' ); ?></p>
		<div class="partner__links">
			<a class="btn" href="<?php echo esc_url( sue_url( 'advertise' ) ); ?>"><?php esc_html_e( 'See ad options', 'shepherd-editorial' ); ?></a>
		</div>
	</div>
</section>
