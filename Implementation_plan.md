# Penyu Nusa Dua implementation plan

## Context and standing project requirement
**Penyu Nusa Dua is a real production website. Do not add a demo, simulated submission/receipt, fictional program catalog, synthetic contact flow or reviewer-only state controls.** The user explicitly asked that this requirement be remembered. It is recorded in this plan and has been saved to persistent project memory.

Build an original green/sand editorial turtle-tourism and conservation website with full-width photography, a white light-theme page canvas and optional dark theme using Laravel 13, conventional Model/View/Controller paths and complete English/Bahasa Indonesia localization. The name **Penyu Nusa Dua** stays unchanged in both languages. Apply it to the configured application name, wordmark, titles, footer and communications. Keep the existing `Website-Penyu` project folder and technical asset names. The brand alone does not establish a verified address or permit.

The requested review document, `Implementation_plan.md`, contains the PRD, reference analysis, interface/wireframe specification, reusable templates and implementation workflow. Wireframes describe the real application; they are not a separate pretend website. The user authorized implementation, portable runtime provisioning, dependency installation and automated tests. Laravel MVC source, bilingual Blade views, migrations and notification/retention commands are implemented. Portable PHP 8.4.28 executes successfully; Composer dependencies are installed, and Laravel tests, Blade compilation and route listing passed. Local browser checks for available content/controls are complete after restoring the Sections 11–14 interface; Section 15 is withdrawn and historical; gated/populated/physical-device checks and live SMTP/production verification remain outstanding. Public release and real outbound messages still require explicit authorization. The application uses real persistence and inquiry handling; only owner-approved program content may be published.

### English-first content update (2026-12-10)

English is now the default (`APP_LOCALE=en`) in local/example configuration, application/site defaults, middleware, root redirect and layout/error-page fallback links. `/` opens `/en`; all seven public English pages return HTTP 200 with English headings/navigation/notices. The hero reads **Get to know sea turtles.**, followed by **Learn about sea turtles, their habitats and how to visit without disturbing wildlife.** Indonesian remains an optional alternate, preserving the original bilingual requirement. Brand, layout, photographs, records and approval/privacy/notification gates are unchanged. Existing English translations cover the public interface; missing approved program/legal content remains honestly unavailable, not invented.

Verification: **31 tests / 676 assertions**, Blade compilation, root redirect and all seven public English pages pass. The existing isolated browser driver passes all 16 locale/theme/width combinations, keyboard/menu/navigation, short/zoom-equivalent layouts and native WhatsApp checks with outbound blocked. Application JavaScript/console errors: 0; 292 source-identified injected browser errors remain separately recorded. Scoped delivery gate: PASS for the existing English copy/default changes; no new visual techniques, claims or assets. Live messages, public deployment and physical-device checks were not performed.

## Workspace and runtime findings
- `C:/Users/dewam/Dokumen/Project AI and Website/Website-Penyu` initially had no application to reuse. The implementation now includes conventional Laravel MVC source, Blade views, translations, schema and tests.
- No applicable project/ancestor `CLAUDE.md` was found during scoped inspection.
- Git root is the user's home, `C:/Users/dewam`. Do not stage, reset, clean, initialize or operate on unrelated home-directory files. No commit/push was requested.
- Available tools: approved portable PHP **8.4.28** at `.tools/php84/php.exe`, Composer **2.9.5**, Node **26.14.0**, npm **10.8.1**. Existing XAMPP PHP **8.2.12** remains unchanged.
- Laravel 13 requires PHP **8.3 or newer**. The portable runtime executes successfully; Composer installed Laravel **13.45.0** and created `composer.lock`. Do not modify XAMPP, silently downgrade or bypass Composer platform checks.
- Required PHP extensions plus PDO MySQL/SQLite are enabled in the portable interpreter. Composer platform checks passed. System PATH was not changed.

Official sources: [Laravel 13 server requirements](https://raw.githubusercontent.com/laravel/docs/13.x/deployment.md), [release support](https://raw.githubusercontent.com/laravel/docs/13.x/releases.md), [localization](https://raw.githubusercontent.com/laravel/docs/13.x/localization.md), and [application Composer manifest](https://raw.githubusercontent.com/laravel/laravel/13.x/composer.json). Rendered documentation endpoints returned HTTP 403; official repository sources were read instead. Dependency installation and automated verification subsequently completed on 2026-12-08.

## Reference analysis and evidence boundaries
Observations gathered on 2026-12-08 are from ordinary read-only HTTP/HTML/CSS inspection guided by the REA skill. No runtime REA capture, Evidence IDs, screenshot measurements, successful submission, live availability or checkout execution is claimed.

| Source | Observed | Limitation |
|---|---|---|
| `https://komodogo.com/` | Editorial hero, introduction, featured journeys, trip formats, scenic/wildlife bands, reassurance, FAQ, custom-trip prompt and contact/legal footer | Section order, not measured rendering |
| `https://komodogo.com/wp-content/themes/bfw/assets/css/app.css?ver=1796549378` | Navy `#193a67`, yellow `#fde000`, paper `#faf9f6`, Montserrat/Lato, 1200px wrapper, fixed header, full-height photography, cards and responsive rules | Declared CSS, not verified computed styles |
| `https://komodogo.com/tours/` | 23 tours, destination/format query filters, duration, departure, price/quotation and detail links | Filter interactions untested |
| `https://komodogo.com/tailor-made/` | Contact/preferences form, declared POST to `/wp-admin/admin-post.php`, required name/email | No delivery/server validation tested |
| Representative sailing detail under `/tours/komodo-national-park/komodo-sailing-trip-3d2n-liveaboard-phinisi/` | Overview, itinerary, inclusions/exclusions, advice, inquiry and departure/guest/cabin selector; declared booking/quote routes | No transaction/API execution |
| `https://komodogo.com/booking/` without selection | Missing-selection message and return action | Selected-tour/payment flow unknown |
| `https://komodogo.com/terms/` | Operator-specific quotation, deposit, balance and cancellation terms | Ambiguous cancellation bands; not Penyu Nusa Dua policy |

Adapt discovery -> catalog -> detail -> inquiry -> operator review. Replace boats/cabins with approved turtle-experience categories and visitor suitability. Do not copy brand assets, photography, contacts, registration claims, prices or terms. Retain useful travel-information hierarchy while establishing an original identity.

After authorization, an optional bounded REA capture can supplement visual evidence using an accessible owned browser. Chrome/Edge exist on the client, but REA host access is not established. Permit public navigation, scrolling and screenshots only; no unrelated personal tabs, reference-site contact/submission/consent changes, checkout or payment. Preserve actual IDs/host paths and cleanup outcomes. Unavailable capture does not justify inventing measured evidence.

## 1. PRD for the real website

### Product and scope
Penyu Nusa Dua lets visitors learn about approved turtle visits, compare suitable programs, read preparation guidance and submit a real inquiry to the operator. Audiences are prospective individual/family visitors and education/community groups; these are planning assumptions, not completed user research.

The first release is an assisted-inquiry website, not an instant-booking engine. Inquiry receipt means the request was stored, not that availability, a sighting, a booking or email delivery is guaranteed. The operator reviews feasibility/welfare, quotes and confirms reservations through an approved business process.

Implement real inquiry storage and operator notification. Publish only owner-approved bilingual content and original/licensed media. No invented records, credentials, prices, testimonials, impact statistics, fundraising claims or wildlife encounters. Unpublished records stay private; a genuinely empty catalog has a useful empty state rather than sample offerings.

Not in the initial scope: customer accounts, admin/CMS platform, live inventory, online payment, donations/adoption, paid volunteering, analytics, chat automation or unrelated infrastructure. The operator handles inquiries in an approved mailbox; durable records and a notification-retry command support reliability. An operator portal is a separate requirement if mailbox handling proves insufficient.

### Requirements and acceptance
| ID | Requirement | Acceptance |
|---|---|---|
| R01 | Original Penyu Nusa Dua identity | Exact configured name in both languages; original green/sand editorial design with full-width photography and white light-theme canvas; no reference branding/assets/contacts |
| R02 | Real approved catalog | Only published, verified bilingual programs are listed; unpublished/unknown slugs are inaccessible; no sample seed records |
| R03 | Useful comparison/detail | Combined search/category filters, real facts/inclusions/preparation and meaningful no-results recovery |
| R04 | Responsible viewing | Qualified local rules and approved sources; no handling/feeding, staged releases, guaranteed sightings or sensitive nest coordinates |
| R05 | Real inquiry submission | Working HTML POST, server validation/CSRF/rate limit, durable database record and truthful receipt |
| R06 | Reliable notification | Approved operator receiver; notification failure preserves the inquiry and retryable state; no false delivery claim |
| R07 | Duplicate protection | Repeated identical submission produces one inquiry; changed payload under an old token is rejected |
| R08 | Private receipt/data | Receipt authorized by submitting session, no public record IDs/PII in URLs; privacy/retention and no-store responses |
| R09 | Real navigation | Named Laravel URLs, deep links, Back/Forward and localized 404/recovery; no SPA routing |
| R10 | Accessible mobile/appearance | Full wordmark, keyboard/focus/labels, 44px targets, 320px reflow, both themes with explicit/system preferences and translated-text expansion |
| R11 | Complete en/id localization | Pages, content, notices, errors, accessibility labels, inquiry receipt and operator mail are reviewed in both languages |
| R12 | Conventional MVC | Models own data; controllers coordinate; Blade renders without queries; no duplicate root-level MVC folders |
| R13 | Reproducible requirements | requirements.txt, Composer locks, compatible PHP, database and mail configuration agree |
| R14 | Actual failure handling | Validation, storage, SMTP, expiry and empty/loading/error states reflect real events, not injected reviewer scenarios |
| R15 | Reviewable delivery | PRD, reference limitations, wireframes, templates, workflow and actual verification evidence |

## 2. Design, content and localization direction

Reading this as: a turtle-tourism and conservation website for visitors and education groups, in an editorial coastal-field-guide style, ENERGY 2 / RHYTHM 3 / MOTION 1.

Current direction on 2026-12-09: the owner requested and selected a complete undo of the last white/split-photo redesign. Restore the preceding full-width turtle-photo hero, transparent homepage navigation, editorial content, full-width beach-photo guide band, green footer and optional light/dark theme. Keep the earlier white light-theme page canvas, supplied photo files, icon-only hamburger and floating WhatsApp. Section 15 is withdrawn history, not implementation direction.

Retain ENERGY 2 / RHYTHM 3 / MOTION 1: varied editorial compositions, airy spacing, light system-sans headings, regular readable body copy and restrained native control feedback. Use the 87rem container/fluid gutters and existing text wordmark. Photographic sections use green scrims for readability; ordinary light-theme reading areas remain white. Actual records and supplied imagery remain required; no simulated programs, customer claims or borrowed reference assets.

| Role | Light theme | Dark theme |
|---|---|---|
| Page canvas | `#FFFFFF` | `#11291E` |
| Surface | `#FFFFFF` | `#183428` |
| Primary text | `#233A2F` | `#F0F5EE` |
| Secondary text | `#51665A` | `#B7C9BD` |
| Action / focus | `#14583C` | `#9CD5B0` |
| On-action text | `#FFFFFF` | `#11291E` |
| Divider | `#CFDACF` | `#466251` |
| Sand action accent | `#D6AD52` | `#E2BE71` |
| Deep photographic/footer surface | `#123C2B` | `#123C2B` |
| On-deep text | `#F0F5EE` | `#F0F5EE` |

Fresh restoration contrast calculations pass: primary text on light page 12.23:1, secondary text on light page 6.18:1, light action 8.43:1, primary text on dark page 13.97:1, secondary text on dark page 8.90:1, dark action 9.24:1, deep-surface text 11.13:1 and light sand action 5.83:1. The retained minimum 66% photographic scrim has the previously verified worst-case white-pixel contrast of 4.79:1. Restored desktop/phone photography and full-page screenshots were inspected; both themes, keyboard/focus, short-phone clearance and native navigation pass the fresh browser checks.

Use plain, specific bilingual copy. The following are interface requirements, not fabricated operational promises:

| Purpose | English | Bahasa Indonesia |
|---|---|---|
| Brand | Penyu Nusa Dua | Penyu Nusa Dua |
| Catalog | Visit programs | Program kunjungan |
| Guide | Visitor guide | Panduan pengunjung |
| Primary action | Plan a visit | Rencanakan kunjungan |
| Submit action | Send inquiry | Kirim permintaan kunjungan |
| Receipt after storage | Your inquiry has been received. This does not confirm a booking. | Permintaan kunjungan Anda telah diterima. Ini bukan konfirmasi pemesanan. |
| Storage failure | Your inquiry could not be saved. Please try again. | Permintaan kunjungan Anda belum tersimpan. Silakan coba lagi. |
| Unsent form warning | Changing language will discard the details you have not submitted. | Mengganti bahasa akan menghapus data yang belum Anda kirim. |

No em-dash copy, buzzwords, invented FAQs, fabricated statistics or security/compliance claims. Owner/native-language review applies to both languages. General [NOAA viewing guidance](https://www.fisheries.noaa.gov/topic/marine-life-viewing-guidelines/guidelines-and-distances) does not establish local law. Qualified local review must establish access, lighting, distances, capacity, seasons and welfare/interruption rules.

## 3. Real business flow and inquiry behavior

### Operational workflow
Visitor discovery -> approved program detail/preparation -> real inquiry -> operator feasibility/welfare review -> quotation or alternative -> visitor acceptance -> explicit reservation confirmation -> preparation -> approved weather/welfare change or cancellation.

The website supports actual inquiries and operator notification. It does not claim that storing an inquiry confirms a visit. No deposit, funding allocation, response-time guarantee, refund rule or program price is invented. The operator handles quote/confirmation manually under approved terms; the website does not fabricate later booking states.

### Inquiry fields
- Name and valid email required; phone optional unless the owner provides a reason to require it.
- Published program reference or general inquiry; reject unpublished/invalid references.
- Preferred date optional, positive integer party size and individual/group interest.
- Optional plain-text message with a defined technical length limit.
- Clear privacy notice/acknowledgement; owner approves purpose, legal basis and retention. No marketing consent bundled into service inquiries.

Avoid medical details, identity documents, uploads and payment information. Field lengths prevent abuse without pretending to set wildlife capacity. Date rules use the approved operational timezone; a preferred date remains a request, not availability.

### Server-side submission sequence
1. `StoreInquiryRequest` validates and normalizes allowed fields. Apply CSRF, request-size limits and named rate limiting. The form works without JavaScript.
2. Validate an expiring random per-form submission token bound to the current server session. Store a digest and normalized payload fingerprint with a database uniqueness constraint.
3. Commit the inquiry and its pending notification state. Storage/validation failures never show success; preserve permitted input for correction without logging it.
4. Identical repeat/concurrent requests resolve to the existing committed inquiry and do not send again. Reject changed payload under a reused token; leave a token reusable after a failed save. Prevent double clicks as enhancement, not the only protection.
5. After commit, attempt notification to the configured, verified operator mailbox. User input never controls the recipient or From header; Reply-To uses validated email.
6. Record notification accepted/failed status without rolling back a saved inquiry. SMTP acceptance is not proof of inbox delivery. A crash/timeout may make email acceptance uncertain; retries can duplicate notifications but must not duplicate inquiries.
7. Post/Redirect/Get to a fixed session-authorized receipt page. Its wording reflects actual persisted state, not a client-side success animation. Session expiry does not delete the inquiry.

Receipt URLs contain no public record IDs/contact details. Verify session ownership server-side and send private/no-store responses. An absent/expired receipt session offers a safe return without exposing another inquiry. Do not promise a customer acknowledgement email unless separately implemented and verified.

### Notification recovery
Use Laravel Mail and one small Artisan retry command instead of a queue platform initially. It claims eligible pending/failed notifications atomically, handles stale claims, retries with bounded batches/backoff and a configured attempt limit, and flags exhausted failures for operator follow-up. Include a stable internal inquiry reference for operator deduplication. Avoid concurrent sends; do not promise exactly-once SMTP delivery.

A saved inquiry is the durable source of truth. Diagnostics record internal reference/error category, not names, emails, messages or SMTP secrets. The owner must have an approved process to monitor failures and access/retain/delete inquiry records. Configure scheduling/monitoring before release; no silent dependence on manually noticing log failures.

## 4. Laravel routes and MVC structured paths

Use `/{locale}` named routes constrained to `en|id`; `/` redirects to the configured default `en`. English is the primary website language; Indonesian remains available as an alternate. Keep path segments/slugs locale-neutral. Unsupported locales and unpublished/unknown slugs return 404.

| Method/path | Controller | Purpose |
|---|---|---|
| GET `/{locale}` | `PageController::home` | Home |
| GET `/{locale}/experiences` | `ExperienceController::index` | Approved catalog/filters |
| GET `/{locale}/experiences/{experience:slug}` | `ExperienceController::show` | Published detail |
| GET `/{locale}/visitor-guide` | `PageController::guide` | Approved preparation |
| GET `/{locale}/plan-a-visit` | `InquiryController::create` | Real inquiry form |
| POST `/{locale}/inquiries` | `InquiryController::store` | Validate, persist, notify and redirect |
| GET `/{locale}/inquiries/receipt` | `InquiryController::receipt` | Session-scoped receipt |
| GET `/{locale}/contact` | `PageController::contact` | Verified operator contacts |
| GET `/{locale}/privacy` | `PageController::privacy` | Approved privacy/retention notice |
| GET `/{locale}/terms` | `PageController::terms` | Approved visitor/commercial terms |

Primary navigation: Visit programs, Visitor guide, Plan a visit; wordmark -> Home. Footer links to contact/privacy/terms and existing content only. Generate language links from allowlisted named routes/public slugs and validated catalog filters, never arbitrary return URLs/Referer. No PII in URLs. GETs never send inquiries or change reservations.

All paths are relative to `C:/Users/dewam/Dokumen/Project AI and Website/Website-Penyu`:

| Layer | Folder | Responsibility |
|---|---|---|
| Model | `app/Models/` | Eloquent data, casts and localized content |
| View | `resources/views/` | Blade layouts/components, escaped presentation, no queries |
| Controller | `app/Http/Controllers/` | Coordinate validated requests/model data/views |
| Validation | `app/Http/Requests/` | Server-side inquiry/filter rules at trust boundaries |
| Routing | `routes/` | Named locale-prefixed routes |
| Middleware | `app/Http/Middleware/` | Locale selection before rendering/error messages |

Request path: browser -> route/middleware -> controller -> validated model operation -> Blade response. Keep controllers thin; add no repository/domain/service architecture without a demonstrated need. Do not create duplicate root-level Model/View/Controller folders.

```text
Website-Penyu/
├── Implementation_plan.md
├── requirements.txt
├── composer.json / composer.lock
├── .env.example
├── app/
│   ├── Models/
│   │   ├── Experience.php
│   │   └── Inquiry.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── PageController.php
│   │   │   ├── ExperienceController.php
│   │   │   └── InquiryController.php
│   │   ├── Requests/StoreInquiryRequest.php
│   │   └── Middleware/SetLocale.php
│   ├── Mail/InquiryReceived.php
│   └── Console/Commands/RetryInquiryNotifications.php
├── bootstrap/app.php
├── config/app.php, database.php, session.php, mail.php
├── routes/web.php
├── database/migrations/
│   ├── ..._create_experiences_table.php
│   └── ..._create_inquiries_table.php
├── lang/en/ and lang/id/
│   ├── site.php
│   └── validation.php
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── components/
│   │   ├── navigation.blade.php
│   │   ├── language-switcher.blade.php
│   │   ├── experience-card.blade.php
│   │   ├── fact-row.blade.php
│   │   └── state-panel.blade.php
│   ├── pages/home.blade.php, visitor-guide.blade.php,
│   │   contact.blade.php, privacy.blade.php, terms.blade.php
│   ├── experiences/index.blade.php, show.blade.php
│   ├── inquiries/create.blade.php, receipt.blade.php
│   ├── mail/inquiry-received.blade.php
│   └── errors/404.blade.php, 419.blade.php, 500.blade.php
├── public/index.php, css/penyu.css, js/penyu.js, images/
├── storage/                         (private framework files)
└── tests/
    ├── Feature/LocalizedPagesTest.php, ExperienceCatalogTest.php,
    │   InquirySubmissionTest.php, InquiryReceiptTest.php,
    │   InquiryNotificationTest.php, TranslationParityTest.php
    └── Unit/ExperienceLocalizationTest.php
```

`Experience` stores actual approved bilingual title/summary/outline/facts plus stable slug, category and publication status. No fictional seeders or fabricated sample offerings. Load real content only from owner-approved records; keep incomplete content unpublished. `Inquiry` stores submitted fields, locale/privacy version, submission-token digest/fingerprint, timestamps and notification state. No public inquiry-list endpoint.

Use escaped Blade, model casts, Laravel queries/collections, native validation and Mail. Plain public CSS/JavaScript and `asset()` are sufficient; no React/Vue/Livewire/Tailwind/build dependency is required. Comments explain non-obvious business/security/localization constraints in one line; preserve licensing and real workarounds, avoid banners/narration/vague TODOs.

## 5. requirements.txt and environment contract

`requirements.txt` is a human-readable runtime checklist, **not a pip dependency file**. Composer manifests/lockfiles govern PHP dependencies; optional frontend packages belong in their own manifests. Do not invent package patch versions or use platform-check bypasses.

| Requirement | Purpose/check |
|---|---|
| Compatible PHP >=8.3 | Laravel 13; check the selected interpreter, not incompatible XAMPP |
| Composer 2.x and Laravel 13.x | Resolve supported patched dependencies, preserve composer.lock; `composer check-platform-reqs` |
| Ctype, cURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL, PCRE, PDO, Session, Tokenizer, XML | Official Laravel extensions; verify with selected `php -m` |
| MySQL production database, recommended 8.4 LTS, and PDO MySQL | Real catalog/inquiry storage, backups and least-privilege database credentials |
| PDO SQLite for isolated local tests if used | Test isolation, not a fictional production catalog |
| Approved SMTP transport/operator mailbox | Real Laravel Mail notification; sender/Reply-To and failure monitoring |
| Writable storage/bootstrap cache, private sessions/logs | Framework operation with restricted permissions |
| HTTPS and public/ document root | Protect forms/session/data; do not expose .env/database/storage |
| Compatible PHPUnit/Laravel test tooling | Persistence, security, locale and failure tests |
| Browser/loopback development server | Actual Laravel routes/POST/rendering |
| Node/npm optional | Needed only if a frontend build is later adopted |

Suggested requirements.txt contents:
```text
Penyu Nusa Dua environment requirements
This is a runtime checklist, not a pip package list.

Required:
- PHP >=8.3 compatible with Laravel 13.
- Composer 2.x; Laravel 13.x through composer.json/composer.lock.
- Laravel-required PHP extensions and pdo_mysql.
- A production database with backups and restricted credentials.
- An approved SMTP service, sender and operator receiving address.
- Private writable Laravel storage/bootstrap cache directories.
- Application key, en/id locales, operational timezone and session settings.
- HTTPS, public/ web root, production debug disabled.
- Test tooling and notification retry/monitoring process.

Optional:
- pdo_sqlite for isolated tests/local development.
- Node/npm only if a frontend build is used.

Do not install with pip or ignore Composer platform requirements.
Do not modify the existing XAMPP runtime automatically.
No payment gateway, Redis or queue platform is required initially.
```

`.env.example` describes `APP_NAME="Penyu Nusa Dua"`, `APP_LOCALE=en`, `APP_FALLBACK_LOCALE=en`, owner-approved operational timezone, MySQL connection, private session/cache settings, SMTP configuration, approved operator address and retention/retry settings. Actual keys, credentials, .env, local databases and logs are never committed.

Development/testing uses isolated infrastructure. A configured test transport is confined to testing and does not become a public pretend-send mode. Live sending requires approved recipients/credentials and explicit release/integration-test authorization. Production CSP permits the real same-origin form POST and necessary connections; do not keep a blanket form-dispatch prohibition that disables the website.

## 6. English/Bahasa Indonesia localization

Use native Laravel `lang/en/site.php` and `lang/id/site.php`, matching keys/placeholders for navigation, fields, notices, errors, receipts, mail, accessibility and state labels. Publish framework language resources if needed; Indonesian translations require actual writing/review. No localization package is necessary.

Set locale on every request through `SetLocale` registered in `bootstrap/app.php`. Ensure localized validation/CSRF/error handling uses the selected locale. Render through `__('site...')`, correct HTML `lang`, configured full brand and safely serialized client messages. Required UI key-parity tests must not let English fallback hide missing Indonesian strings.

Store bilingual approved catalog content on the same record. Intentional English field fallback is tested, but incomplete required translations block publication. Format dates/counts using the selected locale; preserve machine dates as ISO values and use the approved operational timezone. Only display approved commercial facts.

Language switching preserves equivalent public pages/slugs/filters. Before discarding unsent inquiry input, warn in the active language and allow cancellation; do not move personal fields into query strings or browser storage. Validation failures preserve allowed old input through protected Laravel session behavior; define session expiry/retention and avoid retaining more than needed.

## 7. Interface/wireframe specification for the actual application

Wireframes and Blade templates are the design foundation of the real website, not a separate simulated application. Use approved content/assets when supplied; do not fill gaps with plausible fictional offerings. Unverified operational content stays unpublished and blocks corresponding release claims.

```text
Home, desktop
[Penyu Nusa Dua]                               [Plan a visit] [Menu]
[Full-width hero: approved photograph when supplied, otherwise deep green]
[Large light-sans headline + visit action + visitor-guide action]
[Editorial heading]                            [Existing introduction]
[Centered program introduction]
[One wide program tile + two half-width tiles, only for three real records]
[Actual smaller record counts or genuine empty state]
[Wildlife-care guidance]                        [Guide/group preparation rows]
[Full-width guide band: approved media when available, otherwise green]
[Dark-green footer: wordmark + visit links + contact/policies]

Home, mobile
[Penyu Nusa Dua]                               [Menu]
[Menu contains real navigation, Language and Theme]
[Full-width image-ready hero, naturally wrapped headline]
[Stacked visit and guide actions]
[Stacked introduction]
[Actual program tiles or genuine empty state]
[Stacked preparation information]
[Guide band and contact action]
[Stacked dark-green footer]
```

| Screen | Desktop/mobile requirement |
|---|---|
| Catalog | Comparable actual fields, filters, genuine empty/no-results recovery |
| Detail | Overview/facts -> approved outline/preparation -> inquiry; no guaranteed availability |
| Guide | Readable approved guidance and sources, not an invented FAQ |
| Inquiry | Program summary, labeled real contact/preferences fields, privacy and actual Send inquiry action |
| Receipt | Actual stored-state wording, booking distinction and safe next action |
| Contact/policies | Verified operator details and reviewed terms/privacy |
| Error | Real validation/storage/expiry failure and useful recovery; no false success |

Keep the full wordmark beside the mobile Menu button, move secondary controls inside the expandable menu, allow word-boundary wrapping and verify 320px/zoom. Use native controls, landmarks, skip link, labels, visible focus, Escape/focus restoration, 44px tap targets and both light/dark themes with guarded saved preferences. Media reserves dimensions; hero media is not lazy-loaded or hidden behind JavaScript.

Remember only the per-viewer theme in guarded `penyu.theme` browser storage. No PII/drafts there. Menu/theme/filter JavaScript is progressive enhancement; the inquiry submits and shows server validation without JavaScript. Processing indicators follow actual submission/network activity and prevent duplicate clicks, not fabricated delays.

## 8. Privacy, security and owner-input templates

Use CSRF protection, validated allowlisted fields, rate limiting, duplicate suppression and database transactions. CSRF and idempotency serve different purposes. Escape inquiry text in views/mail; keep recipients/subjects/senders under application control. No medical/uploads/payment collection in the first release.

Server sessions may temporarily contain CSRF tokens, allowed old input and receipt authorization. Use secure/HttpOnly/SameSite cookies over HTTPS, private/no-store form/receipt responses and reviewed retention. Do not log form bodies, exception payloads, SMTP credentials or PII. Provide an approved access/deletion/backup policy; retention applies to inquiry records and backups, not just the UI.

Include fill-in templates in Implementation_plan.md:
- Actual program: slug/publication status, bilingual content, verified operator/public area, approved duration/season/accessibility, capacity process, inclusions/exclusions, approved price basis, permits/welfare, media/source/approver.
- Fact/media register: evidence, owner, license/consent, bilingual caption/alt, sensitivity, verification and publication permission.
- Inquiry policy: required/minimal fields, service purpose, legal basis/privacy acknowledgement, receiver, session/database/backups retention, access/deletion and escalation.
- Operator handoff: inquiry -> feasibility/welfare -> quote -> acceptance -> confirmation -> preparation -> interruption, each with responsible owner and exception action.
- Notification operations: transport/sender/receiver, retry/backoff/attempt limits, monitoring, exhausted failures and operator deduplication.
- Translation/sign-off: English/Indonesian keys/content, reviewer, requirement/test/evidence and approve/revise/defer.

Missing verified operator contacts, actual program/media records, permits/welfare rules, SMTP credentials, policy/retention, hosting/database/backups or operational timezone are real launch dependencies. They do not justify adding a fake flow. No admin/CMS is presumed; owner must approve how actual content and retained inquiries are managed securely.

## 9. Implementation workflow and approval boundaries

1. **Plan/review materials:** update this plan and, when permitted, create `Implementation_plan.md` and `requirements.txt` with PRD, reference limitations, real-interface wireframes, templates and requirements. Keep applying the no-simulation standing requirement already saved in persistent project memory.
2. **Prerequisites:** obtain explicit authorization for compatible PHP provisioning; preserve XAMPP. Verify extensions/Composer and the chosen database. Gather approved operational content, contact/privacy and mail settings. Missing runtime blocks execution, not completion of the specification.
3. **Authorized implementation:** scaffold Laravel 13 only in the verified project folder; preserve Composer lockfiles and avoid unrelated starter features/home Git operations. Configure isolated development infrastructure.
4. **Real data/MVC:** create Experience/Inquiry migrations/models, named routes, locale middleware, Form Request validation, controllers, Blade components/pages and bilingual catalogs. Import only approved real program records; no sample seeders.
5. **Real inquiry workflow:** working POST, durable record, concurrency-safe token/payload handling, notification status/retry and private PRG receipt. Implement actual recovery, not simulation controls.
6. **Interface/accessibility:** original white/charcoal layouts, real assets/content, both locales and OS-preference variants of the fixed appearance, responsive navigation, no-JS form behavior and safe language-switch warning.
7. **Verification:** run automated tests in isolated infrastructure and browser click-through. Update the review document with actual results, limitations and the full applicable antislop/copywriting report.
8. **Explicit release:** after factual/privacy/welfare/security/hosting approval, configure production database/backup, HTTPS, public/ root, protected secrets, real SMTP and monitoring. Public deployment and live messages require authorization; implementation approval is not a blanket release grant.

Do not force a separate pretend prototype phase before the real application. Payment, live inventory, accounts, dashboards and external integrations remain separate requirements if later requested.

## 10. Verification and quality gates

### Environment/framework
Check the chosen PHP/version/extensions, Composer platform requirements and Laravel 13. Run route listing, view compilation and `php artisan test` as appropriate. Never reset an unverified database. Launch locally on loopback using the `run` skill; no frontend build is required for plain public assets. Remote REA access to client paths/localhost is not assumed.

### Automated coverage
- Approved catalog only; unpublished/unknown slug 404, combined filtering/no-results, bilingual model content/fallback and no GET data mutation.
- Locale routes/default, full brand/titles, translation key/placeholder parity and selected-language validation/CSRF/errors.
- Valid POST persists an actual inquiry; invalid input/unpublished program/privacy acknowledgement does not. Test with JavaScript absent.
- Storage failure never produces a success receipt. Repeated/concurrent identical payloads create one record; changed reused-token payload is rejected.
- SMTP failure preserves the inquiry and retryable state; retry claims/backoff/attempt cap/stale recovery work; notification reference stable. Test doubles belong only in automated tests, never application-facing flows.
- Receipt ownership/session expiry, no public ID/PII exposure, no-store headers, real CSRF enforcement and rate limits.
- Use a separate temporary test database and isolated mail transport; do not send real messages or alter production records while testing.

### Browser/end-to-end coverage
Record each action: navigation, catalog/detail/guide, contact/policies, menu/Escape/focus, theme, language counterpart and unsent-input warning/cancel, native/server validation, real POST on approved isolated infrastructure, persisted receipt, refresh/Back/Forward without duplication, true network/storage error recovery. Authorized mail integration testing separately verifies transport acceptance/failure; do not equate it with inbox delivery.

Check 320/390/768/1440px, 200% zoom, keyboard-only, translated text expansion, both themes with explicit/system preferences and reduced motion, labels/error announcements, media sizing, console and actual contrast. Review logging/session/receipt/storage and notification monitoring against privacy decisions. No performance or compliance score is claimed without evidence.

### Initial dependency verification record (2026-12-08)
- PASS, runtime/dependencies: approved portable PHP 8.4.28 executes successfully with required extensions and PDO MySQL/SQLite. Composer installed 104 packages, including Laravel 13.45.0, created `composer.lock`, and passed all platform checks. No platform requirements were bypassed.
- PASS, automated tests: `php artisan test --compact` completed with **21 tests, 337 assertions**, in 3.49 seconds. Coverage includes inquiry persistence/validation, duplicate protection, private receipts, CSRF/rate limits, notification failure/recovery, retention, publication and localization. Test migrations and mail doubles use isolated infrastructure only.
- PASS, framework checks: Blade templates compiled successfully; `php artisan route:list --except-vendor` displayed 11 application routes.
- PASS, dependency audit: `composer audit --locked` reported no vulnerability advisories; a JSON retry reported no advisories or abandoned packages. The initial Packagist timeout/cache warning did not recur on the retry. This is a point-in-time dependency check, not a complete security assessment.
- PASS, source checks: authored PHP files parsed; Composer manifest validated with an unspecified-license warning, and PHPUnit XML parsed. Frontend JavaScript syntax checking passed.
- PASS, localization checks: 185 interface keys and 13 validation keys have matching English/Indonesian keys and placeholders; automated translation parity and localized page tests passed.
- PASS, source inspection: real named POST/receipt routes, private receipt ownership, approved-publication constraints, native controls, actual policy text inputs and no fictional public programs or simulation controls.
- PASS, scope/architecture: conventional Laravel MVC, English/Indonesian localization, Penyu Nusa Dua branding and the original green design are implemented. No fictional offerings, contacts, credentials, prices, impact statistics or confirmed bookings are presented.
- PARTIAL, interface quality: earlier color-pair calculations and source inspection exist; rendered components and browser interactions are not verified. Automated backend checks do not establish overall UI or production readiness.
- NOT RUN: browser/mobile/keyboard click-through, live SMTP/inbox checks and production validation. No persistent development database setup or separate development/production migrations were performed.

Before delivery of the implemented website, complete the full applicable antislop Hard Gate, Purpose-Gate, Liveliness, Craftsmanship/UI and bilingual copywriting checks. Fix failures and mark unavailable checks as not run.

At the initial dependency-verification stage, persistent database setup and browser verification had not run. Local startup was subsequently repaired, and the 2026-12-09 UI verification is recorded below. Live notifications and public deployment remain unperformed. XAMPP and system PATH were not modified. Owner-approved programs/media, contacts, policies/retention, operational timezone, SMTP, production database/backups and release authorization remain launch prerequisites. Missing inputs do not justify fictional data.

## 11. Initial image-free UI implementation and verification (2026-12-09)

Historical layout-stage record. Section 12 supersedes its pending-photo status and test count after integrating the user-supplied photographs.

The approved green adaptation is implemented in the real Laravel application: full-width image-ready hero, compact native navigation, light system-sans display headings, spacious two-column introduction, separate homepage program-tile presentation, preparation rows, full-width guide band and deep-green footer. No reference assets, dummy catalog records, fonts or dependencies were added.

- PASS: PHP/JavaScript syntax and Blade compilation. The complete Laravel suite passes **23 tests / 422 assertions**, including zero-to-three homepage records, default catalog presentation and missing-media recovery, with fixtures confined to isolated tests.
- PASS: 189 English/Indonesian interface translation leaves and 13 validation keys retain parity.
- PASS: real Chrome checks for both languages/themes at 320/390/768/1440 CSS-pixel widths, with no horizontal overflow or header/hero collision after correcting mobile CTA visibility.
- PASS: keyboard Enter/Space/Tab/Shift+Tab/Escape, menu focus restoration and skip-link focus; native clicks through header and footer wordmarks, desktop CTA, all menu links, both hero actions, both guide-band actions and all six footer links.
- PASS: theme toggles both ways, language switching, real catalog-filter GET, native navigation without JavaScript, forced-colors/reduced-motion layout, and 200% desktop-zoom equivalent reflow (1440 physical pixels / 720 CSS pixels).
- PASS: zero browser JavaScript/console errors during the final click-through. Desktop light/dark and phone screenshots were captured locally and inspected, not published.
- PASS: contrast calculations for body/action/muted text in both themes. Light body 11.42:1, light muted 5.77:1, light action 8.43:1, dark body 13.97:1, dark muted 7.75:1, dark action 9.24:1, deep-surface text 11.13:1, sand action 5.83:1 and dark sand action 6.93:1. The minimum 66% photo scrim gives a calculated 4.79:1 against a worst-case white pixel; actual photography/crops still require inspection after supply.

### Full antislop delivery-gate record

Scope: the implemented image-free layout and currently available controls. Owner photographs, real populated-card browser review and the gated dirty-form language dialog are pending, so no complete photographic or production acceptance is claimed.

#### Hard Gate
- R-02 PASS: new interface text uses ordinary punctuation, without em dashes or generated marketing claims.
- R-03 PASS: the complete 16-combination viewport/theme/locale matrix has no overflow; clicked controls meet 44px minimum height.
- R-17 PASS: the normal local catalog remains data-driven; no invented prices, statistics, rankings or impact figures.
- R-18 PASS: no testimonials, avatars or fictional reviewers were introduced.
- R-23 PASS: owner selected green adaptation and owner-supplied photography; no image/logo asset was created or borrowed.
- R-24 PASS: all new/shared navigation destinations were clicked and resolved to actual localized pages.
- R-25 PASS for current surfaces: calculated contrast exceeds AA for all changed color roles. Actual photo inspection remains pending, with a conservative scrim already implemented.
- R-26 PASS: currently rendered controls navigate, toggle, submit the native catalog GET or change language/theme; no pretend inquiry success.
- R-27 PASS: genuine empty catalog, missing-media fallback and existing validation/error/busy behavior retained. Filter submission was exercised in Chrome; error/submission coverage remains in isolated Laravel tests.
- R-28 PASS: no template FAQ or invented customer questions were added.
- R-32 PASS: native keyboard activation, reverse Tab, Escape, skip link and focus restoration were exercised in Chrome.
- R-33 PASS: source files were changed with Write/Edit; the browser driver reads the UI and captures evidence, never patches application files.
- R-34 PASS: both themes passed both locales and all four widths; dark and light screenshots were inspected.
- R-35 PASS for currently visible controls: full recorded click-through above, plus Blade compilation and the 23-test suite. Photo-dependent/populated cards and gated dirty-form confirmation are not claimed as browser-tested.
- R-36 PASS: no compliance, performance, booking, delivery or credential claim was fabricated.
- R-37 PASS: explicit screenshot direction, owner choices and ENERGY 2 / RHYTHM 3 / MOTION 1 guided implementation.
- R-38 PASS: only actual records render; intentional green surfaces do not imitate photography, and no public fixtures or demo flows exist.
- R-39 PASS: native semantics, document language/title/landmarks, visible labels, pointer/disabled affordances and reduced-motion support retained; new image markup includes alt text.
- R-40 PASS by source inspection: sized media, eager/high-priority HTML hero image, below-fold lazy media and deferred local JavaScript. No Lighthouse/Core Web Vitals score is claimed; actual photo-loading checks await supplied files.

#### Purpose-Gate
- R-01 PASS: forest green preserves identity; sand identifies key actions; image scrims serve readability.
- R-04 PASS: the native Menu's three bars identify navigation; no decorative icon library was introduced.
- R-06 PASS: light system-sans display type implements the selected editorial direction; body/controls retain readable weights.
- R-07 PASS: no decorative grid, dots or stock background texture.
- R-08 PASS: no decorative arrows on actions.
- R-09 PASS: no capsule/eyebrow/status badges.
- R-10 PASS: no glass/backdrop-blur treatment.
- R-12 PASS: no repeated floating-card shadows.
- R-13 PASS: no glow; the sand outline is an actual focus indicator.
- R-14 PASS: homepage tiles compare actual programs, while catalog cards retain their original aligned-facts presentation.
- R-19 PASS: only restrained control feedback, disabled under reduced motion; no scroll-hidden content or animation loops.
- R-22 PASS: no generated illustration or borrowed photography.

#### Liveliness
- PASS: ENERGY 2 / RHYTHM 3 / MOTION 1 are explicit and consistent with the implementation.
- PASS: the hero heading is the opening focal point; no competing stats/badges.
- PASS: section rhythm varies through hero, two-column introduction, centered program heading, preparation rows and full-width band.
- PASS: whitespace separates reading tasks; desktop and phone screenshots were inspected.
- PASS: sand is a limited primary-action/focus accent.
- PASS: green surfaces, light editorial typography and turtle-care content form the repeated identity.
- PASS: the Design Read and owner choices preceded implementation.

#### Craftsmanship and Quality Locks
- C-1 PASS: palette, typography, spacing, media overlays and card variants have stated purposes above.
- C-2 PASS: visible enabled actions were clicked; disabled inquiry collection stays truthful.
- C-3 PASS: sections use existing visit/program/care guidance, not invented packages or filler features.
- C-4 PASS for current content: responsive/theme/keyboard/no-JS/forced-colors checks passed; photo and populated-card browser checks remain pending.
- C-5 PASS: no invented business evidence, customer records or imagery.
- R-05 PASS: mixed editorial compositions replace repeated feature grids; footer groups only real destinations.
- R-11 PASS: modest consistent radii, no pill-shaped page-wide treatment.
- R-15 PASS: actions name actual visit, guide, program or contact destinations.
- R-16 PASS: no AI marketing buzzwords or generic promise headings.
- R-20 PASS: green/sand editorial composition and turtle-care guidance preserve the site's identity without copying the reference brand.
- R-21 PASS: the existing light/dark choice remains functional, tested in both directions.
- R-29 PASS: a restrained green family, neutral paper/surfaces and one sand accent.
- R-30 PASS: user-requested composition was adapted, not another organization's branding, assets or offerings.
- R-31 PASS: one-line reasons for each major visual decision are recorded in the direction and Purpose-Gate sections.

### Code-comment check

PASS: new CSS comments explain editorial/readability/presentation constraints in one line; no decorative banners, workflow narration or empty TODOs. Existing JavaScript privacy and native-submission notes were preserved. Executable menu changes implement the approved UI requirement, not comment-cleanup refactoring.

### Remaining acceptance requirements

At this initial layout stage, supplied photography and photo crop/load checks were pending; Section 12 records the completed photo integration. Normal data must continue to come from approved programs, never from the layout tests. Populated program-tile browser checks and the gated dirty-form language confirmation remain pending. Live SMTP, real outbound mail, production deployment and performance field measurements remain outside this delivery.

## 12. Supplied-photo integration and scoped verification (2026-12-09)

The two existing user-supplied photographs now render independently in the approved green editorial layout. No new assets, dependencies, business records or backend workflows were introduced.

| Placement | Local file | Intrinsic dimensions | Natural ratio | Loading |
|---|---|---|---|---|
| Hero | `public/images/penyu.jpg` | 736 × 416 | 23:13, approximately 16:9 | Eager, high fetch priority |
| Guide band before footer | `public/images/pantai-nuse-dua.webp` | 600 × 400 | 3:2 | Lazy |

### Configuration and proportion handling

- `PENYU_HERO_IMAGE=images/penyu.jpg` and the new independent `PENYU_BANNER_IMAGE=images/pantai-nuse-dua.webp` select the supplied files. Only these media keys and the existing hero-alt keys changed in the private local environment.
- Hero alt: English `Sea turtle swimming underwater`; Indonesian `Penyu berenang di bawah air`. Both translations are required. The banner is decorative and retains `alt=""`.
- The existing view validates local `images/` paths and raster headers with native PHP metadata, then emits the actual intrinsic width/height. Missing, unreadable, non-image or invalid paths use the green fallback independently; a valid banner does not depend on the hero or reuse its photo.
- `object-fit: cover` scales proportionally while cropping edges to the existing section geometry. The phone hero uses `object-position: 67% 50%` to keep the turtle's face in frame; the banner uses `65% 80%` to show more shoreline and curved walkway. Neither source file was stretched, flipped, renamed, resized, permanently cropped or upscaled.
- Source resolution is small for full-width desktop use. Proportional scaling does not recover missing detail; higher-resolution originals would improve sharpness. No HD enhancement is claimed.

### Verification evidence

- PASS: PHP syntax and Blade compilation; **26 Laravel tests / 477 assertions**. Three added media tests cover distinct sources, native dimensions/loading/alt, independent fallback, required hero translations and invalid/non-image paths. Invalid fixtures remain in an isolated temporary filesystem, not normal public assets.
- PASS: both localized homepages and both image URLs return HTTP 200. A fresh final request/log-delta check found zero new Laravel error entries.
- PASS: after focal-position changes, all 16 combinations of en/id, light/dark and 320/390/768/1440px pass isolated Chrome checks for decoded natural dimensions, matching HTML dimensions, distinct image sources, cover fit, reflow and navigation. Desktop and phone hero/banner captures were inspected; the revised phone crop retains the turtle face and the banner shows more of the shoreline/walkway.
- PASS: native keyboard/menu/Escape/focus/skip-link checks; theme toggles, language switch, actual header/hero/banner/footer navigation and catalog GET; no-JavaScript navigation and forced-colors/reduced-motion checks. Zero browser JavaScript/console errors. No inquiry was submitted.
- PASS: final SHA-256 checks match the pre-integration originals: `penyu.jpg` = `9a10cb18e1e5344c9a207f546fd13c832248dcafcef89887cf87dfe315488546`; `pantai-nuse-dua.webp` = `9595151f3ac78efdb6ea095feed1ff0ee8c25b3dda0d4f12af15b782a500e97b`.
- PASS: read-only final checks show 0 experiences and 0 inquiries in the normal local SQLite database. Inquiry collection, notifications, privacy approval and retention enforcement remain disabled. No original photograph or historical log was overwritten.

### Scoped antislop delivery gate

Scope: independent media configuration/rendering, native dimensions, focal crops and their existing text/action surfaces. This is a bounded media edit, not another full redesign or production release.

- R-02 PASS: truthful bilingual hero descriptions use ordinary punctuation; no marketing copy was added.
- R-03 PASS: all 16 fresh locale/theme/width combinations reflow without overflow; proportional cover and native dimensions were verified after crop adjustment.
- R-17 PASS: image dimensions are measured metadata, not invented business statistics; normal catalog/inquiry counts remain zero.
- R-23 PASS: the user supplied and explicitly requested these two photos; no stock, generated photo, logo or avatar was created.
- R-24 PASS: existing header, hero, banner and footer destinations resolve through actual native click-through.
- R-25 PASS: the existing minimum 66% green photo scrim retains the calculated worst-case white-pixel contrast of 4.79:1; actual supplied-photo desktop/phone text surfaces were visually inspected in both themes.
- R-26 PASS: available native controls/links still work over photography; disabled collection is unchanged and no fake submission success is presented.
- R-27 PASS: independent missing/invalid/non-image recovery is covered by passing Laravel tests; genuine empty catalog and existing busy/error behavior remain intact.
- R-32 PASS: native Enter/Space/Tab/Shift+Tab/Escape, skip link and focus restoration pass the fresh browser run.
- R-33 PASS: application changes use source edits, not patching scripts; the ignored CDP utility only observes, drives native controls and captures local evidence.
- R-34 PASS: both shipped themes pass all four widths and both locales with actual decoded photography.
- R-35 PASS: PHP/Blade checks, the 26-test suite, fresh media browser matrix and recorded available-control click-through were completed. Gated dirty-form and populated-program browser checks are not claimed.
- R-36 PASS: no measured performance score, verified license, inbox delivery, booking or production-readiness claim was invented.
- R-37 PASS: the approved editorial direction and ENERGY 2 / RHYTHM 3 / MOTION 1 were retained; the narrow photo plan was approved before implementation.
- R-38 PASS: only the user's real photos and actual database state render; no public fixtures, simulated programs or fabricated receipts were added.
- R-39 PASS: hero alt is localized, banner alt is deliberately empty, intrinsic sizes are emitted and native semantics/focus/reduced-motion behavior are preserved.
- R-40 PASS: actual decode/dimension checks pass; hero is eager/high-priority, banner lazy, section space remains reserved and no new blocking script or external image service was added.
- R-01 PASS: retained green scrims serve text readability rather than decorative effects.
- R-22 PASS: the supplied turtle and beach imagery serves this site's existing conservation/visit content; no unrelated illustration was introduced.
- R-31 PASS: focal changes keep the turtle recognizable and shoreline useful while retaining source proportions.
- Liveliness PASS: the existing 2/3/1 dials, editorial section rhythm and limited sand action accent remain; real subject photography strengthens the identity without new decoration.
- C-1 PASS: each crop/metadata/loading choice has a stated purpose above.
- C-2 PASS: all currently available affected controls passed native click-through; no backend activation was needed.
- C-3 PASS: existing hero/guide content uses relevant supplied photos, with no filler section or invented offering.
- C-4 PASS: both themes/locales/four widths, native keyboard/no-JS behavior and independently invalid media are covered.
- C-5 PASS: source bytes, actual dimensions, database counts and verification results are evidenced; no image-quality or production claim exceeds testing.
- Untouched blocks: prior typography, palette, radius/icon system, section structure and unrelated Quality Locks retain the Section 11 record. Comment hygiene remains unchanged apart from one concise native-media fallback note; no unrelated refactoring.

### Remaining boundaries

Populated program-tile browser acceptance awaits approved real programs. Dirty-form language confirmation remains untested in the live browser while collection is disabled. User-provided use was requested, but publication rights were not independently verified. Live SMTP/outbound mail, retention execution, public deployment and performance field measurements were not performed. Local image integration is complete; it does not authorize production release. Cleanup of the isolated Chrome review instance on loopback port 9237 was attempted but blocked by permission controls, so that instance remains open; no unrelated browser or application process was stopped.

## 13. Icon-only hamburger and WhatsApp chat (2026-12-09)

### Implemented scope

The user approved a top-right hamburger without visible Menu text and a bottom-right floating WhatsApp shortcut, supplied the actual international number and explicitly permitted its private `.env` update. The existing navigation order already placed the menu last; no navigation restructure was needed.

- The menu-name span now uses existing `.sr-only`. Native `details`/`summary`, decorative bars, translations and Escape/focus behavior remain. The centered trigger is 44 × 44px with visible focus and hover/pressed feedback.
- One strict configuration check creates a nullable `whatsapp_url` from `PENYU_WHATSAPP_NUMBER`. Only 8–15 international digits starting with a nonzero digit are accepted. The private local key contains the owner-provided number; `.env.example` deliberately leaves it blank. No contact or country code was guessed.
- The shared layout renders one 56 × 56px circular native anchor only for a valid URL. It uses existing green action colors, right/bottom safe-area offsets, a sized decorative phone/chat SVG, localized accessible name and `target="_blank" rel="noopener noreferrer"`.
- No prefilled message, personal form data in the URL, chat SDK, new dependency, popup conversation, unread badge, online-status claim or recurring animation. App JavaScript and inquiry processing are unchanged.
- On short phones, conditional hero-action clearance prevents overlap with the fixed control. Normal-height phone/desktop compositions and photo focal settings are unchanged. No footer padding was needed: footer-link bounds passed the full matrix.
- The contact page now recognizes a configured WhatsApp link when its other contact fields are absent, instead of incorrectly saying all contact details are unpublished. This small caller adjustment uses the same validated URL/translation and is covered by tests and native click-through.

### Verified results

- PASS: PHP syntax, Blade compilation and **30 Laravel tests / 662 assertions**. Four new tests cover strict configuration including missing/invalid values, isolated environment restoration, seven localized shared pages, external-link attributes/labels, no prefill, genuine missing-contact state and hidden/rightmost native menu naming. No normal records or private environment files are mutated by tests.
- PASS: final isolated Chrome run at 320/390/768/1440px, both locales/themes (16 combinations), plus 390×600/320×568 short phones and 720×450 zoom-equivalent reflow. Menu is 44 × 44px, chat 56 × 56px; menu label is clipped to a 1px accessible span; chat stays within the viewport; no footer-link overlap. After the short-phone clearance fix, hero-action bounds do not overlap chat. Phone/desktop and revised short-phone screenshots were inspected.
- PASS: native Enter/Space/Tab/Shift+Tab/Escape and menu focus return; skip-link focus; theme toggles both directions and language navigation. Existing header/desktop CTA, all three menu destinations, two hero links, two band links, footer wordmark and all six footer links were clicked through. Catalog GET/empty recovery, native no-JavaScript menu/navigation/WhatsApp and forced-colors/reduced-motion checks pass.
- PASS: floating WhatsApp and contact-page links in both languages generated the expected native new-tab requests; floating link also activated with Enter. The parent page stayed unchanged. These probes ran in a disposable context with an unreachable loopback proxy and localhost bypass: no WhatsApp service/account request or message was sent. Native popup targets and the test context were disposed afterward.
- PASS: calculated chat-icon/control contrast is 8.43:1 for light and 9.24:1 for dark. Visible focus uses a contrasting inner/outer treatment; forced-colors styles remain explicit. Existing photo scrims/alt/intrinsic dimensions remain intact and pass fresh decode checks.
- PASS: final home/contact/inquiry HTTP checks return 200 with zero new Laravel error entries during that request delta. Read-only local database checks remain 0 experiences and 0 inquiries. Both original photo hashes still match; inquiry/notification/privacy/retention flags remain disabled.

### Browser-environment caveat

The review browser injected an ad-block script that requests `filtering.adblock360.com`, including in a fresh extension-disabled profile. No such reference exists in application sources. The local proxy blocked its outbound attempts; initial browser checks therefore failed their undifferentiated error assertion. The driver then inspected exception script sources with CDP and classified only sources containing the identified ad-block marker and network entries for that exact host. Unknown/application errors still fail verification.

The final run recorded 240 identified injected-script/network errors separately and **0 application JavaScript/console errors**. This is not a claim that the browser had no errors. No installed browser/security software was removed or modified. Temporary test tabs/contexts were cleaned up; the isolated Chrome processes on 9237/9238 remain running because process-level cleanup was previously permission-blocked. No unrelated Chrome or application process was stopped.

### Scoped antislop delivery gate

- R-02 PASS: only truthful localized chat/new-tab labeling was added; no em dash or generated marketing copy.
- R-03 PASS: 16 viewport/locale/theme combinations and three short/zoom cases pass target sizing/reflow; short-phone action clearance was verified after screenshot review.
- R-23 PASS: the user explicitly requested the functional controls and supplied the real destination; no assumed logo, avatar, photograph or phone number.
- R-24 PASS: existing real navigation destinations remain and pass recorded native click-through.
- R-25 PASS: computed 8.43:1/9.24:1 chat foreground contrast, explicit high-contrast focus/borders and retained photo scrims; both themes/screenshots reviewed.
- R-26 PASS: native menu toggles and real configured external links create new-tab requests; invalid configuration emits no dead control or pretend conversation.
- R-27 PASS: missing/invalid number and honest contact-empty behavior are tested; no fake loading/receipt/submission state was introduced.
- R-32 PASS: keyboard/native-menu/focus tests, Enter chat activation and no-JavaScript WhatsApp action pass.
- R-33 PASS: UI changes use source edits; the ignored CDP driver does not patch application files.
- R-34 PASS: light/dark controls and all localized widths pass the final run.
- R-35 PASS: PHP/Blade/full tests, native element-by-element click-through and screenshot review completed. Injected browser errors are explicitly separated, not claimed absent.
- R-36 PASS: no account-availability, chat-delivery, response-time, performance or production claim was invented.
- R-37 PASS: approved existing green editorial direction and ENERGY 2 / RHYTHM 3 / MOTION 1 retained; placement/number were confirmed before implementation.
- R-38 PASS: owner-provided destination only, no demo chat or public fixtures; local real records remain unchanged.
- R-39 PASS: hidden translated menu name, decorative SVG, real native anchor/summary, new-tab accessible label, pointer/hover/pressed/focus and reduced-motion/forced-colors behavior preserved.
- R-40 PASS: SVG has explicit dimensions, no SDK/blocking script was added, hero/band loading remains sized and verified; no performance score claimed.
- R-01 PASS: existing green action tokens provide hierarchy without adding another decorative palette.
- R-04 PASS: hamburger bars identify navigation and phone/chat mark identifies the requested contact action; no generic decorative icon library.
- R-12 PASS: the inset/outer rings show interaction/focus, not decorative elevation across components.
- R-19 PASS: no pulse or entrance motion; existing reduced-motion feedback rules preserved.
- R-11 PASS: the circular contact target is one deliberate floating control, not page-wide pill treatment.
- R-15 PASS: accessible action specifically names WhatsApp and its new-tab behavior.
- R-16 PASS: no buzzwords or promotional guarantees added.
- R-31 PASS: icon-only sizing preserves native use; safe-area positioning enables contact access; short-phone clearance separates targets; external new-tab/rel treatment protects the existing page.
- Liveliness PASS: existing 2/3/1 dials, editorial rhythm and limited sand accent remain; the small green contact control does not compete with the hero headline.
- C-1 PASS: placement, size, icons, contrast and new-tab choices have stated purposes.
- C-2 PASS: affected native controls passed real activation, with outbound guarded to avoid live contact.
- C-3 PASS: no filler section or invented offering; the contact caller reflects its newly configured real channel.
- C-4 PASS: both locales/themes, mobile/short/zoom-equivalent widths, native keyboard/no-JS and invalid configuration are covered.
- C-5 PASS: actual number supplied by owner, measured targets/contrast and test results; no fabricated status or delivery evidence.
- Comment checklist PASS: two added CSS notes and one fixture note explain real constraints in one line; no narration, empty TODO, decorative banners or unrelated comment refactoring.
- Untouched blocks: photo content/focal settings, typography, general palette, program cards, section structure, backend/privacy/notification workflows and unrelated Quality Locks retain prior records.

### Remaining boundaries

Live WhatsApp account availability, actual chat sending/delivery, physical-device notch/keyboard testing, gated dirty-form browser confirmation, populated real-program cards, SMTP and public deployment are not verified or activated. The supplied number's syntax and native outbound destination were verified, not an operator conversation. Existing photo-resolution and production approval limits remain.

## 14. Light-theme white canvas (2026-12-09, restored current state)

This narrow light-only update is retained after the owner requested a complete undo of the subsequent redesign in Section 15. The full-width photographic layout, green footer and optional dark theme are again current.

The approved change replaces only the base light-theme `--page` token with `#FFFFFF` in `public/css/penyu.css`. Existing body, ordinary header and form-progress surfaces inherit it. Dark-theme overrides, white surface tokens, green/sand actions, photographs, footer, hamburger, WhatsApp, JavaScript, backend and `.env` are unchanged. The canonical palette table above now records white for the light Page role.

### Verification and scoped delivery gate

- R-01 / R-29 / R-31 PASS: white is the owner's requested neutral reading canvas; existing green/sand hierarchy and special photographic/deep-green surfaces are preserved. No new palette or decorative treatment.
- R-25 PASS: computed foreground contrast against white is 12.23:1 for body `#233A2F`, 6.18:1 for muted `#51665A`, and 8.43:1 for green action/link/focus `#14583C`. All exceed AA normal-text requirements. Existing photo scrims and dark colors are unchanged.
- R-03 PASS: 16 locale/theme/width combinations at 320/390/768/1440px and short/zoom-equivalent 390×600/320×568/720×450 checks pass. Menu/chat targets, hero clearance and footer-link bounds remain intact.
- R-23 / R-33 PASS: explicit white color was supplied and approved; one source-token edit, no new asset, patching script or dependency.
- R-26 / R-32 PASS: recorded native keyboard/menu/Escape/focus/skip-link, language/theme toggles, header/hero/banner/footer navigation and catalog GET pass. WhatsApp native/new-tab and no-JavaScript behavior pass under the existing outbound block; no message is sent.
- R-34 PASS: computed light body background is `rgb(255, 255, 255)` throughout the viewport matrix; six ordinary localized pages per language also have white body/header in explicit light mode despite dark OS preference. Explicit/system dark body remains `rgb(17, 41, 30)`, including explicit dark with light OS preference.
- R-35 PASS: final browser checks and phone/desktop screenshot review completed; existing Laravel suite passes **30 tests / 662 assertions**. No new PHP behavior or fixtures were introduced.
- R-36 PASS: no performance/production/account-delivery claim added. The known injected ad-block errors remain separately source-classified; final application JavaScript/console error count is zero, not a claim of zero total browser errors.
- R-37 PASS: approved green editorial direction and ENERGY 2 / RHYTHM 3 / MOTION 1 retained; no redesign.
- R-39 PASS: unchanged semantic controls, hidden menu name, localized chat label, native keyboard operation, focus, forced-colors and reduced-motion checks remain valid on the new canvas.
- R-40 PASS: existing sized/eager hero and lazy banner remain decoded and verified; no script, font or media-loading change.
- C-1 PASS: one shared token is the stated source of the requested reading-canvas color.
- C-2 PASS: currently available controls passed the recorded native click-through.
- C-3 PASS: content/section composition unchanged; no filler introduced.
- C-4 PASS: both themes/locales, all widths, explicit OS-preference overrides and native/no-JavaScript checks pass.
- C-5 PASS: measured contrast, computed backgrounds and actual test counts recorded; no invented business claims.
- Comment checklist N/A: no code comment was added or modified.
- Untouched blocks: imagery/focal settings, typography, footer, general structure, contact destination, all backend/privacy/notification workflows and unrelated Quality Locks retain the prior records.

This was a light-theme canvas change, not forced white in dark mode. No environment, live account/mail, database or deployment operation was performed. The prior browser-injection/cleanup and production-content limitations still apply.

## 15. Withdrawn white/split-photo redesign (2026-12-09, historical)

**Reverted at the owner's request.** The owner chose a complete undo of this redesign, restoring the preceding full-width hero/banner, green footer and theme behavior. The earlier white light-theme page canvas, supplied photos, icon-only hamburger and WhatsApp remain. The results below describe the withdrawn implementation, not the current interface. Current restoration verification: 30 tests / 662 assertions; all 16 locale/theme/width combinations and native click-through pass, with original photo dimensions and theme controls restored. The scoped restoration gate passes; no source photos, environment, normal records or backend workflows changed.

### Cause and owner-confirmed correction

The earlier token-only fix did not meet the visible result requested: the body was white, but opaque hero/banner/footer surfaces, green photo scrims, green text and stored/OS dark-theme rules remained. A fresh localhost CSS request confirmed those rules were still served. Browser caching was not established as the cause.

The owner explicitly selected white copy beside the photo on desktop, copy before the photo on mobile, and an always-white interface with no theme toggle. The withdrawn implementation followed that direction; the owner subsequently requested and selected a complete undo. Do not reapply this historical redesign.

### Implementation and verification evidence

- Shared palette: page/header/footer/reading areas `#FFFFFF`, primary text/ordinary links `#333333`, secondary text `#666666`, structural lines `#DEDEDE`, neutral control fill `#F5F5F5`, control boundary `#888888`. Natural photographs retain their colors; the 56px WhatsApp service control retains its small green accent.
- Hero copy and turtle photo use separate normal-flow containers; desktop is two columns and mobile places copy first. The band uses a separate beach photo and white copy area. Green scrims, gradients, dark reading surfaces and old image-background positioning are removed. Homepage tile captions/fallbacks and footer are white/charcoal; existing real records and catalog variant are preserved.
- Both dark CSS branches and the navigation theme button are removed. JavaScript no longer restores/writes theme preferences or listens to OS theme. The obsolete `pageshow` theme-helper call is removed without changing form, language dialog, menu, busy/duplicate-submit or navigation recovery. Old `penyu.theme` values are ignored; unrelated storage is not cleared. Light-only color-scheme metadata keeps native controls coherent.
- CSS/JavaScript use guarded file-time versions in the shared layout. Fresh HTTP checks confirm both localized pages are 200 and their versioned assets match the actual local bytes. Temporary-public-path missing-media tests still pass, so missing test assets do not raise file-time warnings/500 errors.
- PASS: JS/PHP syntax, Blade compilation and **32 Laravel tests / 701 assertions**. Two added tests check light-only metadata, absent theme control, copy/photo DOM order, safe asset versions and no empty media columns. Earlier localization, inquiry reliability, media and navigation tests pass.
- PASS: 16 locale/OS-preference/width combinations (en/id, OS light/dark, 320/390/768/1440px). Body/header/hero/banner/footer compute to white; primary copy computes to charcoal; no green scrim or theme button; desktop/mobile split order passes. This is testing OS preferences, not claiming two themes ship.
- PASS: fresh/dark/light/invalid saved preferences and obsolete dark HTML attributes cannot change the white appearance. A harmless unrelated storage sentinel survives reload. Ordinary localized content pages also retain white body/header under those conditions.
- PASS: 44px icon-only menu and 56px chat sizing/offsets, no overflow/header collision, footer-link bounds and short-phone hero-action clearance at 390×600/320×568; 720×450 zoom-equivalent reflow. Phone, short-phone and desktop full-page screenshots were captured locally and inspected.
- PASS: native Enter/Space/Tab/Shift+Tab/Escape, focus return and skip-link focus; language switching; header/desktop CTA, all three menu links, both hero actions, both band actions, footer wordmark and six footer links resolve through recorded native clicks. Catalog GET/empty-result recovery, no-JavaScript navigation/WhatsApp and forced-colors/reduced-motion checks pass.
- PASS: a focused lifecycle check exercises the navigation-form `pageshow` recovery after theme-helper removal: busy state clears and status hides with no reference error. The gated inquiry form was not enabled for browser testing.
- PASS: WhatsApp floating/contact links and keyboard activation create the correct native new-tab requests without navigating the parent. The disposable browser context blocks outbound traffic through an unreachable loopback proxy, so no account was contacted or message sent. Temporary popup targets/context were disposed; no unrelated process was stopped.
- PASS: text contrast is 12.63:1 (charcoal/white), 5.74:1 (secondary/white), 11.59:1 (charcoal/control fill), and 8.43:1 (white WhatsApp mark/green). The border-only pairing is 3.25:1 and passes the **non-text 3:1** criterion; the checker’s normal-text warning for that border color is not a failed text pairing.
- PASS: fresh HTTP/asset checks produce zero new Laravel error entries during their delta. Original photo hashes still match. Read-only normal database counts remain 0 experiences and 0 inquiries; privacy/inquiry/notification/retention flags remain disabled. No environment, photo bytes, backend/schema or real records changed.
- Browser caveat: the full run recorded 372 identified injected ad-block errors, separated by actual script-source/host evidence from application defects. The subsequent lifecycle/click-through run recorded 244 of the same identified category. Application JavaScript/console errors were zero in both. No claim of an error-free browser, live account availability or production readiness is made; installed software was not modified.

### Full antislop delivery gate

Scope: the changed white appearance, homepage/header/footer compositions and currently available controls. Populated real-program browser review, gated inquiry/dirty-form controls and physical-device/production checks remain outside the exercised content. Fixture-only coverage is not presented as public data.

#### Hard Gate

- R-02 PASS: ordinary bilingual interface copy retained, without new em dashes or generated promotion; theme labels were removed from the UI rather than replaced with filler.
- R-03 PASS: all 16 viewport/locale/OS combinations and three short/zoom cases pass reflow and native target sizing; desktop/mobile image order and action clearance are asserted.
- R-17 PASS: no invented prices, popularity, impact or customer counts; normal database remains genuinely empty and numbers reported here are measured tests/dimensions.
- R-18 PASS: no testimonials, avatars or fictional reviewers introduced.
- R-23 PASS: owner confirmed always-white/split photography; supplied images reused unchanged, no logo/image asset assumed or generated.
- R-24 PASS: existing real localized destinations remain; all header/menu/hero/band/footer navigation was clicked through.
- R-25 PASS: every changed text role is measured at 5.74:1 or above; control border is 3.25:1 against its fill and focus is charcoal/white. Copy no longer sits on photography.
- R-26 PASS: native menu/language links, catalog GET and guarded real WhatsApp new-tab action work; no theme button remains to become a dead control.
- R-27 PASS: genuine empty/filtered catalog, independent missing/invalid media and existing server validation/error/submission behavior retained; loading/busy navigation recovery was exercised without fake success.
- R-28 PASS: no template FAQ or invented customer questions added.
- R-32 PASS: native keyboard activation/reverse Tab/Escape, skip link and focus return pass; contrast-tested focus remains visible on white.
- R-33 PASS: all UI work uses direct source edits; the ignored CDP utility observes/exercises/captures, never patches application files.
- R-34 PASS: only the owner-approved white appearance ships; both OS preferences/old saved values render it correctly. The old theme control and both theme branches were removed together, not shipped broken.
- R-35 PASS: syntax/build, 32 tests, actual localized browser matrices, recorded native click-through and screenshot inspection completed. Injected browser errors are explicitly separated from application errors.
- R-36 PASS: no account delivery, booking, performance score, compliance, resolution enhancement or production claim invented.
- R-37 PASS: revised direction and both decisive owner choices preceded implementation; ENERGY 2 / RHYTHM 3 / MOTION 1 remain explicit.
- R-38 PASS: only supplied real imagery, actual program data and honest unavailable/empty states; no customer-facing fixtures, staged chat, simulated receipts or fictional offerings.
- R-39 PASS: native named summary/anchors, decorative sized SVG, localized alt/new-tab labels, pointer/hover/pressed/disabled/focus affordances and light document semantics remain. Reduced-motion/forced-colors rules are respected.
- R-40 PASS: hero remains an eager/high-priority HTML image, banner lazy; dimensions/decoded ratios match sources. Local JavaScript stays deferred and versioned; no new third-party load or unmeasured performance figure.

#### Purpose-Gate

- R-01 PASS: white/charcoal is the owner’s requested reading identity; green is limited to the functional WhatsApp service, not a default decorative background.
- R-04 PASS: existing menu bars and phone/chat mark identify real actions; no decorative icon library or emoji added.
- R-06 PASS: retained light system-sans headings and regular body weights express the editorial direction without font downloads.
- R-07 PASS: no grid/dot/pattern texture added to the white canvas.
- R-08 PASS: no decorative arrows added to links/actions.
- R-09 PASS: no capsule/eyebrow/status badge added.
- R-10 PASS: no glass/backdrop-blur treatment introduced.
- R-12 PASS: rings are actual hover/pressed/focus feedback; no page-wide elevation/shadow effect.
- R-13 PASS: no glow or pulsing decoration; visible focus is a deliberate accessibility signal.
- R-14 PASS: existing zero-to-three actual-program layout retains content hierarchy; white captions separate real fields from optional photographs without fake tiles.
- R-19 PASS: only existing short control feedback; no entrance/reveal/loop motion, and reduced-motion cancellation still passes.
- R-22 PASS: the user’s turtle/coast photos serve the specific visit/conservation subject; no unrelated illustration or borrowed scene introduced.

#### Liveliness

- PASS: ENERGY 2 / RHYTHM 3 / MOTION 1 are explicit and consistent with the revised owner-selected visual language.
- PASS: large charcoal hero heading is the first reading focal point; service contact remains a small secondary control.
- PASS: composition varies across hero split, introductory columns, centered real-program section, preparation rows, reversed band split and footer groups.
- PASS: whitespace separates reading/comparison/preparation tasks; inspected phone/desktop captures show usable rhythm rather than leftover boxes.
- PASS: the small green service action is one deliberate functional accent; broad green/gold surfaces are gone.
- PASS: real turtle/coast imagery and light editorial typography repeat the site’s identity; neutral does not mean anonymous filler.
- PASS: revised Design Read and user choices preceded source changes.

#### Craftsmanship and Quality Locks

- C-1 PASS: white copy/photo separation, neutral palette, guarded versions and theme removal have explicit owner/readability/lifecycle reasons.
- C-2 PASS: every currently rendered affected control passed native activation; unavailable inquiry collection remains truthful and disabled.
- C-3 PASS: existing visit/program/welfare content drives the sections; no new filler features, fake packages or social proof.
- C-4 PASS for exercised content: OS/saved-preference variants, locale/width/short/zoom, keyboard/no-JavaScript/forced-colors and invalid-media cases pass. Gated/populated/physical-device cases are not falsely included.
- C-5 PASS: actual image bytes, metadata, records, contrast and verification evidence recorded; no fabricated business fact or account conversation.
- R-05 PASS: mixed editorial compositions and real navigation groups remain; no bento/terminal/pricing/testimonial template introduced.
- R-11 PASS: modest existing radii retained, with one deliberate circular service control rather than page-wide pills.
- R-15 PASS: current actions name actual visits, guide, contact or WhatsApp destinations; no generic marketing CTAs added.
- R-16 PASS: no AI/buzzword claims added.
- R-20 PASS: natural turtle/coastal photography and welfare-focused editorial structure maintain a specific identity within the requested neutral palette.
- R-21 PASS: the owner explicitly chose always white and removal of theme choice; this fixed visual identity is implemented consistently, not an excuse to leave a broken toggle.
- R-29 PASS: neutrals plus one functional green accent; no expanded color palette.
- R-30 PASS: original site identity/content/photos preserved; no reference branding, offerings or clone-specific assets copied.
- R-31 PASS: each major choice has a one-line purpose above: white reading, separate real imagery, soft charcoal, neutral controls, fixed appearance, correct stale-asset delivery and preserved native behavior.

#### UI, human and comment supplements

- UI PASS for scope: deliberate palette/accent, varied rhythm, no default decorative shapes/status/emoji, relevant imagery and no fake fields; real destinations, control states, decode sizing, no blocking SDK and measured results. Dashboard/feed/chart criteria are N/A.
- Human PASS for scope: measured text/non-text contrast, strong focus, 44/56px targets, semantic names, keyboard/no-JavaScript/zoom checks, genuine data states and reduced-motion/forced-colors support. Physical mobile keyboard and gated live form testing are not claimed.
- Comment PASS: the new CSS note states white-copy/natural-photo separation in one line, the media note now describes a truthful content fallback, and theme-only comments vanished with their deleted code. Privacy/POST/dialog notes are preserved; no banners, narration, empty TODO or unrelated refactoring.

### Remaining boundaries

No live WhatsApp delivery/account check, SMTP, retention deletion or deployment. Gated inquiry/dirty-form browser tests, real populated-program browser captures, independent photo-rights verification and physical-device notch/keyboard tests remain pending. Existing source-resolution limits remain; photographs were not enhanced. Isolated process-level cleanup was previously permission-blocked; only disposable test tabs/contexts were cleaned up. No personal browser or installed security software was changed.


