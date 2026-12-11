<?php
/**
 * Breed Universe profiles.
 *
 * Each breed is a term of the su_breed taxonomy. Its profile lives in term
 * meta, so adding a breed is: Posts > Breeds > Add new, then fill in the
 * fields. No template or code change is needed.
 *
 * Sections and quick facts are defined in one place (SECTIONS, FACTS), so a
 * new section is one array entry.
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Breeds {

	public const TAX = 'su_breed';

	/** Section key => heading. Stored as term meta "su_breed_{key}". */
	public const SECTIONS = array(
		'overview'    => 'Overview',
		'history'     => 'History',
		'temperament' => 'Temperament',
		'exercise'    => 'Exercise needs',
		'grooming'    => 'Grooming',
		'training'    => 'Training',
		'health'      => 'General health',
		'lifestyle'   => 'Suitable lifestyle',
		'sources'     => 'Sources',
	);

	/** Quick fact key => label. Stored as term meta "su_fact_{key}". */
	public const FACTS = array(
		'origin' => 'Origin',
		'size'   => 'Size',
		'energy' => 'Energy',
		'coat'   => 'Coat',
		'status' => 'Recognition',
	);

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register_meta' ), 20 );
		add_action( self::TAX . '_edit_form_fields', array( __CLASS__, 'edit_fields' ), 10, 1 );
		add_action( 'edited_' . self::TAX, array( __CLASS__, 'save_fields' ) );
	}

	public static function register_meta(): void {
		$keys = array_merge(
			array_map( static fn( $k ) => 'su_breed_' . $k, array_keys( self::SECTIONS ) ),
			array_map( static fn( $k ) => 'su_fact_' . $k, array_keys( self::FACTS ) )
		);
		foreach ( $keys as $key ) {
			register_term_meta(
				self::TAX,
				$key,
				array(
					'type'              => 'string',
					'single'            => true,
					'show_in_rest'      => true,
					'sanitize_callback' => str_starts_with( $key, 'su_fact_' ) ? 'sanitize_text_field' : 'wp_kses_post',
					'auth_callback'     => static fn() => current_user_can( 'manage_categories' ),
				)
			);
		}
	}

	public static function edit_fields( \WP_Term $term ): void {
		wp_nonce_field( 'su_breed_save', 'su_breed_nonce' );
		echo '<tr><th colspan="2"><h2>' . esc_html__( 'Breed Universe profile', 'shepherd-core' ) . '</h2><p class="description">' . esc_html__( 'Write general, sourced information. Do not give individual veterinary advice; the health section always ends with a "speak to your vet" note.', 'shepherd-core' ) . '</p></th></tr>';
		foreach ( self::FACTS as $k => $label ) {
			printf( '<tr class="form-field"><th scope="row"><label for="su_fact_%1$s">%2$s</label></th><td><input id="su_fact_%1$s" name="su_fact_%1$s" value="%3$s"></td></tr>', esc_attr( $k ), esc_html( $label ), esc_attr( (string) get_term_meta( $term->term_id, 'su_fact_' . $k, true ) ) );
		}
		foreach ( self::SECTIONS as $k => $label ) {
			printf( '<tr class="form-field"><th scope="row"><label for="su_breed_%1$s">%2$s</label></th><td><textarea id="su_breed_%1$s" name="su_breed_%1$s" rows="4">%3$s</textarea></td></tr>', esc_attr( $k ), esc_html( $label ), esc_textarea( (string) get_term_meta( $term->term_id, 'su_breed_' . $k, true ) ) );
		}
	}

	public static function save_fields( int $term_id ): void {
		if ( ! isset( $_POST['su_breed_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['su_breed_nonce'] ) ), 'su_breed_save' ) || ! current_user_can( 'manage_categories' ) ) {
			return;
		}
		foreach ( array_keys( self::FACTS ) as $k ) {
			update_term_meta( $term_id, 'su_fact_' . $k, sanitize_text_field( wp_unslash( $_POST[ 'su_fact_' . $k ] ?? '' ) ) );
		}
		foreach ( array_keys( self::SECTIONS ) as $k ) {
			update_term_meta( $term_id, 'su_breed_' . $k, wp_kses_post( wp_unslash( $_POST[ 'su_breed_' . $k ] ?? '' ) ) );
		}
	}

	/** Profile of the breed being viewed: quick facts, jump links, sections. */
	public static function render_profile(): string {
		$term = get_queried_object();
		if ( ! $term instanceof \WP_Term || self::TAX !== $term->taxonomy ) {
			return '';
		}
		$facts = '';
		foreach ( self::FACTS as $k => $label ) {
			$v = (string) get_term_meta( $term->term_id, 'su_fact_' . $k, true );
			if ( '' !== $v ) {
				$facts .= '<div><dt>' . esc_html( $label ) . '</dt><dd>' . esc_html( $v ) . '</dd></div>';
			}
		}
		$nav      = '';
		$sections = '';
		foreach ( self::SECTIONS as $k => $label ) {
			$text = (string) get_term_meta( $term->term_id, 'su_breed_' . $k, true );
			if ( '' === trim( $text ) ) {
				continue;
			}
			$id        = 'breed-' . $k;
			$nav      .= '<li><a href="#' . esc_attr( $id ) . '">' . esc_html( $label ) . '</a></li>';
			$extra     = 'health' === $k ? '<p class="su-note su-breed-profile__vet">' . esc_html__( 'General information only, not veterinary advice. Every dog is an individual: talk to your veterinarian about your own dog, and ask breeders for the health screening results of both parents.', 'shepherd-core' ) . '</p>' : '';
			$sections .= '<section class="su-breed-profile__section" id="' . esc_attr( $id ) . '"><h2>' . esc_html( $label ) . '</h2>' . wp_kses_post( wpautop( $text ) ) . $extra . '</section>';
		}
		if ( ! $facts && ! $sections ) {
			return '';
		}
		return '<div class="su-breed-profile">' .
			( $facts ? '<dl class="su-breed-facts">' . $facts . '</dl>' : '' ) .
			'<div class="su-breed-profile__body">' .
			( $nav ? '<nav class="su-breed-profile__nav" aria-label="' . esc_attr__( 'On this page', 'shepherd-core' ) . '"><p class="su-eyebrow">' . esc_html__( 'On this page', 'shepherd-core' ) . '</p><ol>' . $nav . '</ol></nav>' : '' ) .
			'<div class="su-breed-profile__sections">' . $sections . '</div></div></div>';
	}
}
