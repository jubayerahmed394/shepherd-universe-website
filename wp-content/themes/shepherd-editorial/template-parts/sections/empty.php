<?php
/**
 * Nothing found: helpful next steps.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="empty">
	<?php echo sue_icon( 'paw' ); // phpcs:ignore ?>
	<h2><?php esc_html_e( 'Nothing here yet', 'shepherd-editorial' ); ?></h2>
	<p><?php esc_html_e( 'We’re adding new stories every week. Try a search, or start with one of these.', 'shepherd-editorial' ); ?></p>
	<form role="search" method="get" class="empty__search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<label class="screen-reader-text" for="empty-search"><?php esc_html_e( 'Search', 'shepherd-editorial' ); ?></label>
		<input id="empty-search" type="search" name="s" placeholder="<?php esc_attr_e( 'Search the site', 'shepherd-editorial' ); ?>">
		<button class="btn" type="submit"><?php esc_html_e( 'Search', 'shepherd-editorial' ); ?></button>
	</form>
	<ul class="empty__links">
		<li><a href="<?php echo esc_url( sue_url( 'start-here' ) ); ?>"><?php esc_html_e( 'Start here', 'shepherd-editorial' ); ?></a></li>
		<li><a href="<?php echo esc_url( sue_url( 'german-shepherd' ) ); ?>"><?php esc_html_e( 'German Shepherd', 'shepherd-editorial' ); ?></a></li>
		<li><a href="<?php echo esc_url( sue_url( 'training' ) ); ?>"><?php esc_html_e( 'Training', 'shepherd-editorial' ); ?></a></li>
		<li><a href="<?php echo esc_url( sue_url( 'product-reviews' ) ); ?>"><?php esc_html_e( 'Gear guides', 'shepherd-editorial' ); ?></a></li>
	</ul>
</div>
