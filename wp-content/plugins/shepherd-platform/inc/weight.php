<?php
/**
 * [su_weight]: German Shepherd puppy weight calculator and growth chart.
 *
 * The curves are read from Figure 11 (dogs with an adult weight of 30 to 40 kg, the group that includes German
 * Shepherds) in Salt C. et al. (2017), "Growth standard charts for monitoring bodyweight in dogs of different sizes",
 * PLOS ONE 12(9): e0182064, CC BY 4.0. A puppy is placed between the curves and followed to 104 weeks.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

/** Ages in weeks, and body weight in kg on the 0.4, 2, 9, 25, 50, 75, 91, 98 and 99.6 centile, lightest first. */
function sup_weight_curves() {
	return array(
		'w' => array( 12, 14, 16, 18, 20, 22, 24, 26, 28, 30, 33, 36, 40, 45, 50, 55, 60, 70, 80, 90, 104 ),
		'm' => array(
			array( 4.0, 5.0, 6.2, 7.5, 8.6, 9.8, 11.0, 12.1, 13.2, 14.2, 15.4, 16.6, 17.7, 18.8, 19.5, 20.1, 20.6, 21.3, 21.9, 22.5, 23.3 ),
			array( 5.3, 6.5, 8.1, 9.6, 11.1, 12.5, 13.9, 15.1, 16.3, 17.4, 18.8, 20.0, 21.2, 22.2, 22.9, 23.4, 23.8, 24.4, 24.9, 25.4, 26.2 ),
			array( 6.7, 8.2, 10.0, 11.9, 13.6, 15.2, 16.8, 18.2, 19.5, 20.7, 22.2, 23.4, 24.6, 25.6, 26.3, 26.7, 27.0, 27.5, 27.9, 28.4, 29.1 ),
			array( 8.2, 9.9, 12.0, 14.1, 15.9, 17.7, 19.5, 21.0, 22.4, 23.8, 25.3, 26.6, 27.8, 28.8, 29.4, 29.7, 30.0, 30.4, 30.7, 31.1, 31.7 ),
			array( 9.7, 11.6, 13.9, 16.2, 18.2, 20.2, 22.1, 23.7, 25.2, 26.6, 28.2, 29.6, 30.8, 31.7, 32.2, 32.5, 32.7, 33.0, 33.3, 33.6, 34.2 ),
			array( 11.3, 13.3, 15.9, 18.4, 20.5, 22.6, 24.6, 26.3, 27.9, 29.4, 31.1, 32.5, 33.7, 34.6, 35.0, 35.3, 35.5, 35.6, 35.8, 36.1, 36.6 ),
			array( 12.9, 15.1, 17.9, 20.5, 22.8, 25.0, 27.1, 29.0, 30.7, 32.2, 34.0, 35.4, 36.7, 37.6, 38.0, 38.2, 38.4, 38.5, 38.6, 38.9, 39.4 ),
			array( 14.5, 16.9, 19.9, 22.7, 25.1, 27.5, 29.8, 31.7, 33.5, 35.1, 37.0, 38.5, 39.8, 40.7, 41.1, 41.4, 41.5, 41.6, 41.7, 42.0, 42.5 ),
			array( 16.0, 18.6, 21.8, 24.8, 27.4, 29.9, 32.2, 34.3, 36.1, 37.8, 39.8, 41.4, 42.7, 43.7, 44.2, 44.4, 44.5, 44.6, 44.8, 45.0, 45.6 ),
		),
		'f' => array(
			array( 4.0, 4.9, 6.0, 7.1, 8.2, 9.2, 10.2, 11.1, 11.9, 12.6, 13.5, 14.3, 15.2, 16.0, 16.6, 17.1, 17.6, 18.2, 18.8, 19.2, 19.9 ),
			array( 5.1, 6.2, 7.5, 8.8, 10.1, 11.3, 12.4, 13.4, 14.3, 15.1, 16.1, 17.0, 17.9, 18.7, 19.3, 19.8, 20.2, 20.8, 21.3, 21.7, 22.4 ),
			array( 6.3, 7.6, 9.1, 10.7, 12.1, 13.5, 14.8, 15.9, 16.9, 17.7, 18.8, 19.7, 20.6, 21.4, 22.0, 22.5, 22.9, 23.4, 23.9, 24.3, 24.9 ),
			array( 7.5, 9.0, 10.8, 12.5, 14.1, 15.6, 17.1, 18.2, 19.3, 20.2, 21.4, 22.3, 23.2, 24.1, 24.7, 25.1, 25.5, 25.9, 26.4, 26.8, 27.4 ),
			array( 8.8, 10.4, 12.4, 14.4, 16.1, 17.8, 19.3, 20.5, 21.7, 22.7, 23.8, 24.8, 25.8, 26.6, 27.2, 27.6, 27.9, 28.4, 28.8, 29.2, 29.8 ),
			array( 10.2, 12.0, 14.1, 16.2, 18.1, 19.9, 21.5, 22.9, 24.1, 25.1, 26.3, 27.3, 28.3, 29.2, 29.7, 30.1, 30.4, 30.9, 31.2, 31.6, 32.2 ),
			array( 11.6, 13.6, 15.9, 18.2, 20.2, 22.1, 23.8, 25.2, 26.5, 27.6, 28.9, 29.9, 31.0, 31.8, 32.4, 32.8, 33.1, 33.5, 33.9, 34.2, 34.8 ),
			array( 13.2, 15.3, 17.8, 20.2, 22.4, 24.4, 26.2, 27.8, 29.1, 30.3, 31.6, 32.7, 33.8, 34.6, 35.2, 35.6, 35.9, 36.3, 36.7, 37.0, 37.6 ),
			array( 14.7, 17.0, 19.6, 22.2, 24.5, 26.7, 28.6, 30.2, 31.6, 32.9, 34.2, 35.4, 36.5, 37.4, 38.0, 38.4, 38.7, 39.1, 39.5, 39.9, 40.4 ),
		),
	);
}

/** One curve value at an age, in kg. */
function sup_weight_at( $sex, $curve, $week ) {
	$d = sup_weight_curves();
	foreach ( $d['w'] as $i => $w ) {
		if ( $week <= $w ) {
			$j = max( 1, $i );
			return $d[ $sex ][ $curve ][ $j - 1 ] + ( $d[ $sex ][ $curve ][ $j ] - $d[ $sex ][ $curve ][ $j - 1 ] ) * ( $week - $d['w'][ $j - 1 ] ) / ( $d['w'][ $j ] - $d['w'][ $j - 1 ] );
		}
	}
	return end( $d[ $sex ][ $curve ] );
}

add_shortcode(
	'su_weight',
	static function () {
		$js = 'assets/weight.js';
		wp_enqueue_script( 'su-weight', SUP_URL . $js, array(), SUP_VERSION . '.' . (int) filemtime( SUP_DIR . $js ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		$radio = static fn( $name, $legend, $opts ) => '<fieldset class="calc__set"><legend>' . $legend . '</legend>' . implode( '', array_map( static fn( $v, $l ) => '<label><input type="radio" name="' . $name . '" value="' . $v . '"' . ( array_key_first( $opts ) === $v ? ' checked' : '' ) . '><span>' . $l . '</span></label>', array_keys( $opts ), $opts ) ) . '</fieldset>';
		return '<div class="calc" data-weight><script type="application/json">' . wp_json_encode( sup_weight_curves() ) . '</script><form class="su-form calc__form" novalidate>'
			. $radio( 'sex', 'Your puppy is', array( 'm' => 'Male', 'f' => 'Female' ) )
			. '<div class="calc__pair"><div class="su-field"><label for="calc-age">Age today</label><input id="calc-age" name="age" type="number" inputmode="decimal" min="0" step="any" required aria-describedby="calc-error"></div>' . $radio( 'ageunit', 'Age in', array( 'w' => 'Weeks', 'm' => 'Months' ) ) . '</div>'
			. '<div class="calc__pair"><div class="su-field"><label for="calc-weight">Weight today</label><input id="calc-weight" name="weight" type="number" inputmode="decimal" min="0" step="any" required aria-describedby="calc-error"></div>' . $radio( 'unit', 'Weight in', array( 'lb' => 'Pounds', 'kg' => 'Kilos' ) ) . '</div>'
			. '<p class="calc__error" id="calc-error" role="alert"></p><button class="btn btn--olive" type="submit">Estimate adult weight</button><noscript><p>Please turn on JavaScript to use the calculator, or use the table below.</p></noscript></form>'
			. '<div class="calc__result" data-result tabindex="-1" aria-live="polite"><p class="calc__empty">Your puppy’s estimate and growth line will appear here.</p></div></div>';
	}
);

/** [su_weight_table]: usual weights by age, from the 9th to the 91st centile. */
add_shortcode(
	'su_weight_table',
	static function () {
		$row = static function ( $sex, $week ) {
			$a = sup_weight_at( $sex, 2, $week );
			$b = sup_weight_at( $sex, 6, $week );
			return round( $a * 2.20462 ) . '–' . round( $b * 2.20462 ) . ' lb <small>(' . round( $a ) . '–' . round( $b ) . ' kg)</small>';
		};
		$html = '<figure class="wp-block-table calc-table"><table><thead><tr><th scope="col">Age</th><th scope="col">Males</th><th scope="col">Females</th></tr></thead><tbody>';
		foreach ( array( '3 months' => 13, '4 months' => 17.4, '5 months' => 21.7, '6 months' => 26, '8 months' => 34.8, '10 months' => 43.5, '12 months' => 52, '18 months' => 78, '24 months' => 104 ) as $label => $w ) {
			$html .= '<tr><th scope="row">' . $label . '</th><td>' . $row( 'm', $w ) . '</td><td>' . $row( 'f', $w ) . '</td></tr>';
		}
		return $html . '</tbody></table></figure>';
	}
);
