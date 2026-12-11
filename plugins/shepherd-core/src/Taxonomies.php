<?php
/**
 * Shared taxonomies.
 *
 * su_breed links content across every division (articles, products, dogs,
 * courses, directory listings) and powers the /breeds/{breed}/ hub pages.
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Taxonomies {

	/** Magazine categories from the project specification: slug => name. */
	public const MAGAZINE_CATEGORIES = array(
		'latest'           => 'Latest Stories',
		'news'             => 'Dog News',
		'breed-guides'     => 'Breed Guides',
		'dog-facts'        => 'Dog Facts',
		'lifestyle'        => 'Dog Lifestyle',
		'product-reviews'  => 'Product Reviews',
		'rescue-adoption'  => 'Rescue & Adoption',
		'owner-stories'    => 'Dog Owner Stories',
		'german-shepherds' => 'German Shepherds',
		'training'         => 'Dog Training',
		'behaviour'        => 'Dog Behaviour',
		'health'           => 'Dog Health',
		'nutrition'        => 'Nutrition',
		'puppies'          => 'Puppies',
		'senior-dogs'      => 'Senior Dogs',
	);

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register' ) );
	}

	/**
	 * Post types that use the breed taxonomy. Types from plugins that are not
	 * active are skipped automatically by WordPress.
	 *
	 * @return string[]
	 */
	public static function breed_object_types(): array {
		return (array) apply_filters(
			'shepherd_core_breed_object_types',
			array( 'post', 'product', 'su_dog', 'courses', 'gd_place' )
		);
	}

	public static function register(): void {
		register_taxonomy(
			'su_breed',
			self::breed_object_types(),
			array(
				'labels'            => array(
					'name'          => __( 'Breeds', 'shepherd-core' ),
					'singular_name' => __( 'Breed', 'shepherd-core' ),
					'search_items'  => __( 'Search breeds', 'shepherd-core' ),
					'all_items'     => __( 'All breeds', 'shepherd-core' ),
					'edit_item'     => __( 'Edit breed', 'shepherd-core' ),
					'add_new_item'  => __( 'Add new breed', 'shepherd-core' ),
					'menu_name'     => __( 'Breeds', 'shepherd-core' ),
				),
				'public'            => true,
				'hierarchical'      => true, // Checkbox UI; allows breed groups later.
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array(
					'slug'       => 'breeds',
					'with_front' => false,
				),
				'capabilities'      => array(
					'manage_terms' => 'manage_categories',
					'edit_terms'   => 'manage_categories',
					'delete_terms' => 'manage_categories',
					'assign_terms' => 'edit_posts',
				),
			)
		);
	}

	/** Create required terms if they are missing. Never overwrites existing terms. */
	public static function seed_terms(): void {
		foreach ( self::MAGAZINE_CATEGORIES as $slug => $name ) {
			if ( ! term_exists( $slug, 'category' ) ) {
				wp_insert_term( $name, 'category', array( 'slug' => $slug ) );
			}
		}

		// Editors tag articles "trending" to feature them in the homepage Trending section.
		if ( ! term_exists( 'trending', 'post_tag' ) ) {
			wp_insert_term( 'Trending', 'post_tag', array( 'slug' => 'trending' ) );
		}

		Films::seed_terms();
		Academy::seed_terms();
		Directory::seed_terms();
		if ( taxonomy_exists( 'product_cat' ) && ! term_exists( 'training-equipment', 'product_cat' ) ) {
			wp_insert_term( 'Training Equipment', 'product_cat', array( 'slug' => 'training-equipment' ) );
		}

		$breeds = array(
			'german-shepherd' => 'German Shepherd',
			'mixed-unknown'   => 'Mixed / Unknown',
		);
		foreach ( $breeds as $slug => $name ) {
			if ( ! term_exists( $slug, 'su_breed' ) ) {
				wp_insert_term( $name, 'su_breed', array( 'slug' => $slug ) );
			}
		}
	}
}
