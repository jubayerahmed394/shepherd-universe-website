/* =====================================================================
   SHEPHERD UNIVERSE: SITE CONTENT (edit this file)
   ---------------------------------------------------------------------
   Everything a client sees lives here: brand copy, navigation,
   categories, stories & guides, gear picks, playbooks and photo slots.
   The layout code (app.js) reads this file; you never need to touch it
   to change words or images.

   HONESTY NOTES BEFORE GOING LIVE
   - SAMPLE_MODE: true shows "Sample" badges on placeholder content.
     Set it to false only after the content is real.
   - "Heartfelt Stories" below are SAMPLE composites written to show the
     layout. Replace them with real reader stories shared with consent.
   - Gear picks are SAMPLE products. Only call gear "tested" once you
     have actually tested it, and keep the affiliate disclosure.
   - Photos are CC0 placeholders (see docs/IMAGE_CREDITS.md). Swap in
     your own photography by changing the paths in IMAGES.
   ===================================================================== */

window.SU = {
  SAMPLE_MODE: true,

  brand: {
    name: 'Shepherd Universe',
    domain: 'ShepherdUniverse.com',
    tagline: 'Community · Loyalty · Adventure',
    mission: 'Real stories, calm guidance, and honest gear picks for life with a German Shepherd, from people who live with shepherds too.',
  },

  /* Photo slots: replace any path with your own image (same aspect is best). */
  IMAGES: {
    hero: 'assets/img/hero.webp',               // Adult shepherd outdoors, warm light (wide)
    heroMobile: 'assets/img/hero-mobile.webp',  // Same scene, portrait crop
    field: 'assets/img/field.webp',             // Shepherd standing in a field
    portrait: 'assets/img/portrait.webp',       // Friendly head-and-shoulders portrait
    closeup: 'assets/img/closeup.webp',         // Close-up, looking up at owner
    running: 'assets/img/running.webp',         // Shepherd running / adventure
    longcoat: 'assets/img/longcoat.webp',       // Long-coat shepherd (grooming)
    puppyDeck: 'assets/img/puppy-deck.webp',    // Puppy resting on a patio
    puppyGrass: 'assets/img/puppy-grass.webp',  // Puppy on grass (wide)
    puppySquare: 'assets/img/puppy-square.webp',// Puppy on grass (square)
  },

  nav: [
    { label: 'Stories', href: '#/feed/stories' },
    { label: 'Puppy & Land Shark', href: '#/feed/puppy' },
    { label: 'Training & Care', href: '#/feed/training' },
    { label: 'Gear & Guides', href: '#/gear' },
  ],

  categories: [
    { id: 'stories', label: 'Heartfelt Stories', short: 'Stories', blurb: 'Real-life moments that remind us why we love this breed.' },
    { id: 'puppy', label: 'Puppy & Land Shark', short: 'Puppy', blurb: 'Nipping, crate nights and first weeks: calm, step-by-step help.' },
    { id: 'training', label: 'Training & Care', short: 'Training', blurb: 'Everyday skills, grooming and brain games for a steady shepherd.' },
    { id: 'gear', label: 'Gear Picks', short: 'Gear', blurb: 'Problem-first gear advice for shepherd size, strength and shedding.' },
  ],

  home: {
    hero: {
      kicker: 'For German Shepherd families',
      headline: 'Every Look, Every Phase, Every Mile With Your German Shepherd.',
      subhead: 'Heartfelt stories, calm step-by-step guides, and gear that actually solves problems, from the land-shark weeks to your hundredth trail together.',
      primaryCta: { label: 'Explore Stories & Guides', href: '#/feed/all' },
      secondaryCta: { label: 'Shop Top Picks', href: '#/gear' },
      proof: ['Step-by-step guides', 'Puppy to senior', 'Honest gear picks'],
      leadSlug: 'puppy-biting-land-shark-plan',
    },
    picksLeadSlug: 'rescue-shepherd-first-night', // big story card beside Editors' Picks
    picksTitle: "Editors' Picks",
    picks: ['first-week-home-schedule', 'loose-leash-walking', 'shedding-season-double-coat', 'brain-games-rainy-days'],
    gridTitle: 'Latest From the Pack',
    gridIntro: 'Filter by what’s happening at your house right now.',
    playbookId: 'puppy-playbook',
    gearTitle: 'Tested Gear for Shepherds',
    gearIntro: 'Problem first, product second. Chosen for shepherd size, strength, and shedding.',
    gearIds: ['durable-chew', 'front-clip-harness', 'deshedding-tool', 'snuffle-mat'],
  },

  newsletter: {
    kicker: 'Join the Pack',
    title: 'One calm, practical shepherd email a week.',
    text: 'New stories, step-by-step guides, and the gear that’s worth it. Plus the free German Shepherd Puppy Starter Checklist when you sign up.',
    placeholder: 'Your email address',
    button: 'Join the Pack',
    consent: 'One email a week. Unsubscribe anytime. We never sell your info.',
    success: 'You’re in! Check your inbox for your Starter Checklist.',
  },

  disclosure: 'Some links are affiliate links. If you buy through them, we may earn a small commission at no extra cost to you. It never changes what we recommend.',

  /* ------------------------------------------------------------------
     STORIES & GUIDES
     body blocks: p · h2 · steps · list · tip · mistake · quote · note
     ------------------------------------------------------------------ */
  articles: [
    {
      slug: 'puppy-biting-land-shark-plan',
      cat: 'puppy',
      title: 'Puppy Biting: A Calm 5-Step Plan for the Land Shark Phase',
      summary: 'Nipping is normal. Here’s how to teach a gentle mouth without turning it into a wrestling match.',
      quote: '“Most land shark moments happen when puppies are overtired.”',
      image: 'puppyGrass', minutes: 7, author: 'Shepherd Universe Team', date: 'Dec 10, 2026',
      body: [
        { p: 'If your German Shepherd puppy treats your hands like chew toys, you’re in good company. Mouthing is how puppies explore, play, and test the world, and shepherds, with their herding instincts, can be especially mouthy. The goal isn’t to stop it overnight. It’s to teach a gentle mouth and give those teeth a better job.' },
        { h2: 'The 5-step plan' },
        { steps: [
          'Keep a chew toy or tug toy within arm’s reach in every room.',
          'When teeth touch skin, say a calm “Oops” and freeze your hands.',
          'Offer the toy instead, and praise when your puppy bites the toy.',
          'If the biting keeps going, calmly step away or behind a gate for 10 to 20 seconds.',
          'Play tug with clear rules: your puppy lets go when you trade for a treat.',
        ] },
        { tip: 'Most land shark moments happen in the evening, when puppies are overtired. Schedule a crate nap before that time.' },
        { mistake: 'Pushing your puppy away or holding their mouth shut. To a shepherd, that’s either a game or a threat.' },
        { h2: 'What progress looks like' },
        { p: 'Expect good days and bad days. Over a few weeks you should see softer mouthing, quicker switches to toys, and fewer evening “zoomie bites.” Keep sessions short and stay calm: your energy sets the tone.' },
        { note: 'If biting seems fearful, guarded or very intense, talk to your veterinarian or a certified, reward-based trainer.' },
      ],
    },
    {
      slug: 'first-week-home-schedule',
      cat: 'puppy',
      title: 'Your Shepherd Puppy’s First Week Home: A Simple Schedule',
      summary: 'Sleep, potty, play, repeat. A predictable rhythm helps your new puppy settle in fast.',
      quote: '“Predictable days make for calmer nights.”',
      image: 'puppyDeck', minutes: 6, author: 'Shepherd Universe Team', date: 'Dec 8, 2026',
      body: [
        { p: 'The first week is less about training and more about trust. A simple, repeatable rhythm helps your puppy learn what to expect, and that makes everything else easier.' },
        { h2: 'A sample daily rhythm' },
        { list: [
          '<strong>Wake up:</strong> straight outside for a potty break, then breakfast.',
          '<strong>Short play:</strong> 10–15 minutes of gentle play or exploring.',
          '<strong>Nap:</strong> crate or pen nap. Puppies need a lot of sleep.',
          '<strong>Potty breaks:</strong> after every nap, meal, and play session.',
          '<strong>Evening:</strong> calm chew time, a last potty break, then bed.',
        ] },
        { tip: 'Put the crate near your bed for the first nights so your puppy can hear and smell you.' },
        { mistake: 'Inviting the whole neighborhood over in week one. Save the big introductions for when your puppy feels at home.' },
        { note: 'Book a vet visit in the first week to talk through vaccines, parasite prevention, and microchipping.' },
      ],
    },
    {
      slug: 'crate-training-without-tears',
      cat: 'puppy',
      title: 'Crate Training Without the Tears (Yours or Theirs)',
      summary: 'Make the crate the coziest spot in the house, one short, happy session at a time.',
      quote: '“The crate should feel like a den, never a time-out.”',
      image: 'puppySquare', minutes: 8, author: 'Shepherd Universe Team', date: 'Dec 5, 2026',
      body: [
        { p: 'A crate gives your puppy a safe place to rest and helps with house training, as long as it feels like a den and not a punishment.' },
        { h2: 'Build it up slowly' },
        { steps: [
          'Toss treats inside and let your puppy wander in and out on their own.',
          'Feed meals in the crate with the door open.',
          'Close the door for a few seconds while they eat, then open it calmly.',
          'Gradually build up to short naps with the door closed while you’re nearby.',
          'Always take your puppy out for a potty break right after crate time.',
        ] },
        { tip: 'A worn T-shirt in the crate can be comforting. It smells like you.' },
        { mistake: 'Letting your puppy out the moment they cry. Wait for a few seconds of quiet, then open the door.' },
      ],
    },
    {
      slug: 'loose-leash-walking',
      cat: 'training',
      title: 'Loose-Leash Walking for Big, Strong Shepherds',
      summary: 'Turn waterskiing walks into calm strolls with clear rewards and a little patience.',
      quote: '“Reward the leash you want to see: loose.”',
      image: 'field', minutes: 9, author: 'Shepherd Universe Team', date: 'Dec 3, 2026',
      body: [
        { p: 'A full-grown German Shepherd is strong, so loose-leash skills are worth building early. The idea is simple: walking beside you pays; pulling doesn’t.' },
        { h2: 'Start in a boring place' },
        { steps: [
          'Practice indoors or in your yard first, where there are fewer distractions.',
          'Reward your shepherd for being at your side, often at first.',
          'When the leash goes tight, stop and wait. Move again when it loosens.',
          'Change direction cheerfully to keep their attention on you.',
          'Add distractions slowly, one level at a time.',
        ] },
        { tip: 'Let sniffing be a reward. “Go sniff!” after a few good steps makes walks more fun for both of you.' },
        { mistake: 'Jerking the leash. It can hurt, and it teaches your shepherd that walks are stressful.' },
      ],
    },
    {
      slug: 'shedding-season-double-coat',
      cat: 'training',
      title: 'Shedding Season Survival: Brushing a Double Coat',
      summary: 'Fur tumbleweeds are part of shepherd life. A simple routine keeps them under control.',
      quote: '“Brush a little often, not a lot rarely.”',
      image: 'longcoat', minutes: 5, author: 'Shepherd Universe Team', date: 'Dec 1, 2026',
      body: [
        { p: 'German Shepherds have a dense double coat that sheds all year, with heavier “coat blows” a couple of times a year. Regular brushing keeps your home and your dog more comfortable.' },
        { h2: 'A simple routine' },
        { list: [
          'Brush a few times a week, and daily during heavy shedding.',
          'Use an undercoat rake or deshedding tool, then a slicker or bristle brush.',
          'Keep sessions short and pair them with treats.',
          'Check ears, paws and skin while you brush.',
        ] },
        { mistake: 'Shaving a double coat to “reduce shedding.” Most professional groomers advise against it. Ask a groomer first.' },
      ],
    },
    {
      slug: 'brain-games-rainy-days',
      cat: 'training',
      title: '5 Brain Games for Rainy Days',
      summary: 'Shepherds need a job. These easy indoor games tire the brain when walks are short.',
      quote: '“A tired brain makes a calm shepherd.”',
      image: 'closeup', minutes: 6, author: 'Shepherd Universe Team', date: 'Nov 29, 2026',
      body: [
        { p: 'German Shepherds were bred to work. On days when you can’t get out for a long walk, a few minutes of mental exercise can make a big difference.' },
        { h2: 'Five easy games' },
        { steps: [
          '<strong>Find it:</strong> hide treats around a room and send your shepherd to search.',
          '<strong>Snuffle mat meals:</strong> scatter kibble in a snuffle mat or a rolled-up towel.',
          '<strong>Name the toy:</strong> teach the names of two toys and ask for one at a time.',
          '<strong>Shell game:</strong> hide a treat under one of three cups.',
          '<strong>Muffin tin puzzle:</strong> treats in a muffin tin, covered with tennis balls.',
        ] },
        { tip: 'Keep games short and end on a win. Five to ten minutes is plenty.' },
      ],
    },
    {
      slug: 'rescue-shepherd-first-night',
      cat: 'stories', sample: true,
      title: 'The Night Our Rescue Shepherd Finally Slept Through',
      summary: 'Three weeks of pacing, then one quiet night that changed everything.',
      quote: '“We didn’t fix her. We just gave her time.”',
      image: 'portrait', minutes: 5, author: 'Sample story', date: 'Dec 9, 2026',
      body: [
        { note: 'Sample story written to preview the layout. Replace it with a real reader story shared with permission.' },
        { p: 'For the first three weeks, Luna paced. Every creak in the house sent her to the window. We read everything, tried everything, and mostly learned to sit on the floor and wait.' },
        { quote: 'We stopped trying to fix her. We just gave her time, and a routine she could count on.' },
        { p: 'Walks at the same time. Dinner at the same time. A crate with the door open and a blanket that smelled like us. And then one night, she sighed, curled up, and slept until morning.' },
        { h2: 'What helped us' },
        { list: ['A predictable daily routine', 'Quiet, short walks before longer adventures', 'Letting her choose when to come to us'] },
      ],
    },
    {
      slug: 'afraid-of-everything',
      cat: 'stories', sample: true,
      title: 'He Was Afraid of Everything. Then We Found His Pace.',
      summary: 'How small, slow steps helped a nervous young shepherd discover the world.',
      quote: '“Every brave step got a party.”',
      image: 'puppyDeck', minutes: 6, author: 'Sample story', date: 'Dec 6, 2026',
      body: [
        { note: 'Sample story written to preview the layout. Replace it with a real reader story shared with permission.' },
        { p: 'Skateboards, umbrellas, the mail truck: at five months, Ranger was worried about all of it. We worked with a reward-based trainer and learned to keep distance, go slow, and celebrate every calm look.' },
        { quote: 'Every brave step got a party. Some days that was just looking at a trash can.' },
        { p: 'Today he still likes his space, but he walks our neighborhood with his head up. Progress didn’t look like a straight line. It looked like a lot of small wins.' },
      ],
    },
    {
      slug: 'senior-shepherd-slowing-down',
      cat: 'stories', sample: true,
      title: 'What Our Senior Shepherd Taught Us About Slowing Down',
      summary: 'Shorter walks, longer sniffs, and the quiet joy of growing older together.',
      quote: '“The slow walks became our favorite part of the day.”',
      image: 'field', minutes: 4, author: 'Sample story', date: 'Dec 2, 2026',
      body: [
        { note: 'Sample story written to preview the layout. Replace it with a real reader story shared with permission.' },
        { p: 'At eleven, Max couldn’t do the long trail anymore. So we found a shorter loop with more smells, added a rug to the hallway, and moved his bed closer to the couch.' },
        { quote: 'The slow walks became our favorite part of the day.' },
        { note: 'Senior dogs benefit from regular vet check-ups. Mention any changes in mobility, appetite or sleep.' },
      ],
    },
    {
      slug: 'harness-for-growing-shepherd',
      cat: 'gear',
      title: 'How to Choose a Harness for a Growing Shepherd',
      summary: 'Front clip or back clip? What to look for and how to get the fit right.',
      quote: '“Two fingers under every strap.”',
      image: 'running', minutes: 6, author: 'Shepherd Universe Team', date: 'Nov 30, 2026',
      body: [
        { p: 'A good harness spreads pressure across the chest instead of the neck, which many shepherd owners prefer, especially while teaching loose-leash walking.' },
        { h2: 'What to look for' },
        { list: ['Front and back attachment points', 'At least two adjustment points', 'Padding where straps meet the chest', 'Straps that don’t rub behind the front legs'] },
        { tip: 'Measure the widest part of the chest and re-check the fit every couple of weeks while your puppy grows.' },
        { mistake: 'Buying the adult size for a puppy “to grow into.” A loose harness can rub or slip off.' },
      ],
    },
    {
      slug: 'chew-toys-that-survive',
      cat: 'gear',
      title: 'Chew Toys That Survive a Shepherd (and How to Choose Them)',
      summary: 'Big jaws need the right toys. Size, material and supervision all matter.',
      quote: '“If it fits in their mouth, it’s too small.”',
      image: 'puppySquare', minutes: 5, author: 'Shepherd Universe Team', date: 'Nov 27, 2026',
      body: [
        { p: 'German Shepherds chew, especially during teething and adolescence. The right toys save your furniture and keep your dog safe.' },
        { list: ['Choose a size your dog can’t swallow', 'Look for durable rubber or nylon designed for strong chewers', 'Rotate toys to keep them interesting', 'Replace toys once they crack or break apart'] },
        { mistake: 'Leaving a strong chewer alone with a new toy. Supervise until you know how they use it.' },
      ],
    },
    {
      slug: 'road-trip-ready',
      cat: 'gear',
      title: 'Road-Trip Ready: Safe Car Travel With Your Shepherd',
      summary: 'From crash-tested restraints to rest stops, how to travel safely and calmly.',
      quote: '“Secure, comfortable, and never left alone in a hot car.”',
      image: 'running', minutes: 7, author: 'Shepherd Universe Team', date: 'Nov 24, 2026',
      body: [
        { p: 'Shepherds make great travel buddies. A few habits keep every road trip safe and comfortable.' },
        { steps: [
          'Use a crash-tested harness and seat-belt tether, or a secured crate.',
          'Pack water, a bowl, waste bags, a towel, and a familiar blanket.',
          'Stop every couple of hours for water and a short leashed walk.',
          'Never leave your dog alone in a parked car, even on mild days.',
        ] },
        { tip: 'Practice short, fun drives before a long trip so the car means adventure.' },
      ],
    },
  ],

  /* ------------------------------------------------------------------
     GEAR PICKS (SAMPLE PRODUCTS: replace before launch)
     ------------------------------------------------------------------ */
  gear: [
    { id: 'durable-chew', problem: 'Biting & chewing', title: '“My puppy shreds every toy in a day.”', product: 'Heavy-Duty Rubber Chew', benefit: 'Gives growing teeth a safe, satisfying job that lasts.', good: 'Pick a size they can’t swallow and supervise new chews.', cta: 'See Top Pick', href: '#', image: 'puppySquare' },
    { id: 'front-clip-harness', problem: 'Walks', title: '“Walks feel like waterskiing.”', product: 'Front-Clip Training Harness', benefit: 'Gently turns your shepherd toward you when they pull.', good: 'Re-check the fit every few weeks while your puppy grows.', cta: 'See Top Pick', href: '#', image: 'running' },
    { id: 'deshedding-tool', problem: 'Shedding', title: '“There’s fur on everything.”', product: 'Undercoat Deshedding Tool', benefit: 'Lifts loose undercoat before it lands on your couch.', good: 'Short, gentle sessions. Never shave a double coat.', cta: 'See Top Pick', href: '#', image: 'longcoat' },
    { id: 'snuffle-mat', problem: 'Boredom', title: '“Rainy days make my dog restless.”', product: 'Snuffle Mat', benefit: 'Turns mealtime into a sniffing game that tires the brain.', good: 'Supervise so the mat stays a toy, not a snack.', cta: 'See Top Pick', href: '#', image: 'closeup' },
    { id: 'crate-cover', problem: 'Sleep', title: '“My puppy won’t settle at night.”', product: 'Breathable Crate Cover', benefit: 'Creates a cozy, den-like space that helps puppies wind down.', good: 'Keep airflow clear and the crate out of direct heat.', cta: 'See Top Pick', href: '#', image: 'puppyDeck' },
    { id: 'car-tether', problem: 'Travel', title: '“I want road trips to be safe.”', product: 'Crash-Tested Car Harness', benefit: 'Keeps your shepherd secure and comfortable on the road.', good: 'Look for independent crash-test certification.', cta: 'See Top Pick', href: '#', image: 'field' },
  ],

  /* ------------------------------------------------------------------
     PLAYBOOKS & GUIDES
     ------------------------------------------------------------------ */
  guides: [
    { id: 'puppy-playbook', kicker: 'The Puppy Playbook', title: 'The Complete German Shepherd Puppy & Owner Playbook', text: 'From land shark to calm, loyal companion with a simple 4-week plan you can stick on the fridge.', badges: ['4-Week Plan', '10 Brain Games', '4 Printable Trackers', '100-Experience Socialization List'], cta: 'See What’s Inside', href: '#/gear', image: 'puppyGrass' },
    { id: 'starter-checklist', kicker: 'Free download', title: 'German Shepherd Puppy Starter Checklist', text: 'The shopping list, a first-week schedule, and your first 25 socialization experiences on one printable page.', badges: ['Free', 'Printable'], cta: 'Get the Free Checklist', href: '#join', image: 'puppyDeck' },
    { id: 'socialization-list', kicker: 'Printable', title: '100-Experience Confidence & Socialization Checklist', text: 'People, places, sounds and surfaces to introduce calmly, at your puppy’s pace.', badges: ['Printable', 'Tick-box tracker'], cta: 'Preview the Checklist', href: '#/gear', image: 'portrait' },
  ],

  footer: {
    columns: [
      { title: 'Explore', links: [['Heartfelt Stories', '#/feed/stories'], ['Puppy & Land Shark', '#/feed/puppy'], ['Training & Care', '#/feed/training'], ['Gear Picks', '#/feed/gear']] },
      { title: 'Guides & Gear', links: [['Gear & Guides', '#/gear'], ['Puppy Playbook', '#/gear'], ['Free Starter Checklist', '#join'], ['How We Pick Gear', '#/gear']] },
      { title: 'Community', links: [['Join the Pack', '#join'], ['Share Your Shepherd’s Story', '#/feed/stories'], ['Facebook Group', '#']] },
      { title: 'Company', links: [['About', '#'], ['Editorial Standards', '#'], ['Affiliate Disclosure', '#'], ['Contact', '#']] },
    ],
    legal: 'Our content is for general education and isn’t a substitute for advice from your veterinarian or a certified trainer.',
  },
};
