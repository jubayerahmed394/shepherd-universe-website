# Data Model & Relationships

Native WordPress structures are used wherever possible. Plugin-owned custom tables (WooCommerce, BuddyPress, Tutor, GeoDirectory) are accepted because those plugins require them. **`shepherd-core` adds no custom tables in v1.**

## 1. Entity map

| Entity | Storage | Owner / key relation | Notes |
|---|---|---|---|
| Users | `wp_users`, `wp_usermeta` | — | The one identity for every division |
| User roles | `wp_options` (`{prefix}user_roles`) | usermeta `capabilities` | See `SECURITY_PLAN.md` §2 |
| Member profile fields | BuddyPress xProfile tables | `user_id` | Bio, location (optional), visibility per field |
| **Dog Profiles** | CPT `su_dog` | `post_author` = owner user ID | One user → many dogs |
| Breeds | Taxonomy `su_breed` | Shared by `post`, `product`, `su_dog`, `courses`, `gd_place` | Cross-module glue |
| Magazine Articles | `post` | `post_author` | Native dates = published/updated |
| Magazine Categories | `category` | — | 8 categories (see WEBSITE_SITEMAP.md) |
| Products | WooCommerce `product` (+ `wc_product_meta_lookup`) | — | |
| Product Categories | `product_cat` | — | 8 categories |
| Affiliate Products | `product` of type `external` | meta below | Same entity, no separate table |
| Orders | WooCommerce HPOS tables | `customer_id` → user | **Dormant**: unused until checkout approved |
| Community Posts | BuddyPress `bp_activity` (+ `bp_activity_meta`) | `user_id` | Text/photo posts, likes via favorites |
| Community Groups | `bp_groups`, `bp_groups_members` | `creator_id` | |
| Discussions | Group activity (default) **or** bbPress `topic`/`reply` | — | Decision D7 |
| Courses | Tutor CPT `courses` | `post_author` = instructor | |
| Lessons / Quizzes | Tutor CPTs `lesson`, `tutor_quiz` (+ Tutor quiz tables) | `post_parent` chain | |
| Instructors | Users with instructor role | — | Tutor's own instructor flag/role |
| Enrolments & progress | Tutor (`tutor_enrolled` posts + meta) | `user_id`, `course_id` | |
| Directory Listings | GeoDirectory CPT `gd_place` + `geodir_gd_place_detail` | `post_author` = professional | |
| Directory Categories | `gd_placecategory` | — | 9 categories |
| Reviews | Products: WP comments (`comment_type=review`) **disabled in v1**. Listings: GeoDirectory reviews (comments + `geodir_post_review`), held for moderation | `user_id` | No reviews shown without moderation; no imported/fake reviews |
| Partnership Leads | Fluent Forms entries **plus** CPT `su_partner_lead` (non-public) for the pipeline | assigned user meta | See §4 |
| Moderation reports | CPT `su_report` (non-public) | reporter = `post_author` | |
| Blocks | usermeta `su_blocked_users` (array of IDs) | user | |
| Saved articles | usermeta `su_saved_posts` (array of IDs, capped at 500) | user | Moves to a custom table only if scale requires |

## 2. `su_dog` (Dog Profile)

| Field | Storage | Type / validation |
|---|---|---|
| Name | `post_title` | text, required, ≤ 80 chars |
| Breed | `su_breed` term(s) | 1–2 terms (mixed breeds allowed); "Mixed / Unknown" term exists |
| Date of birth | meta `su_dob` | `Y-m-d`, not in future, optional |
| Approximate age | meta `su_age_approx` | enum (`puppy`, `young`, `adult`, `senior`), used if DOB unknown |
| Gender | meta `su_gender` | enum (`male`, `female`, `undisclosed`), optional |
| Profile photo | featured image (`_thumbnail_id`) | jpg/png/webp, ≤ 5 MB, EXIF GPS stripped |
| Additional photos | meta `su_gallery` | array of attachment IDs (max 12), owned by same user |
| Biography | `post_content` | sanitized with `wp_kses_post` subset |
| Personality | taxonomy `su_temperament` (playful, calm, energetic…) | non-hierarchical, admin-curated |
| Location | meta `su_location` | free text city/region, optional |
| Visibility | meta `su_visibility` | `public` / `members` / `private` (default `members`) |
| Owner | `post_author` | set server-side, never from request input |

All meta is registered with `register_post_meta()` (typed, `sanitize_callback`, `auth_callback`) and exposed to REST only where needed.

**Ownership rules:** a user can create/edit/delete only dogs where `post_author` = their ID (mapped via `map_meta_cap`). Moderators can unpublish but not edit content. Deleting a user deletes their dogs. Their dogs' photos are removed unless they are reassigned.

## 3. Affiliate product meta

| Meta | Purpose |
|---|---|
| `_product_url` (Woo native) | Affiliate destination URL |
| `_button_text` (Woo native) | e.g. "View at Retailer" |
| `su_retailer` | Retailer name, displayed for transparency |
| `su_affiliate_network` | e.g. Amazon Associates. Owner must have an approved account; not assumed |
| `su_link_checked_at` | Last link check date (for broken-link maintenance) |

Outbound affiliate links render with `rel="sponsored nofollow noopener"` and the disclosure notice.

## 4. `su_partner_lead`

Status (`new` → `contacted` → `in_discussion` → `won` / `lost`), company, contact name, email, interest type, budget range (as stated by the lead), message, source form entry ID, assigned manager, notes. Not public, not in REST, and visible only to Partnership Manager and above.

## 5. Privacy, export, deletion

- `shepherd-core` registers **personal data exporters and erasers** (WP core Tools → Export/Erase Personal Data) for dogs, saved articles, reports filed, and blocks. BuddyPress, WooCommerce, and Tutor provide their own.
- Account self-deletion: BuddyPress setting "allow members to delete their account" ON, plus a confirmation step.
- Private dogs and members-only fields are excluded from sitemaps, search, and REST for unauthorized users.

## 5b. 0.5.0 content types (implemented)

| Type | Public URL | Taxonomies | Meta (all `register_post_meta`, sanitised, edit-capability auth) |
|---|---|---|---|
| `su_film` | `/films/<slug>/` (archive `/films/`) | `su_film_cat` (`/films/category/`), `su_playlist` (`/films/playlist/`), `su_breed` | `su_video_url` (YouTube/Vimeo only), `su_duration`, `_su_demo` |
| `su_course` | `/academy/courses/<slug>/` | `su_course_cat` (`/academy/topic/`) | `su_level`, `su_course_status` (development, waitlist, open), `su_length`, `su_lessons`, `su_outcomes`, `_su_demo` |
| `su_listing` | `/directory/listing/<slug>/` (no archive; search on `/directory/`) | `su_service` (`/directory/service/`) | `su_country` (US/UK/CA/AU), `su_region`, `su_city`, `su_website`, `su_area`, `su_verified` (staff only), `_su_demo` |
| `su_enquiry` | none (private, admin only, cannot be created in admin) | none | `su_name`, `su_company`, `su_email`, `su_type`, message (post content), `su_consent` (time). No IP stored; the rate limiter keeps a salted IP hash in a 1-hour transient only. |

**Breed term meta** (`su_breed`): `su_breed_{overview,history,temperament,exercise,grooming,training,health,lifestyle,sources}`, `su_fact_{origin,size,energy,coat,status}`, `su_order`.
**Product meta added**: `su_pros`, `su_cons` (one per line), `su_dog_sizes` (small, medium, large, giant), `su_price_checked` (date), `_su_clicks` and `_su_clicks_YYYYMM` (affiliate redirect counts).
**Post meta added**: `_su_views` (day → count map, 30 days kept) for Trending.
**Note**: the earlier plan's `su_partner_lead` pipeline (section 4) is not built yet. `su_enquiry` is the simpler, implemented intake.

## 6. Why no custom tables (yet)

All `shepherd-core` data volumes in year one are small enough for posts and meta. Saved articles and reports are the candidates to migrate if they grow. Any future table will be documented here with the reason.
