<?php
/**
 * Affiliate commerce tools (shop phase 2).
 *
 * - Trackable outbound links: every external product button points to
 *   /go/{product-id}/. That route counts the click (no cookies, no personal
 *   data) and redirects to the retailer URL stored on the product. Changing a
 *   retailer link is therefore one edit on the product, never an edit per page.
 * - Editorial fields: pros, cons and recommended dog sizes, edited in a
 *   "Shepherd: affiliate details" box on the product screen.
 * - Blocks: shepherd/product-proscons (single product) and
 *   shepherd/product-compare (comparison table for a category or problem).
 *
 * Prices are never invented: WooCommerce shows a price only when an editor
 * enters one, together with the date it was checked (su_price_checked).
 *
 * @package ShepherdCore
 */

namespace ShepherdCore;

defined( 'ABSPATH' ) || exit;

final class Affiliate {

	public const META_PROS    = 'su_pros';
	public const META_CONS    = 'su_cons';
	public const META_SIZES   = 'su_dog_sizes';
	public const META_CHECKED = 'su_price_checked';
	public const META_CLICKS  = '_su_clicks';
	public const QUERY_VAR    = 'su_go';

	/** Recommended dog size slug => label. */
	public const DOG_SIZES = array(
		'small'  => 'Small (under 25 lb / 11 kg)',
		'medium' => 'Medium (25–55 lb / 11–25 kg)',
		'large'  => 'Large (55–90 lb / 25–41 kg)',
		'giant'  => 'Giant (over 90 lb / 41 kg)',
	);

	public static function init(): void {
		add_action( 'init', array( __CLASS__, 'register_meta' ) );
		add_action( 'init', array( __CLASS__, 'add_rules' ) );
		add_filter( 'query_vars', static fn( $vars ) => array_merge( (array) $vars, array( self::QUERY_VAR ) ) );
		add_action( 'template_redirect', array( __CLASS__, 'maybe_redirect' ), 1 );
		add_filter( 'woocommerce_product_add_to_cart_url', array( __CLASS__, 'tracked_url' ), 20, 2 );
		add_filter( 'robots_txt', array( __CLASS__, 'robots' ), 20, 2 );
		add_filter( 'woocommerce_get_price_html', array( __CLASS__, 'price_html' ), 20, 2 );
		add_action( 'add_meta_boxes_product', array( __CLASS__, 'add_box' ) );
		add_action( 'save_post_product', array( __CLASS__, 'save_box' ), 10, 2 );
		add_filter( 'manage_edit-product_columns', array( __CLASS__, 'columns' ), 20 );
		add_action( 'manage_product_posts_custom_column', array( __CLASS__, 'column' ), 20, 2 );
	}

	public static function register_meta(): void {
		$auth = static fn( $allowed, $meta_key, $post_id ) => current_user_can( 'edit_post', $post_id );
		foreach ( array( self::META_PROS, self::META_CONS ) as $key ) {
			register_post_meta( 'product', $key, array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'sanitize_textarea_field', 'auth_callback' => $auth ) );
		}
		register_post_meta( 'product', self::META_SIZES, array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => array( __CLASS__, 'sanitize_sizes' ), 'auth_callback' => $auth ) );
		register_post_meta( 'product', self::META_CHECKED, array( 'type' => 'string', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => array( __CLASS__, 'sanitize_date' ), 'auth_callback' => $auth ) );
	}

	public static function add_rules(): void {
		add_rewrite_rule( '^go/([0-9]+)/?$', 'index.php?' . self::QUERY_VAR . '=$matches[1]', 'top' );
	}

	/* ---------------------------------------------------------------- Helpers */

	public static function sanitize_sizes( $value ): string {
		$picked = array_intersect( array_map( 'sanitize_key', explode( ',', (string) $value ) ), array_keys( self::DOG_SIZES ) );
		return implode( ',', array_values( array_unique( $picked ) ) );
	}

	public static function sanitize_date( $value ): string {
		$value = sanitize_text_field( (string) $value );
		return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : '';
	}

	/** Lines of a textarea field, trimmed, empties removed. */
	public static function lines( int $product_id, string $key ): array {
		return array_values( array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $product_id, $key, true ) ) ) ) );
	}

	public static function sizes( int $product_id ): array {
		$slugs = array_filter( explode( ',', (string) get_post_meta( $product_id, self::META_SIZES, true ) ) );
		return array_values( array_intersect_key( self::DOG_SIZES, array_flip( $slugs ) ) );
	}

	/** Short size labels ("Small, Medium") for tables and cards. */
	public static function size_names( int $product_id ): string {
		return implode( ', ', array_map( static fn( $l ) => strtok( $l, ' ' ), self::sizes( $product_id ) ) );
	}

	public static function go_url( int $product_id ): string {
		return home_url( '/go/' . $product_id . '/' );
	}

	/** Retailer URL of a live (non-demo, published, external) product, or ''. */
	public static function destination( int $product_id ): string {
		if ( ! function_exists( 'wc_get_product' ) || 'publish' !== get_post_status( $product_id ) || Store::is_demo( $product_id ) ) {
			return '';
		}
		$product = wc_get_product( $product_id );
		if ( ! $product || ! $product->is_type( 'external' ) ) {
			return '';
		}
		$url = (string) $product->get_product_url( 'edit' );
		return wp_http_validate_url( $url ) && preg_match( '#^https?://#i', $url ) ? $url : '';
	}

	public static function clicks( int $product_id ): int {
		return (int) get_post_meta( $product_id, self::META_CLICKS, true );
	}

	/* ---------------------------------------------------------------- Routing */

	public static function tracked_url( $url, $product ) {
		if ( $product instanceof \WC_Product && $product->is_type( 'external' ) && self::destination( $product->get_id() ) ) {
			return self::go_url( $product->get_id() );
		}
		return $url;
	}

	public static function maybe_redirect(): void {
		$id = (int) get_query_var( self::QUERY_VAR );
		if ( ! $id ) {
			return;
		}
		nocache_headers();
		header( 'X-Robots-Tag: noindex, nofollow' );
		$dest = self::destination( $id );
		if ( ! $dest ) {
			// Unknown, demo or unpublished product: send people to the shop instead of a dead end.
			wp_safe_redirect( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ), 302, 'Shepherd Core' );
			exit;
		}
		if ( ! self::is_bot() ) {
			update_post_meta( $id, self::META_CLICKS, self::clicks( $id ) + 1 );
			$month = '_su_clicks_' . gmdate( 'Ym' );
			update_post_meta( $id, $month, (int) get_post_meta( $id, $month, true ) + 1 );
		}
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		wp_redirect( $dest, 302, 'Shepherd Core' ); // phpcs:ignore WordPress.Security.SafeRedirect -- destination is an editor-entered retailer URL, validated above.
		exit;
	}

	private static function is_bot(): bool {
		$ua = isset( $_SERVER['HTTP_USER_AGENT'] ) ? strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) ) : '';
		return '' === $ua || (bool) preg_match( '/bot|crawl|spider|slurp|preview|headless|monitor/', $ua );
	}

	public static function robots( $output, $public ): string {
		$output = (string) $output;
		if ( ! $public || str_contains( $output, 'Disallow: /go/' ) ) {
			return $output;
		}
		// Keep the rule inside the user-agent group, before any Sitemap lines.
		$pos = strpos( $output, "\nSitemap:" );
		return false === $pos ? rtrim( $output ) . "\nDisallow: /go/\n" : rtrim( substr( $output, 0, $pos ) ) . "\nDisallow: /go/\n" . substr( $output, $pos );
	}

	/** External product prices appear only with the date an editor checked them. */
	public static function price_html( $html, $product ): string {
		if ( ! $product instanceof \WC_Product || ! $product->is_type( 'external' ) ) {
			return (string) $html;
		}
		$checked = (string) get_post_meta( $product->get_id(), self::META_CHECKED, true );
		if ( '' === $html || ! $checked || Store::is_demo( $product->get_id() ) ) {
			return '';
		}
		/* translators: %s: date */
		return $html . ' <span class="su-price-checked">' . esc_html( sprintf( __( 'at the retailer, checked %s. Prices change.', 'shepherd-core' ), date_i18n( get_option( 'date_format' ), strtotime( $checked ) ) ) ) . '</span>';
	}

	/* ---------------------------------------------------------------- Admin */

	public static function add_box(): void {
		add_meta_box( 'su-affiliate', __( 'Shepherd: affiliate details', 'shepherd-core' ), array( __CLASS__, 'render_box' ), 'product', 'normal', 'high' );
	}

	public static function render_box( \WP_Post $post ): void {
		wp_nonce_field( 'su_affiliate_save', 'su_affiliate_nonce' );
		$val   = static fn( $k ) => (string) get_post_meta( $post->ID, $k, true );
		$sizes = array_filter( explode( ',', $val( self::META_SIZES ) ) );
		echo '<p><label><strong>' . esc_html__( 'Retailer name', 'shepherd-core' ) . '</strong><br><input class="widefat" name="su_retailer" value="' . esc_attr( $val( Store::META_RETAILER ) ) . '"></label></p>';
		echo '<p class="description">' . esc_html__( 'The retailer link itself is the "Product URL" in the Product data box. Visitors reach it through a tracked /go/ link.', 'shepherd-core' ) . '</p>';
		foreach ( array( self::META_PROS => __( 'Pros (one per line)', 'shepherd-core' ), self::META_CONS => __( 'Cons (one per line)', 'shepherd-core' ) ) as $k => $label ) {
			echo '<p><label><strong>' . esc_html( $label ) . '</strong><br><textarea class="widefat" rows="3" name="' . esc_attr( $k ) . '">' . esc_textarea( $val( $k ) ) . '</textarea></label></p>';
		}
		echo '<fieldset><legend><strong>' . esc_html__( 'Recommended dog size', 'shepherd-core' ) . '</strong></legend>';
		foreach ( self::DOG_SIZES as $slug => $label ) {
			printf( '<label style="margin-right:1em"><input type="checkbox" name="su_dog_sizes[]" value="%s"%s> %s</label>', esc_attr( $slug ), checked( in_array( $slug, $sizes, true ), true, false ), esc_html( $label ) );
		}
		echo '</fieldset>';
		echo '<p><label><strong>' . esc_html__( 'Price last checked (YYYY-MM-DD)', 'shepherd-core' ) . '</strong><br><input type="date" name="su_price_checked" value="' . esc_attr( $val( self::META_CHECKED ) ) . '"></label><br><span class="description">' . esc_html__( 'Leave the price empty unless you have checked it at the retailer. A price is shown only with this date.', 'shepherd-core' ) . '</span></p>';
		/* translators: %d: number of outbound clicks */
		echo '<p>' . esc_html( sprintf( __( 'Outbound clicks recorded: %d', 'shepherd-core' ), self::clicks( $post->ID ) ) ) . '</p>';
	}

	public static function save_box( int $post_id, \WP_Post $post ): void {
		if ( ! isset( $_POST['su_affiliate_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['su_affiliate_nonce'] ) ), 'su_affiliate_save' ) ) {
			return;
		}
		if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		update_post_meta( $post_id, Store::META_RETAILER, sanitize_text_field( wp_unslash( $_POST['su_retailer'] ?? '' ) ) );
		update_post_meta( $post_id, self::META_PROS, sanitize_textarea_field( wp_unslash( $_POST[ self::META_PROS ] ?? '' ) ) );
		update_post_meta( $post_id, self::META_CONS, sanitize_textarea_field( wp_unslash( $_POST[ self::META_CONS ] ?? '' ) ) );
		$sizes = isset( $_POST['su_dog_sizes'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['su_dog_sizes'] ) ) : array();
		update_post_meta( $post_id, self::META_SIZES, self::sanitize_sizes( implode( ',', $sizes ) ) );
		update_post_meta( $post_id, self::META_CHECKED, self::sanitize_date( wp_unslash( $_POST['su_price_checked'] ?? '' ) ) );
	}

	public static function columns( array $cols ): array {
		$cols['su_clicks'] = __( 'Clicks', 'shepherd-core' );
		return $cols;
	}

	public static function column( string $col, int $post_id ): void {
		if ( 'su_clicks' === $col ) {
			echo esc_html( Store::is_demo( $post_id ) ? '—' : (string) self::clicks( $post_id ) );
		}
	}

	/* ---------------------------------------------------------------- Blocks */

	public static function render_proscons( array $attrs, string $content, $block ): string {
		$id = $block instanceof \WP_Block && ! empty( $block->context['postId'] ) ? (int) $block->context['postId'] : (int) get_the_ID();
		if ( 'product' !== get_post_type( $id ) ) {
			return '';
		}
		$pros  = self::lines( $id, self::META_PROS );
		$cons  = self::lines( $id, self::META_CONS );
		$sizes = self::sizes( $id );
		if ( ! $pros && ! $cons && ! $sizes ) {
			return '';
		}
		$list = static fn( array $items ) => '<ul>' . implode( '', array_map( static fn( $i ) => '<li>' . esc_html( $i ) . '</li>', $items ) ) . '</ul>';
		$out  = '<section class="su-proscons" aria-label="' . esc_attr__( 'Pros, cons and fit', 'shepherd-core' ) . '">';
		if ( $pros ) {
			$out .= '<div class="su-proscons__col su-proscons__col--pro"><h2>' . esc_html__( 'What we like', 'shepherd-core' ) . '</h2>' . $list( $pros ) . '</div>';
		}
		if ( $cons ) {
			$out .= '<div class="su-proscons__col su-proscons__col--con"><h2>' . esc_html__( 'Worth knowing', 'shepherd-core' ) . '</h2>' . $list( $cons ) . '</div>';
		}
		if ( $sizes ) {
			$out .= '<div class="su-proscons__col su-proscons__col--fit"><h2>' . esc_html__( 'Best for dogs that are', 'shepherd-core' ) . '</h2>' . $list( $sizes ) . '</div>';
		}
		return $out . '</section>';
	}

	/**
	 * Comparison table. Uses attrs.category (product_cat slug) or, on a product
	 * category / problem archive, the term being viewed.
	 */
	public static function render_compare( array $attrs ): string {
		if ( ! post_type_exists( 'product' ) ) {
			return '';
		}
		$tax_query = array();
		$term      = get_queried_object();
		if ( ! empty( $attrs['category'] ) ) {
			$tax_query[] = array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => sanitize_title( $attrs['category'] ) );
		} elseif ( $term instanceof \WP_Term && in_array( $term->taxonomy, array( 'product_cat', Store::TAX_PROBLEM ), true ) ) {
			$tax_query[] = array( 'taxonomy' => $term->taxonomy, 'terms' => $term->term_id );
		}
		$products = get_posts(
			array(
				'post_type'   => 'product',
				'numberposts' => max( 2, min( 8, (int) ( $attrs['count'] ?? 6 ) ) ),
				'tax_query'   => $tax_query, // phpcs:ignore WordPress.DB.SlowDBQuery
				'orderby'     => 'menu_order title',
				'order'       => 'ASC',
			)
		);
		if ( count( $products ) < 2 ) {
			return '';
		}
		$rows = '';
		foreach ( $products as $p ) {
			$problems = get_the_terms( $p->ID, Store::TAX_PROBLEM );
			$pros     = self::lines( $p->ID, self::META_PROS );
			$retailer = (string) get_post_meta( $p->ID, Store::META_RETAILER, true );
			$demo     = Store::is_demo( $p->ID );
			$rows    .= sprintf(
				'<tr><th scope="row"><a href="%1$s">%2$s</a>%3$s</th><td data-l="%4$s">%5$s</td><td data-l="%6$s">%7$s</td><td data-l="%8$s">%9$s</td><td data-l="%10$s">%11$s</td></tr>',
				esc_url( get_permalink( $p ) ),
				esc_html( get_the_title( $p ) ),
				$demo ? ' <span class="su-badge">' . esc_html__( 'Demo', 'shepherd-core' ) . '</span>' : '',
				esc_attr__( 'Solves', 'shepherd-core' ),
				esc_html( $problems && ! is_wp_error( $problems ) ? $problems[0]->name : '—' ),
				esc_attr__( 'Dog size', 'shepherd-core' ),
				esc_html( self::size_names( $p->ID ) ?: '—' ),
				esc_attr__( 'Standout', 'shepherd-core' ),
				esc_html( $pros[0] ?? '—' ),
				esc_attr__( 'Retailer', 'shepherd-core' ),
				esc_html( $demo ? __( 'Not set (demo)', 'shepherd-core' ) : ( $retailer ?: '—' ) )
			);
		}
		return '<section class="su-compare"><h2 class="su-compare__title">' . esc_html( $attrs['title'] ?? __( 'Compare at a glance', 'shepherd-core' ) ) . '</h2><div class="su-compare__scroll"><table class="su-compare__table"><thead><tr><th scope="col">' . esc_html__( 'Product', 'shepherd-core' ) . '</th><th scope="col">' . esc_html__( 'Solves', 'shepherd-core' ) . '</th><th scope="col">' . esc_html__( 'Dog size', 'shepherd-core' ) . '</th><th scope="col">' . esc_html__( 'Standout', 'shepherd-core' ) . '</th><th scope="col">' . esc_html__( 'Retailer', 'shepherd-core' ) . '</th></tr></thead><tbody>' . $rows . '</tbody></table></div><p class="su-note">' . esc_html__( 'Our notes are editorial opinion, not lab tests. Always check fit and specifications on the retailer\'s page.', 'shepherd-core' ) . '</p></section>';
	}
}
