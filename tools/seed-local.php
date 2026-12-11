<?php
/**
 * Local demo content for the website preview. LOCAL ENVIRONMENT ONLY.
 *
 *   tools/wp eval-file tools/seed-local.php          create/repair (idempotent)
 *   tools/wp eval-file tools/seed-local.php remove   delete all demo content
 *
 * Everything created here is flagged (_su_sample_content / _su_demo / _su_seeded)
 * and labelled "Demo" on the site. Articles are general, factual and sourced;
 * there are no invented people, reviews, ratings, prices, statistics or
 * businesses. Images are CC0 (docs/IMAGE_CREDITS.md).
 *
 * @package ShepherdCore
 */

if ( 'local' !== wp_get_environment_type() ) {
	WP_CLI::error( 'Refusing to seed: this script only runs when WP_ENV=local.' );
}

$mode   = $args[0] ?? 'create';
$media  = dirname( __DIR__ ) . '/tools/sample-media/licensed';
$credit = json_decode( (string) file_get_contents( "$media/credits.json" ), true );

/* ------------------------------------------------------------------ Remove */
if ( 'remove' === $mode ) {
	$ids = get_posts(
		array(
			'post_type'   => array( 'post', 'product', 'su_dog', 'su_film', 'su_course', 'su_listing', 'attachment' ),
			'post_status' => 'any',
			'numberposts' => -1,
			'fields'      => 'ids',
			'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				'relation' => 'OR',
				array( 'key' => '_su_sample_content', 'compare' => 'EXISTS' ),
				array( 'key' => '_su_demo', 'compare' => 'EXISTS' ),
			),
		)
	);
	foreach ( $ids as $id ) {
		'attachment' === get_post_type( $id ) ? wp_delete_attachment( $id, true ) : wp_delete_post( $id, true );
	}
	require_once ABSPATH . 'wp-admin/includes/user.php';
	foreach ( array( 'demo-member', 'su-editors' ) as $login ) {
		$u = get_user_by( 'login', $login );
		if ( $u ) {
			wp_delete_user( $u->ID );
		}
	}
	foreach ( get_terms( array( 'taxonomy' => 'su_breed', 'hide_empty' => false ) ) as $t ) {
		delete_term_meta( $t->term_id, 'su_image' );
	}
	delete_option( 'su_design_preview' );
	WP_CLI::success( sprintf( 'Removed %d demo items and demo users.', count( $ids ) ) );
	return;
}

ShepherdCore\Taxonomies::seed_terms();
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

/* ------------------------------------------------------------------ Helpers */
$p  = static fn( string $t ): string => "<!-- wp:paragraph -->\n<p>$t</p>\n<!-- /wp:paragraph -->";
$h2 = static fn( string $t ): string => "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">$t</h2>\n<!-- /wp:heading -->";
$ul = static fn( array $items ): string => "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . implode( '', array_map( static fn( $i ) => "<!-- wp:list-item --><li>$i</li><!-- /wp:list-item -->", $items ) ) . "</ul>\n<!-- /wp:list -->";
$q  = static fn( string $t ): string => "<!-- wp:pullquote -->\n<figure class=\"wp-block-pullquote\"><blockquote><p>$t</p></blockquote></figure>\n<!-- /wp:pullquote -->";

/** Import a licensed image once; returns attachment ID. */
$img = static function ( string $name ) use ( $media, $credit ): int {
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_query'  => array( array( 'key' => '_su_sample_content', 'value' => $name ) ), // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}
	if ( ! is_readable( "$media/$name.jpg" ) ) {
		WP_CLI::warning( "Missing image $name" );
		return 0;
	}
	$tmp = wp_tempnam( $name );
	copy( "$media/$name.jpg", $tmp );
	$c   = $credit[ $name ] ?? array();
	$id  = media_handle_sideload( array( 'name' => "su-$name.jpg", 'tmp_name' => $tmp ), 0, $c['alt'] ?? $name );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id->get_error_message() );
	}
	update_post_meta( $id, '_su_sample_content', $name );
	update_post_meta( $id, '_wp_attachment_image_alt', $c['alt'] ?? '' );
	wp_update_post(
		array(
			'ID'           => $id,
			'post_excerpt' => sprintf( 'Photo: %s, %s (CC0)', $c['creator'] ?: 'unknown creator', ucfirst( (string) ( $c['source'] ?? '' ) ) ),
		)
	);
	return (int) $id;
};

/** Find a post by exact title and type. */
$find = static function ( string $title, string $type ): int {
	$q = new WP_Query(
		array(
			'post_type'      => $type,
			'post_status'    => 'any',
			'title'          => $title,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);
	return $q->posts ? (int) $q->posts[0] : 0;
};

/** Create a page once (matched by path). */
$page = static function ( string $path, string $title, string $content = '', int $parent = 0 ): int {
	$existing = get_page_by_path( $path );
	if ( $existing ) {
		return (int) $existing->ID;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => basename( $path ),
			'post_parent'  => $parent,
			'post_content' => $content,
		),
		true
	);
	update_post_meta( $id, '_su_seeded', 1 );
	WP_CLI::log( "  page /$path/" );
	return (int) $id;
};

/* ------------------------------------------------------------------ Users */
$user = static function ( string $login, string $name, string $role, string $bio ): int {
	$u = get_user_by( 'login', $login );
	if ( $u ) {
		return (int) $u->ID;
	}
	return (int) wp_insert_user(
		array(
			'user_login'   => $login,
			'user_pass'    => wp_generate_password( 32 ),
			'user_email'   => "$login@example.test",
			'display_name' => $name,
			'nickname'     => $name,
			'role'         => $role,
			'description'  => $bio,
		)
	);
};
$editors = $user( 'su-editors', 'Shepherd Universe Editors', 'su_magazine_editor', 'The Shepherd Universe editorial team. Articles shown during the website preview are demonstration content.' );
$member  = $user( 'demo-member', 'Demo Member', 'su_member', 'A demonstration account used to show how member and dog profiles will look.' );

/* ------------------------------------------------------------------ Pages */
WP_CLI::log( 'Pages:' );
$pending = $p( 'This page is being prepared and will be reviewed by the owner before launch.' );
$home    = $page( 'home', 'Home' );
$mag     = $page( 'magazine', 'Dog Magazine' );
$about   = $page( 'about', 'About Shepherd Universe' );
$page( 'about/editorial-policy', 'Editorial Policy', $pending, $about );
$page( 'about/affiliate-disclosure', 'Affiliate Disclosure', $pending, $about );
$page( 'about/contact', 'Contact', $pending, $about );
$page( 'terms', 'Terms of Use', $pending );
// WordPress ships an unpublished "Privacy Policy" draft full of template text; replace it with an honest stub.
$privacy = get_page_by_path( 'privacy-policy' );
if ( $privacy && 'publish' !== $privacy->post_status ) {
	wp_update_post( array( 'ID' => $privacy->ID, 'post_status' => 'publish', 'post_content' => $pending ) );
	update_post_meta( $privacy->ID, '_su_seeded', 1 );
}
$page( 'community-guidelines', 'Community Guidelines', $pending );
$community = $page( 'community', 'Dog Community' );
$page( 'community/join', 'Join Shepherd Universe', '', $community );
$page( 'academy', 'Dog Academy' );
$page( 'directory', 'Pet Directory' );
$page( 'partners', 'Brand Partnerships' );
$page( 'saved-articles', 'Saved articles' );
$shop = get_page_by_path( 'shop' );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
update_option( 'page_for_posts', $mag );
// Division landing pages are designed by theme templates (page-{slug}.html); clear old placeholder copy.
foreach ( array( 'community', 'academy', 'directory', 'partners', 'about', 'shop' ) as $slug ) {
	$pg = get_page_by_path( $slug );
	if ( $pg && $pg->post_content && get_post_meta( $pg->ID, '_su_seeded', true ) ) {
		wp_update_post( array( 'ID' => $pg->ID, 'post_content' => '' ) );
	}
}

/* ------------------------------------------------------------------ Breeds */
WP_CLI::log( 'Breeds:' );
$breeds = array(
	'german-shepherd'    => array( 'German Shepherd', 'gsd-portrait', 'Loyal, clever and built for a job', 'Intelligent, devoted working dogs developed in Germany as herders. German Shepherds thrive with training, daily exercise and something meaningful to do.' ),
	'golden-retriever'   => array( 'Golden Retriever', 'golden-grass', 'Gentle, eager and endlessly friendly', 'Friendly, eager-to-please retrievers originally bred in Scotland as gundogs. Goldens need plenty of exercise, love to carry things and usually adore water.' ),
	'labrador-retriever' => array( 'Labrador Retriever', 'lab-lick', 'Outgoing, adaptable and food-motivated', 'Outgoing, adaptable retrievers with roots in Newfoundland, developed further in Britain. Labradors are sociable, energetic and famously enthusiastic about food.' ),
	'french-bulldog'     => array( 'French Bulldog', 'frenchie-blanket', 'Compact companions with big personalities', 'Small, affectionate companion dogs with distinctive bat-like ears. Their short muzzles mean they need extra care in warm weather and during exercise.' ),
	'border-collie'      => array( 'Border Collie', 'collie-woods', 'Brilliant, driven herding dogs', 'Herding dogs from the border country between England and Scotland, known for intelligence, focus and stamina. They need serious daily exercise and mental work.' ),
	'beagle'             => array( 'Beagle', 'beagle-grass', 'Merry, curious and led by the nose', 'Cheerful scent hounds bred in England to hunt in packs. Beagles are sociable and curious, and their noses will happily lead them anywhere.' ),
	'dachshund'          => array( 'Dachshund', 'dachshund-look', 'Bold little hounds with long backs', 'Long-bodied hounds bred in Germany to hunt badgers: the name means "badger dog". They come in smooth, wire-haired and long-haired coats.' ),
	'siberian-husky'     => array( 'Siberian Husky', 'husky-blue', 'Athletic, sociable and famously vocal', 'Medium-sized sled dogs from Siberia, bred for endurance in cold climates. Huskies are energetic, friendly and often more talkative than most breeds.' ),
);
$breed_ids = array();
foreach ( $breeds as $slug => list( $name, $image, $tagline, $desc ) ) {
	$t = term_exists( $slug, 'su_breed' ) ?: wp_insert_term( $name, 'su_breed', array( 'slug' => $slug ) );
	$id = (int) ( is_array( $t ) ? $t['term_id'] : $t );
	wp_update_term( $id, 'su_breed', array( 'name' => $name, 'description' => $desc ) );
	update_term_meta( $id, 'su_image', $img( $image ) );
	update_term_meta( $id, 'su_tagline', $tagline );
	$breed_ids[ $slug ] = $id;
}

/* ------------------------------------------------------------------ Articles */
WP_CLI::log( 'Articles:' );
// Remove the earlier "Sample article: …" placeholders from Phase 2.
foreach ( get_posts( array( 'post_type' => 'post', 'numberposts' => -1, 's' => 'Sample article:', 'post_status' => 'any' ) ) as $old ) {
	wp_delete_post( $old->ID, true );
}

$articles = array(
	array(
		'title'   => 'The German Shepherd, Explained: Loyal, Clever and Built for a Job',
		'cat'     => 'breed-guides',
		'breeds'  => array( 'german-shepherd' ),
		'image'   => 'gsd-dandelions',
		'sticky'  => true,
		'tags'    => array( 'trending' ),
		'excerpt' => 'Few breeds combine brains, devotion and stamina like the German Shepherd. Here is what living with one really involves.',
		'body'    => array(
			$p( 'Watch a German Shepherd work and you understand the appeal straight away: the focus, the athleticism, the way they check in with the person beside them. But the same qualities that make them extraordinary partners also make them a real commitment.' ),
			$h2( 'A herding dog at heart' ),
			$p( 'The breed was developed in Germany in the late 1800s, when breeders set out to create a capable, intelligent herding dog. Captain Max von Stephanitz is widely credited with founding the breed in 1899. Since then, German Shepherds have moved from the fields into police work, search and rescue, assistance roles and, above all, family life.' ),
			$h2( 'Exercise for body and mind' ),
			$p( 'A German Shepherd needs more than a walk around the block. Daily exercise matters, but so does mental work: training sessions, scent games, puzzle feeders and new places to explore. A bored shepherd tends to invent its own jobs, and you may not like the ones it chooses.' ),
			$q( 'A German Shepherd with a job to do is usually a calmer, happier dog.' ),
			$h2( 'That famous double coat' ),
			$p( 'Their dense double coat sheds all year, with heavier seasonal sheds. Regular brushing keeps it manageable. Most professional groomers advise against shaving a double coat, so ask a groomer before reaching for the clippers.' ),
			$h2( 'Training and socialisation' ),
			$p( 'German Shepherds are quick learners who respond well to consistent, reward-based training. Gentle, positive socialisation with people, other dogs and everyday sights and sounds helps them grow into confident adults. Their natural watchfulness is part of their charm, and it needs guidance rather than encouragement.' ),
			$h2( 'Is a German Shepherd right for you?' ),
			$p( 'They suit active households with time for daily training and play, and with patience for a lot of dog hair. If that sounds like you, consider speaking to breed rescue groups as well as breeders: many wonderful adult shepherds are waiting for homes.' ),
		),
		'sources' => "American Kennel Club: German Shepherd Dog | https://www.akc.org/dog-breeds/german-shepherd-dog/\nThe Kennel Club (UK): German Shepherd Dog | https://www.thekennelclub.org.uk/search/breeds-a-to-z/breeds/pastoral/german-shepherd-dog/",
	),
	array(
		'title'   => 'Bringing Home a Rescue Dog: A Gentle Guide to the First Two Weeks',
		'cat'     => 'rescue-adoption',
		'breeds'  => array(),
		'image'   => 'golden-cream',
		'tags'    => array( 'trending' ),
		'excerpt' => 'The first days in a new home can feel overwhelming for a rescue dog. A calm, predictable start helps everyone settle.',
		'body'    => array(
			$p( 'Adopting a dog is a joyful moment, but for the dog it is also a big change: new people, new smells, new rules. The kindest thing you can offer in the first fortnight is calm.' ),
			$h2( 'Prepare before they arrive' ),
			$ul( array( 'A quiet resting spot with a comfortable bed, away from household traffic', 'Food and water bowls, and the food the shelter or foster home used', 'A well-fitted collar or harness with an ID tag, and a secure lead', 'Baby gates or closed doors to limit space at first' ) ),
			$h2( 'Keep the first days quiet' ),
			$p( 'It is tempting to introduce your new companion to everyone you know. Resist it for now. Short, calm walks, a predictable home and plenty of rest give your dog time to decompress.' ),
			$h2( 'Routine builds trust' ),
			$p( 'Feed, walk and settle your dog at roughly the same times each day. Predictability helps a dog learn what to expect, and that is the foundation of trust.' ),
			$h2( 'Go at your dog\'s pace' ),
			$p( 'Some dogs are affectionate from day one; others need weeks before they relax. Let your dog choose when to approach, reward calm behaviour, and avoid forcing contact or new experiences.' ),
			$h2( 'When to ask for help' ),
			$p( 'Arrange an early check-up with your veterinarian. If you see signs of fear, anxiety or behaviour you are unsure about, your shelter, your vet or a qualified, reward-based trainer can help.' ),
		),
		'sources' => "ASPCA: General Dog Care | https://www.aspca.org/pet-care/dog-care/general-dog-care\nASPCA: Adopt a Pet | https://www.aspca.org/adopt-pet\nRSPCA: Dog care and welfare | https://www.rspca.org.uk/adviceandwelfare/pets/dogs",
	),
	array(
		'title'   => 'Heat Safety Reminder: Keeping Dogs Comfortable as Temperatures Rise',
		'cat'     => 'news',
		'breeds'  => array( 'french-bulldog' ),
		'image'   => 'dalmatian-beach',
		'tags'    => array( 'trending' ),
		'excerpt' => 'Warm days are wonderful for adventures, but dogs can overheat quickly. These simple habits help keep them safe.',
		'body'    => array(
			$p( 'Dogs cool themselves mainly by panting, which is far less efficient than sweating. That makes hot weather genuinely risky, especially for flat-faced breeds, older dogs, puppies and dogs carrying extra weight.' ),
			$h2( 'Walk at cooler times' ),
			$p( 'Plan walks for early morning or evening. Pavements can get hot enough to hurt paws; if it is too hot for the back of your hand, it is too hot for your dog\'s feet.' ),
			$h2( 'Shade, water and rest' ),
			$p( 'Always carry water on outings, offer shade, and let your dog set a gentle pace. Skip intense games of fetch in the midday heat.' ),
			$h2( 'Never leave a dog in a parked car' ),
			$p( 'Cars heat up fast, even on days that feel mild and even with a window cracked open. A few minutes can be dangerous.' ),
			$h2( 'Know the warning signs' ),
			$ul( array( 'Heavy panting or difficulty breathing', 'Excessive drooling', 'Lethargy, weakness or confusion', 'Vomiting or collapse' ) ),
			$h2( 'Act fast in an emergency' ),
			$p( 'If you suspect heatstroke, move your dog somewhere cool, start cooling them with cool (not ice-cold) water, and contact your veterinarian immediately. Heatstroke is an emergency.' ),
		),
		'sources' => "RSPCA: Heatstroke in dogs | https://www.rspca.org.uk/adviceandwelfare/pets/dogs/health/heatstroke\nAVMA: Warm weather pet safety | https://www.avma.org/resources-tools/pet-owners/petcare/warm-weather-pet-safety",
	),
	array(
		'title'   => 'Small Dog, Big History: Where the Dachshund and Beagle Came From',
		'cat'     => 'dog-facts',
		'breeds'  => array( 'dachshund', 'beagle' ),
		'image'   => 'beagle-grass',
		'tags'    => array( 'trending' ),
		'excerpt' => 'Their size is modest, their history anything but. How two beloved hounds were shaped by the jobs they were bred to do.',
		'body'    => array(
			$p( 'Many of today\'s favourite companions were originally bred for specific work, and their history still shows in how they behave. Two small hounds make the point beautifully.' ),
			$h2( 'The Dachshund: Germany\'s "badger dog"' ),
			$p( 'In German, <em>Dachs</em> means badger and <em>Hund</em> means dog. Dachshunds were bred to follow badgers into their burrows, which explains the long body, short legs, loud bark and remarkable determination. They come in three coat types: smooth, wire-haired and long-haired.' ),
			$h2( 'The Beagle: a nose with a dog attached' ),
			$p( 'Beagles were developed in England as scent hounds that hunted in packs. That history gives them their sociable nature, their stamina, their melodious bay and a nose that can override every other instinct, including coming back when called.' ),
			$h2( 'What their history means today' ),
			$p( 'Understanding where a breed comes from helps you meet its needs. Give a Beagle safe chances to sniff and track. Give a Dachshund digging toys and puzzle games, and support that long back: many vets advise helping long-backed dogs avoid repeated jumps from height, so ask yours for advice.' ),
		),
		'sources' => "American Kennel Club: Dachshund | https://www.akc.org/dog-breeds/dachshund/\nAmerican Kennel Club: Beagle | https://www.akc.org/dog-breeds/beagle/",
	),
	array(
		'title'   => 'Your Puppy\'s First Month at Home: A Calm-Start Checklist',
		'cat'     => 'lifestyle',
		'breeds'  => array( 'german-shepherd' ),
		'image'   => 'gsd-puppy-grass',
		'tags'    => array(),
		'excerpt' => 'Sleepless nights, tiny teeth and a lot of love. A simple plan for your puppy\'s first four weeks.',
		'body'    => array(
			$p( 'The first month with a puppy goes by in a blur. A little preparation makes it calmer for everyone, and sets your puppy up for a confident life.' ),
			$h2( 'Set up a safe space' ),
			$p( 'Choose a quiet area with a comfortable bed, water and a few chew toys. Puppy-proof the room: tuck away cables, shoes and anything small enough to swallow.' ),
			$h2( 'Start a simple routine' ),
			$p( 'Regular mealtimes, frequent trips outside (especially after sleeping, eating and playing) and plenty of naps help with house training and settling at night.' ),
			$h2( 'Socialise gently' ),
			$p( 'Introduce new people, sounds and surfaces calmly and positively, at your puppy\'s pace. Ask your vet when your puppy can safely meet other dogs and explore public places.' ),
			$h2( 'Begin training with rewards' ),
			$p( 'Keep sessions short and fun. Reward the behaviour you want, such as sitting, coming when called and settling on a mat, with treats, toys and praise.' ),
			$h2( 'Book that first vet visit' ),
			$p( 'Your veterinarian will check your puppy\'s health and advise on vaccinations, parasite prevention, microchipping and neutering. Write your questions down beforehand.' ),
		),
		'sources' => "ASPCA: General Dog Care | https://www.aspca.org/pet-care/dog-care/general-dog-care\nRSPCA: Dog care and welfare | https://www.rspca.org.uk/adviceandwelfare/pets/dogs",
	),
	array(
		'title'   => 'Growing Old Together: Notes on Life With a Senior Dog',
		'cat'     => 'lifestyle',
		'breeds'  => array( 'labrador-retriever' ),
		'image'   => 'senior-lab',
		'tags'    => array(),
		'excerpt' => 'Grey muzzles, slower walks and a bond that only deepens. How to help an older dog live comfortably and well.',
		'body'    => array(
			$p( 'There is something especially tender about an old dog: the greying face, the deliberate walk, the way they choose to lie close by. Later life brings changes, and a few adjustments help them enjoy it.' ),
			$h2( 'Slower walks, richer ones' ),
			$p( 'Shorter, more frequent walks often suit older dogs better than one long outing. Let them sniff. For many seniors, a slow walk full of smells is the highlight of the day.' ),
			$h2( 'Comfort becomes a priority' ),
			$p( 'A supportive bed, non-slip rugs on smooth floors and easy access to favourite spots make daily life easier on ageing joints.' ),
			$h2( 'Keep their mind busy' ),
			$p( 'Gentle training, food puzzles and new smells keep older minds engaged. Old dogs can absolutely learn new tricks; they may just prefer shorter lessons.' ),
			$h2( 'Regular check-ups matter more' ),
			$p( 'Senior dogs benefit from regular veterinary check-ups. Mention any changes in appetite, thirst, weight, mobility, sleep or behaviour, however small they seem.' ),
			$h2( 'Treasure the routines' ),
			$p( 'The morning greeting, the evening walk, the spot on the sofa. These small rituals are what a long life together is made of.' ),
		),
		'sources' => 'ASPCA: General Dog Care | https://www.aspca.org/pet-care/dog-care/general-dog-care',
	),
	array(
		'title'   => 'Road Trip Ready: How to Travel Comfortably With Your Dog',
		'cat'     => 'lifestyle',
		'breeds'  => array( 'beagle' ),
		'image'   => 'beagle-beach',
		'tags'    => array(),
		'excerpt' => 'From packing lists to rest stops, a calm and safe approach to travelling by car with your dog.',
		'body'    => array(
			$p( 'A road trip with your dog can be one of life\'s great pleasures, as long as the journey is as comfortable and safe for them as it is for you.' ),
			$h2( 'Before you set off' ),
			$ul( array( 'Make sure ID tags and microchip details are up to date', 'Pack food, water, bowls, waste bags, a towel and a familiar blanket', 'Bring any medication and a copy of your vet\'s contact details', 'Get your dog used to short car rides before a long one' ) ),
			$h2( 'Secure them safely in the car' ),
			$p( 'A crash-tested harness attached to a seat belt, a secured crate or a dog guard helps keep everyone safe. Keep heads inside the vehicle, however much your dog loves the breeze.' ),
			$h2( 'Plan regular breaks' ),
			$p( 'Stop regularly for water, a stretch and a toilet break, always on a lead and away from traffic.' ),
			$h2( 'Never leave a dog in a parked car' ),
			$p( 'Even on mild days, cars heat up quickly. Plan stops where your dog can come with you.' ),
			$h2( 'Settling in at your destination' ),
			$p( 'Check your accommodation welcomes dogs, set up their bed and bowls first, and keep to familiar routines as much as you can.' ),
		),
		'sources' => "AVMA: Warm weather pet safety | https://www.avma.org/resources-tools/pet-owners/petcare/warm-weather-pet-safety\nRSPCA: Dog care and welfare | https://www.rspca.org.uk/adviceandwelfare/pets/dogs",
	),
	array(
		'title'   => 'How to Choose a Walking Harness: What to Look For',
		'cat'     => 'product-reviews',
		'breeds'  => array(),
		'image'   => 'beagle-harness',
		'tags'    => array(),
		'excerpt' => 'Front clip or back clip? Padded or minimal? A practical buying guide to finding a harness that fits your dog well.',
		'body'    => array(
			$p( 'A good harness makes walks more comfortable for you and your dog. This is a buying guide, not a product test: we explain what to look for so you can choose with confidence.' ),
			$h2( 'Why many owners choose a harness' ),
			$p( 'A harness spreads pressure across the chest and shoulders rather than the neck, which many owners prefer, especially for small dogs, flat-faced breeds and dogs that pull.' ),
			$h2( 'Front clip, back clip or both' ),
			$p( 'Back-clip harnesses are easy to put on and comfortable for relaxed walkers. Front-clip designs can help while you train loose-lead walking. Harnesses with both offer flexibility.' ),
			$h2( 'Getting the fit right' ),
			$ul( array( 'Measure around the widest part of the chest, just behind the front legs', 'Look for at least two adjustment points', 'You should fit two fingers under any strap', 'Straps should not rub behind the front legs or restrict the shoulders' ) ),
			$h2( 'Materials and comfort' ),
			$p( 'Padded, breathable fabrics help on long walks; reflective trim helps at dusk. Check buckles and stitching, and wash the harness regularly.' ),
			$h2( 'Explore our picks' ),
			$p( 'Browse harnesses in the <a href="/shop/category/harnesses/">Shepherd Universe shop</a>. Shop items in this preview are demo products.' ),
		),
		'sources' => '',
	),
);

$day = 0;
foreach ( $articles as $a ) {
	$id = $find( $a['title'], 'post' );
	if ( ! $id ) {
		$id = wp_insert_post(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $a['title'],
				'post_excerpt'  => $a['excerpt'],
				'post_content'  => implode( "\n\n", $a['body'] ),
				'post_author'   => $editors,
				'post_date'     => gmdate( 'Y-m-d H:i:s', time() - ( ++$day ) * DAY_IN_SECONDS - 3600 * $day ),
				'post_category' => array( (int) get_category_by_slug( $a['cat'] )->term_id ),
				'tags_input'    => $a['tags'],
			),
			true
		);
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id->get_error_message() );
		}
		WP_CLI::log( '  ' . $a['title'] );
	}
	update_post_meta( $id, '_su_sample_content', 1 );
	update_post_meta( $id, 'su_sources', $a['sources'] );
	set_post_thumbnail( $id, $img( $a['image'] ) );
	wp_set_object_terms( $id, $a['breeds'], 'su_breed' );
	if ( ! empty( $a['sticky'] ) ) {
		stick_post( $id );
	}
}

// Editors' Picks: a curated, numbered list on the homepage (tag "editors-pick").
if ( ! term_exists( 'editors-pick', 'post_tag' ) ) {
	wp_insert_term( 'Editors’ Pick', 'post_tag', array( 'slug' => 'editors-pick' ) );
}
foreach ( array( 'Bringing Home a Rescue Dog: A Gentle Guide to the First Two Weeks', 'Heat Safety Reminder: Keeping Dogs Comfortable as Temperatures Rise', 'Your Puppy\'s First Month at Home: A Calm-Start Checklist', 'How to Choose a Walking Harness: What to Look For' ) as $pick_title ) {
	$pick = $find( $pick_title, 'post' );
	if ( $pick ) {
		wp_set_post_tags( $pick, array( 'editors-pick' ), true );
	}
}

/* ------------------------------------------------------------------ Products */
if ( class_exists( 'WooCommerce' ) ) {
	WP_CLI::log( 'Products:' );
	$cats = array(
		'walking-gear'    => 'Walking Gear',
		'harnesses'       => 'Harnesses',
		'collars-leashes' => 'Collars & Leashes',
		'toys-play'       => 'Toys & Play',
		'travel-outdoor'  => 'Travel & Outdoor',
		'home-comfort'    => 'Home & Comfort',
		'apparel'         => 'Dog Apparel',
		'grooming'        => 'Grooming Accessories',
	);
	foreach ( $cats as $slug => $name ) {
		if ( ! term_exists( $slug, 'product_cat' ) ) {
			wp_insert_term( $name, 'product_cat', array( 'slug' => $slug ) );
		}
	}
	$uncat = get_term_by( 'slug', 'uncategorized', 'product_cat' );

	$size_table = static function ( array $rows, string $measure ): string {
		$tr = '';
		foreach ( $rows as $r ) {
			$tr .= '<tr><td>' . esc_html( $r[0] ) . '</td><td>' . esc_html( $r[1] ) . '</td><td>' . esc_html( $r[2] ) . '</td></tr>';
		}
		return '<table class="su-size-table"><thead><tr><th>Size</th><th>' . esc_html( $measure ) . ' (in)</th><th>' . esc_html( $measure ) . ' (cm)</th></tr></thead><tbody>' . $tr . '</tbody></table><p class="su-note">Example size guide for the preview. Always follow the retailer\'s own size chart.</p>';
	};
	$harness_sizes = $size_table( array( array( 'XS', '13–17', '33–43' ), array( 'S', '17–22', '43–56' ), array( 'M', '22–30', '56–76' ), array( 'L', '27–37', '69–94' ) ), 'Chest girth' );
	$collar_sizes  = $size_table( array( array( 'S', '10–14', '25–36' ), array( 'M', '14–18', '36–46' ), array( 'L', '18–24', '46–61' ) ), 'Neck' );
	$coat_sizes    = $size_table( array( array( 'S', '12–14', '30–36' ), array( 'M', '16–18', '41–46' ), array( 'L', '20–22', '51–56' ) ), 'Back length' );

	$products = array(
		array( 'Everyday Padded Harness', 'harnesses', array( 'beagle-harness', 'beagle-beach' ), 'A soft, padded everyday harness with front and back lead attachment points and reflective trim.', 'Two attachment points make it easy to switch between relaxed walks and loose-lead training. The padded chest plate spreads pressure evenly, and four adjustment points help you get a close, comfortable fit.', 'We look for harnesses with two adjustment points, padding where it matters and both front and back clips. This demo listing shows how our editorial notes will appear.', $harness_sizes, true ),
		array( 'Trail Long Line', 'walking-gear', array( 'beagle-beach' ), 'A lightweight long line for recall practice and safe exploring in open spaces.', 'Long lines give your dog freedom to sniff and explore while you stay connected, which is ideal while you work on recall. Choose a length you can manage comfortably and wear gloves when handling.', 'Recall training is one of the most useful things you can do with a dog, and a long line makes it safer.', '', true ),
		array( 'Classic Leather Collar', 'collars-leashes', array( 'dane-collar' ), 'A simple, durable leather collar with a solid buckle and a ring for ID tags.', 'A well-fitted collar is the easiest way to keep ID tags on your dog. Leather softens with wear; check the fit regularly, especially for growing dogs.', 'Classic, hard-wearing and easy to care for. A collar for ID tags pairs well with a harness for walking.', $collar_sizes, false ),
		array( 'Rubber Fetch Toy', 'toys-play', array( 'dog-red-toy' ), 'A bouncy, durable rubber toy for fetch and tug games.', 'Its uneven bounce keeps games of fetch exciting. Always supervise play, choose a size your dog cannot swallow, and replace toys when they show wear.', 'Simple toys that invite play together tend to get the most use.', '', true ),
		array( 'Rope Tug Toy', 'toys-play', array( 'collie-play' ), 'A chunky cotton rope toy for tug, fetch and play sessions.', 'Tug is a great way to build engagement and burn energy. Teach a reliable "drop it" and keep sessions short and fun.', 'A classic for energetic dogs like collies and shepherds.', '', false ),
		array( 'Canine Life Vest', 'travel-outdoor', array( 'frenchie-lifevest' ), 'A buoyant, high-visibility life vest with a grab handle for boating and water days.', 'Even confident swimmers can tire in open water. A well-fitted life vest with a top handle adds buoyancy and makes it easier to lift your dog out of the water. Flat-faced breeds in particular benefit from extra support.', 'Water safety matters, especially for breeds that are not natural swimmers.', $harness_sizes, true ),
		array( 'Weather-Ready Tartan Coat', 'apparel', array( 'westie-coat' ), 'A water-resistant coat with a fleece lining for cold, wet walks.', 'Small, short-coated and older dogs can feel the cold. A coat that covers the back and chest, with an opening for the lead, keeps winter walks comfortable.', 'Practical first, handsome second: we like coats that are easy to put on and wash.', $coat_sizes, true ),
		array( 'Cable-Knit Dog Sweater', 'apparel', array( 'chihuahua-sweater' ), 'A cosy knitted sweater for small dogs on chilly days.', 'Soft, stretchy knit is easy to pull on. Check it does not restrict movement, and remove it indoors so your dog does not overheat.', 'Small breeds lose heat quickly; a light layer can help on cold walks.', $coat_sizes, false ),
		array( 'Orthopaedic Rest Bed', 'home-comfort', array( 'dachshund-sofa', 'pug-sleep' ), 'A supportive memory-foam bed with a washable cover.', 'Supportive foam helps spread your dog\'s weight evenly, which many owners of older or larger dogs prefer. Bolstered sides suit dogs who like to curl up and rest their heads.', 'Good sleep matters at every age, and especially for senior dogs.', '', true ),
		array( 'Back-Seat Travel Hammock', 'travel-outdoor', array( 'dog-car-window' ), 'A water-resistant back-seat cover that keeps your car clean on adventures.', 'A hammock-style cover protects seats from mud and hair. For safety, always use it together with a crash-tested harness and seat-belt attachment or a secured crate.', 'For muddy days out, combined with proper travel restraint.', '', false ),
		array( 'Double-Coat Deshedding Brush', 'grooming', array( 'gsd-longcoat' ), 'A brush designed to lift loose undercoat from double-coated breeds.', 'Regular brushing helps manage shedding in double-coated breeds such as German Shepherds and Huskies. Brush gently in the direction of hair growth and stop if your dog seems uncomfortable.', 'Shedding season is easier with a good routine. Ask a groomer to show you the right technique for your dog\'s coat.', '', true ),
	);

	foreach ( $products as list( $name, $cat, $images, $short, $desc, $why, $sizes, $featured ) ) {
		$existing = $find( $name, 'product' );
		$product  = $existing ? wc_get_product( $existing ) : new WC_Product_External();
		$product->set_name( $name );
		$product->set_status( 'publish' );
		$product->set_short_description( $short );
		$product->set_description( $desc . "\n\nThe photo shows a dog wearing or using a similar item and is illustrative only." );
		$product->set_button_text( 'View at retailer' );
		$product->set_product_url( 'https://example.com/' ); // Never shown: demo products render no outbound link.
		$product->set_featured( $featured );
		$product->set_reviews_allowed( false );
		$cat_term = get_term_by( 'slug', $cat, 'product_cat' );
		$product->set_category_ids( array( (int) $cat_term->term_id ) );
		$ids = array_map( $img, $images );
		$product->set_image_id( array_shift( $ids ) );
		$product->set_gallery_image_ids( $ids );
		$pid = $product->save();
		update_post_meta( $pid, '_su_demo', 1 );
		update_post_meta( $pid, 'su_retailer', 'Retailer to be confirmed' );
		update_post_meta( $pid, 'su_why_we_picked', $why );
		update_post_meta( $pid, 'su_size_guide', $sizes );
		if ( $uncat ) {
			wp_remove_object_terms( $pid, (int) $uncat->term_id, 'product_cat' );
		}
		if ( ! $existing ) {
			WP_CLI::log( "  $name" );
		}
	}

	// Problem-first gear: what each product helps with, plus an honest caveat.
	$problems = array(
		'Everyday Padded Harness'      => array( 'Walks & Pulling', 'Re-check the fit every few weeks while your puppy grows.' ),
		'Trail Long Line'              => array( 'Walks & Pulling', 'Wear gloves, keep it off tangles, and never clip it to a collar for running.' ),
		'Classic Leather Collar'       => array( 'Walks & Pulling', 'For ID tags; many owners walk on a harness instead.' ),
		'Rubber Fetch Toy'             => array( 'Biting & Chewing', 'Choose a size your dog can’t swallow and replace it when it cracks.' ),
		'Rope Tug Toy'                 => array( 'Biting & Chewing', 'Supervise play and bin it once strands start to come loose.' ),
		'Canine Life Vest'             => array( 'Travel & Adventure', 'Fit it snugly and let your dog try it in shallow water first.' ),
		'Back-Seat Travel Hammock'     => array( 'Travel & Adventure', 'Use it with a crash-tested harness or a secured crate.' ),
		'Weather-Ready Tartan Coat'    => array( 'Cold & Wet Weather', 'Measure back length and chest; take it off indoors.' ),
		'Cable-Knit Dog Sweater'       => array( 'Cold & Wet Weather', 'Best for small or short-coated dogs; shepherds rarely need one.' ),
		'Orthopaedic Rest Bed'         => array( 'Sleep & Settling', 'Pick a size that lets your dog stretch out fully.' ),
		'Double-Coat Deshedding Brush' => array( 'Shedding', 'Short, gentle sessions. Never shave a double coat.' ),
	);
	foreach ( $problems as $name => list( $problem, $good ) ) {
		$pid = $find( $name, 'product' );
		if ( ! $pid ) {
			continue;
		}
		if ( ! term_exists( $problem, 'su_problem' ) ) {
			wp_insert_term( $problem, 'su_problem' );
		}
		wp_set_object_terms( $pid, array( $problem ), 'su_problem' );
		update_post_meta( $pid, 'su_good_to_know', $good );
	}
}

/* ------------------------------------------------------------------ Dogs */
WP_CLI::log( 'Dog profiles:' );
foreach ( array( 'Playful', 'Calm', 'Energetic', 'Curious', 'Gentle', 'Loyal', 'Food-motivated', 'Cuddly', 'Vocal', 'Adventurous' ) as $trait ) {
	if ( ! term_exists( $trait, 'su_temperament' ) ) {
		wp_insert_term( $trait, 'su_temperament' );
	}
}
$dogs = array(
	array( 'Nova', 'german-shepherd', 'gsd-portrait', '2021-05-14', '', 'female', 'Oregon, USA', array( 'Loyal', 'Energetic', 'Curious' ), 'public', 'Nova loves scent games, long hikes and supervising everything that happens in the kitchen.' ),
	array( 'Scout', 'german-shepherd', 'gsd-puppy-deck', '', 'puppy', 'male', 'Manchester, UK', array( 'Playful', 'Curious' ), 'public', 'Scout is learning the basics: sit, wait, and that shoes are not snacks.' ),
	array( 'Juniper', 'golden-retriever', 'golden-grass', '2019-09-02', '', 'female', 'Ontario, Canada', array( 'Gentle', 'Cuddly', 'Food-motivated' ), 'public', 'Juniper greets every visitor with a toy and never misses a chance to swim.' ),
	array( 'Biscuit', 'beagle', 'beagle-grass', '', 'young', 'male', 'Melbourne, Australia', array( 'Curious', 'Vocal', 'Food-motivated' ), 'public', 'Biscuit follows his nose everywhere and has opinions about every squirrel.' ),
	array( 'Pepper', 'french-bulldog', 'frenchie-blanket', '', 'puppy', 'female', 'London, UK', array( 'Playful', 'Cuddly' ), 'public', 'Pepper is happiest curled up in a blanket after a short, cool-weather walk.' ),
	array( 'Atlas', 'siberian-husky', 'husky-blue', '2020-01-20', '', 'male', 'Colorado, USA', array( 'Adventurous', 'Vocal', 'Energetic' ), 'public', 'Atlas lives for snow days and will happily tell you all about them.' ),
	array( 'Ziggy', 'border-collie', 'collie-play', '', 'young', 'male', 'Cumbria, UK', array( 'Energetic', 'Playful' ), 'public', 'Ziggy has never met a rope toy he did not want to bring back, immediately, again.' ),
	array( 'Shadow', 'siberian-husky', 'husky-snow', '', 'adult', 'undisclosed', '', array( 'Calm' ), 'private', 'A private demo profile: only its owner and staff can see it.' ),
);
foreach ( $dogs as list( $name, $breed, $image, $dob, $age, $gender, $loc, $traits, $vis, $bio ) ) {
	$id = $find( $name, 'su_dog' );
	if ( ! $id ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'su_dog',
				'post_status'  => 'publish',
				'post_title'   => $name,
				'post_content' => $p( $bio ),
				'post_excerpt' => $bio,
				'post_author'  => $member,
			),
			true
		);
		WP_CLI::log( "  $name ($vis)" );
	}
	update_post_meta( $id, '_su_demo', 1 );
	update_post_meta( $id, 'su_dob', $dob );
	update_post_meta( $id, 'su_age_approx', $age );
	update_post_meta( $id, 'su_gender', $gender );
	update_post_meta( $id, 'su_location', $loc );
	update_post_meta( $id, 'su_visibility', $vis );
	wp_set_object_terms( $id, array( $breed ), 'su_breed' );
	wp_set_object_terms( $id, $traits, 'su_temperament' );
	set_post_thumbnail( $id, $img( $image ) );
}

require __DIR__ . '/seed-platform.php';

wp_delete_post( 1, true );
update_option( 'su_design_preview', 1 );
flush_rewrite_rules( false );
WP_CLI::success( 'Demo content ready. Design preview is ON (local only).' );
