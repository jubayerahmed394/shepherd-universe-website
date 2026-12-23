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
		'hero'        => __( 'Cover story', 'shepherd-editorial' ),
		'billboard'   => __( 'Billboard ad', 'shepherd-editorial' ),
		'reels'       => __( 'Reels', 'shepherd-editorial' ),
		'latest'      => __( 'Stories, breeds and gear', 'shepherd-editorial' ),
		'topics'      => __( 'Puppies, Training, Rescue tiles', 'shepherd-editorial' ),
		'training'    => __( 'Training & behavior', 'shepherd-editorial' ),
		'puppies'     => __( 'Puppies', 'shepherd-editorial' ),
		'wellness'    => __( 'Wellness & nutrition', 'shepherd-editorial' ),
		'desks'       => __( 'Rescue, Sports and Lifestyle', 'shepherd-editorial' ),
		'gear'        => __( 'Recommended Gear & Tools', 'shepherd-editorial' ),
		'breeds'      => __( 'Popular breeds', 'shepherd-editorial' ),
		'community'   => __( 'Submit your story', 'shepherd-editorial' ),
		'newsletter'  => __( 'Newsletter', 'shepherd-editorial' ),
		'partnership' => __( 'Brand partnership', 'shepherd-editorial' ),
	);
}

/** Homepage texts the owner can change: section, field name, default text, long? Words between <em> tags are underlined; in the editor they’re written *like this*. */
function sue_home_texts() {
	return array(
		'hero_about' => array( 'Hero', 'Line above the cover story', __( 'Independent media for dog people', 'shepherd-editorial' ) ),
		'latest_label' => array( 'Latest', 'Label', __( 'Stories, breeds and gear', 'shepherd-editorial' ) ),
		'latest_title' => array( 'Latest', 'Title', __( 'The <em>latest</em>', 'shepherd-editorial' ) ),
		'topics_title' => array( 'Topic tiles', 'Title', __( 'Find your chapter', 'shepherd-editorial' ) ),
		'topics_text' => array( 'Topic tiles', 'Text', __( 'Every stage of life with a dog asks something different of you.', 'shepherd-editorial' ) ),
		'tile_puppies' => array( 'Topic tiles', 'Puppies tile', __( 'The first twelve months', 'shepherd-editorial' ) ),
		'tile_training' => array( 'Topic tiles', 'Training tile', __( 'Ten good minutes a day', 'shepherd-editorial' ) ),
		'tile_rescue' => array( 'Topic tiles', 'Rescue tile', __( 'Adoption, foster and trust', 'shepherd-editorial' ) ),
		'training_label' => array( 'Training', 'Label', __( 'Training & behavior', 'shepherd-editorial' ) ),
		'training_title' => array( 'Training', 'Title', __( 'Train the dog <em>in front of you</em>', 'shepherd-editorial' ) ),
		'reset_title' => array( 'Training', '30-Day Reset: title', __( 'The 30-Day Shepherd Reset', 'shepherd-editorial' ) ),
		'reset_text' => array( 'Training', '30-Day Reset: text', __( 'One focused task a day, five to ten minutes each, plus a printable calendar.', 'shepherd-editorial' ), true ),
		'puppies_label' => array( 'Puppies', 'Label', __( 'Eight weeks to twelve months', 'shepherd-editorial' ) ),
		'puppies_title' => array( 'Puppies', 'Title', __( 'The puppy year', 'shepherd-editorial' ) ),
		'wellness_label' => array( 'Wellness & nutrition', 'Label', __( 'Wellness & nutrition', 'shepherd-editorial' ) ),
		'wellness_title' => array( 'Wellness & nutrition', 'Title', __( 'Health, <em>explained clearly</em>', 'shepherd-editorial' ) ),
		'desk_rescue' => array( 'Rescue, Sports and Lifestyle', 'Rescue text', __( 'Adoption, foster and second chances', 'shepherd-editorial' ) ),
		'desk_sports' => array( 'Rescue, Sports and Lifestyle', 'Sports text', __( 'Give a clever dog a job', 'shepherd-editorial' ) ),
		'desk_lifestyle' => array( 'Rescue, Sports and Lifestyle', 'Lifestyle text', __( 'Home, travel and life together', 'shepherd-editorial' ) ),
		'gear_label' => array( 'Gear', 'Label', __( 'Gear', 'shepherd-editorial' ) ),
		'gear_title' => array( 'Gear', 'Title', __( 'Kit that <em>earns its place</em>', 'shepherd-editorial' ) ),
		'gear_list' => array( 'Gear', 'Title above the four products', __( 'The starter shortlist', 'shepherd-editorial' ) ),
		'breeds_label' => array( 'Breeds', 'Label', __( 'Breed profiles', 'shepherd-editorial' ) ),
		'breeds_title' => array( 'Breeds', 'Title', __( 'Know <em>the breed</em>', 'shepherd-editorial' ) ),
		'reels_label' => array( 'Reels', 'Label', __( 'Straight from our page', 'shepherd-editorial' ) ),
		'reels_title' => array( 'Reels', 'Title', __( 'Reels worth a <em>head tilt</em>', 'shepherd-editorial' ) ),
		'story_label' => array( 'Submit your story', 'Label', __( 'From the community', 'shepherd-editorial' ) ),
		'story_title' => array( 'Submit your story', 'Title', __( 'Your dog, our front page', 'shepherd-editorial' ) ),
		'story_text' => array( 'Submit your story', 'Text', __( 'A rescue, a senior, one very strange habit. Send a photo or clip and a few lines, and your dog could be our Shepherd of the Week.', 'shepherd-editorial' ), true ),
		'partner_title' => array( 'Advertise', 'Title', __( 'Advertise with us', 'shepherd-editorial' ) ),
		'partner_text' => array( 'Advertise', 'Text', __( 'Billboards, display, sponsored stories and newsletter partnerships. Always clearly labeled.', 'shepherd-editorial' ), true ),
		'news_label' => array( 'Newsletter', 'Label', __( 'Free, once a week', 'shepherd-editorial' ) ),
	);
}

/** One homepage text, ready to print. */
function sue_text( $key ) {
	$default = sue_home_texts()[ $key ][2];
	$own     = sue_mod( 'txt_' . $key, '' );
	return wp_kses( '' === $own ? $default : preg_replace( '/\*([^*]+)\*/', '<em>$1</em>', $own ), array( 'em' => array() ) );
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

		// Texts.
		$wp_customize->add_section( 'sue_texts', array( 'title' => __( 'Homepage texts', 'shepherd-editorial' ), 'description' => __( 'Put words between *stars* to highlight them. An empty field brings back the original text.', 'shepherd-editorial' ), 'panel' => 'sue_panel' ) );
		foreach ( sue_home_texts() as $key => $t ) {
			$text( 'txt_' . $key, $t[0] . ': ' . $t[1], 'sue_texts', preg_replace( '~</?em>~', '*', $t[2] ), empty( $t[3] ) ? 'text' : 'textarea' );
		}

		// Hero.
		$wp_customize->add_section( 'sue_hero', array( 'title' => __( 'Hero', 'shepherd-editorial' ), 'panel' => 'sue_panel' ) );
		$text( 'hero_post', __( 'Cover story post ID', 'shepherd-editorial' ), 'sue_hero', '', 'number', __( 'Leave empty to use the newest sticky post, then the newest post. Find the ID in Posts → hover a title.', 'shepherd-editorial' ) );
		$text( 'hero_eyebrow', __( 'Hero label', 'shepherd-editorial' ), 'sue_hero', __( 'Cover story', 'shepherd-editorial' ) );

		// Newsletter.
		$wp_customize->add_section( 'sue_news', array( 'title' => __( 'Newsletter band', 'shepherd-editorial' ), 'panel' => 'sue_panel' ) );
		$text( 'news_title', __( 'Title', 'shepherd-editorial' ), 'sue_news', __( 'The Shepherd Letter', 'shepherd-editorial' ) );
		$text( 'news_text', __( 'Text', 'shepherd-editorial' ), 'sue_news', __( 'One sharp, useful email a week on training, health and gear. Join and get our free PDF, “10 Mistakes New Shepherd Owners Make.”', 'shepherd-editorial' ), 'textarea' );

		// Footer.
		$wp_customize->add_section( 'sue_footer', array( 'title' => __( 'Footer', 'shepherd-editorial' ), 'panel' => 'sue_panel' ) );
		$text( 'footer_about', __( 'About text', 'shepherd-editorial' ), 'sue_footer', __( 'Independent dog media covering lifestyle, care, sport and gear. Built around the German Shepherd, for dog people everywhere.', 'shepherd-editorial' ), 'textarea' );
	}
);

/** Whether a homepage section is switched on. */
function sue_show( $key ) {
	return (bool) get_theme_mod( 'sue_show_' . $key, true );
}
