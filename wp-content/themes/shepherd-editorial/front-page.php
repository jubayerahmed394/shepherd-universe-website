<?php
/**
 * Homepage. Each section is a template part and can be switched off in
 * Appearance → Customize → Shepherd Universe → Homepage sections.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

if ( 'posts' === get_option( 'show_on_front' ) ) {
	get_template_part( 'index' );
	return;
}

get_header();

foreach ( array_keys( sue_home_sections() ) as $sue_section ) {
	if ( sue_show( $sue_section ) ) {
		get_template_part( 'template-parts/home/' . $sue_section );
	}
}

get_footer();
