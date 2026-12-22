<?php
/**
 * Template Name: Landing page (full width, no title)
 * Description: For campaign pages: the content controls the whole layout.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<div class="landing"><?php the_content(); ?></div>
	<?php
endwhile;
get_footer();
