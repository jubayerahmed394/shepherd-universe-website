<?php
/**
 * Shortcodes the owner can paste into any page or article.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

/** Opening form markup shared by every form. */
function sup_form_open( $type, $class = '', $upload = false ) {
	static $n = 0;
	++$n;
	$html = '<form class="su-form ' . esc_attr( $class ) . '" method="post" action="' . esc_url( rest_url( 'su/v1/form' ) ) . '" data-su-form' . ( $upload ? ' enctype="multipart/form-data"' : '' ) . '>';
	return $html . '<input type="hidden" name="su_type" value="' . esc_attr( $type ) . '"><div class="su-hp" aria-hidden="true"><label>Leave empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>';
}

/** One field. */
function sup_field( $label, $name, $type = 'text', $extra = '', $options = array() ) {
	static $n = 0;
	$id   = 'su-' . $name . '-' . ( ++$n );
	$html = '<div class="su-field"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label>';
	if ( 'textarea' === $type ) {
		$html .= '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" ' . $extra . '></textarea>';
	} elseif ( 'select' === $type ) {
		$html .= '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '">';
		foreach ( $options as $o ) {
			$html .= '<option>' . esc_html( $o ) . '</option>';
		}
		$html .= '</select>';
	} else {
		$html .= '<input id="' . esc_attr( $id ) . '" type="' . esc_attr( $type ) . '" name="' . esc_attr( $name ) . '" ' . $extra . '>';
	}
	return $html . '</div>';
}

/** Privacy page URL. */
function sup_privacy_link() {
	return '<a href="' . esc_url( home_url( '/privacy-policy/' ) ) . '">' . esc_html__( 'privacy policy', 'shepherd-platform' ) . '</a>';
}

add_shortcode(
	'su_newsletter',
	static function ( $atts ) {
		$a    = shortcode_atts( array( 'source' => 'page', 'style' => 'inline', 'button' => 'Subscribe', 'lead' => 'letter', 'name' => '' ), $atts );
		$html = sup_form_open( 'newsletter', 'su-form--' . sanitize_html_class( $a['style'] ) );
		$html .= '<input type="hidden" name="lead" value="' . esc_attr( $a['lead'] ) . '"><input type="hidden" name="source" value="' . esc_attr( $a['source'] ) . '">';
		if ( $a['name'] ) {
			$html .= sup_field( __( 'First name (optional)', 'shepherd-platform' ), 'name', 'text', 'autocomplete="given-name"' );
		}
		$html .= '<div class="su-form__row">' . sup_field( __( 'Email address', 'shepherd-platform' ), 'email', 'email', 'required autocomplete="email" placeholder="you@example.com"' ) . '<button class="btn btn--sable" type="submit">' . esc_html( $a['button'] ) . '</button></div>';
		return $html . '<p class="su-form__hint">' . esc_html__( 'You’ll also get our weekly email. Unsubscribe any time. See our', 'shepherd-platform' ) . ' ' . sup_privacy_link() . '.</p></form>';
	}
);

add_shortcode(
	'su_contact',
	static function () {
		return sup_form_open( 'contact' ) . '<div class="su-form__grid">' . sup_field( 'Your name', 'name', 'text', 'required autocomplete="name"' ) . sup_field( 'Email address', 'email', 'email', 'required autocomplete="email"' ) . '</div>'
			. sup_field( 'What is it about?', 'topic', 'select', '', array( 'A question', 'A correction to an article', 'A story or photo', 'An order or download', 'Privacy or my data', 'Something else' ) )
			. sup_field( 'Message', 'message', 'textarea', 'required minlength="10"' )
			. '<button class="btn" type="submit">Send message</button><p class="su-form__hint">We use your details only to reply. See our ' . sup_privacy_link() . '.</p></form>';
	}
);

add_shortcode(
	'su_partnership',
	static function () {
		return sup_form_open( 'partnership' ) . '<div class="su-form__grid">' . sup_field( 'Your name', 'name', 'text', 'required autocomplete="name"' ) . sup_field( 'Work email', 'email', 'email', 'required autocomplete="email"' )
			. sup_field( 'Company or brand', 'company', 'text', 'required autocomplete="organization"' ) . sup_field( 'Website', 'site', 'url', 'placeholder="https://"' )
			. sup_field( 'Interested in', 'interest', 'select', '', array( 'Sponsored story', 'Product review', 'Social campaign', 'Giveaway', 'Newsletter sponsorship', 'Long-term partnership', 'Not sure yet' ) )
			. sup_field( 'Budget (USD)', 'budget', 'select', '', array( 'Not decided', 'Under $500', '$500 to $1,500', '$1,500 to $5,000', 'Over $5,000' ) ) . '</div>'
			. sup_field( 'What do you have in mind?', 'message', 'textarea', 'required' )
			. '<label class="su-check"><input type="checkbox" name="mediakit" value="1"><span>Please send me the media kit</span></label><p></p>'
			. '<button class="btn" type="submit">Send inquiry</button><p class="su-form__hint">We use your details only to discuss this inquiry. See our ' . sup_privacy_link() . '.</p></form>';
	}
);

add_shortcode(
	'su_dog_form',
	static function () {
		return sup_form_open( 'dog', '', true ) . '<div class="su-form__grid">' . sup_field( 'Dog’s name', 'dog', 'text', 'required' ) . sup_field( 'Dog’s age', 'age' )
			. sup_field( 'Your first name', 'name', 'text', 'required autocomplete="given-name"' ) . sup_field( 'State or country', 'place' ) . '</div>'
			. sup_field( 'Email address', 'email', 'email', 'required autocomplete="email"' )
			. sup_field( 'Photo (JPG, PNG or WebP, up to 8 MB)', 'photo', 'file', 'required accept="image/jpeg,image/png,image/webp"' )
			. sup_field( 'Tell us about your dog', 'message', 'textarea', 'required placeholder="How you met, a funny habit, a hard time you got through together…"' )
			. '<label class="su-check"><input type="checkbox" name="permission" value="1" required><span>I took this photo or have the right to share it, and Shepherd Universe may publish the photo and story on its website, newsletter and social pages with our first names.</span></label>'
			. '<label class="su-check"><input type="checkbox" name="subscribe" value="1"><span>Send me the free weekly email too (optional)</span></label><p></p>'
			. '<button class="btn" type="submit">Send my dog’s story</button><p class="su-form__hint">We remove location data from your photo. See our ' . sup_privacy_link() . '.</p></form>';
	}
);

/** [su_gumroad]: buy button when the product exists, else a waitlist form. */
add_shortcode(
	'su_gumroad',
	static function () {
		$url = su_setting( 'gumroad_url' );
		if ( ! $url ) {
			return '<div class="price-box"><p class="eyebrow">Coming soon</p><p>The guide isn’t on sale yet. Leave your email and you’ll hear first, with the early-bird price.</p>' . do_shortcode( '[su_newsletter lead="guide-waitlist" source="owners-guide" style="stacked" button="Join the waitlist"]' ) . '</div>';
		}
		return '<div class="price-box"><p class="price-box__price">' . esc_html( su_setting( 'guide_price', '$14' ) ) . '</p>' . ( su_setting( 'guide_price_note' ) ? '<p>' . esc_html( su_setting( 'guide_price_note' ) ) . '</p>' : '' ) . '<a class="btn btn--sable" href="' . esc_url( $url ) . '">Buy the guide</a><p class="su-form__hint">Secure checkout and instant download on Gumroad.</p></div>';
	}
);

/** [su_aff link="undercoat-rake"]text[/su_aff]: affiliate text link. */
add_shortcode(
	'su_aff',
	static function ( $atts, $text = '' ) {
		$a = shortcode_atts( array( 'link' => '' ), $atts );
		return '<a href="' . esc_url( home_url( '/go/' . sanitize_title( $a['link'] ) . '/' ) ) . '" rel="sponsored nofollow">' . esc_html( $text ?: 'Check price' ) . '</a>';
	}
);

/** [su_product link="" name="" for="" image="ID"]text[/su_product]: recommendation box for articles. */
add_shortcode(
	'su_product',
	static function ( $atts, $text = '' ) {
		$a   = shortcode_atts( array( 'link' => '', 'name' => '', 'for' => '', 'image' => 0, 'button' => 'See options on Amazon' ), $atts );
		$img = $a['image'] ? wp_get_attachment_image( (int) $a['image'], 'sue-square', false, array( 'loading' => 'lazy' ) ) : '';
		return '<div class="product-box"' . ( $img ? '' : ' style="grid-template-columns:1fr"' ) . '>' . ( $img ? '<div>' . $img . '</div>' : '' ) . '<div><h3>' . esc_html( $a['name'] ) . '</h3>' . ( $a['for'] ? '<p class="product-box__for">Best for: ' . esc_html( $a['for'] ) . '</p>' : '' ) . '<p>' . wp_kses_post( $text ) . '</p><a class="btn btn--sm" rel="sponsored nofollow" href="' . esc_url( home_url( '/go/' . sanitize_title( $a['link'] ) . '/' ) ) . '">' . esc_html( $a['button'] ) . '</a></div></div>';
	}
);

/** [su_breeds]: grid of all breed profiles. */
add_shortcode(
	'su_breeds',
	static function () {
		$html = '<ul class="breed-grid">';
		foreach ( get_posts( array( 'post_type' => 'su_breed', 'posts_per_page' => 100, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) ) as $b ) {
			$html .= '<li class="breed-tile"><a href="' . esc_url( get_permalink( $b ) ) . '"><span class="breed-tile__media">' . get_the_post_thumbnail( $b, 'sue-portrait', array( 'loading' => 'lazy' ) ) . '</span><span class="breed-tile__group">' . esc_html( get_post_meta( $b->ID, 'su_breed_group', true ) ) . '</span><span class="breed-tile__name">' . esc_html( get_the_title( $b ) ) . '</span></a></li>';
		}
		return $html . '</ul>';
	}
);

/** [su_stories tag="start-here" count="6"] or category="training": story cards on any page. */
add_shortcode(
	'su_stories',
	static function ( $atts ) {
		$a     = shortcode_atts( array( 'tag' => '', 'category' => '', 'count' => 3, 'order' => 'DESC' ), $atts );
		$posts = get_posts( array( 'tag' => $a['tag'], 'category_name' => $a['category'], 'posts_per_page' => min( 12, max( 1, (int) $a['count'] ) ), 'order' => 'ASC' === $a['order'] ? 'ASC' : 'DESC' ) );
		if ( ! $posts || ! function_exists( 'sue_card' ) ) {
			return '';
		}
		ob_start();
		echo '<div class="grid-3">';
		foreach ( $posts as $p ) {
			sue_card( $p, 'card', array( 'dek' => true ) );
		}
		echo '</div>';
		return ob_get_clean();
	}
);

/** [su_shop category="digital-guides"]: product cards on any page. */
add_shortcode(
	'su_shop',
	static function ( $atts ) {
		$a = shortcode_atts( array( 'category' => '', 'count' => 8 ), $atts );
		if ( ! function_exists( 'wc_get_products' ) ) {
			return '';
		}
		$items = wc_get_products( array( 'status' => 'publish', 'limit' => (int) $a['count'], 'orderby' => 'menu_order', 'order' => 'ASC' ) + ( $a['category'] ? array( 'category' => array( $a['category'] ) ) : array() ) );
		if ( ! $items ) {
			return '';
		}
		ob_start();
		echo '<ul class="product-grid">';
		foreach ( $items as $item ) {
			get_template_part( 'template-parts/cards/product', null, array( 'product' => $item ) );
		}
		echo '</ul>';
		return ob_get_clean();
	}
);

/** Affiliate disclosure at the top of every article that contains /go/ links. */
add_filter(
	'the_content',
	static function ( $content ) {
		if ( is_singular( array( 'post', 'page' ) ) && in_the_loop() && false !== strpos( $content, '/go/' ) ) {
			$content = '<div class="disclosure">This article contains affiliate links. If you buy through them we may earn a commission, at no extra cost to you. ' . ( su_setting( 'amazon_us' ) ? 'As an Amazon Associate we earn from qualifying purchases. ' : '' ) . '<a href="' . esc_url( home_url( '/affiliate-disclosure/' ) ) . '">How we choose products</a>.</div>' . $content;
		}
		return $content;
	},
	30
);

/** Result message for visitors without JavaScript. */
add_action(
	'wp_footer',
	static function () {
		$token = isset( $_GET['su_msg'] ) ? preg_replace( '/[^A-Za-z0-9]/', '', (string) wp_unslash( $_GET['su_msg'] ) ) : ''; // phpcs:ignore
		$msg   = $token ? get_transient( 'su_msg_' . $token ) : null;
		if ( is_array( $msg ) ) {
			echo '<div class="cookie" id="su-notice" role="status"><p>' . wp_kses_post( $msg['html'] ) . '</p></div>';
		}
	}
);
