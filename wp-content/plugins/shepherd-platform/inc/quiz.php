<?php
/**
 * [su_quiz]: the Shepherd personality quiz.
 *
 * @package ShepherdPlatform
 */

defined( 'ABSPATH' ) || exit;

/** Questions. Each answer adds a point to one type: g guardian, v velcro dog, a athlete, c clown. */
function sup_quiz_questions() {
	return array(
		array( 'The doorbell rings. Your dog…', array( 'g' => 'Is already at the door, checking who it is', 'a' => 'Sprints a lap of the living room first', 'v' => 'Runs to you, then looks at the door', 'c' => 'Brings the visitor a shoe' ) ),
		array( 'What does your dog do on a walk?', array( 'c' => 'Pounces on leaves, puddles and their own shadow', 'a' => 'Pulls ahead: the next corner might be better', 'g' => 'Watches every person and dog go by', 'v' => 'Keeps checking that you’re still there' ) ),
		array( 'You go to the bathroom. Where is your dog?', array( 'v' => 'In the bathroom, obviously', 'g' => 'Lying across the doorway', 'c' => 'Running off with the toilet paper', 'a' => 'Waiting with a ball for when you come out' ) ),
		array( 'Pick the toy your dog would choose.', array( 'a' => 'A ball. Always the ball', 'c' => 'The loudest squeaky one', 'v' => 'Your sock', 'g' => 'The one another dog wants' ) ),
		array( 'A visitor sits in your dog’s favourite spot. Your dog…', array( 'g' => 'Sits nearby and keeps an eye on them', 'v' => 'Climbs onto you instead', 'c' => 'Sits on the visitor', 'a' => 'Brings them something to throw' ) ),
		array( 'How does your dog learn something new?', array( 'c' => 'Gets it, then adds their own funny version', 'a' => 'Fast, if there’s running involved', 'v' => 'Would do anything for your praise', 'g' => 'Seriously, like a job' ) ),
		array( 'It’s 10 pm. Your dog is…', array( 'g' => 'Doing one last patrol of the house', 'a' => 'Ready for another walk', 'v' => 'Pressed against your legs', 'c' => 'Upside down with all four paws in the air' ) ),
	);
}

/** Result texts. */
function sup_quiz_results() {
	$u = static fn( $p ) => home_url( $p );
	return array(
		'g' => array( 'The Guardian', 'Your dog takes the job of looking after everyone seriously. Guardians notice everything, bond deeply and feel best when they know what is expected of them.', 'Give them an “off duty” signal. Teaching a calm settle shows your dog that you have things covered.', $u( '/training/settle-on-a-mat/' ), 'Teach the settle' ),
		'a' => array( 'The Athlete', 'There’s an engine in there. Athletes are joyful, quick and always up for more, and they need an outlet for body and brain.', 'More running alone builds a fitter dog, not a calmer one. Mix movement with sniffing and training.', $u( '/training/exercise-by-age/' ), 'How much exercise is enough?' ),
		'v' => array( 'The Velcro Dog', 'Wherever you go, they go. Velcro Dogs are affectionate, sensitive and tuned in to your mood.', 'Practise short, easy absences so that time alone feels normal, and use their focus on you to build a brilliant recall.', $u( '/training/hide-and-seek-recall/' ), 'Play hide-and-seek recall' ),
		'c' => array( 'The Clown', 'Lives to make you laugh, and knows exactly how. Clowns are playful, inventive and easily bored, and they’ve learned that being funny gets results.', 'Turn the comedy into training. Teach one silly trick a week, and reward calm moments as much as the funny ones.', $u( '/training/better-walks/' ), '4 ways to make walks count' ),
	);
}

add_shortcode(
	'su_quiz',
	static function () {
		$data = array( 'q' => array(), 'r' => sup_quiz_results() );
		foreach ( sup_quiz_questions() as $q ) {
			$opts = array();
			foreach ( $q[1] as $t => $label ) {
				$opts[] = array( $t, $label );
			}
			$data['q'][] = array( $q[0], $opts );
		}
		return '<div class="quiz" data-quiz><script type="application/json">' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP ) . '</script><div data-quiz-stage aria-live="polite"><noscript><p>Please turn on JavaScript to take the quiz.</p></noscript></div>'
			. '<div data-quiz-gate hidden><h2 class="quiz__q">Your result is ready.</h2><p>Where should we send tips for your dog’s type?</p>' . do_shortcode( '[su_newsletter lead="quiz" source="quiz" style="stacked" button="Show my result"]' ) . '<button type="button" class="quiz__skip" data-quiz-skip>No thanks, just show my result</button></div></div>';
	}
);
