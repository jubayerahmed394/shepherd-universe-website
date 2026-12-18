<?php
/**
 * Platform demo content (v0.5): breed profiles, gear details, films, courses
 * and directory listings. LOCAL ONLY. Included at the end of seed-local.php,
 * so it shares that file's helpers ($img, $find, $p, $h2) and is idempotent.
 *
 * Honesty rules applied here:
 * - Breed facts are general and sourced (AKC breed pages, OFA, The Kennel Club).
 *   Health text names conditions breeders commonly screen for; it is not advice.
 * - Films have no video: they are shown as "In production" with no player.
 * - Courses are outlines marked "In development"; nothing can be bought.
 * - Directory listings are named "Example …" and labelled "Sample listing".
 *
 * @package ShepherdCore
 */

defined( 'WP_CLI' ) || exit;

$akc = static fn( string $slug, string $name ): string => '<a href="https://www.akc.org/dog-breeds/' . $slug . '/">American Kennel Club: ' . $name . ' breed information</a>';
$ofa = '<a href="https://ofa.org/">Orthopedic Foundation for Animals (OFA): health screening databases</a>';
$tkc = '<a href="https://www.thekennelclub.org.uk/health-and-dog-care/health/getting-started-with-health-testing-and-screening/">The Kennel Club (UK): getting started with health testing and screening</a>';

/* ------------------------------------------------------------------ Secondary magazine categories */
WP_CLI::log( 'Magazine categories:' );
$secondary = array(
	'the-german-shepherd-explained-loyal-clever-and-built-for-a-job'     => 'german-shepherds',
	'bringing-home-a-rescue-dog-a-gentle-guide-to-the-first-two-weeks'   => 'behaviour',
	'heat-safety-reminder-keeping-dogs-comfortable-as-temperatures-rise' => 'health',
	'your-puppys-first-month-at-home-a-calm-start-checklist'             => 'puppies',
	'growing-old-together-notes-on-life-with-a-senior-dog'               => 'senior-dogs',
);
foreach ( $secondary as $post_slug => $cat_slug ) {
	$post = get_page_by_path( $post_slug, OBJECT, 'post' );
	$term = get_category_by_slug( $cat_slug );
	if ( $post && $term && ! has_category( $term->term_id, $post ) ) {
		wp_set_post_categories( $post->ID, array_merge( wp_get_post_categories( $post->ID ), array( $term->term_id ) ) );
		WP_CLI::log( "  $post_slug + $cat_slug" );
	}
}

/* ------------------------------------------------------------------ Breed Universe */
WP_CLI::log( 'Breed profiles:' );
$breeds = require __DIR__ . '/data/breeds.php';
$fact_keys = array_keys( ShepherdCore\Breeds::FACTS );
$order     = 0;
foreach ( $breeds as $slug => $b ) {
	$t  = term_exists( $slug, 'su_breed' ) ?: wp_insert_term( $b['name'], 'su_breed', array( 'slug' => $slug ) );
	$id = (int) ( is_array( $t ) ? $t['term_id'] : $t );
	wp_update_term( $id, 'su_breed', array( 'name' => $b['name'], 'description' => $b['text']['overview'] ) );
	update_term_meta( $id, 'su_image', $img( $b['image'] ) );
	update_term_meta( $id, 'su_tagline', $b['tag'] );
	update_term_meta( $id, 'su_order', ++$order );
	foreach ( $b['facts'] as $i => $v ) {
		update_term_meta( $id, 'su_fact_' . $fact_keys[ $i ], $v );
	}
	foreach ( $b['text'] as $k => $v ) {
		update_term_meta( $id, 'su_breed_' . $k, $v );
	}
	$src = array( $akc( ...$b['src'] ) );
	if ( isset( $b['src2'] ) ) {
		$src[] = $akc( ...$b['src2'] );
	}
	$src[] = $ofa;
	$src[] = $tkc;
	update_term_meta( $id, 'su_breed_sources', '<ul><li>' . implode( '</li><li>', $src ) . '</li></ul>' );
	WP_CLI::log( "  {$b['name']}" );
}

$page(
	'breeds',
	'Breed Universe',
	"<!-- wp:paragraph {\"className\":\"is-style-standfirst\"} -->\n<p class=\"is-style-standfirst\">Profiles of popular breeds: history, temperament, exercise, grooming, training and general health, with sources. German Shepherds first, all breeds welcome.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:shepherd/breed-grid {\"count\":24} /-->"
);

/* ------------------------------------------------------------------ Gear: pros, cons, sizes, breeds */
if ( class_exists( 'WooCommerce' ) ) {
	WP_CLI::log( 'Gear details:' );
	$training = get_term_by( 'slug', 'training-equipment', 'product_cat' );
	$pouch    = $find( 'Training Treat Pouch', 'product' );
	$product  = $pouch ? wc_get_product( $pouch ) : new WC_Product_External();
	$product->set_name( 'Training Treat Pouch' );
	$product->set_status( 'publish' );
	$product->set_short_description( 'A clip-on treat pouch that keeps rewards within reach during training walks.' );
	$product->set_description( "Fast, well-timed rewards are the heart of positive training. A pouch with a wide opening, a magnetic or hinged closure and a belt clip keeps treats handy and your pockets clean.\n\nThe photo shows a dog taking a treat and is illustrative only." );
	$product->set_button_text( 'View at retailer' );
	$product->set_product_url( 'https://example.com/' );
	$product->set_reviews_allowed( false );
	$product->set_category_ids( array( (int) $training->term_id ) );
	$product->set_image_id( $img( 'chihuahua-sweater' ) );
	$pid = $product->save();
	update_post_meta( $pid, '_su_demo', 1 );
	update_post_meta( $pid, 'su_retailer', 'Retailer to be confirmed' );
	update_post_meta( $pid, 'su_why_we_picked', 'Good timing makes training faster and kinder. A pouch you can open one-handed means you reward the moment your dog gets it right.' );
	wp_set_object_terms( $pid, array( 'Walks & Pulling' ), 'su_problem' );
	update_post_meta( $pid, 'su_good_to_know', 'Count treats as part of your dog’s daily food allowance.' );
	$long = $find( 'Trail Long Line', 'product' );
	if ( $long ) {
		wp_set_object_terms( $long, array( 'walking-gear', 'training-equipment' ), 'product_cat' );
	}

	$details = array(
		'Everyday Padded Harness'      => array( "Front and back lead clips\nFour adjustment points\nReflective trim", "Needs re-fitting as puppies grow\nPadding takes longer to dry", 'small,medium,large', array( 'german-shepherd', 'golden-retriever', 'labrador-retriever', 'beagle', 'border-collie', 'goldendoodle' ) ),
		'Trail Long Line'              => array( "Freedom to sniff while staying connected\nUseful for recall training", "Can tangle; takes practice to handle\nNot for use with a collar", 'small,medium,large,giant', array( 'german-shepherd', 'siberian-husky', 'beagle', 'border-collie' ) ),
		'Classic Leather Collar'       => array( "Durable and simple\nKeeps ID tags on", "Not ideal for dogs that pull\nLeather needs occasional care", 'medium,large,giant', array( 'rottweiler', 'german-shepherd' ) ),
		'Rubber Fetch Toy'             => array( "Unpredictable bounce keeps fetch fun\nEasy to wash", "Not indestructible\nChoose the right size", 'small,medium,large', array( 'labrador-retriever', 'golden-retriever' ) ),
		'Rope Tug Toy'                 => array( "Great for tug and engagement\nInexpensive to replace", "Strands can come loose\nSupervise play", 'medium,large', array( 'border-collie', 'german-shepherd', 'rottweiler' ) ),
		'Canine Life Vest'             => array( "Adds buoyancy\nTop handle for lifting", "Needs a snug fit\nSome dogs need time to get used to it", 'small,medium,large', array( 'french-bulldog', 'labrador-retriever' ) ),
		'Weather-Ready Tartan Coat'    => array( "Water-resistant shell\nFleece lining", "Unnecessary for thick double coats\nMeasure carefully", 'small,medium', array( 'dachshund', 'french-bulldog' ) ),
		'Cable-Knit Dog Sweater'       => array( "Soft and stretchy\nEasy to pull on", "Not waterproof\nTake it off indoors", 'small', array( 'dachshund', 'french-bulldog' ) ),
		'Orthopaedic Rest Bed'         => array( "Supportive foam\nWashable cover", "Bulky to move\nLarge sizes take floor space", 'small,medium,large,giant', array( 'german-shepherd', 'rottweiler', 'labrador-retriever', 'golden-retriever' ) ),
		'Back-Seat Travel Hammock'     => array( "Protects seats from mud and hair\nWater-resistant", "Not a safety restraint on its own\nCheck it fits your car", 'small,medium,large,giant', array( 'german-shepherd', 'golden-retriever', 'labrador-retriever', 'goldendoodle' ) ),
		'Double-Coat Deshedding Brush' => array( "Lifts loose undercoat\nComfortable handle", "Overuse can irritate skin\nNot for single-coated breeds", 'medium,large,giant', array( 'german-shepherd', 'siberian-husky', 'golden-retriever', 'labrador-retriever' ) ),
		'Training Treat Pouch'         => array( "Rewards within reach\nOne-handed opening", "Needs regular cleaning\nAdds up calories", 'small,medium,large,giant', array( 'german-shepherd', 'border-collie', 'beagle', 'goldendoodle' ) ),
	);
	foreach ( $details as $name => list( $pros, $cons, $sizes, $breed_slugs ) ) {
		$pid = $find( $name, 'product' );
		if ( ! $pid ) {
			continue;
		}
		update_post_meta( $pid, ShepherdCore\Affiliate::META_PROS, $pros );
		update_post_meta( $pid, ShepherdCore\Affiliate::META_CONS, $cons );
		update_post_meta( $pid, ShepherdCore\Affiliate::META_SIZES, $sizes );
		wp_set_object_terms( $pid, $breed_slugs, 'su_breed' );
	}
	WP_CLI::log( '  pros, cons, sizes and breeds set' );
}

/* ------------------------------------------------------------------ Films (in production, no video) */
WP_CLI::log( 'Films:' );
$films = array(
	array( 'Born to Work: A Day With Search-and-Rescue Shepherds', 'working-dogs', 'gsd-running', 'A planned short documentary following how search-and-rescue teams train and care for their German Shepherds.', array( 'German Shepherds: Start Here' ) ),
	array( 'The Land-Shark Weeks: A Puppy Diary', 'puppy-diaries', 'gsd-puppy-grass', 'A planned week-by-week diary of a German Shepherd puppy’s first two months at home: the nipping, the naps and the small wins.', array( 'German Shepherds: Start Here' ) ),
	array( 'Second Chances: A Rescue Journey', 'rescue-journeys', 'senior-lab', 'A planned film about the first months after adoption, told by a family and their rescue dog.', array( 'Rescue Stories' ) ),
	array( 'Loose-Lead in Six Weeks', 'training-stories', 'beagle-harness', 'A planned training story following one owner as they work on calm, loose-lead walks with reward-based methods.', array() ),
	array( 'Why We Love Shepherds', 'gsd-stories', 'gsd-dandelions', 'A planned film of owners talking about life with their German Shepherds, from first puppy to senior years.', array( 'German Shepherds: Start Here' ) ),
	array( 'The Joy of Fetch', 'funny-emotional', 'dog-red-toy', 'A planned short collection of everyday moments of play, filmed with members of the community.', array() ),
);
foreach ( $films as $i => list( $title, $cat, $image, $excerpt, $lists ) ) {
	$id = $find( $title, ShepherdCore\Films::POST_TYPE );
	if ( ! $id ) {
		$id = wp_insert_post(
			array(
				'post_type'    => ShepherdCore\Films::POST_TYPE,
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_excerpt' => $excerpt,
				'menu_order'   => $i,
				'post_content' => $p( $excerpt ) . "\n\n" . $p( 'This film is in production. When it is finished, the video will appear above. Shepherd Universe only publishes films we own or have permission to share.' ),
			),
			true
		);
		WP_CLI::log( "  $title" );
	}
	update_post_meta( $id, '_su_demo', 1 );
	wp_set_object_terms( $id, array( $cat ), ShepherdCore\Films::TAX_CAT );
	wp_set_object_terms( $id, $lists, ShepherdCore\Films::TAX_LIST );
	wp_set_object_terms( $id, array( 'german-shepherd' ), 'su_breed', false );
	set_post_thumbnail( $id, $img( $image ) );
}

/* ------------------------------------------------------------------ Academy (outlines, in development) */
WP_CLI::log( 'Courses:' );
$courses = array(
	array( 'Puppy Foundations: The First Eight Weeks Home', 'puppy-foundations', 'gsd-puppy-deck', 'beginner', '8 short lessons', 'Settle in calmly, start house training and build good habits from day one.', "Preparing your home\nThe first night\nHouse training basics\nCrate and rest routines\nHandling and grooming practice\nBite inhibition and nipping\nSafe socialisation\nYour first vet visits: what to ask", "Plan a calm first week\nSet up a toilet routine\nRedirect puppy nipping kindly" ),
	array( 'Basic Obedience With Positive Reinforcement', 'basic-obedience', 'beagle-harness', 'beginner', '6 lessons', 'Sit, down, stay, come and loose-lead walking, taught step by step with rewards.', "How dogs learn\nMarkers and rewards\nSit and down\nStay and settle\nRecall foundations\nLoose-lead walking", "Teach five everyday cues\nPractise recall safely\nWalk with less pulling" ),
	array( 'Advanced Training: Off-Lead Reliability', 'advanced-training', 'collie-woods', 'advanced', '6 lessons', 'Proofing cues around distractions, distance and duration, for confident dogs and handlers.', "Distance, duration, distraction\nLong-line recall drills\nEmergency stop\nImpulse control games\nTraining in new places\nWhen to stay on lead", "Build a reliable recall\nTeach an emergency stop\nKnow when off-lead is not safe" ),
	array( 'Calm and Confident: Understanding Behaviour', 'behaviour-confidence', 'dogs-park', 'intermediate', '5 lessons', 'Read body language, spot stress early and build confidence in nervous dogs.', "Canine body language\nStress signals\nBuilding confidence\nManaging reactivity on walks\nWhen to call a qualified behaviourist", "Read early warning signs\nPlan calmer walks\nKnow when to get professional help" ),
	array( 'The German Shepherd Owner’s Course', 'german-shepherd', 'gsd-hero', 'beginner', '7 lessons', 'Everything specific to living with a shepherd: energy, coat, socialisation and jobs to do.', "Understanding a working breed\nSocialisation and confidence\nExercise for growing joints\nCoat care through the seasons\nMental work and scent games\nCalm greetings and guarding\nChoosing a breeder or rescue", "Plan exercise for your shepherd's age\nManage seasonal shedding\nGive your dog satisfying jobs" ),
	array( 'Caring for a Senior Dog', 'senior-care', 'dog-glasses', 'beginner', '5 lessons', 'Comfort, gentle exercise and enrichment for older dogs, and questions to ask your vet.', "Recognising ageing changes\nComfort at home\nGentle exercise\nEnrichment for older minds\nWorking with your vet", "Adapt your home for comfort\nKeep an older dog engaged\nPrepare useful questions for vet visits" ),
	array( 'Responsible Ownership Essentials', 'responsible-owner', 'dog-car-window', 'beginner', '5 lessons', 'ID, insurance, travel safety and being a good neighbour, across the US, UK, Canada and Australia.', "ID and microchipping\nInsurance and budgeting\nTravel safety\nDogs in public spaces\nLocal rules: where to check", "Keep ID details current\nTravel safely by car\nFind your local dog rules" ),
);
foreach ( $courses as $i => list( $title, $cat, $image, $level, $length, $excerpt, $lessons, $outcomes ) ) {
	$id = $find( $title, ShepherdCore\Academy::POST_TYPE );
	if ( ! $id ) {
		$id = wp_insert_post(
			array(
				'post_type'    => ShepherdCore\Academy::POST_TYPE,
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_excerpt' => $excerpt,
				'menu_order'   => $i,
				'post_content' => $p( $excerpt ) . "\n\n" . $p( 'This is a planned course outline. Lessons will be written and reviewed by qualified trainers before the course opens. Nothing can be purchased yet.' ),
			),
			true
		);
		WP_CLI::log( "  $title" );
	}
	update_post_meta( $id, '_su_demo', 1 );
	update_post_meta( $id, 'su_level', $level );
	update_post_meta( $id, 'su_length', $length );
	update_post_meta( $id, 'su_course_status', 'development' );
	update_post_meta( $id, 'su_lessons', $lessons );
	update_post_meta( $id, 'su_outcomes', $outcomes );
	wp_set_object_terms( $id, array( $cat ), ShepherdCore\Academy::TAX );
	set_post_thumbnail( $id, $img( $image ) );
}

/* ------------------------------------------------------------------ Directory (sample listings) */
WP_CLI::log( 'Directory:' );
$listings = array(
	array( 'Example Veterinary Clinic', 'veterinarians', 'US', 'Texas', 'Austin', 'lab-heather' ),
	array( 'Example Positive Dog Training', 'trainers', 'US', 'Colorado', 'Denver', 'collie-play' ),
	array( 'Example Grooming Studio', 'groomers', 'UK', 'Greater Manchester', 'Manchester', 'goldendoodle-puppy' ),
	array( 'Example Dog Daycare', 'boarding', 'CA', 'Ontario', 'Toronto', 'dogs-park' ),
	array( 'Example Shepherd Rescue', 'rescues', 'AU', 'Victoria', 'Melbourne', 'gsd-closeup' ),
	array( 'Example Dog Walkers', 'walkers', 'UK', 'Bristol', 'Bristol', 'beagle-beach' ),
);
foreach ( $listings as list( $title, $service, $country, $region, $city, $image ) ) {
	$id = $find( $title, ShepherdCore\Directory::POST_TYPE );
	if ( ! $id ) {
		$id = wp_insert_post(
			array(
				'post_type'    => ShepherdCore\Directory::POST_TYPE,
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_excerpt' => 'Sample listing showing how a ' . strtolower( ShepherdCore\Directory::SERVICES[ $service ] ) . ' profile will look.',
				'post_content' => $p( 'This is a sample listing for the website preview. It is not a real business. Real listings will be added after businesses apply and are checked.' ),
			),
			true
		);
		WP_CLI::log( "  $title" );
	}
	update_post_meta( $id, '_su_demo', 1 );
	update_post_meta( $id, 'su_country', $country );
	update_post_meta( $id, 'su_region', $region );
	update_post_meta( $id, 'su_city', $city );
	update_post_meta( $id, 'su_verified', false );
	wp_set_object_terms( $id, array( $service ), ShepherdCore\Directory::TAX );
	set_post_thumbnail( $id, $img( $image ) );
}

/* ------------------------------------------------------------------ Rank Math: sitemaps for the new content types */
// Demo items are still excluded per-row by ShepherdCore\Seo::sitemap_entry().
$su_rm = get_option( 'rank-math-options-sitemap' );
if ( is_array( $su_rm ) ) {
	foreach ( array( 'pt_su_film_sitemap', 'pt_su_course_sitemap', 'pt_su_listing_sitemap', 'tax_su_film_cat_sitemap', 'tax_su_playlist_sitemap', 'tax_su_course_cat_sitemap', 'tax_su_service_sitemap' ) as $su_key ) {
		$su_rm[ $su_key ] = 'on';
	}
	update_option( 'rank-math-options-sitemap', $su_rm );
	delete_transient( 'rank_math_sitemap_cache' );
	WP_CLI::log( '  Rank Math sitemaps enabled for films, courses, listings and their taxonomies' );
}

/* ------------------------------------------------------------------ Rank Math: no SEO box on user profiles */
// Rank Math 1.0.284's profile-screen script cancels the profile form submit and never
// completes it, so profiles (and author photos) could not be saved. Author archives are
// already noindex (author_robots), so the box has nothing useful to set.
$su_rt = get_option( 'rank-math-options-titles' );
if ( is_array( $su_rt ) && 'off' !== ( $su_rt['author_add_meta_box'] ?? '' ) ) {
	$su_rt['author_add_meta_box'] = 'off';
	update_option( 'rank-math-options-titles', $su_rt );
	WP_CLI::log( '  Rank Math profile SEO box turned off (it blocked saving profiles)' );
}
