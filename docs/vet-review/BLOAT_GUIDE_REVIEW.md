# Editorial review: bloat guide (`bloat-gdv-warning-signs`)

**Reviewed:** `client-preview/content.js` → `guides` → `bloat-gdv-warning-signs`, commit `8d40e7f`.
**Reviewer role:** US pet-editorial (clarity, tone, accuracy risk, consistency). **This is not a veterinary review.** Every medical claim in the proposed text is flagged `[VET]` with an ID, so it can go to the vet together with `CHECKLIST_PDF_SIGNOFF.md` (CK-GDV).
**Status:** proposals only. `content.js` is **unchanged**. Per `docs/PDF_IMAGE_CLARITY.md` §3, the guide is updated once, after vet sign-off, because its red-flag text also prints in the checklist PDF (`noteFrom`).

---

## Verdict

The guide is accurate in what it says. The signs are right, it points readers to an emergency vet, and it avoids home remedies and fake statistics. But it is **too thin and slightly too alarming** for a featured guide, and its single most important sentence has one wording trap. Priority fixes:

| # | Priority | Issue | Why it matters |
|---|---|---|---|
| 1 | **High** | "trying to vomit **without bringing anything up**" | Dogs with GDV often bring up **foam or saliva**. An owner who sees foam may decide "something came up" and wait. Say "**little or nothing** (maybe just foam)". The sign-off sheet already uses "little or nothing". |
| 2 | **High** | The red flags omit **pale gums, fast breathing and collapse** | These signs of shock appear in the sign-off box (CK-GDV-7) but not in the guide. Once `noteFrom` is on, the guide's text **is** the checklist text, so the two lists must match. |
| 3 | **High** | No "**don't wait to see if it passes**" | This is the most common delay. Readers need permission to go now, even at 2 a.m. (CK-GDV-6) |
| 4 | Med | "Call ahead while you are on the way" | This reads as phoning while driving. Use "**Have someone call ahead**, or call hands-free." |
| 5 | Med | No calm context ("uncommon") | The title says "Go to the ER Vet Now" and the dek says "can save your dog's life". Add one honest, calming line: most GSDs never have GDV. (CK-GDV-2) |
| 6 | Med | No "who's more at risk" | Age, a close relative with GDV, fast eating and one big meal a day are the questions owners actually have. This is currently covered only in the gear draft (CG-09/10). |
| 7 | Med | No "what happens at the ER" | Knowing to expect X-rays, decompression and possibly surgery lowers panic and helps with the cost decision. There's no cost figure, so nothing can be wrong. |
| 8 | Med | The title is 75 characters (95 with the site name) | Search results cut it off after about 60. "ER Vet Now" also adds alarm. |
| 9 | Low | Duplication | The dek and the first paragraph both say "large, deep-chested … higher risk". |
| 10 | Low | "among the **dogs** at higher risk" | Use "breeds". |
| 11 | Low | The questions list skips **raised bowls** and **slow feeders** | The gear guide draft raises both and says "talk to your vet first". The bloat guide is where readers will look. |

## Consistency across the site (same signs, five wordings)

| Where | Current wording of the key sign |
|---|---|
| Bloat guide `vet` block | "retching or trying to vomit **without bringing anything up**" |
| Checklist sign-off box (CK-GDV-7) | "retching or trying to vomit but bringing **little or nothing** up" |
| Calm-routines draft (02, line 136) | "**unproductive retching**" |
| Care & gear draft (03, line 140) | "**Unproductive retching**" |
| Land-shark draft (01, line 154) | "vomiting, retching" (swallowed-object context, not bloat; this is fine) |

**Recommendation:** use one plain-English house phrase everywhere: "**keeps trying to vomit but brings up little or nothing (maybe just foam)**". Avoid "unproductive retching" in reader copy, since it's vet shorthand. Keep the sign order the same everywhere too: retching → belly → restless → drooling → gums/breathing → weak/collapse.

---

## Proposed revision (drop-in for `content.js` after vet sign-off)

```js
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
    'The team will usually check your dog quickly, take X-rays to see whether the stomach has twisted, relieve the gas pressure and treat for shock. If the stomach has twisted, your dog will need surgery to put it back and usually to tack it in place so it can’t twist again. It is fine to ask for a cost estimate when you arrive.',
    { h: 'Questions to ask your vet' },
    { list: [
      'Is my dog a good candidate for a preventive gastropexy, often done at the same time as spay or neuter?',
      'How should I split and time meals, and would a slow-feeder bowl help?',
      'Should I avoid a raised food bowl?',
      'How long should my dog rest before and after hard exercise around meals?',
      'Does my dog’s age or family history change any of this?'
    ] },
    { tip: 'Today, save your nearest 24-hour emergency vet’s number and address in your phone, check how long the drive takes, and note a backup clinic in case the first is full.' }
  ]
}
```

*Length check:* the new `vet` block is 65 words (up from 31). It prints under the bloat item in the checklist PDF, so after sign-off, run `tools/build-checklist-pdf.js` and check that page 1 still breaks cleanly.

## Claims for the vet (new or changed)

These are now in the vet sheet as **Part 3b** of `CHECKLIST_PDF_SIGNOFF.md`, with the exact proposed text and a notes column.

| ID | Claim | Notes |
|---|---|---|
| BG-01 | "Most German Shepherds will never have it." | Calm framing (matches CK-GDV-2). Is it supportable for the breed? |
| BG-02 | "brings up little or nothing (maybe just foam)" | Is foam or saliva a fair example? |
| BG-03 | Red-flag list adds pale gums, fast breathing, collapse | Matches CK-GDV-7. |
| BG-04 | Risk factors: age, close relative, fast eating / one large meal, anxious temperament | Endorse, edit or cut each one. Keep these as the same items as CK-GDV-3/4. |
| BG-05 | "dogs with none of them still can" | Fair? |
| BG-06 | What happens at the ER: X-rays, decompression, shock treatment, surgery, usually with gastropexy | Is this accurate and general enough for US clinics? |
| BG-07 | Raised bowl and slow-feeder questions | Consistent with CG-09/CG-10 in the gear draft. |
| BG-08 | "Don't wait to see if it passes" and "call hands-free" | Wording approval (CK-GDV-6/8). |

## US English & style notes (applied in the proposal)
- "ER vet" is fine in casual US usage, but "emergency vet" reads calmer in body copy. The new title drops "ER Vet Now".
- Contractions ("it's", "won't", "can't") keep the tone friendly. Use curly apostrophes, matching the rest of `content.js`.
- The proposal stays free of numbers, percentages and costs: nothing unverifiable, and no implied guarantee.
- Reading level is about grade 7, and every sentence in the `vet` block can be acted on.
