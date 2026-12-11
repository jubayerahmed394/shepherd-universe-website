# Security & Privacy Plan

## 1. Baseline

| Control | Implementation |
|---|---|
| HTTPS | Host-provided TLS (free certificate); `FORCE_SSL_ADMIN`; HSTS after launch is stable |
| Secrets | `wp-config.php` reads environment variables; `.env` git-ignored; `.env.example` placeholders only; keys/salts generated per environment |
| Admin 2FA | Wordfence Login Security, **mandatory for Administrator and Platform Manager** |
| Login protection | Wordfence brute-force limits; generic login error messages; reCAPTCHA/Turnstile-style check on login and registration (choice in Phase 5) |
| Registration | BuddyPress email activation required; new accounts get role `su_member` only; disposable-email check optional |
| Passwords | WordPress core hashing (bcrypt on WP 6.8+); strength meter enforced on registration |
| Input/output | Sanitize on input (`sanitize_text_field`, `absint`, `esc_url_raw`, `wp_kses_post` subset), escape on output (`esc_html`, `esc_attr`, `esc_url`, `wp_kses`) |
| Requests | Nonces on every form/AJAX/REST write; `current_user_can()` with specific caps on every action |
| Uploads | MIME + extension allowlist (jpg, png, webp; pdf for course resources by instructors only); size limits; image re-encoding strips EXIF/GPS; no SVG uploads from members |
| Rate limiting | Per-user transient counters: posts, comments, reports, dog creation, listing submissions, inquiries (e.g. new members max N posts/hour) |
| File editing | `DISALLOW_FILE_EDIT` true on all non-local environments |
| XML-RPC | Disabled unless a feature requires it |
| REST | User enumeration restricted; private dogs and leads never exposed |
| Logging | Wordfence activity + `shepherd-core` moderation audit log (who unpublished/blocked what, when) |
| Backups | UpdraftPlus daily DB / weekly files, stored off-site; restore tested before launch |
| Updates | Weekly plugin/core update review on staging first |
| Local safety | `su-env.php` blocks outgoing mail and external HTTP for non-allowlisted hosts in `local` |

## 2. Roles & capabilities (least privilege)

| Role | Slug | Based on | Can | Cannot |
|---|---|---|---|---|
| Administrator | `administrator` | core | Everything | — (limit to owner; 2FA) |
| Platform Manager | `su_platform_manager` | custom | Manage content across divisions, moderate, manage products, manage listings, view leads | Install/edit plugins/themes, edit users' roles to admin, change site settings |
| Magazine Editor | `su_magazine_editor` | custom (editor-like, posts only) | Publish/edit all posts, manage categories, moderate article comments | Pages, products, users |
| Contributor | `contributor` | core | Write drafts for review | Publish, upload (core default) |
| Community Moderator | `su_community_moderator` | custom | Review reports, hide activity, suspend members, manage group membership | Edit site content, see leads, use broad `bp_moderate` unless verified to be safe (**verify scope**) |
| Member | `su_member` | subscriber + custom caps | Own profile, own dogs, posts, groups, comments, save articles | Anything on others' content |
| Store Customer | `customer` | WooCommerce | (dormant) order history when checkout launches | — |
| Academy Instructor | Tutor instructor role | Tutor LMS | Create/edit own courses (subject to admin approval) | Others' courses; publish without review |
| Directory Professional | `su_directory_pro` | custom | Submit/edit own listings (pending review) | Self-verify; publish without review |
| Partnership Manager | `su_partnership_manager` | custom | View/update partner leads | Content, users, settings |

Note: WordPress allows multiple roles per user. A member who becomes an instructor or directory professional **gets the additional role** while keeping one account.

Each role will have an automated test (Phase 9) asserting both allowed and **denied** actions.

## 3. Community safety

- New members' first posts/photos are held for moderation (configurable threshold).
- Report button on posts, comments, dogs, groups, and members creates a `su_report`, notifies moderators, and gets triaged in the moderation dashboard.
- Block user: hides content both ways and prevents messages/mentions.
- Link limits in new members' posts; keyword blocklist via WP core "Disallowed Comment Keys".
- Community Guidelines page (draft, owner review).

## 4. Privacy & compliance (owner/legal review required, no legal claims made here)

- Privacy policy draft generated from WP's privacy guide, adapted per module.
- Cookie consent mechanism before analytics loads (UK/EU visitors). Tool choice TBD (free option).
- Per-field profile visibility (BuddyPress xProfile) and per-dog visibility (`su_visibility`).
- Data export/erasure registered for all `shepherd-core` data.
- Affiliate/sponsored disclosure on every relevant page (US FTC endorsement guidance; UK ASA/CAP).
- Minimum age for registration stated in Terms (owner to decide).

## 5. Known security issues

None yet. No code exists. Tracked here going forward.
