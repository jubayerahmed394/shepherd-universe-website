<?php
/**
 * Site header: masthead, primary navigation, search and mobile drawer.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'shepherd-editorial' ); ?></a>

<header class="masthead" data-masthead>
	<div class="container masthead__inner">
		<button class="icon-btn masthead__menu" type="button" aria-controls="drawer" aria-expanded="false" data-drawer-open>
			<?php echo sue_icon( 'menu' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Menu', 'shepherd-editorial' ); ?></span>
		</button>

		<?php sue_wordmark( 'masthead__brand' ); ?>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Sections', 'shepherd-editorial' ); ?>">
			<?php sue_menu( 'primary', 'primary-nav__menu' ); ?>
		</nav>

		<div class="masthead__actions">
			<button class="icon-btn" type="button" aria-controls="site-search" aria-expanded="false" data-search-toggle>
				<?php echo sue_icon( 'search' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Search', 'shepherd-editorial' ); ?></span>
			</button>
			<a class="icon-btn masthead__fb" href="<?php echo esc_url( sue_facebook_url() ); ?>" target="_blank" rel="noopener me"><?php echo sue_icon( 'facebook' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Shepherd Universe on Facebook (opens in a new tab)', 'shepherd-editorial' ); ?></span></a>
			<a class="btn btn--line btn--sm masthead__cta" href="<?php echo esc_url( sue_url( 'free-guide' ) ); ?>"><?php esc_html_e( 'Free guide', 'shepherd-editorial' ); ?></a>
		</div>
	</div>

	<div class="site-search" id="site-search" hidden>
		<div class="container">
			<form role="search" method="get" class="site-search__form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="site-search-input"><?php esc_html_e( 'Search Shepherd Universe', 'shepherd-editorial' ); ?></label>
				<?php echo sue_icon( 'search' ); // phpcs:ignore ?>
				<input id="site-search-input" type="search" name="s" placeholder="<?php esc_attr_e( 'Search guides, stories and gear', 'shepherd-editorial' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
				<button class="btn btn--espresso btn--sm" type="submit"><?php esc_html_e( 'Search', 'shepherd-editorial' ); ?></button>
			</form>
		</div>
	</div>
</header>

<div class="drawer" id="drawer" hidden data-drawer>
	<div class="drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'shepherd-editorial' ); ?>">
		<div class="drawer__head">
			<?php sue_wordmark( 'wordmark--light' ); ?>
			<button class="icon-btn" type="button" data-drawer-close><?php echo sue_icon( 'close' ); // phpcs:ignore ?><span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'shepherd-editorial' ); ?></span></button>
		</div>
		<form role="search" method="get" class="drawer__search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="drawer-search"><?php esc_html_e( 'Search', 'shepherd-editorial' ); ?></label>
			<input id="drawer-search" type="search" name="s" placeholder="<?php esc_attr_e( 'Search', 'shepherd-editorial' ); ?>">
		</form>
		<nav aria-label="<?php esc_attr_e( 'Sections', 'shepherd-editorial' ); ?>"><?php sue_menu( 'primary', 'drawer__menu' ); ?></nav>
		<nav aria-label="<?php esc_attr_e( 'More', 'shepherd-editorial' ); ?>"><?php sue_menu( 'utility', 'drawer__menu drawer__menu--small' ); ?></nav>
		<a class="btn btn--olive drawer__cta" href="<?php echo esc_url( sue_url( 'free-guide' ) ); ?>"><?php esc_html_e( 'Get the free guide', 'shepherd-editorial' ); ?></a>
		<a class="fb-link" href="<?php echo esc_url( sue_facebook_url() ); ?>" target="_blank" rel="noopener me"><?php echo sue_icon( 'facebook' ); // phpcs:ignore ?><?php esc_html_e( 'Follow us on Facebook', 'shepherd-editorial' ); ?></a>
	</div>
</div>

<main id="main" class="site-main">
