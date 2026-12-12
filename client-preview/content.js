/*
 * Shepherd Universe client preview: the single source of content.
 *
 * Everything a client sees is in this file: site copy, categories, stories,
 * guides, films, community examples, gear and playbooks. Edit text here and
 * reload the page. To swap a photo, change the file in MEDIA (or drop a new
 * file into /media with the same name). See README.md.
 *
 * Body blocks for stories and guides:
 *   "A plain string"              a paragraph
 *   { h: "Heading" }              a subheading
 *   { list: ["a", "b"] }          a bulleted list
 *   { steps: [{ title, text }] }  numbered steps (real sequences only)
 *   { tip: "Text" }               a "Good to know" box
 *   { vet: "Text" }               a "When to call your vet" box
 *   { img: "media-key", caption } a photo inside the story
 *
 * Gear items: problem (the owner's pain point) -> why (why this helps) -> story
 * (the guide or story that shows how). "for" lists the topics where the item
 * appears as "Gear for this story" in the reader.
 *
 * site.ui holds button and label text; site.checklist holds the Starter
 * Checklist (strip, page and items). Item ids keep ticked boxes stable, so
 * change the text freely but keep the id.
 *
 * Content rules: no invented events, people, quotes, statistics, prices or
 * reviews. Health copy is general information and points readers to a vet.
 */
window.SU_CONTENT = {
  site: {
    name: 'Shepherd Universe',
    tagline: 'Community. Loyalty. Adventure.',
    promise: 'Stories, guides and gear notes for people who share their life with a German Shepherd.',
    nav: [
      { label: 'Stories', href: '#/stories' },
      { label: 'Guides', href: '#/guides' },
      { label: 'Gear', href: '#/gear' },
      { label: 'Community', href: '#/community' },
      { label: 'Checklist', href: '#/checklist' },
      { label: 'Saved', href: '#/saved' }
    ],
    joinLabel: 'Join the Pack',
    /* Public address of the live site, used for share text and page metadata. */
    url: 'https://shepherduniverse.com',
    /* The date these articles were last checked. An article can override it with its own "updated". */
    updated: '2026-12-12',
    /* Turn whole sections off for launch without deleting their content. */
    sections: { films: true, community: true },
    /* Email forms (see docs/EMAIL_CAPTURE.md).
       mode:
         'demo'   validates and sends nothing (this preview).
         'fetch'  posts in the page to the email service's form URL and shows
                  success or error inline. Recommended for Kit.
         'native' classic form post that opens the service's page in a new tab.
         'proxy'  posts JSON { email, list, consent } to your own server
                  endpoint (proxyUrl), which calls the service's API with a
                  secret key. Use this if 'fetch' is blocked on your domain.
       Kit form URLs look like https://app.kit.com/forms/1234567/subscriptions
       and expect the email in a field named email_address. Form URLs are
       public by design; API keys are NOT and must never go in this file. */
    forms: {
      mode: 'demo',
      newsletterAction: '',
      checklistAction: '',
      emailField: 'email_address',
      proxyUrl: '',
      timeoutMs: 12000,
      messages: {
        sending: 'Sending…',
        success: 'Almost there! Check your inbox for a confirmation email from Shepherd Universe and tap the button inside. No confirmation, no emails.',
        checklistSuccess: 'Almost there! Check your inbox and confirm your email, and your Starter Checklist will be on its way.',
        spamTip: 'Nothing after five minutes? Check your spam or Promotions tab.',
        invalidEmail: 'Please enter a valid email address, like name@example.com.',
        needConsent: 'Please tick the box so we know you want the emails.',
        serviceError: 'Sorry, we couldn’t sign you up just now. Please try again in a minute.',
        timeout: 'That took too long. Check your connection and try again.',
        offline: 'You seem to be offline. Reconnect and try again.'
      }
    },
    newsletter: {
      title: 'Join the Pack',
      text: 'One email a week: the best Shepherd stories, a training idea you can try in ten minutes, and the gear notes we wish we’d had on day one. No spam, unsubscribe anytime.',
      consent: 'Yes, email me the Shepherd Universe newsletter. I can unsubscribe at any time.',
      button: 'Join the Pack',
      previewNote: 'This is a design preview, so nothing was sent or stored. On the live site this form adds you to the list.'
    },
    footer: {
      about: 'An independent magazine about German Shepherds and the people who love them. Made for US owners first.',
      health: 'Health and care articles are general information, not veterinary advice. If you are worried about your dog, call your vet.',
      links: [
        { label: 'Stories', href: '#/stories' },
        { label: 'Care & Training Guides', href: '#/guides' },
        { label: 'Films (coming soon)', href: '#/films' },
        { label: 'Community Dogs', href: '#/community' },
        { label: 'Gear & Guides', href: '#/gear' },
        { label: 'About & standards', href: '#/about' },
        { label: 'Privacy', href: '#/privacy' },
        { label: 'Photo credits', href: '#/credits' }
      ],
      legal: '© Shepherd Universe. Shepherduniverse.com'
    },
    /* Button and label text used across the site. */
    ui: {
      save: 'Save', saved: 'Saved', saveLabel: 'Save', copy: 'Copy link', copied: 'Link copied',
      copyFail: 'Couldn’t copy. Copy the link from your address bar instead.', share: 'Share',
      savedNote: 'Saved to your list.', unsavedNote: 'Removed from your list.',
      upNext: 'Up next', relatedGear: 'Gear that helps with this', keepReading: 'Keep reading',
      editorsPick: 'Editors’ pick', stepByStep: 'Step-by-step', vetNote: 'Includes vet note',
      filterAll: 'All Stories', filterSaved: 'Saved',
      filterEmpty: 'Nothing in this topic yet, but we’re on it.', showAll: 'Show all stories',
      savedTitle: 'Your saved stories', savedDek: 'Saved on this device only. Nothing is sent anywhere.',
      savedEmpty: 'Nothing saved yet. Tap the bookmark on any story or guide and it will wait for you here.',
      clearSaved: 'Clear saved stories', browse: 'Browse all stories',
      copiedLocal: 'Link copied. It will work for others once the site is hosted.',
      byline: 'By the Shepherd Universe editors', updated: 'Updated', reviewed: 'Reviewed by',
      print: 'Print the checklist', intro: 'New here? Start with the', introLink: 'Starter Checklist'
    },
    /* About & editorial standards (#/about). Keep every line true. */
    about: {
      title: 'About Shepherd Universe',
      dek: 'An independent magazine for people who share their life with a German Shepherd. Made in the US, for US owners first.',
      sections: [
        { h: 'What we do', text: 'We publish stories about life with German Shepherds, practical care and training guides, and honest notes on the gear that holds up. Everything here is about one breed, because Shepherds deserve their own place.' },
        { h: 'How we write', text: 'Our editors write every story and guide. We stick to well-established advice, avoid hype, and say plainly when something depends on your dog. When we update an article, we change the date at the top.' },
        { h: 'Health information', text: 'Health and care articles are general information, not veterinary advice. Each one tells you when to call your vet. If a licensed veterinarian reviews an article, we name them on the page.' },
        { h: 'Gear and money', text: 'We don’t sell products, take paid placements or use affiliate links. No brand pays to be mentioned. If that ever changes, we will label it clearly on every page it affects.' },
        { h: 'Photos', text: 'Our photos are German Shepherds, always. Where we use public-domain photography we credit the source on our Photo credits page.' }
      ]
    },
    /* Privacy notes for this preview (#/privacy). The live site links its full privacy policy instead. */
    privacy: {
      title: 'Privacy',
      dek: 'What this preview keeps, in plain English.',
      sections: [
        { h: 'Saved stories and checklist ticks', text: 'They are stored in your browser (localStorage) on this device only. We can’t see them, and clearing your browser data removes them.' },
        { h: 'Email forms', text: 'In this preview the forms check what you type but send nothing and store nothing. On the live site, sign-ups go to our email provider, Kit (kit.com), which sends a confirmation email first and delivers the newsletter and the Starter Checklist. Every email has an unsubscribe link.' },
        { h: 'Cookies and analytics', text: 'This preview sets no cookies and runs no analytics or ads.' }
      ]
    },
    /* The US Shepherd Pack Starter Checklist: a slim strip on the home page and
       in the reader, plus its own page (#/checklist) with tick boxes saved on
       the device. General guidance only; link items to guides with "link". */
    checklist: {
      title: 'The US Shepherd Starter Checklist',
      strip: 'Your Shepherd’s first month on one page: vet, gear, routines and the stuff nobody tells you. Tick it off here, or get it by email.',
      dek: 'Everything to sort out in your German Shepherd’s first month, from the first vet visit to the first puppy class. Your ticks are saved on this device only.',
      link: 'See the checklist',
      button: 'Email me the checklist',
      consent: 'Yes, send me the checklist and the Shepherd Universe newsletter. I can unsubscribe at any time.',
      success: 'You’re in the Pack! ',
      previewNote: 'This is a design preview, so nothing was sent or stored. On the live site the checklist arrives by email.',
      dismiss: 'Hide checklist',
      /* Print and PDF only (browser Print and tools/build-checklist-pdf.js).
         image: a MEDIA key, printed at 2.8in from the full-size file. */
      pdf: {
        image: 'puppyGrass',
        dek: 'Everything to sort out in your German Shepherd’s first month, from the first vet visit to the first puppy class. Print it, stick it on the fridge and tick things off as you go.',
        footer: 'Shepherduniverse.com · This checklist is general educational information for German Shepherd owners, not veterinary medical advice for your dog. Always follow your own veterinarian’s advice. In an emergency, contact your nearest emergency vet right away.'
      },
      groups: [
        { title: 'Before they come home', items: [
          { id: 'vet', text: 'Pick a vet and book a first checkup for the first week', note: 'Bring any vaccine, deworming and microchip records from your breeder or shelter.' },
          { id: 'crate', text: 'A crate sized for an adult Shepherd, with a divider', link: 'crate-training-without-tears' },
          { id: 'gates', text: 'Baby gates for the rooms that are off-limits' },
          { id: 'chews', text: 'Large-breed chew toys (no small parts)', link: 'chew-toys-that-survive-a-german-shepherd' },
          { id: 'food', text: 'The food they are eating now, so any switch can be slow', note: 'Ask your vet whether a large-breed puppy food is right for your dog.' },
          { id: 'id', text: 'Collar with an ID tag, a harness and a 6-foot leash', link: 'front-clip-or-back-clip-harness' }
        ] },
        { title: 'The first week', items: [
          { id: 'chip', text: 'Microchip registered in your name, with your current phone number', note: 'A microchip is a permanent ID, not a GPS tracker. It only helps if the registry has your details, so transfer it from the breeder or shelter, update it when you move, and ask your vet to scan it at checkups. Keep an ID tag on the collar too.' },
          { id: 'potty', text: 'Potty breaks after every nap, meal and play session' },
          { id: 'firstnight', text: 'A calm first-night setup near your bed', link: 'puppy-first-night-home' },
          { id: 'basics', text: 'Two-minute training sessions: name, sit and a happy “come”', link: 'puppy-first-week-plan' },
          { id: 'bloat', text: 'Learn the bloat (GDV) warning signs and your nearest emergency vet', link: 'bloat-gdv-warning-signs', noteFrom: 'bloat-gdv-warning-signs' }
        ] },
        { title: 'The first month', items: [
          { id: 'class', text: 'Sign up for a puppy class that uses reward-based training', note: 'Ask your vet when your puppy can safely start, partway through the vaccine series.' },
          { id: 'social', text: 'New sounds, surfaces and calm people, at your dog’s pace', note: 'Until your vet says your puppy is protected, skip dog parks and spots where unknown dogs gather.' },
          { id: 'vaccines', text: 'Vaccine visits booked and a parasite plan agreed with your vet', note: 'Core vaccines (distemper, parvovirus, adenovirus and rabies) are recommended for every dog, and rabies is required by law in most areas. Your vet may suggest others, such as leptospirosis, kennel cough or Lyme disease, depending on where you live and what your dog does. Puppies need a series of visits a few weeks apart, so book them before you leave. Ask about deworming and heartworm, flea and tick prevention too.' },
          { id: 'brush', text: 'Short brushing sessions, so grooming is no big deal later', link: 'grooming-a-double-coat' },
          { id: 'license', text: 'Check whether your city or county requires a dog license' }
        ] }
      ]
    }
  },

  /* Every photo, by key. Swap the file to change it everywhere it is used.
     pos sets the focal point when a photo is cropped (CSS object-position). */
  media: {
    hero:            { file: 'gsd-meadow-evening',   alt: 'A German Shepherd standing in a meadow in warm evening light', pos: '60% 40%' },
    dandelions:      { file: 'gsd-dandelion-field',  alt: 'A German Shepherd standing in a field of dandelions', pos: '55% 45%' },
    running:         { file: 'gsd-running-forest',   alt: 'A German Shepherd running toward the camera through long grass', pos: '60% 40%' },
    lookUp:          { file: 'gsd-look-up-closeup',  alt: 'A German Shepherd looking up at the camera with its mouth open', pos: '50% 35%' },
    fenceSmile:      { file: 'gsd-fence-smile',      alt: 'A smiling German Shepherd in front of a wooden fence', pos: '50% 35%' },
    puppyPatio:      { file: 'gsd-puppy-patio',      alt: 'A German Shepherd puppy lying on a stone patio', pos: '45% 50%' },
    puppyGrass:      { file: 'gsd-puppy-grass',      alt: 'A German Shepherd puppy lying on grass, looking at the camera', pos: '50% 40%' },
    puppyTrio:       { file: 'gsd-puppy-trio',       alt: 'Three German Shepherd puppies sitting side by side, one howling', pos: '50% 45%' },
    puppyCutout:     { file: 'gsd-puppy-cutout',     alt: 'A German Shepherd puppy sitting with its tongue out', pos: '50% 40%' },
    puppyGravel:     { file: 'gsd-puppy-gravel',     alt: 'A German Shepherd puppy looking up from a gravel path', pos: '65% 35%' },
    youngDandelions: { file: 'gsd-young-dandelions', alt: 'A young German Shepherd sniffing through dandelions', pos: '50% 50%' },
    tongueLeash:     { file: 'gsd-tongue-out-leash', alt: 'A black and tan German Shepherd on a leash with its tongue out', pos: '40% 40%' },
    longcoatBeach:   { file: 'gsd-longcoat-beach',   alt: 'A long-coated German Shepherd at the beach', pos: '55% 40%' },
    lyingGrass:      { file: 'gsd-lying-in-grass',   alt: 'A German Shepherd lying in tall grass, looking at the camera', pos: '50% 40%' },
    longcoatSnow:    { file: 'gsd-longcoat-snow',    alt: 'A long-coated German Shepherd lying in snow with snow on its nose', pos: '35% 45%' },
    earsUp:          { file: 'gsd-ears-up-portrait', alt: 'A German Shepherd with tall upright ears on a lawn', pos: '50% 12%' },
    workingStadium:  { file: 'gsd-working-stadium',  alt: 'A working German Shepherd standing beside its handler on a sports field', pos: '45% 55%' },
    workingHandler:  { file: 'gsd-working-handler',  alt: 'A working German Shepherd on a leash beside its handler', pos: '50% 50%' },
    sitLeash:        { file: 'gsd-sit-on-leash',     alt: 'A German Shepherd sitting calmly on a leash', pos: '50% 20%' },
    profileField:    { file: 'gsd-profile-field',    alt: 'A German Shepherd in profile against a dry field', pos: '70% 45%' },
    sableAutumn:     { file: 'gsd-sable-autumn',     alt: 'A sable German Shepherd with its tongue out in autumn light', pos: '60% 40%' },
    bench:           { file: 'gsd-sitting-bench',    alt: 'A German Shepherd sitting on a stone bench in a garden', pos: '50% 45%' },
    floorChill:      { file: 'gsd-floor-chill',      alt: 'A German Shepherd lying on a cool tiled floor', pos: '45% 40%' },
    gardenDig:       { file: 'gsd-garden-dig',       alt: 'A German Shepherd resting in garden soil under a big leaf', pos: '45% 70%' },
    garland:         { file: 'gsd-stairs-garland',   alt: 'A German Shepherd lying on stone stairs, wearing a flower garland', pos: '45% 60%' },
    bedStretch:      { file: 'gsd-bed-stretch',      alt: 'A German Shepherd stretched out across a dog bed', pos: '50% 50%' },
    trailSit:        { file: 'gsd-trail-sit',        alt: 'A German Shepherd sitting on a forest trail', pos: '40% 45%' },
    gardenSit:       { file: 'gsd-garden-sit',       alt: 'A German Shepherd sitting beside a garden path', pos: '50% 40%' },
    face:            { file: 'gsd-face-closeup',     alt: 'A close-up of a German Shepherd face', pos: '50% 28%' }
  },

  categories: [
    { id: 'puppy',    label: 'Puppy & Land Shark',     blurb: 'Needle teeth, floppy ears and the wildest few months of your life.' },
    { id: 'loyal',    label: 'Loyalty & Love',           blurb: 'The velcro dog, the talker, the shadow at your heels.' },
    { id: 'training', label: 'Training & Brain Games', blurb: 'Busy brains need jobs. Here are good ones.' },
    { id: 'care',     label: 'Health & Care',          blurb: 'Coats, hips, heat and the things worth knowing early.' },
    { id: 'gear',     label: 'Gear That Works',        blurb: 'What actually survives a Shepherd, and what to look for.' }
  ],

  stories: [
    {
      slug: 'why-your-german-shepherd-follows-you-everywhere',
      category: 'loyal', featured: true, image: 'lookUp',
      title: 'Why Your German Shepherd Follows You Everywhere, Even Into the Bathroom',
      dek: 'The “velcro dog” thing is real. Here’s what your shadow is actually telling you, and when it’s worth paying attention.',
      body: [
        'If you share your home with a German Shepherd, you probably haven’t been alone in a room for a while. Kitchen, laundry room, bathroom: wherever you go, a pair of tall ears follows.',
        'Owners call them velcro dogs, and there is a reason. German Shepherds were developed to work closely with one person, watching them and waiting for the next job. That instinct to stay near “their” human didn’t disappear when the job became living on a couch in Ohio.',
        { h: 'What following you usually means' },
        { list: [
          'You are the most interesting thing in the house. Food, walks and attention all come from you.',
          'They are checking in. Many Shepherds like to keep their whole family in view.',
          'Habit. If following you has paid off before (a dropped snack, a game), it will keep happening.'
        ] },
        { img: 'floorChill', caption: 'Close enough to keep an eye on you is close enough for most Shepherds.' },
        { h: 'When it might be more than devotion' },
        'Following becomes a problem when your dog can’t cope without you. Signs worth noticing: pacing, whining or destructive chewing that starts as soon as you leave, or a dog who never settles even when you are home and calm.',
        { tip: 'Practice tiny absences. Step out of the room for a few seconds, come back calmly, and slowly build the time. A chew or a stuffed food toy helps the alone time feel like a treat.' },
        { vet: 'If your dog panics when left alone, talk to your vet or a certified behavior professional. Separation distress is common and very treatable, and it gets easier the earlier you start.' },
        'Most of the time, though, your shadow is just doing what Shepherds do best: sticking with their person. Enjoy the company.'
      ]
    },
    {
      slug: 'land-shark-survival-guide',
      category: 'puppy', featured: true, image: 'puppyTrio',
      title: 'The Land Shark Survival Guide: Why Shepherd Puppies Bite Everything, and When It Ends',
      dek: 'Those needle teeth are a phase, not a personality. A calm plan for the bitey weeks.',
      body: [
        'Every German Shepherd owner knows the moment. Your adorable fluffball turns into a tiny alligator and latches onto your sleeve, your shoelaces and your ankle, in that order.',
        'Welcome to the land shark phase. It’s normal, it’s survivable, and it does end.',
        { h: 'Why puppies bite' },
        'Puppies explore the world with their mouths, the way babies grab everything. Shepherd puppies are also bred to be busy and mouthy, and they are teething: baby teeth fall out and adult teeth come in over the first months, usually wrapping up somewhere around six to seven months.',
        { h: 'What helps' },
        { list: [
          'Trade, don’t tug. Swap your hand for a toy the moment teeth appear, then praise the toy chewing.',
          'Pause the fun. If teeth land on skin, calmly stop playing for a few seconds. Fun stops when teeth hit people.',
          'Protect naps. Overtired puppies bite harder. Most young puppies need a lot of sleep, and a quiet crate or pen helps them get it.',
          'Give the jaw a job. Frozen chew toys and safe teething toys give sore gums somewhere to go.'
        ] },
        { img: 'puppyGravel', caption: 'Same face that just bit your sock. Hard to stay mad.' },
        { h: 'What to skip' },
        'Yelling, grabbing the muzzle or rough “corrections” tend to wind puppies up or make them wary of hands. Calm and boring works better.',
        { vet: 'If biting comes with stiff body language, growling over food or toys, or it isn’t easing as your puppy grows, ask your vet or a positive-reinforcement trainer for a hand.' }
      ]
    },
    {
      slug: 'when-do-german-shepherd-ears-stand-up',
      category: 'puppy', image: 'earsUp',
      title: 'Ears Up! The Floppy-to-Pointy Timeline Every New Owner Obsesses Over',
      dek: 'One ear up, one ear down, then both flop again. Here’s what’s normal.',
      body: [
        'Nothing gets new Shepherd owners refreshing photos like the ears. Will they stand? When? Why did the left one go up and then fall down again?',
        'Many German Shepherd puppies’ ears start standing somewhere between a couple of months and about six months old. Plenty of them go through a goofy stage where one ear is up and the other isn’t, or both stand and then flop again.',
        { h: 'Why ears go up and down' },
        'Teething is the usual culprit. While adult teeth are coming in, the body is busy, and ears that were standing can droop for a while. Once teething settles, many ears stand for good.',
        { img: 'puppyGrass', caption: 'Ears at half-mast are part of the puppy look.' },
        { list: [
          'Don’t tape or glue ears on your own. Ask your vet or breeder first if you are worried.',
          'Let ears be. Constant rubbing and folding during play doesn’t help.',
          'Feed a complete puppy diet and skip extra supplements unless your vet suggests them.'
        ] },
        { tip: 'Some Shepherds simply keep soft ears. If they haven’t stood by roughly seven or eight months, it’s worth a chat with your vet or breeder, but soft ears don’t change the dog you love.' }
      ]
    },
    {
      slug: 'german-shepherds-talk-back',
      category: 'loyal', image: 'fenceSmile',
      title: 'That Grumble-Whine-Yodel? Your Shepherd Is Talking to You',
      dek: 'German Shepherds are famously chatty. A field guide to the noises.',
      body: [
        'Ask a Shepherd to get off the couch and you may get an answer: a long groan, a little “woo-woo,” a sigh that sounds a lot like a teenager.',
        'German Shepherds are a vocal breed. They use their voices to get attention, to let off excitement and, sometimes, to tell you something is wrong.',
        { h: 'A quick translation guide' },
        { list: [
          'Grumbles and groans while stretching or lying down: usually contentment, or mild protest.',
          'High whines by the door or your shoes: “Are we going? Are we going now?”',
          'Woo-woo talking back: often attention-seeking, and very effective at it.',
          'Sharp barks at the window: alerting you to the mail carrier, a squirrel or the wind.'
        ] },
        { tip: 'If the talking is attention-seeking, reward quiet instead. Wait for a pause, then give the attention, toy or walk.' },
        { vet: 'New whining, especially when your dog lies down, gets up or is touched, can be a sign of pain. Check in with your vet.' }
      ]
    },
    {
      slug: 'surviving-german-shepherd-shedding-season',
      category: 'care', image: 'longcoatSnow',
      title: 'Blowing Coat Season: How to Survive the Fur Tornado',
      dek: 'Twice a year, your Shepherd sheds what looks like a second dog. Here’s how to keep up.',
      body: [
        'German Shepherds have a double coat: a weather-resistant outer layer and a dense, soft undercoat. They shed year-round, and most also “blow” their undercoat in a big seasonal shed, often around spring and fall.',
        'During a blow, fur comes out in clumps. It is normal, and it is a lot.',
        { h: 'Your shedding-season routine' },
        { list: [
          'Brush often. A few times a week normally, daily during a blow.',
          'Use an undercoat rake first, then a slicker brush to finish.',
          'Bathe occasionally, not constantly. A good bath and a thorough dry can loosen a lot of undercoat.',
          'Brush outside if you can. Your vacuum will thank you.'
        ] },
        { img: 'longcoatBeach', caption: 'Long-coated Shepherds need the same routine, with a little more patience.' },
        { h: 'Please don’t shave a Shepherd' },
        'It is tempting in July, but a double coat helps insulate your dog from heat as well as cold and protects the skin from sun. Shaving can damage how the coat grows back. Brushing out the loose undercoat is the better way to help them stay cool.',
        { vet: 'Bald patches, red or flaky skin, constant scratching or a dull, brittle coat are worth a vet visit. Those are not normal shedding.' }
      ]
    },
    {
      slug: 'ten-minute-brain-games-for-german-shepherds',
      category: 'training', featured: true, image: 'youngDandelions',
      title: '10-Minute Brain Games That Settle a Busy Shepherd',
      dek: 'A long walk works the legs. These work the brain, and a tired brain is a calm dog.',
      body: [
        'German Shepherds were bred to think for a living. If that brain has nothing to do, it tends to find its own projects, usually involving your couch cushions.',
        'Short sniffing and problem-solving games are a simple way to give your dog a job. Ten focused minutes can leave many Shepherds happily flopped on the floor.',
        { h: 'Five games to try tonight' },
        { list: [
          'Find it: toss a treat, say “Find it,” and let them hunt. Build up to hiding treats around a room.',
          'Scatter dinner: skip the bowl and scatter kibble on the lawn or a snuffle mat.',
          'Which hand? Hide a treat in one fist and reward the right guess.',
          'Hide and seek: have someone hold your dog while you hide, then call them once.',
          'Name that toy: teach the names of two toys, then ask for one by name.'
        ] },
        { img: 'trailSit', caption: 'Sniffing is hard work for a dog’s brain. Let them do plenty of it.' },
        { tip: 'Stop while they still want more. Ending on a win keeps games exciting.' }
      ]
    },
    {
      slug: 'bringing-home-a-rescue-german-shepherd',
      category: 'loyal', image: 'garland',
      title: 'Bringing Home a Rescue Shepherd: What the First Three Months Can Look Like',
      dek: 'Days, weeks, months. A gentle way to think about how a rescue dog settles in.',
      body: [
        'Adopting a German Shepherd from a shelter or rescue is a big, wonderful thing. It also comes with a settling-in period that surprises a lot of people.',
        'Many rescues use a simple rule of thumb called “3-3-3.” Every dog is different, but it is a kind way to set expectations.',
        { steps: [
          { title: 'The first few days', text: 'Your dog may be overwhelmed. Some sleep a lot, skip meals or seem shut down. Keep life quiet: no parties, no dog park, few visitors.' },
          { title: 'The first few weeks', text: 'Your dog starts learning the routine: when meals happen, where the yard is, who lives here. Personality begins to show. Keep routines predictable.' },
          { title: 'The first few months', text: 'Many dogs start to feel truly at home. Trust deepens, training gets easier and you get to know who your dog really is.' }
        ] },
        { img: 'bench', caption: 'Settling in takes time. Patience pays off.' },
        { tip: 'Give your new dog a quiet spot of their own, like a crate with the door open or a bed in a calm corner, and let them choose when to come say hello.' },
        { vet: 'Book a vet visit in the first couple of weeks, bring any records from the rescue, and ask about anything that worries you.' }
      ]
    },
    {
      slug: 'why-german-shepherds-herd-their-families',
      category: 'training', image: 'workingStadium',
      title: 'Why Your Shepherd “Herds” the Kids, and What to Do About It',
      dek: 'Circling, nudging, nipping heels: it is instinct, and it is manageable.',
      body: [
        'German Shepherds come from herding stock. Some still show it: circling running kids, bumping legs or nipping at heels during a chase game in the yard.',
        'It isn’t aggression. It’s an old job showing up in a new setting. Still, nipping is not okay around children, so it’s worth handling early.',
        { h: 'How to redirect the herder' },
        { list: [
          'Supervise play between dogs and kids, and pause it before excitement peaks.',
          'Teach kids to stop and stand still like a tree if the dog starts chasing.',
          'Give the instinct an outlet: fetch, flirt-pole play in short sessions, or a herding-style sport like treibball.',
          'Reward calm. Settling on a mat while kids play is a skill worth practicing.'
        ] },
        { vet: 'If nipping is hard, frequent or happening when your dog is not playing, work with a certified trainer or behavior professional.' }
      ]
    },
    {
      slug: 'summer-heat-rules-for-german-shepherds',
      category: 'care', image: 'floorChill',
      title: 'Hot Pavement, Thick Coat: Summer Rules for Shepherds',
      dek: 'From Texas sidewalks to Arizona trailheads, a few simple rules keep your dog safe.',
      body: [
        'German Shepherds love adventure, and many US summers are serious heat. A thick coat and a big, active dog add up to real risk on hot days.',
        { h: 'Summer rules' },
        { list: [
          'Walk early and late. Skip the midday walk on hot days.',
          'Test the pavement. Hold the back of your hand on it for a few seconds. Too hot for you is too hot for paws.',
          'Shade and water, always. Bring water on every outing.',
          'Never leave your dog in a parked car, even for a minute.'
        ] },
        { vet: 'Heavy panting, thick drool, weakness, stumbling, vomiting or collapse can mean heatstroke. Move your dog somewhere cool, wet them with cool (not icy) water and get to a vet right away.' }
      ]
    },
    {
      slug: 'chew-toys-that-survive-a-german-shepherd',
      category: 'gear', image: 'gardenDig',
      title: 'The Toy Test: What Actually Survives a Shepherd’s Jaw',
      dek: 'Some toys last minutes. Here is what to look for so the next one lasts months.',
      body: [
        'Shepherds are strong chewers, and plenty of toys don’t stand a chance. Before you buy another one, here is what we look for.',
        { h: 'Look for' },
        { list: [
          'Thick, natural rubber toys sized for a large dog. When in doubt, size up.',
          'Simple shapes without small parts that can be chewed off.',
          'Toys you can stuff with food and freeze for longer chewing sessions.'
        ] },
        { h: 'Think twice about' },
        { list: [
          'Very hard chews. Many vets suggest a fingernail test: if you can’t press a dent into it, it may be hard enough to crack a tooth.',
          'Cooked bones, which can splinter.',
          'Toys small enough to slide to the back of the throat.'
        ] },
        { tip: 'Check toys every week and throw out anything cracked or missing chunks. Supervise new toys until you know how your dog chews them.' }
      ]
    },
    {
      slug: 'german-shepherd-hip-health',
      category: 'care', image: 'profileField',
      title: 'Hip Dysplasia in German Shepherds: What to Watch For and What Helps',
      dek: 'Hips and elbows are a known concern in the breed. A few smart habits make a real difference.',
      body: [
        'Hip and elbow dysplasia are well-known health concerns in German Shepherds. It is worth knowing the basics whether you are bringing home a puppy or loving a senior.',
        { h: 'If you are getting a puppy' },
        'Ask the breeder for the parents’ hip and elbow evaluations. In the US these are commonly done through OFA or PennHIP. A good breeder will be happy to show you.',
        { h: 'Habits that help at any age' },
        { list: [
          'Keep your dog lean. Extra weight puts extra load on joints.',
          'Build fitness steadily rather than with weekend-warrior bursts.',
          'Ask your vet how much and what kind of exercise suits a growing puppy.',
          'Use rugs or runners on slippery floors.'
        ] },
        { vet: 'Stiffness after rest, a “bunny hop” run, trouble with stairs or reluctance to jump into the car are all worth a vet visit. Early help makes a big difference.' }
      ]
    },
    {
      slug: 'front-clip-or-back-clip-harness',
      category: 'gear', image: 'sitLeash',
      title: 'The Harness Question: Front-Clip, Back-Clip or Both?',
      dek: 'A strong puller and the wrong harness is a long walk. Here is how to choose.',
      body: [
        'A harness won’t train your dog for you, but the right one makes training a lot easier.',
        { list: [
          'Front-clip: the leash attaches at the chest, which turns your dog sideways when they pull. Helpful while you teach loose-leash walking.',
          'Back-clip: comfortable for dogs who already walk nicely and for hiking, but it gives a puller good leverage.',
          'Dual-clip: both rings, so you can use the front while training and the back once walks are calm.'
        ] },
        { h: 'Fit check' },
        { list: [
          'You can slide two fingers under every strap.',
          'Straps sit clear of the armpits and don’t press on the shoulder joint when your dog walks.',
          'Re-check the fit as puppies grow, often every few weeks.'
        ] },
        { tip: 'Pair the harness with the loose-leash walking guide. Gear plus practice beats gear alone.' }
      ]
    },
    {
      slug: 'bored-german-shepherd-needs-a-job',
      category: 'training', image: 'workingHandler',
      title: 'Your Shepherd Has a Job Description. Here’s How to Fill It.',
      dek: 'Dug-up gardens and shredded pillows are often a résumé, not a crime.',
      body: [
        'German Shepherds were made to work: herding, guarding, tracking, searching. Today many of them work as police, service and search-and-rescue dogs. The rest are working too, whether you gave them a job or not.',
        'A bored Shepherd tends to invent tasks. Digging, chewing, barking at every leaf: these are often signs of a dog with energy and brainpower to spare.',
        { h: 'Jobs you can give at home' },
        { list: [
          'Nose work: hide a favorite toy and let them search for it.',
          'Carry duty: teach a gentle “hold” and let them carry the newspaper or a toy on walks.',
          'Trick training: five minutes of new tricks a day is real mental work.',
          'Sports: tracking, rally, obedience and nosework clubs are found across the US.'
        ] },
        { img: 'profileField', caption: 'A Shepherd with a job is usually a happier Shepherd.' }
      ]
    },
    {
      slug: 'puppy-first-night-home',
      category: 'puppy', image: 'puppyPatio',
      title: 'Your Puppy’s First Night Home: What to Expect (and What to Pack)',
      dek: 'A little crying is normal. A plan makes it shorter for everyone.',
      body: [
        'Your new Shepherd puppy has just left their littermates, everything smells different and the house is huge. A little crying on the first night is normal.',
        { h: 'Set up before you pick them up' },
        { list: [
          'A crate with a divider so it is puppy-sized, and a soft washable bed.',
          'A spot for the crate near your bed for the first nights.',
          'Chew toys, food the breeder or shelter used, and enzyme cleaner for accidents.'
        ] },
        { h: 'On the night' },
        { list: [
          'A calm play session and a last potty trip before bed.',
          'Crate next to you so they can hear and smell you.',
          'One quiet potty trip in the night if they wake, then straight back to bed.'
        ] },
        { tip: 'Keep night trips boring: no play, low lights, few words. Night time is for sleeping.' }
      ]
    }
  ],

  guides: [
    {
      slug: 'bloat-gdv-warning-signs',
      category: 'care', featured: true, image: 'face',
      title: 'Bloat in German Shepherds: Warning Signs and What to Do',
      dek: 'Bloat is uncommon, but it’s an emergency, and big, deep-chested dogs like Shepherds are more prone to it. Here’s what to watch for and where to go.',
      body: [
        'Gastric dilatation-volvulus (GDV), usually just called bloat, is when the stomach fills with gas and can twist, cutting off its own blood supply. Most German Shepherds will never have it. But large, deep-chested breeds are among those at higher risk, and when it happens, fast treatment matters. Learning the signs now means you won’t lose time wondering.',
        { vet: 'Go to an emergency vet now if your dog keeps trying to vomit but brings up little or nothing (maybe just foam), has a swollen or tight belly, is restless and can’t get comfortable, is drooling heavily, has pale gums or fast breathing, or is weak or collapses. Don’t wait to see if it passes. Have someone call ahead, or call hands-free, while you drive.' },
        { h: 'Who is more at risk' },
        { list: [
          'Large, deep-chested breeds, including German Shepherds',
          'Older dogs, as risk tends to rise with age',
          'Dogs with a parent or sibling who has had bloat',
          'Dogs who gulp their food or eat one large meal a day',
          'Anxious or easily stressed dogs'
        ] },
        'None of these means your dog will bloat, and dogs with none of them still can. That’s why knowing the signs matters more than any single precaution.',
        { h: 'What happens at the emergency vet' },
        'The team will usually check your dog quickly, take X-rays to see whether the stomach has twisted, relieve the gas pressure and treat for shock. If the stomach has twisted, your dog will need surgery to put it back, and the surgeon will often tack it in place so it is much less likely to twist again. It’s fine to ask for a cost estimate when you arrive.',
        { h: 'Questions to ask your vet' },
        { list: [
          'Is my dog a good candidate for a preventive gastropexy, often done at the same time as spay or neuter?',
          'How should I split and time meals, and would a slow-feeder bowl help?',
          'Should I avoid a raised food bowl?',
          'How long should my dog rest before and after hard exercise around meals?',
          'Does my dog’s age or family history change any of this?'
        ] },
        { tip: 'Today, save your nearest 24-hour emergency vet’s number and address in your phone, check how long the drive takes, and note a backup clinic in case the first is full.' },
        'This guide is general educational information for German Shepherd owners, not veterinary medical advice for your dog. If you are ever unsure, call your vet or an emergency clinic.'
      ]
    },
    {
      slug: 'crate-training-without-tears',
      category: 'training', image: 'bedStretch',
      title: 'Crate Training Without the Tears (Theirs or Yours)',
      dek: 'A crate should feel like a bedroom, not a time-out. Here is how to get there.',
      body: [
        'Done kindly, a crate gives your Shepherd a safe den, helps with house training and keeps a curious puppy out of trouble when you can’t watch.',
        { steps: [
          { title: 'Pick the right size', text: 'Your dog should be able to stand, turn and lie stretched out. Many adult Shepherds use a large crate, around 42 inches. Use a divider while your puppy is small.' },
          { title: 'Make it the best room in the house', text: 'Toss treats inside, feed meals in it, and leave the door open so your dog can explore on their own.' },
          { title: 'Close the door for seconds', text: 'Once they walk in happily, close the door briefly while they eat or chew, then open it before they fuss.' },
          { title: 'Build time slowly', text: 'Add a few minutes at a time while you stay nearby, then practice short absences.' },
          { title: 'Keep it positive', text: 'Never use the crate as punishment, and keep crate time reasonable for your dog’s age.' }
        ] },
        { tip: 'A frozen stuffed chew toy that only appears in the crate can make crate time the highlight of the day.' }
      ]
    },
    {
      slug: 'loose-leash-walking-for-strong-pullers',
      category: 'training', featured: true, image: 'tongueLeash',
      title: 'Loose-Leash Walking: How to End the Sled-Dog Drag',
      dek: 'Turn the daily tug-of-war into a walk you both enjoy.',
      body: [
        'A grown Shepherd who pulls is no joke. The good news: pulling is learned, and so is walking nicely.',
        { steps: [
          { title: 'Start where it is boring', text: 'Practice in your hallway or driveway, where there is little to pull toward.' },
          { title: 'Pay the sweet spot', text: 'Reward often when your dog is right beside your leg. That spot should be the best-paying place in town.' },
          { title: 'Become a tree', text: 'When the leash goes tight, stop. When it loosens, move on. Pulling never gets them anywhere faster.' },
          { title: 'Change direction', text: 'Turn and walk the other way, and reward when they catch up.' },
          { title: 'Add distractions slowly', text: 'Quiet street first, busy park much later.' }
        ] },
        { tip: 'A front-clip harness can make practice easier while your dog learns.' }
      ]
    },
    {
      slug: 'teaching-a-reliable-recall',
      category: 'training', image: 'running',
      title: 'Teaching a Rock-Solid Recall in Five Steps',
      dek: 'The cue that can keep your dog safe, built one easy win at a time.',
      body: [
        'A reliable recall is one of the most important things you can teach. Build it like a habit: easy, rewarding and practiced often.',
        { steps: [
          { title: 'Choose a fresh cue', text: 'If “Come!” has been ignored a hundred times, pick a new word or a whistle.' },
          { title: 'Start close and indoors', text: 'Say the cue once, back away and throw a little party when they arrive: a great treat, praise, play.' },
          { title: 'Move outside on a long line', text: 'Use a 15 to 30 foot long line in a safe open space so you can practice without risk.' },
          { title: 'Add distance and distractions', text: 'Gradually, and only after lots of success at each level.' },
          { title: 'Never call for bad news', text: 'Don’t call your dog to end fun abruptly or for something they dislike. Go and get them instead.' }
        ] },
        { tip: 'Call, reward, then let them go play again. Coming back should not always mean the fun is over.' }
      ]
    },
    {
      slug: 'grooming-a-double-coat',
      category: 'care', image: 'longcoatBeach',
      title: 'Grooming a Double Coat: Brushes, Baths and the No-Shave Rule',
      dek: 'A simple routine for a healthy coat and a less hairy house.',
      body: [
        { steps: [
          { title: 'Brush with an undercoat rake', text: 'Work in the direction the coat grows, a section at a time. Daily during heavy shedding.' },
          { title: 'Finish with a slicker brush', text: 'Smooths the outer coat and catches what the rake missed.' },
          { title: 'Bathe occasionally', text: 'Use a dog shampoo, rinse thoroughly and dry completely, especially the thick undercoat.' },
          { title: 'Check nails, ears and teeth', text: 'Trim nails regularly, check ears for redness or smell, and brush teeth with dog toothpaste.' }
        ] },
        { tip: 'Do not shave a double-coated dog. The coat protects against heat and sun as well as cold.' }
      ]
    },
    {
      slug: 'puppy-first-week-plan',
      category: 'training', image: 'puppyCutout',
      title: 'Your Shepherd Puppy’s First Week: The Five Things That Matter',
      dek: 'Routine, rest and lots of potty breaks. That’s most of it.',
      body: [
        { steps: [
          { title: 'Set a routine', text: 'Meals, potty trips, play and naps at roughly the same times each day.' },
          { title: 'Potty trips, constantly', text: 'After waking, after eating, after play and every so often in between. Praise and reward outside.' },
          { title: 'Book the vet', text: 'Bring the vaccination record and ask about the vaccine schedule, deworming and parasite prevention.' },
          { title: 'Socialize safely', text: 'Gentle new sights, sounds and people, within the vaccine guidance your vet gives you.' },
          { title: 'Start tiny lessons', text: 'Name, sit and short crate practice. Two-minute sessions are plenty.' }
        ] },
        { tip: 'Puppies sleep a lot. Protecting naps prevents a lot of land-shark behavior.' }
      ]
    }
  ],

  films: [
    { title: 'Born to Work: A Day With Search-and-Rescue Shepherds', dek: 'A planned short documentary about how search-and-rescue teams train and care for their German Shepherds.', image: 'workingHandler', status: 'Coming soon' },
    { title: 'The Land-Shark Weeks: A Puppy Diary', dek: 'A planned film following a Shepherd puppy’s first months at home.', image: 'puppyTrio', status: 'Coming soon' },
    { title: 'Second Chances: A Rescue Journey', dek: 'A planned film about a rescue Shepherd settling into a new family.', image: 'garland', status: 'Coming soon' },
    { title: 'Why We Love Shepherds', dek: 'A planned short about loyalty, adventure and life with the breed.', image: 'dandelions', status: 'Coming soon' }
  ],

  /* Example profiles only. Replace with real members (with their permission). */
  community: [
    { name: 'Ranger', detail: 'Example profile', image: 'sableAutumn', blurb: 'Loves: early hikes, tennis balls, supervising dinner.' },
    { name: 'Kona',   detail: 'Example profile', image: 'gardenSit',   blurb: 'Loves: garden patrol, belly rubs, very long naps.' },
    { name: 'Juno',   detail: 'Example profile', image: 'puppyGrass',  blurb: 'Loves: chewing everything, her littermates, the hose.' },
    { name: 'Atlas',  detail: 'Example profile', image: 'lyingGrass',  blurb: 'Loves: snow days, car rides, his people.' }
  ],

  /* Editorial recommendations, not a store: no brands, prices or ratings. */
  gear: [
    { name: 'A front-clip or dual-clip harness', category: 'Walks', for: ['training', 'gear'],
      problem: 'Every walk turns into a sled-dog drag down the block.',
      why: 'A chest ring turns your dog sideways when they pull, which takes the leverage out while you teach loose-leash walking.',
      look: ['Two leash rings', 'Straps that clear the shoulders', 'Adjustable at chest and girth'], story: 'front-clip-or-back-clip-harness' },
    { name: 'A 15 to 30 foot long line', category: 'Training', for: ['training'],
      problem: 'You want off-leash adventures, but the recall isn’t there yet.',
      why: 'It gives your Shepherd room to explore while you stay in control, so every “come” can be practiced and rewarded.',
      look: ['Biothane or another easy-to-clean material', 'A sturdy clip', 'Use with a harness, never a collar'], story: 'teaching-a-reliable-recall' },
    { name: 'Thick natural-rubber chew toys', category: 'Play', for: ['puppy', 'gear'],
      problem: 'The “indestructible” toy lasted one afternoon.',
      why: 'Strong jaws need somewhere safe to go. Thick rubber stands up to chewing, and stuffed and frozen it buys you real quiet time.',
      look: ['Large-dog size or bigger', 'No small parts', 'Can be stuffed and frozen'], story: 'chew-toys-that-survive-a-german-shepherd' },
    { name: 'A snuffle mat or puzzle feeder', category: 'Brain games', for: ['training', 'loyal'],
      problem: 'Dinner disappears in seconds, and the energy doesn’t.',
      why: 'Sniffing out food is real mental work. It turns mealtime into a ten-minute job that settles a busy brain.',
      look: ['Machine washable', 'Heavy enough not to slide', 'Start with easy levels'], story: 'ten-minute-brain-games-for-german-shepherds' },
    { name: 'An undercoat rake and a slicker brush', category: 'Grooming', for: ['care'],
      problem: 'Fur tumbleweeds roll across the floor every time the coat blows.',
      why: 'The rake pulls loose undercoat and the slicker finishes the top coat. Together they keep up with a double coat.',
      look: ['Rounded rake teeth', 'Comfortable grip', 'Long enough teeth for a thick coat'], story: 'surviving-german-shepherd-shedding-season' },
    { name: 'A large crate with a divider', category: 'Home', for: ['puppy', 'training'],
      problem: 'You need a cozy den for a puppy now and room for a big dog in a few months.',
      why: 'A divider keeps the space puppy-sized for house training, then moves back as your Shepherd grows. One crate, start to finish.',
      look: ['Room to stand, turn and stretch out', 'A divider panel', 'Two doors for flexible placement'], story: 'crate-training-without-tears' },
    { name: 'A supportive orthopedic bed', category: 'Home', for: ['care'],
      problem: 'A big dog’s joints are resting on a bed that went flat months ago.',
      why: 'Firm foam spreads a large dog’s weight, which matters more as hips and elbows age.',
      look: ['Firm foam that doesn’t flatten', 'Washable cover', 'Big enough to stretch out'], story: 'german-shepherd-hip-health' },
    { name: 'A collapsible water bowl', category: 'Adventure', for: ['care', 'gear'],
      problem: 'Halfway through the hike, your dog is panting and there’s no water in sight.',
      why: 'It clips on and folds flat, so water comes on every outing. In summer heat, that’s not optional.',
      look: ['Clips to a leash or pack', 'Easy to rinse', 'Holds enough for a big dog'], story: 'summer-heat-rules-for-german-shepherds' }
  ],

  playbooks: [
    { title: 'The Land Shark Playbook', dek: 'Everything for the first six months: bites, ears, crates and first nights.', image: 'puppyGravel', items: ['land-shark-survival-guide', 'puppy-first-night-home', 'puppy-first-week-plan', 'when-do-german-shepherd-ears-stand-up', 'crate-training-without-tears'] },
    { title: 'The New Rescue Playbook', dek: 'Settling in, building trust and starting training the kind way.', image: 'bench', items: ['bringing-home-a-rescue-german-shepherd', 'why-your-german-shepherd-follows-you-everywhere', 'crate-training-without-tears', 'loose-leash-walking-for-strong-pullers'] },
    { title: 'The Summer Adventure Playbook', dek: 'Heat, hikes and keeping a double-coated dog comfortable.', image: 'trailSit', items: ['summer-heat-rules-for-german-shepherds', 'surviving-german-shepherd-shedding-season', 'teaching-a-reliable-recall', 'bloat-gdv-warning-signs'] }
  ]
};
