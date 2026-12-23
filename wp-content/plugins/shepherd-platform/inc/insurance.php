<?php
/**
 * Pet insurance guide: comparison table, provider cards and the disclosure.
 *
 * To switch on a partner button, open Shepherd Universe > Links, edit the provider's link and paste the affiliate URL.
 * Until then the button leads to the checklist on the same page and says that the partner link is coming soon.
 *
 * Every fact comes from the provider's own pages, checked on SUP_INSURANCE_CHECKED. Update both together. No prices.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

define( 'SUP_INSURANCE_CHECKED', 'December 23, 2026' );

/** Providers: link name => details. */
function sup_insurers() {
	return array(
		'fetch-insurance'     => array(
			'name'  => 'Fetch',
			'fit'   => 'Owners who want sick-visit exam fees and hereditary conditions in one plan, and Canadian readers',
			'facts' => array( 'US and Canada', 'Up to 90%', 'Illness: 15 days. Accidents: Fetch’s own pages differ, from none to 15 days', '6 months. The hip wait can’t be waived; the knee wait can, after a vet exam', 'Included for sick visits', 'From 6 weeks, no upper limit' ),
			'pros'  => array( 'Hip dysplasia and other hereditary conditions are covered, with no breed restrictions', 'Sick-visit exam fees are part of the plan', 'Works with any vet in the US or Canada' ),
			'cons'  => array( 'A six-month wait before hips are covered, with no way around it', 'One main plan, so there is less to strip out if you want basic coverage' ),
		),
		'pets-best-insurance' => array(
			'name'  => 'Pets Best',
			'fit'   => 'Older Shepherds, and owners who want to adjust the plan',
			'facts' => array( 'US', 'Up to 90%', 'Illness: 14 days. Accidents: none or 3 days, depending on your state', 'Knee ligaments: 30 days or 6 months, depending on your state. Ask which wait applies to hips', 'Included in most plans. You can take it out to pay less', 'No upper limit' ),
			'pros'  => array( 'Hip and elbow dysplasia are named among the hereditary conditions it can cover', 'No upper age limit, and coverage isn’t cut because your dog gets older', 'You can add or remove exam fees' ),
			'cons'  => array( 'Waiting periods depend on your state, so two owners can get different answers', 'US only' ),
		),
		'lemonade-insurance'  => array(
			'name'  => 'Lemonade',
			'fit'   => 'Puppies with a clean record, and owners who like doing everything in an app',
			'facts' => array( '43 US states and Washington, DC', '70%, 80% or 90%', 'Illness: 14 days. Accidents: none', '30 days for orthopedic conditions', 'Paid add-on', 'Ask for a quote: we found no clear age limit on its site' ),
			'pros'  => array( 'A clear 30-day wait for orthopedic conditions, where some insurers ask for six months or more', 'Hereditary conditions such as hip dysplasia are part of the base plan', 'In most states it can cover some past problems after 12 months without symptoms. Knees and chronic conditions are excluded' ),
			'cons'  => array( 'The vet’s exam fee isn’t covered unless you add it', 'Not sold in every state' ),
		),
	);
}

/** Row names of the comparison, in the order of 'facts'. */
function sup_insurance_rows() {
	return array( 'Where it’s sold', 'Pays back', 'Waiting periods', 'Hips and knees', 'Vet exam fees', 'Age limits' );
}

/** Has the owner added a partner address for this provider? */
function sup_insurer_live( $slug ) {
	$link = sup_find_link( 'go', $slug );
	return $link && get_post_meta( $link->ID, '_su_target', true );
}

add_shortcode(
	'su_insurance_table',
	static function () {
		$all  = sup_insurers();
		$html = '<figure class="wp-block-table cmp"><table><thead><tr><td></td>';
		foreach ( $all as $i ) {
			$html .= '<th scope="col">' . esc_html( $i['name'] ) . '</th>';
		}
		$html .= '</tr></thead><tbody>';
		foreach ( sup_insurance_rows() as $n => $row ) {
			$html .= '<tr><th scope="row">' . esc_html( $row ) . '</th>';
			foreach ( $all as $i ) {
				$html .= '<td data-label="' . esc_attr( $i['name'] ) . '">' . esc_html( $i['facts'][ $n ] ) . '</td>';
			}
			$html .= '</tr>';
		}
		return $html . '</tbody></table><figcaption>From each company’s own website, checked ' . SUP_INSURANCE_CHECKED . '. Terms change and vary by state or province, so your policy document always wins.</figcaption></figure>';
	}
);

add_shortcode(
	'su_insurers',
	static function () {
		$html = '';
		$list = static fn( $class, $title, $items ) => '<div class="' . $class . '"><h4>' . $title . '</h4><ul><li>' . implode( '</li><li>', array_map( 'esc_html', $items ) ) . '</li></ul></div>';
		foreach ( sup_insurers() as $slug => $i ) {
			$html .= '<section class="insurer" id="' . esc_attr( $slug ) . '"><h3>' . esc_html( $i['name'] ) . '</h3><p class="insurer__fit"><strong>Worth a look for:</strong> ' . esc_html( $i['fit'] ) . '.</p><div class="insurer__grid">'
				. $list( 'insurer__pros', 'What we like', $i['pros'] ) . $list( 'insurer__cons', 'What to watch', $i['cons'] ) . '</div>';
			if ( sup_insurer_live( $slug ) ) {
				$html .= '<a class="btn btn--sm" rel="sponsored nofollow" href="' . esc_url( home_url( '/go/' . $slug . '/' ) ) . '">Get a quote from ' . esc_html( $i['name'] ) . '</a><p class="insurer__note">Partner link: we may earn a commission.</p></section>';
			} else {
				$html .= '<a class="btn btn--sm btn--line" href="#before-you-buy">Learn more<span class="screen-reader-text"> about what to ask ' . esc_html( $i['name'] ) . '</span></a><p class="insurer__note">Partner link coming soon. This button opens our checklist, not a sales page.</p></section>';
			}
		}
		return $html;
	}
);

add_shortcode(
	'su_insurance_disclosure',
	static function () {
		$live  = array_filter( array_keys( sup_insurers() ), 'sup_insurer_live' );
		$money = $live ? 'Some links on this page are partner links. If you buy a policy through one, we may earn a commission, at no extra cost to you.' : 'Today we have no paid relationship with any company on this page. We plan to add partner links, and when we do, we may earn a commission from them, at no extra cost to you.';
		return '<div class="callout disclosure"><h2 class="disclosure__title">Before you read</h2><p>' . $money . ' Commission never changes what we write or the order we write it in: companies are listed alphabetically.</p><p>We’re dog people, not vets or insurance advisers. This page is general information, not veterinary, insurance or financial advice.</p></div>';
	}
);
