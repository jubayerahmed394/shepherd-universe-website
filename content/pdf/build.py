"""Builds the two free PDFs and the cover images. Run: python3 build.py (needs Playwright's Chromium via build.js)."""
import html, json, pathlib
here = pathlib.Path(__file__).parent
root = here.parent.parent
fonts = (root/'wp-content/themes/shepherd-editorial/assets/fonts').as_uri()
img = (root/'tools/sample-media/licensed').as_uri()
CSS = f"""
@font-face{{font-family:Fredoka;src:url({fonts}/fredoka.woff2);font-weight:300 700}}
@font-face{{font-family:Nunito Sans;src:url({fonts}/nunitosans.woff2);font-weight:200 1000}}
*{{box-sizing:border-box;margin:0}} body{{font:13pt/1.5 Nunito Sans,sans-serif;color:#2e1c11;-webkit-print-color-adjust:exact}}
h1,h2,h3{{font-family:Fredoka;font-weight:600;line-height:1.08;letter-spacing:0}}
.page{{width:8.5in;height:11in;padding:.8in .85in;position:relative;break-after:page;overflow:hidden;background:#fffbf0}}
.ui,.foot,.eyebrow{{font-family:Nunito Sans}} .eyebrow{{font-size:8.5pt;font-weight:700;letter-spacing:.02em;color:#a8371b}}
.foot{{background:#fffbf0;position:absolute;left:.85in;right:.85in;bottom:.45in;font-size:8pt;color:#6a5444;display:flex;justify-content:space-between;border-top:1px solid #e6d6bb;padding-top:.12in}}
.cover{{background:#3b2618;color:#fff6e6;padding:0}} .cover img{{width:100%;height:6.1in;object-fit:cover;object-position:50% 30%;display:block}}
.cover .in{{padding:.55in .85in}} .cover h1{{font-size:46pt;margin:.12in 0 .2in}} .cover .eyebrow{{color:#ffc94d}} .cover p{{max-width:5.6in}}
.num{{font:600 110pt/0.8 Fredoka;color:#ffc94d;margin:.15in 0 .3in}} .m h2{{font-size:31pt;margin-bottom:.22in;max-width:6.2in}} .m p{{margin-bottom:.14in;max-width:6.3in}}
.fix{{background:#f8eedb;border-left:4px solid #a8371b;padding:.24in .28in;margin-top:.26in}} .fix h3{{font-size:15pt;margin-bottom:.1in}} .fix ul{{padding-left:.2in}} .fix li{{margin:.06in 0}}
.m .pic{{width:100%;height:2.3in;object-fit:cover;margin-top:.3in;display:block}}
.check li{{list-style:none;padding:.095in 0 .095in .38in;border-bottom:1px solid #e6d6bb;position:relative}} .check li:before{{content:'';position:absolute;left:0;top:.13in;width:.17in;height:.17in;border:1.5px solid #3b2618}} .check ul{{padding:0}}
"""
M = [
 ("Too much exercise, too young",
  "A puppy full of energy looks like a puppy who needs a longer walk. But young joints are still forming, and long, repetitive exercise isn’t kind to them.",
  "Forget the magic number of minutes: there isn’t one that suits every puppy. Several short, gentle outings beat one long march, and free play on grass, where your puppy can stop when they like, counts too.",
  ["Take several short walks and head home before your puppy is tired","Save jogging and big jumps until your dog has finished growing. Your vet can tell you when","Swap the extra mile for a sniffing game"], "gsd-puppy-grass"),
 ("Too little brain work",
  "German Shepherds were bred to solve problems all day. If you don’t give yours a job, they’ll choose one: rearranging the trash, supervising the mail carrier, herding the children.",
  "Ten minutes of thinking often settles a Shepherd better than another lap of the block.",
  ["Scatter part of a meal in the grass and let them search","Hide a toy in one room and say “find it”","Teach one small new skill a week, two minutes at a time"], "gsd-closeup"),
 ("Waiting too long to socialize",
  "The most sensitive time for getting used to the world is roughly the first three months. Many of us wait for the last vaccination and miss most of it.",
  "Socialization doesn’t mean being passed around a crowd. It means calm, happy experiences of new sights, sounds, surfaces and people, at a distance your puppy is comfortable with.",
  ["Ask your vet what’s safe before vaccinations are finished","Carry your puppy to watch traffic, children and other dogs","Pair every new thing with a treat, and leave before it’s too much","Adopted an adult? Go slower, but the same rules work"], None),
 ("Saying it five times",
  "“Sit. Sit. Sit! Max, SIT.” Your dog isn’t being stubborn. They’ve learned that the word means something only on the fifth try.",
  "Shepherds are good at patterns. Make the pattern simple: one word, one chance, then help.",
  ["Say it once, then wait three seconds","No response? Show them with your hand, then reward","Practice in quiet rooms before you try it at the park"], "gsd-portrait"),
 ("Fighting the land shark",
  "Puppy biting hurts, so it’s tempting to grab, shout or hold the mouth shut. That usually makes the game more exciting, or makes your puppy afraid of hands.",
  "Biting is normal and it passes. Your job is to show them what they may bite.",
  ["Go still, then offer a toy","If teeth touch skin again, stop playing for ten to twenty seconds","Return calmly and praise gentle play","Make sure everyone in the house does the same"], "gsd-puppy-deck"),
 ("Letting pulling work",
  "Every time a tight leash gets your dog to the next tree, they learn that pulling is how walks work. It’s a small thing with a puppy. It’s a shoulder injury with a 75-pound (34 kg) adult.",
  "Teach the loose leash early, in tiny sessions, before it becomes a contest of strength.",
  ["Stop the moment the leash goes tight, and wait","Move on as soon as it’s loose","Reward beside your leg, every few steps at first","Use a well-fitted harness, never a choke or prong collar"], None),
 ("Not enough sleep",
  "This is the one that surprises almost everyone. Young puppies can sleep up to 18 to 20 hours a day, and most Shepherd puppies won’t choose it for themselves. They’re worried they’ll miss something.",
  "The wild hour in the evening, with the zoomies, the barking and the biting, is often not extra energy. It’s an overtired puppy who can’t switch off.",
  ["Plan about an hour awake, then a nap","Give them a quiet, dim place where nobody bothers them","If the evening is chaos, move bedtime forward","Protect sleep in adult dogs too. Many adults rest for more than half the day"], "gsd-dandelions"),
 ("Never practicing alone time",
  "Shepherds bond hard. If your dog is never apart from you, the first day you have to leave can be frightening for them.",
  "Being alone is a skill, and it’s best learned in seconds, not hours.",
  ["Close a door for five seconds, come back, stay calm","Build up slowly: ten seconds, thirty, two minutes","Leave a stuffed toy, and keep hellos and goodbyes boring","If your dog panics, stop and ask your vet or a behavior professional for help"], None),
 ("Skipping handling practice",
  "One day your dog will need their nails cut, an ear cleaned or a paw checked. If the first time is also the first time it hurts, everyone will have a bad day.",
  "Two gentle minutes, a few times a week, will make brushing and vet visits much easier for life.",
  ["Touch an ear, treat. Lift a paw, treat. Look at the teeth, treat","Introduce the brush for three strokes, then stop","Stop before your dog wants to leave"], "gsd-resting"),
 ("Not knowing the emergency signs",
  "Big, deep-chested dogs like Shepherds are more prone to bloat, when the stomach fills with gas and can twist. It’s uncommon, but it’s an emergency, and time matters.",
  "Go to an emergency vet immediately if your dog keeps trying to vomit with little or nothing coming up, has a swollen or tight belly, can’t get comfortable, drools heavily, has pale gums, breathes fast or collapses. Don’t wait to see if it passes.",
  ["Save your nearest 24-hour vet’s number and address now","Note a second clinic as a backup","Make sure everyone at home knows the signs"], None),
]
e = html.escape
def foot(n): return f'<div class="foot"><span>10 mistakes new Shepherd owners make</span><span>shepherduniverse.com &nbsp; {n}</span></div>'
P = [f'<section class="page cover"><img src="{img}/gsd-hero.jpg"><div class="in"><p class="eyebrow">Shepherd Universe free guide</p><h1>10 mistakes new Shepherd owners make</h1><p>And how to fix each one, starting today.</p></div></section>',
 f'''<section class="page m"><p class="eyebrow">Before you start</p><h2 style="margin-top:.3in">You’re going to make some of these. Everyone does.</h2>
 <p>A German Shepherd is one of the most rewarding dogs you can live with, and one of the easiest to misunderstand. They grow fast, think fast and notice everything.</p>
 <p>None of the mistakes in this guide make you a bad owner. They’re simply the ones that come up most, and each has a fix you can start this evening.</p>
 <p>Read it in one go, or keep it in the kitchen and take one a day.</p>
 <div class="fix"><h3>How to use this guide</h3><ul><li>Start with the mistake that sounds most like your week</li><li>Change one thing at a time and give it a few days</li><li>Print the checklist on page 13 for the fridge</li></ul></div>
 <p style="margin-top:.4in;font-size:9.5pt;color:#6a5444">This is a research-backed guide for owners, not a substitute for veterinary advice. No vet has reviewed it. For anything about your own dog’s health or a serious behavior problem, please talk to your vet or a qualified professional.</p><p style="margin-top:.16in;font-size:9.5pt;color:#6a5444"><strong>What we read:</strong> American Kennel Club and PDSA on puppy exercise and sleep; American Veterinary Society of Animal Behavior on socialization and reward-based training; Cornell University College of Veterinary Medicine and the American College of Veterinary Surgeons on bloat. Links are in the full articles at <a style="color:#a8371b" href="https://shepherduniverse.com/">shepherduniverse.com</a>.</p>{foot(2)}</section>''']
POS={"gsd-puppy-deck":"50% 12%","gsd-dandelions":"50% 8%","gsd-closeup":"50% 45%","gsd-resting":"50% 18%","gsd-portrait":"50% 40%"}
for i,(t,a,b,fx,pic) in enumerate(M,1):
    P.append(f'<section class="page m"><p class="eyebrow">Mistake</p><div class="num">{i}</div><h2>{e(t)}</h2><p>{e(a)}</p><p>{e(b)}</p><div class="fix"><h3>Do this instead</h3><ul>'+''.join(f'<li>{e(x)}</li>' for x in fx)+'</ul></div>'+(f'<img class="pic" src="{img}/{pic}.jpg" style="object-position:{POS.get(pic,"50% 35%")}{";height:2in" if len(fx)>3 else ""}">' if pic else '')+('<p style="font-size:8pt;color:#6a5444;margin-top:.06in">Photo: <a style="color:inherit" href="https://creativecommons.org/licenses/by/2.0/">Steve Glover, CC BY 2.0</a>, cropped</p>' if pic=="gsd-resting" else '')+foot(i+2)+'</section>')
C=["Walks match my dog’s age","One brain game today","One calm, new experience this week","I say it once, then help","Toys within reach in every room","The leash is loose, or we stop","A nap after every busy hour","A few minutes of practice alone","Two minutes of gentle handling","Emergency vet’s number saved in my phone"]
P.append('<section class="page m"><p class="eyebrow">Print this page</p><h2 style="margin-top:.2in">The fridge checklist</h2><div class="check"><ul>'+''.join(f'<li>{e(c)}</li>' for c in C)+'</ul></div><div class="fix" style="margin-top:.4in"><h3>Emergency numbers</h3><p style="margin:.12in 0">My vet: ______________________________________</p><p style="margin:.12in 0">24-hour vet: __________________________________</p><p style="margin:.12in 0">Poison line: ___________________________________</p><p style="margin:.16in 0 0;font-size:9.5pt;color:#6a5444">US and Canada: ASPCA (888) 426-4435 or Pet Poison Helpline (855) 764-7661. UK: Animal PoisonLine 01202 509000. Australia: Animal Poisons Helpline 1300 869 738. A fee may apply, and some lines close overnight.</p></div>'+foot(13)+'</section>')
P.append(f'<section class="page cover"><img src="{img}/gsd-running.jpg"><div class="in"><p class="eyebrow">What’s next?</p><h1 style="font-size:36pt">Join the 30-Day Shepherd Reset</h1><p>One small task a day, five to ten minutes each. It’s free, and it comes with a printable calendar.</p><p class="ui" style="margin-top:.2in;font-weight:700"><a style="color:#ffc94d" href="https://shepherduniverse.com/reset/">shepherduniverse.com/reset</a></p></div></section>')
(here/'free-guide.html').write_text(f'<!doctype html><html lang="en"><meta charset="utf-8"><title>10 Mistakes New Shepherd Owners Make</title><style>@page{{size:8.5in 11in;margin:0}}{CSS}</style>{"".join(P)}</html>')

T=[("The name game","Say their name once in a happy voice. They look, you treat. Ten times in a quiet room."),
("A new route","Walk your usual loop backwards or take one new street."),
("Five sniffing minutes","On a long line in a safe place, let your dog lead. No commands."),
("Settle on a mat","Treat for four paws on a mat, then for lying down. Five minutes."),
("Sit at every corner","One sit at each curb on today’s walk. Reward each one."),
("Two calm minutes","Stop before the front door. Wait for a sigh or a sit, then go in."),
("Rest day","Slow walk, early night. Write down one thing that got better."),
("Brush for five","A few strokes, a treat, repeat. Stop while your dog is happy."),
("Paw practice","Touch a paw, treat. Lift it for a second, treat. All four."),
("Chew check","Thumbnail test every chew and toy. Throw out anything cracked."),
("The swap","Offer a toy, then trade it for a treat. Say “thank you” as they let go."),
("Dinner from a towel","Roll part of dinner in a towel and let them unroll it."),
("Ears and teeth","Look in both ears, lift a lip, treat. Ten seconds each."),
("Settle, take two","Repeat day 4 and count to ten between treats."),
("Loose leash, indoors","Ten steps with a loose leash. Stop when it goes tight."),
("Loose leash, outdoors","The same game in the yard or on a quiet street."),
("“This way”","Change direction ten times. Reward when they catch up."),
("Eye contact","Wait for a look before you open the door or cross a road."),
("Come, indoors","Call once from the next room. Throw a small party."),
("Leash and sniff","Twenty good steps, then “go sniff”. Repeat."),
("Hide and seek","Someone holds your dog. Hide, call once, celebrate. Three rounds."),
("Find it","Hide a toy in one room. Help if they’re stuck."),
("Doorbell practice","Play a doorbell sound quietly. Reward calm on the mat."),
("Alone for a moment","Leave the room for ten seconds. Return calmly. Five times."),
("Drop it","Trade a toy for something better, five times."),
("A calm guest","Ask a friend to ignore your dog until they settle."),
("Recall outdoors","In a fenced area or on a long line. Call, reward, release."),
("Settle somewhere new","Take the mat to a friend’s yard or a quiet bench."),
("Your best walk","New route, sniffing, one skill and two calm minutes."),
("Favorite day","Do your dog’s favorite task again. Take a photo.")]
W=[("Week 1: focus","#8fa63a"),("Week 2: body care","#85552a"),("Week 3: out in the world","#e0a21c"),("Week 4: real life","#a8371b")]
wk=lambda d:0 if d<=7 else 1 if d<=14 else 2 if d<=21 else 3
cells=''.join(f'<div class="c" style="border-top-color:{W[wk(d)][1]}"><b>{d}</b><i></i><h3>{e(t)}</h3></div>' for d,(t,_) in enumerate(T,1))
def lst(a,b):
    out='';last=-1
    for d in range(a,b+1):
        w=wk(d)
        if w!=last: out+=f'<h2 style="color:{W[w][1]}">{W[w][0]}</h2>'; last=w
        t,x=T[d-1]; out+=f'<div class="t"><b>{d}</b><p><strong>{e(t)}.</strong> {e(x)}</p></div>'
    return out
R=f"""@page{{size:11in 8.5in;margin:0}}{CSS}
.page{{width:11in;height:8.5in;padding:.42in .5in}} .hd{{display:flex;gap:.3in;align-items:center;margin-bottom:.16in}} .hd img{{width:1.5in;height:1.05in;object-fit:cover;object-position:50% 25%}} .hd h1{{font-size:29pt}} .hd p{{font:500 9pt/1.5 Nunito Sans;color:#6a5444;margin-top:.05in}}
.g{{display:grid;grid-template-columns:repeat(6,1fr);gap:.09in;height:5.55in;grid-template-rows:repeat(5,1fr)}} .c{{border:1px solid #e6d6bb;border-top:5px solid;background:#fff;padding:.1in .12in;position:relative}} .c b{{font:400 19pt/1 Fredoka}} .c h3{{font:600 9.5pt/1.3 Nunito Sans;letter-spacing:0;margin-top:.09in}} .c i{{position:absolute;right:.11in;top:.11in;width:.2in;height:.2in;border:1.5px solid #3b2618;border-radius:50%}}
.k{{display:flex;gap:.3in;font:600 8.5pt Nunito Sans;margin-top:.13in}} .k span:before{{content:'';display:inline-block;width:.12in;height:.12in;background:var(--c);margin-right:.07in;vertical-align:-1px}} .k a{{margin-left:auto;color:#2e1c11}}
.cols{{columns:3;column-gap:.35in;height:6.6in}} .cols h2{{font-size:17pt;margin:.14in 0 .07in}} .cols h2:first-child{{margin-top:0}} .t{{display:flex;gap:.14in;break-inside:avoid;padding:.055in 0;border-bottom:1px solid #ebe2d0}} .t b{{font:400 14pt/1.2 Fredoka;width:.32in;flex:none}} .t p{{font-size:9.6pt;line-height:1.38}}"""
key=''.join(f'<span style="--c:{c}">{t}</span>' for t,c in W)
body=f'''<section class="page"><div class="hd"><img src="{img}/gsd-running.jpg"><div><h1>The 30-Day Shepherd Reset</h1><p>One small task a day, five to ten minutes each. We start together on Monday, January 11, 2027. Joining later? Make today day 1.</p></div></div><div class="g">{cells}</div><div class="k">{key}<a href="https://shepherduniverse.com/reset/">shepherduniverse.com/reset</a></div></section>
<section class="page"><h1 style="font-size:25pt;margin-bottom:.2in">What to do each day</h1><div class="cols">{lst(1,30)}</div><p style="position:absolute;bottom:.3in;left:.5in;right:.5in;font:500 8pt/1.4 Nunito Sans;color:#6a5444">Missed a day? Just carry on. Go slower with puppies, seniors and dogs with health problems. General information, not veterinary advice. Full guides: shepherduniverse.com/training</p></section>'''
(here/'reset-calendar.html').write_text(f'<!doctype html><html lang="en"><meta charset="utf-8"><title>The 30-Day Shepherd Reset</title><style>{R}</style>{body}</html>')
(here/'reset-tasks.json').write_text(json.dumps([{"day":i,"task":t,"how":x} for i,(t,x) in enumerate(T,1)],ensure_ascii=False,indent=1))

# Media kit: verified facts only. No traffic, reach or price figures until there are real ones to print.
theme = (root/'wp-content/themes/shepherd-editorial/assets/img').as_uri()
K=f"""@page{{size:letter;margin:0}}{CSS}
.k1{{background:#3b2618;color:#fff6e6;padding:0}} .k1 .bar{{padding:.6in .75in 0;font:600 17pt Fredoka}} .k1 .bar span{{color:#ffc94d}}
.k1 .in{{padding:.75in .75in 0;position:relative;z-index:2}} .k1 h1{{font-size:50pt;line-height:1.02;margin:.14in 0 .22in;max-width:6.6in}} .k1 .in p:last-child{{font-size:15pt;max-width:5.4in}} .k1 .eyebrow{{color:#ffc94d;font-size:11pt}}
.k1 .arch{{position:absolute;right:.75in;bottom:0;width:4.1in;height:4.55in;background:#ffc94d;border-radius:2.05in 2.05in 0 0}} .k1 .dog{{position:absolute;right:.75in;bottom:0;width:4.1in;display:block}}
.k1 .where{{position:absolute;left:.75in;bottom:.75in;width:2.6in;font-size:11.5pt;line-height:1.5}} .k1 .where b{{display:block;font:600 15pt Fredoka;color:#ffc94d;margin-bottom:.05in}}
.k h2{{font-size:29pt;margin-bottom:.12in}} .k .lead{{font-size:13.5pt;max-width:6.4in;margin-bottom:.3in}} .k h3{{font-size:15.5pt;margin-bottom:.05in}}
.big{{background:#ffc94d;border-radius:.22in;padding:.3in .35in;display:flex;gap:.35in;align-items:center;margin-bottom:.18in}} .big b{{font:600 50pt/1 Fredoka;white-space:nowrap}} .big p{{font-size:12.5pt;line-height:1.42}}
.four{{display:grid;grid-template-columns:repeat(4,1fr);gap:.14in;margin-bottom:.36in}} .four div{{background:#bcd06c;border-radius:.16in;padding:.17in .12in;text-align:center;font:600 13pt/1.2 Fredoka}}
.two{{display:grid;grid-template-columns:1fr 1fr;gap:.3in}} .two p,.two li{{font-size:11.5pt;line-height:1.48}} .two ul{{padding-left:.18in}} .two li{{margin-bottom:.05in}} .two img{{width:100%;height:2.75in;object-fit:cover;border-radius:.2in;display:block}}
.f{{display:grid;grid-template-columns:1.95in 1fr;gap:.25in;padding:.155in 0;border-bottom:1px solid #e6d6bb}} .f p{{font-size:11.5pt;line-height:1.42}} .f h3{{font-size:14.5pt;line-height:1.15}}
.ct{{background:#3b2618;color:#fff6e6;border-radius:.22in;padding:.3in .35in;margin-top:.28in;display:grid;grid-template-columns:1fr 1.45in;gap:.3in;align-items:center}} .ct h3{{font-size:20pt;color:#ffc94d}} .ct a{{color:#fff6e6;font-weight:700}} .ct p{{font-size:12pt;line-height:1.5}} .ct .r{{text-align:center;border-left:1px solid #7a604c;padding-left:.25in;font-size:10.5pt}} .ct .r b{{display:block;font:600 17pt/1.1 Fredoka}}"""
FM=[("Billboard ads","The widest space we have, at the top of the homepage and of every section, from Training to Gear. Made for launches and seasonal offers."),
("Display banners","In the homepage feed, in the middle and at the end of articles, and beside the text on desktop."),
("Sponsored content and reviews","A useful story built around your expertise, or an honest look at your product. You can check the facts. You can’t buy the verdict."),
("Newsletter and 30‑Day Reset","One sponsor in an issue of The Shepherd Letter, or a partner for our 30-day training program by email."),
("Community and public notices","Rescues, clubs, events and small local businesses: tell us what you’d like people to know.")]
foot=lambda n:f'<div class="foot"><span>Shepherd Universe media kit, December 2026</span><span>{n}</span></div>'
body=f'''<section class="page k1"><div class="bar"><span>Shepherd</span> Universe</div><div class="in"><p class="eyebrow">Media kit</p><h1>Put your brand beside the dog</h1><p>Independent dog media, built around the German Shepherd.</p></div><div class="arch"></div><img class="dog" src="{theme}/dog-hero.webp"><div class="where"><b>shepherduniverse.com</b>Training, puppies, wellness, nutrition, breeds, rescue, sports and gear</div></section>
<section class="page k"><h2>Who we are</h2><p class="lead">Shepherd Universe started as a Facebook page for German Shepherd owners. Now it’s also a magazine, with practical guides that name their sources.</p>
<div class="big"><b>396K+</b><p><strong>followers on Facebook</strong><br>facebook.com/ShepherdUniverseOfficial</p></div>
<h3>Core markets</h3><div class="four" style="margin-top:.08in"><div>United States</div><div>United Kingdom</div><div>Canada</div><div>Australia</div></div>
<div class="two"><img src="{img}/gsd-dandelions.jpg" style="object-position:35% 20%"><div><h3>What you can count on</h3><ul><li>Every paid placement is labeled</li><li>Advertisers never decide what we write or recommend</li><li>No pop-ups, autoplay or sound</li><li>No ads inside our emergency health guides</li><li>A click report when a display ad ends</li></ul></div></div>
<p style="margin-top:.32in;font-size:11.5pt;max-width:6.7in"><strong>About website numbers.</strong> The site opened in December 2026, so we don’t print traffic figures yet. Ask us, and we’ll send what we have on the day.</p>{foot(2)}</section>
<section class="page k"><h2>Ways to work with us</h2>{''.join(f'<div class="f"><h3>{e(a)}</h3><p>{e(b)}</p></div>' for a,b in FM)}
<div style="margin-top:.26in"><h3>What we don’t run</h3><p style="font-size:11.5pt;line-height:1.48">Shock, prong or choke collars, puppy sales, health claims without evidence, and gambling, adult, political or misleading ads.</p></div>
<div class="ct"><div><h3>Tell us what you’re planning</h3><p>Send your goal and dates. We’ll reply with formats, availability and a price. Nothing runs before you say yes.</p><p style="margin-top:.1in"><a href="mailto:info@shepherduniverse.com">info@shepherduniverse.com</a><br><a href="https://shepherduniverse.com/advertise/">shepherduniverse.com/advertise</a></p></div><div class="r">Rates<b>On request</b></div></div>{foot(3)}</section>'''
(here/'media-kit.html').write_text(f'<!doctype html><html lang="en"><meta charset="utf-8"><title>Shepherd Universe Media Kit</title><style>{K}</style>{body}</html>')
