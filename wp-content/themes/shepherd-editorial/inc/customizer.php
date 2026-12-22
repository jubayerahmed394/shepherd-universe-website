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
		'hero'        => __( 'Hero (cover story)', 'shepherd-editorial' ),
		'featured'    => __( 'Featured stories', 'shepherd-editorial' ),
		'spotlight'   => __( 'German Shepherd spotlight', 'shepherd-editorial' ),
		'breeds'      => __( 'Popular breeds', 'shepherd-editorial' ),
		'training'    => __( 'Training & behaviour', 'shepherd-editorial' ),
		'wellness'    => __( 'Wellness & nutrition', 'shepherd-editorial' ),
		'latest'      => __( 'Latest articles', 'shepherd-editorial' ),
		'products'    => __( 'Recommended products', 'shepherd-editorial' ),
		'academy'     => __( 'Academy & guides', 'shepherd-editorial' ),
		'community'   => __( 'Community stories', 'shepherd-editorial' ),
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

		// Spotlight.
		$wp_customize->add_section( 'sue_spot', array( 'title' => __( 'German Shepherd spotlight', 'shepherd-editorial' ), 'panel' => 'sue_panel' ) );
		$text( 'spot_title', __( 'Title', 'shepherd-editorial' ), 'sue_spot', __( 'The German Shepherd, decoded', 'shepherd-editorial' ) );
		$text( 'spot_text', __( 'Intro', 'shepherd-editorial' ), 'sue_spot', __( 'Loyal, clever and famously intense. Everything we know about living well with the world’s most capable dog, from puppy biting to senior care.', 'shepherd-editorial' ), 'textarea' );
		$wp_customize->add_setting( 'sue_spot_image', array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'sue_spot_image', array( 'label' => __( 'Portrait image', 'shepherd-editorial' ), 'section' => 'sue_spot', 'mime_type' => 'image' ) ) );

		// Newsletter.
		$wp_customize->add_section( 'sue_news', array( 'title' => __( 'Newsletter band', 'shepherd-editorial' ), 'panel' => 'sue_panel' ) );
		$text( 'news_title', __( 'Title', 'shepherd-editorial' ), 'sue_news', __( 'The Shepherd letter. Start with the free guide.', 'shepherd-editorial' ) );
		$text( 'news_text', __( 'Text', 'shepherd-editorial' ), 'sue_news', __( 'One useful email a week: training that works, real owner stories and honest gear picks. Start with our free PDF, “10 Mistakes New Shepherd Owners Make”.', 'shepherd-editorial' ), 'textarea' );

		// Partnership.
		$wp_customize->add_section( 'sue_partner', array( 'title' => __( 'Partnership band', 'shepherd-editorial' ), 'panel' => 'sue_panel' ) );
		$text( 'stat_followers', __( 'Followers figure', 'shepherd-editorial' ), 'sue_partner', '396K' );
		$text( 'stat_followers_label', __( 'Followers label', 'shepherd-editorial' ), 'sue_partner', __( 'Facebook followers', 'shepherd-editorial' ) );
		$text( 'stat_two', __( 'Second figure', 'shepherd-editorial' ), 'sue_partner', '4' );
		$text( 'stat_two_label', __( 'Second label', 'shepherd-editorial' ), 'sue_partner', __( 'core markets: US, UK, Canada, Australia', 'shepherd-editorial' ) );
		$text( 'stat_three', __( 'Third figure', 'shepherd-editorial' ), 'sue_partner', 'US' );
		$text( 'stat_three_label', __( 'Third label', 'shepherd-editorial' ), 'sue_partner', __( 'our largest audience', 'shepherd-editorial' ) );

		// Footer.
		$wp_customize->add_section( 'sue_footer', array( 'title' => __( 'Footer', 'shepherd-editorial' ), 'panel' => 'sue_panel' ) );
		$text( 'footer_about', __( 'About text', 'shepherd-editorial' ), 'sue_footer', __( 'Shepherd Universe is an independent dog lifestyle magazine. We started with German Shepherds and now cover every breed: stories, training, wellness and honest product advice for owners in the US, UK, Canada and Australia.', 'shepherd-editorial' ), 'textarea' );
	}
);

/** Whether a homepage section is switched on. */
function sue_show( $key ) {
	return (bool) get_theme_mod( 'sue_show_' . $key, true );
}
