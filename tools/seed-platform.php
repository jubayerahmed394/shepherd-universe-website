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
$breeds = array(
	'german-shepherd'    => array(
		'name'  => 'German Shepherd',
		'image' => 'gsd-portrait',
		'tag'   => 'Loyal, clever and built for a job',
		'facts' => array( 'Germany', 'Large: about 22–26 in, 50–90 lb', 'High', 'Double coat, medium or long', 'AKC Herding Group' ),
		'text'  => array(
			'overview'    => 'The German Shepherd is a versatile, intelligent working dog known for loyalty, courage and an eagerness to learn. It is one of the most popular breeds in the United States and the flagship breed of Shepherd Universe.',
			'history'     => 'The breed was developed in Germany in the late 1800s, largely through the work of Captain Max von Stephanitz, who aimed to create an ideal herding dog. Its intelligence and trainability soon made it a favourite for police, military, search-and-rescue and assistance work.',
			'temperament' => 'Well-bred German Shepherds are confident, devoted and often reserved with strangers. They bond closely with their families and can be protective, so early, positive socialisation is important.',
			'exercise'    => 'This is an energetic breed that needs daily physical exercise plus mental work: training games, scent work, hiking or dog sports. A bored shepherd may invent its own jobs, such as chewing or barking.',
			'grooming'    => 'The double coat sheds year-round and heavily during seasonal "coat blows". Brushing a few times a week, and daily during heavy shedding, keeps it manageable. A double coat should not be shaved.',
			'training'    => 'German Shepherds learn quickly and thrive with consistent, reward-based training. Start puppy classes early, practise calm greetings, and give them clear jobs to do.',
			'health'      => 'Conditions that responsible breeders commonly screen for include hip and elbow dysplasia. Degenerative myelopathy and bloat (gastric dilatation-volvulus) are also discussed in the breed. Ask for the health-test results of both parents.',
			'lifestyle'   => 'Best suited to active owners with time for daily exercise and training. They can live in many settings if their exercise and companionship needs are met, but they do not like long periods alone.',
		),
		'src'   => array( 'german-shepherd-dog', 'German Shepherd Dog' ),
	),
	'golden-retriever'   => array(
		'name'  => 'Golden Retriever',
		'image' => 'golden-grass',
		'tag'   => 'Gentle, eager and endlessly friendly',
		'facts' => array( 'Scotland', 'Large: about 21–24 in, 55–75 lb', 'High', 'Dense, water-repellent double coat', 'AKC Sporting Group' ),
		'text'  => array(
			'overview'    => 'Golden Retrievers are friendly, intelligent and devoted family dogs, famous for their gentle mouths and love of water.',
			'history'     => 'The breed was developed in the Scottish Highlands in the 19th century as a gundog able to retrieve game from water and land.',
			'temperament' => 'Typically sociable, patient and eager to please. Most Goldens are friendly with people and other dogs, which makes them poor guard dogs but wonderful companions.',
			'exercise'    => 'Goldens need plenty of daily exercise: walks, swimming, fetch and retrieving games suit them well.',
			'grooming'    => 'Their coat sheds moderately all year and more heavily seasonally. Regular brushing helps, as does checking the ears after swimming.',
			'training'    => 'Highly trainable and food-motivated, Goldens respond well to reward-based training and enjoy obedience, retrieving and therapy work.',
			'health'      => 'Breeders commonly screen for hip and elbow dysplasia, eye conditions and heart conditions. Ask breeders about the health testing of both parents.',
			'lifestyle'   => 'A great fit for active families with time for exercise and company. Goldens are people-oriented and dislike being left alone for long periods.',
		),
		'src'   => array( 'golden-retriever', 'Golden Retriever' ),
	),
	'labrador-retriever' => array(
		'name'  => 'Labrador Retriever',
		'image' => 'lab-heather',
		'tag'   => 'Outgoing, adaptable and food-motivated',
		'facts' => array( 'Newfoundland (Canada), developed in Britain', 'Large: about 21–24 in, 55–80 lb', 'High', 'Short, dense double coat', 'AKC Sporting Group' ),
		'text'  => array(
			'overview'    => 'Labrador Retrievers are friendly, outgoing and adaptable, and among the most popular breeds in the US, UK, Canada and Australia.',
			'history'     => 'Their ancestors worked alongside fishermen in Newfoundland. British breeders refined the breed in the 19th century as a retrieving gundog.',
			'temperament' => 'Typically sociable, enthusiastic and good-natured. Young Labs can be boisterous, and many are famously interested in food.',
			'exercise'    => 'Labs need daily exercise and enjoy swimming, retrieving and long walks. Mental work such as scent games helps too.',
			'grooming'    => 'The short coat sheds, especially seasonally. Weekly brushing and regular nail trims are usually enough.',
			'training'    => 'Eager and food-motivated, Labs learn quickly with reward-based training. Teaching calm behaviour and loose-lead walking early pays off.',
			'health'      => 'Breeders commonly screen for hip and elbow dysplasia and some eye conditions. Labradors can gain weight easily, so portion control and exercise matter.',
			'lifestyle'   => 'Suited to active households of many kinds. They do best with company, exercise and things to do.',
		),
		'src'   => array( 'labrador-retriever', 'Labrador Retriever' ),
	),
	'french-bulldog'     => array(
		'name'  => 'French Bulldog',
		'image' => 'frenchie-blanket',
		'tag'   => 'Compact companions with big personalities',
		'facts' => array( 'France (from English toy bulldogs)', 'Small: about 11–13 in, under 28 lb', 'Low to moderate', 'Short, smooth coat', 'AKC Non-Sporting Group' ),
		'text'  => array(
			'overview'    => 'French Bulldogs are small, affectionate companion dogs with distinctive bat-like ears and a playful, comic streak.',
			'history'     => 'The breed descends from toy bulldogs taken from England to France in the 19th century, where it became a popular city companion.',
			'temperament' => 'Usually affectionate, sociable and adaptable. Many are alert and will bark to announce visitors, but most are not excessive barkers.',
			'exercise'    => 'Moderate exercise suits them: short walks and indoor play. Because of their short muzzles, avoid strenuous exercise and heat.',
			'grooming'    => 'The short coat is easy to care for. Clean facial folds gently and keep them dry.',
			'training'    => 'Frenchies are clever but can be stubborn. Short, upbeat, reward-based sessions work best.',
			'health'      => 'As a brachycephalic (flat-faced) breed, French Bulldogs can have breathing difficulties and are very sensitive to heat. Spinal and skin problems are also discussed in the breed. Choose breeders who prioritise open airways and health testing.',
			'lifestyle'   => 'Well suited to apartments and less active households, provided they are kept cool and not left alone for long hours.',
		),
		'src'   => array( 'french-bulldog', 'French Bulldog' ),
	),
	'goldendoodle'       => array(
		'name'  => 'Goldendoodle',
		'image' => 'goldendoodle-field',
		'tag'   => 'Friendly crossbreed with a varied coat',
		'facts' => array( 'United States and Australia, 1990s', 'Varies with the Poodle parent: small to large', 'Moderate to high', 'Wavy or curly, varies', 'Crossbreed: not recognised by major kennel clubs' ),
		'text'  => array(
			'overview'    => 'The Goldendoodle is a cross between a Golden Retriever and a Poodle. Size, coat and temperament vary, because a crossbreed does not have a fixed breed standard.',
			'history'     => 'Golden Retriever and Poodle crosses became popular from the 1990s in North America and Australia, often marketed for their low-shedding coats.',
			'temperament' => 'Many are friendly and sociable, reflecting both parent breeds, but individual dogs vary. Meeting the parents is the best guide.',
			'exercise'    => 'Most need daily walks and play. Larger Goldendoodles with active parents may need as much exercise as a retriever.',
			'grooming'    => 'Curly and wavy coats often need regular brushing and professional grooming every few weeks to prevent matting. "Low-shedding" is not guaranteed, and no dog is truly hypoallergenic.',
			'training'    => 'Usually responsive to reward-based training. Early socialisation and handling for grooming are especially useful.',
			'health'      => 'Goldendoodles can inherit conditions found in either parent breed, such as hip dysplasia and some eye conditions. Ask breeders for the health-test results of both parents.',
			'lifestyle'   => 'Can suit many families, provided owners budget time and money for grooming and exercise.',
		),
		'src'   => array( 'poodle-standard', 'Standard Poodle (parent breed)' ),
		'src2'  => array( 'golden-retriever', 'Golden Retriever (parent breed)' ),
	),
	'border-collie'      => array(
		'name'  => 'Border Collie',
		'image' => 'collie-woods',
		'tag'   => 'Brilliant, driven herding dogs',
		'facts' => array( 'Anglo-Scottish border', 'Medium: about 18–22 in, 30–55 lb', 'Very high', 'Rough or smooth double coat', 'AKC Herding Group' ),
		'text'  => array(
			'overview'    => 'Border Collies are widely regarded as outstanding herding dogs: intelligent, intense and energetic.',
			'history'     => 'The breed was developed in the border country between England and Scotland to gather and move sheep.',
			'temperament' => 'Focused, responsive and highly driven. Some are sensitive to noise or movement and may try to herd children or cars without guidance.',
			'exercise'    => 'They need a lot of daily exercise and mental work. Herding, agility, obedience and trick training all help.',
			'grooming'    => 'Weekly brushing for most coats, more during shedding seasons.',
			'training'    => 'Exceptionally quick learners. Clear, reward-based training and plenty of jobs keep them happy.',
			'health'      => 'Breeders commonly screen for hip dysplasia and inherited eye conditions such as collie eye anomaly. Ask about the health testing of both parents.',
			'lifestyle'   => 'Best for very active owners, ideally with space and a dog sport or job to share. Not a good fit for long hours alone.',
		),
		'src'   => array( 'border-collie', 'Border Collie' ),
	),
	'rottweiler'         => array(
		'name'  => 'Rottweiler',
		'image' => 'rottweiler-stand',
		'tag'   => 'Calm, confident and devoted guardians',
		'facts' => array( 'Germany (Rottweil)', 'Large: about 22–27 in, 80–135 lb', 'Moderate to high', 'Short, dense double coat', 'AKC Working Group' ),
		'text'  => array(
			'overview'    => 'Rottweilers are powerful, confident working dogs that are often calm and affectionate with their families.',
			'history'     => 'Descended from Roman drover dogs, the breed developed around the German town of Rottweil, where it drove cattle and pulled carts for butchers.',
			'temperament' => 'Typically loyal, self-assured and watchful, and often aloof with strangers. Good socialisation from puppyhood is essential.',
			'exercise'    => 'Daily walks plus training, tracking or other structured activity. Avoid hard exercise for growing puppies.',
			'grooming'    => 'The short coat is easy to care for: weekly brushing and more during seasonal shedding.',
			'training'    => 'Intelligent and responsive to calm, consistent, reward-based training. Because of their size and strength, early training is a priority.',
			'health'      => 'Breeders commonly screen for hip and elbow dysplasia and heart conditions. Ask breeders about the health testing of both parents and the longevity of their lines.',
			'lifestyle'   => 'Suits experienced, committed owners who can provide training, socialisation and companionship. Check local rules and insurance, as some areas regulate large guardian breeds.',
		),
		'src'   => array( 'rottweiler', 'Rottweiler' ),
	),
	'siberian-husky'     => array(
		'name'  => 'Siberian Husky',
		'image' => 'husky-blue',
		'tag'   => 'Athletic, sociable and famously vocal',
		'facts' => array( 'Siberia', 'Medium: about 20–23.5 in, 35–60 lb', 'Very high', 'Thick double coat', 'AKC Working Group' ),
		'text'  => array(
			'overview'    => 'Siberian Huskies are medium-sized sled dogs bred for endurance, known for their striking looks and friendly nature.',
			'history'     => 'The breed was developed by the Chukchi people of north-eastern Siberia to pull sleds over long distances. Huskies arrived in Alaska in the early 1900s.',
			'temperament' => 'Usually friendly, outgoing and independent. Many howl or "talk", and most have a strong prey drive.',
			'exercise'    => 'Huskies need lots of daily exercise; running, canicross and sled sports suit them. Many cannot be trusted off-lead.',
			'grooming'    => 'They shed heavily, especially when the undercoat blows. Regular brushing helps. Do not shave the coat.',
			'training'    => 'Intelligent but independent. Patience, rewards and secure fencing are key; recall can be a lifelong project.',
			'health'      => 'Breeders commonly screen for hip dysplasia and inherited eye conditions. Huskies cope poorly with heat, so exercise in cool parts of the day.',
			'lifestyle'   => 'Best for active owners in cooler climates, with secure outdoor space. They prefer company, human or canine.',
		),
		'src'   => array( 'siberian-husky', 'Siberian Husky' ),
	),
	'beagle'             => array(
		'name'  => 'Beagle',
		'image' => 'beagle-grass',
		'tag'   => 'Merry, curious and led by the nose',
		'facts' => array( 'England', 'Small to medium: under 13 in or 13–15 in, 20–30 lb', 'High', 'Short, dense coat', 'AKC Hound Group' ),
		'text'  => array(
			'overview'    => 'Beagles are cheerful scent hounds, sociable with people and other dogs and driven by their remarkable noses.',
			'history'     => 'Beagles were developed in England to hunt rabbits and hares in packs, followed by hunters on foot.',
			'temperament' => 'Friendly, curious and merry. Their pack heritage makes them sociable, and they can be vocal, baying when excited.',
			'exercise'    => 'Daily walks and sniffing opportunities are a must. Scent games are ideal. Use a secure lead: a beagle on a scent trail may not come back.',
			'grooming'    => 'Weekly brushing. Check and clean the long ears regularly.',
			'training'    => 'Food-motivated but easily distracted by smells. Short, rewarding sessions and patience work best.',
			'health'      => 'Weight gain, ear infections and back problems are discussed in the breed. Breeders may also screen for hip dysplasia and some inherited conditions.',
			'lifestyle'   => 'Suits families with time for walks and company. Beagles dislike long periods alone and may howl.',
		),
		'src'   => array( 'beagle', 'Beagle' ),
	),
	'dachshund'          => array(
		'name'  => 'Dachshund',
		'image' => 'dachshund-look',
		'tag'   => 'Bold little hounds with long backs',
		'facts' => array( 'Germany', 'Small: miniature up to 11 lb, standard 16–32 lb', 'Moderate', 'Smooth, wire-haired or long-haired', 'AKC Hound Group' ),
		'text'  => array(
			'overview'    => 'Dachshunds are long-bodied, short-legged hounds with big personalities, available in two sizes and three coat types.',
			'history'     => 'Developed in Germany to hunt badgers: the name means "badger dog". Their build let them follow quarry underground.',
			'temperament' => 'Brave, curious and loyal, sometimes stubborn. Many are alert watchdogs with a surprisingly big bark.',
			'exercise'    => 'Regular moderate walks and play. Limit jumping off furniture and stairs where possible, to protect the back.',
			'grooming'    => 'Depends on coat: smooth coats need little, long and wire coats need regular brushing, and wires may need hand-stripping.',
			'training'    => 'Clever and independent. Reward-based training, patience and early house training help.',
			'health'      => 'Dachshunds are prone to intervertebral disc disease (IVDD) because of their long backs. Keeping them lean and fit helps. Contact a vet promptly about any sign of back pain or weakness.',
			'lifestyle'   => 'Suits many homes, including apartments, with owners who will manage weight and protect the back.',
		),
		'src'   => array( 'dachshund', 'Dachshund' ),
	),
);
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
