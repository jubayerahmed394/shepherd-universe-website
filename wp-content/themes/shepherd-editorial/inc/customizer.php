<?php
/**
 * Customizer: homepage and brand settings the owner can change without a developer.
 * Appearance → Customize → Shepherd Universe.
 *
 * @package ShepherdEditorial
 */

defined( 'ABSPATH' ) || exit;

/** Homepage sections in order: key => label. */
function sue_home_sections() {
	return array(
		'hero'        => __( 'Hero (cover story) and offers', 'shepherd-editorial' ),
		'billboard'   => __( 'Billboard ad under the cover story', 'shepherd-editorial' ),
		'topics'      => __( 'Puppies, Training, Rescue tiles', 'shepherd-editorial' ),
		'reels'       => __( 'Reels', 'shepherd-editorial' ),
		'latest'      => __( 'Latest articles', 'shepherd-editorial' ),
		'training'    => __( 'Training & behavior', 'shepherd-editorial' ),
		'puppies'     => __( 'Puppies', 'shepherd-editorial' ),
		'wellness'    => __( 'Wellness & nutrition', 'shepherd-editorial' ),
		'rescue'      => __( 'Rescue', 'shepherd-editorial' ),
		'sports'      => __( 'Dog sports', 'shepherd-editorial' ),
		'gear'        => __( 'Recommended Gear & Tools', 'shepherd-editorial' ),
		'breeds'      => __( 'Popular breeds', 'shepherd-editorial' ),
		'community'   => __( 'Submit your story', 'shepherd-editorial' ),
		'newsletter'  => __( 'Newsletter', 'shepherd-editorial' ),
		'partnership' => __( 'Brand partnership', 'shepherd-editorial' ),
	);
}

add_action(
	'customize_register',
	static function ( WP_Customize_Manager $wp_customize ) {
		$wp_customize->add_panel(
			'sue_panel',
			array(
				'title'       => __( 'Shepherd Universe', 'shepherd-editorial' ),
				'description' => __( 'Homepage sections, headlines and brand details.', 'shepherd-editorial' ),
				'priority'    => 30,
			)
		);

		$text = static function ( $id, $label, $section, $default = '', $type = 'text', $desc = '' ) use ( $wp_customize ) {
			$wp_customize->add_setting(
				'sue_' . $id,
				array(
					'default'           => $default,
					'sanitize_callback' => 'textarea' === $type ? 'sanitize_textarea_field' : ( 'url' === $type ? 'esc_url_raw' : ( 'number' === $type ? 'absint' : 'sanitize_text_field' ) ),
					'transport'         => 'refresh',
				)
			);
			$wp_customize->add_control(
				'sue_' . $id,
				array(
					'label'       => $label,
					'section'     => $section,
					'type'        => $type,
					'description' => $desc,
				)
			);
		};

		// Sections on/off.
		$wp_customize->add_section( 'sue_sections', array( 'title' => __( 'Homepage sections', 'shepherd-editorial' ), 'panel' => 'sue_panel' ) );
		foreach ( sue_home_sections() as $key => $label ) {
			$wp_customize->add_setting( 'sue_show_' . $key, array( 'default' => true, 'sanitize_callback' => 'wp_validate_boolean' ) );
			$wp_customize->add_control( 'sue_show_' . $key, array( 'label' => $label, 'section' => 'sue_sections', 'type' => 'checkbox' ) );
		}

		// Hero.
		$wp_customize->add_section( 'sue_hero', array( 'title' => __( 'Hero', 'shepherd-editorial' ), 'panel' => 'sue_panel' ) );
		$text( 'hero_post', __( 'Cover story post ID', 'shepherd-editorial' ), 'sue_hero', '', 'number', __( 'Leave empty to use the newest sticky post, then the newest post. Find the ID in Posts → hover a title.', 'shepherd-editorial' ) );
		$text( 'hero_eyebrow', __( 'Hero label', 'shepherd-editorial' ), 'sue_hero', __( 'Cover story', 'shepherd-editorial' ) );

		// Newsletter.
		$wp_customize->add_section( 'sue_news', array( 'title' => __( 'Newsletter band', 'shepherd-editorial' ), 'panel' => 'sue_panel' ) );
		$text( 'news_title', __( 'Title', 'shepherd-editorial' ), 'sue_news', __( 'The weekly letter for dog people', 'shepherd-editorial' ) );
		$text( 'news_text', __( 'Text', 'shepherd-editorial' ), 'sue_news', __( 'One useful email a week: practical training, good stories and honest gear advice. Sign up and get our free PDF, “10 Mistakes New Shepherd Owners Make”.', 'shepherd-editorial' ), 'textarea' );

		// Footer.
		$wp_customize->add_section( 'sue_footer', array( 'title' => __( 'Footer', 'shepherd-editorial' ), 'panel' => 'sue_panel' ) );
		$text( 'footer_about', __( 'About text', 'shepherd-editorial' ), 'sue_footer', __( 'Shepherd Universe is an independent dog magazine: stories, guides, sports, lifestyle and honest gear advice. We started with German Shepherds, and they still lead the pack.', 'shepherd-editorial' ), 'textarea' );
	}
);

/** Whether a homepage section is switched on. */
function sue_show( $key ) {
	return (bool) get_theme_mod( 'sue_show_' . $key, true );
}
