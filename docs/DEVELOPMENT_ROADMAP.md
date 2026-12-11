# Development Roadmap

Every phase ends with: tests run (real results in `TEST_REPORT.md`), docs updated, `CHANGELOG.md` entry, and a git push (once a remote exists). Phases don't start until the previous one has been reviewed.

## Phase 0: Audit ✅
## Phase 1: Architecture & planning ✅ (drafts; pending owner review)

## Phase 2: Core design and local environment ✅ (pending owner review)
Done 2026-12-11. See `CHANGELOG.md` and `TEST_REPORT.md`. Approval D2 was given; D1 (git remote) is still open.
1. `tools/setup-local.sh`: install MariaDB, WP-CLI, latest WordPress into `./wordpress/`, link our `wp-content` code, create admin with random password (printed once, never committed).
2. `shepherd-universe` block theme: `theme.json` tokens, self-hosted fonts, header, footer, nav drawer, buttons.
3. Card patterns: article, product, directory, dog, course.
4. Homepage template with all 15 sections (auto-hide when empty).
5. `shepherd-core` skeleton: feature flags, `su_breed` taxonomy, roles registered.
6. Tests: Playwright at 390 / 768 / 1440 widths, keyboard nav of header/drawer, axe accessibility scan.

## Phase 3: Website design & live preview ✅ (owner brief of 2026-12-11, pending owner review)
Competitor research, Dodo-inspired but original design direction, all division landing pages, article and product templates, WooCommerce catalogue (affiliate, checkout locked), real dog profiles and breed hubs, licensed (CC0) photography, demo content, static preview export. See `CHANGELOG.md`, `PREVIEW_INSTRUCTIONS.md`.

## Phase 3b: Magazine completion ✅
Rank Math SEO, editorial checklist and sources box, saved articles, Editors' Picks, filter bar, problem-first gear. Remaining: real editorial content, author profiles for real writers.

## Improvement brief (2026-12-11): Editorial Noir + platform modules ✅ (pending owner review)
Audit (`IMPROVEMENT_AUDIT.md`), new palette and hero, 12 magazine categories, Trending, 10 breed profiles plus hub, Shepherd Universe Films, shop pros/cons, comparisons and tracked links, Academy course catalogue (no enrolment), Directory search (sample listings), Partnerships enquiry form, SEO guard. **The brief was cut off in Phase 9; Phase 9 onwards was inferred.**
Still open from the brief: Phase 8 community (BuddyPress install not yet approved), LMS enrolment (Tutor LMS or similar), directory submissions and reviews, newsletter provider, real films, products, affiliate accounts and editorial content, performance (Lighthouse) and launch readiness.

## Phase 3c: (previous plan for 3b, kept for reference)
Categories, article template (TOC, reading time, sources block, related, share, save article), author pages, Rank Math Article schema, comment moderation, editorial policy page. Sample content clearly marked as placeholder.

## Phase 4: Store (checkout disabled)
WooCommerce install, 8 categories, external/affiliate product handling, size guide pattern, filters/search, collections, checkout lock + tests proving cart/checkout are unreachable.

## Phase 5: Community
BuddyPress, registration + activation, xProfile fields and privacy, **My Dogs** (`su_dog`) with BP profile tab, activity with photo posts, groups (+ D7), reports/blocks/moderation dashboard, rate limits.

## Phase 6: Academy
Tutor LMS, 7 categories, course/lesson/quiz templates matched to design, instructor role mapping, resource downloads. Content must come from qualified sources. No invented vet advice or credentials.

## Phase 7: Directory
GeoDirectory, 9 categories, `su_location` country/city taxonomy, submission (pending review), "Listed" vs. "Verified" status (staff-set only), moderated reviews.

## Phase 8: Partnerships
Landing + sub-pages, media kit template (empty metric slots until owner supplies verified numbers), Fluent Forms inquiry → `su_partner_lead` pipeline.

## Phase 9: Integration & testing
Cross-module tests (spec §14), every role's permission matrix, performance pass (Lighthouse measured locally and reported as measured), security review.

## Phase 10: Launch readiness
Hosting recommendation for approval, staging deployment plan, `DEPLOYMENT_GUIDE.md`, backup/restore test, launch checklist. **No deployment, DNS, or publishing without explicit approval.**

## Rough effort guide
Phases 2–8 are each roughly one to three working sessions. Phase 5 (Community) is the largest because of the custom moderation and photo work.
