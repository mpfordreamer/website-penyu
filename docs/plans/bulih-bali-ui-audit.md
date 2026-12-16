# Bulih Bali layout and style revision

Revisi terbaru ada pada [landing page reservasi](reservation-landing-page.md). Homepage menjadi lima section reservasi dengan CTA WhatsApp bersama; daftar temuan audit sebelumnya di bawah tidak dihapus atau dianggap sudah terselesaikan.

Revisi terbaru 14 Desember 2026 ada pada [hero foto penuh dan tema otomatis](full-bleed-hero-system-theme.md): kontrol tema dihapus, tema mengikuti perangkat, dan hero memakai foto close-up penyu dengan pengantar serta dua aksi. Tes Laravel 44/1.275 asersi dan 120 kombinasi browser lulus. Gate otomatis berstatus OFF; daftar temuan audit sebelumnya tetap berlaku sebagai riwayat dan tidak diklaim terselesaikan oleh revisi ini.

Revisi 14 Desember 2026 mengikuti [navigasi responsif dan foto editorial](responsive-navigation-editorial-photos.md). Hamburger kini hanya tampil di bawah 1024px, kontrol bahasa/tema tersedia langsung di desktop, dan galeri memakai kelompok kegiatan. Tes Laravel 42/1.219 asersi, 120 kombinasi browser dan pemeriksaan aksesibilitas lulus. Daftar gate lama di dokumen ini dipertahankan sebagai riwayat audit.

Revisi terbaru mengikuti [rencana palet laut, bayangan foto, dan ikon chat](ocean-palette-photo-chat.md). Palet laut seimbang telah diterapkan dengan bayangan hijau lembut dan ikon chat tiga titik. Pengujian Laravel 42 tes/1.159 asersi serta 100 kombinasi browser lulus. Gate terbaru berstatus OFF karena audit ini sudah ditutup; daftar 38 temuan di bawah merupakan hasil audit sebelumnya dan tetap dipertahankan.

## 1. Summary and goals

Kind: place — a turtle conservation organisation welcoming visitors and supporters.

Improve the five existing Bulih Bali pages without changing the requested reference wording. Acceptance criteria: clear photographic hierarchy, varied readable sections, consistent navigation and contacts, bilingual and theme support, working donation inquiries and contact drafts, and compatible legacy routes.

This document records the implementation and its verification. The earlier content scope remains in [conservation-content.md](conservation-content.md).

## 2. Analysis and technical design

The application uses Laravel 13, Blade, plain CSS and JavaScript. No frontend framework or build pipeline is needed. Public conservation pages share one layout; the older catalog and inquiry flows retain their models and routes.

Design: forest green expresses the conservation identity; warm ivory provides a readable light theme; sand marks the main action. Instrument Serif provides an editorial heading voice, with Instrument Sans for longer paragraphs and controls. Local font files have their OFL licences included. ENERGY 2 / RHYTHM 3 / MOTION 1: varied photographic compositions and quiet hover feedback, one photo-development moment per page, no continuous animation. Hero entrance introduces the title and action; reduced motion and no JavaScript show readable content.

What this repo does: it presents conservation information, gallery photographs and ways to contact Bulih Bali. It also retains a separate catalog and optional private visit inquiries. The audit assumes a modest public information site; production traffic and SMTP were not load-tested.

Concrete audit findings resolved:

1. **Reference photographs were blocked by the security policy.** The image policy now allows the exact reference host while retaining the other restrictions. A response test covers it.
2. **Public contact links disagreed.** Telephone, email and WhatsApp now derive from the public Bulih configuration. Tests verify consistent contact destinations.
3. **The release checker demanded disabled-feature prerequisites.** An information-only release now checks public media and security without querying a database or demanding SMTP. Enabled inquiries and notifications retain their prerequisites.
4. **A catalog search for `0` was ignored.** Explicit empty/null checks preserve the search value. A catalog test verifies it.
5. **Obsolete grid rules squeezed text beside photos.** Mission and primary initiative text now use open vertical lists. Supporting initiatives and testimonials have separate layouts.
6. **The footer action had poor contrast.** Its text now uses dark forest green on sand in both themes.
7. **Small source images were enlarged excessively.** The 980 × 653 hero stays within its native width, the founding image has a smaller frame, and the 600 × 400 beach image is inset in the footer.

## 3. Proposed changes and implemented result

| Files | Implemented result |
|---|---|
| `public/css/penyu.css` | Local fonts, colour tokens, large serif titles, photographic compositions, responsive lists, gallery and footer; legacy form styles retained. |
| `resources/views/pages/*.blade.php` | Home mission/story/statistics/initiatives; About chapters; Donation benefits and testimonials; Contact form and details; Gallery featured photo and grid. |
| `resources/views/layouts/app.blade.php`, shared navigation/banner/photo components | Five-link desktop navigation and retained hamburger, metadata, shared beach footer, accessible linked photos and failure fallback. |
| `public/js/appearance.js`, `public/js/penyu.js` | Early theme/entrance state, safe image fallback, existing menu and email-draft behaviour. |
| `public/assets/taste/` | Selected motion and picture-development modules copied unchanged from the requested skill. |
| `public/images/bulih-hero.avif`, `public/fonts/` | Local source hero and licensed Instrument font files. |
| `config/bulih.php` | Canonical public contact destinations and descriptive bilingual gallery alternatives. |
| Security middleware, release command, catalog controller | Exact image-host policy, feature-aware readiness checks, zero-value filter fix. |
| Feature tests, README, `.gitignore` | Regression checks, current implementation notes and ignored tool output. |

No database schema, public API or payment integration was added.

## 4. Implementation phases

1. **Audit and assets — complete.** Preserve all source content, inspect existing routes and controls, use the actual source dimensions, and add local fonts with licences.
2. **Shared design and five pages — complete.** Implement typography, palette, varied layouts, responsive navigation, photo frames and the shared footer.
3. **Correctness fixes — complete.** Resolve image policy, contacts, release readiness and the catalog edge case. Preserve email drafting and optional legacy collection.
4. **Verification — complete with design-gate findings open.** Laravel checks and comprehensive browser interactions passed. The final skill result is **GATE: OPEN 38 (rounds used up)**; every finding, waiver and warning is recorded below.

## 5. Tests and verification

Completed: `php artisan test --compact`: **42 passed, 1,159 assertions**. The initial release-test teardown failure was corrected by restoring its temporary database setting in `finally`.

Completed: Blade compilation and JavaScript syntax checks. Desktop homepage and first-screen screenshots at 1440, 1024, 820, 768 and 390 pixels were inspected. Review found and corrected the mobile photo/title gap and footer contrast.

The skill's initial consistency check reported 41 failures and 16 warnings. Its layout check exercised 1440 × 900, 1024 × 768, 820 × 1180, 768 × 1024 and 390 × 844. These checks also enforce exact full-screen section heights, a fixed split direction/grid, and kit-specific markup. Those requirements differ from the existing architecture and requested content; their failures are not represented as passes.

Local performance check, one run at each of 1440 and 390 pixels: **0 failures, 5 warnings**, no broken requests, no unused loaded moment modules, no WebGL, and **0.000 measured layout shift**. Warnings cover a busy host, 204 KiB of fonts and two source images larger than their phone frames. Recorded FCP/LCP: 944/944 ms desktop and 532/592 ms phone. These are local CPU measurements with browser-injected resources included, not field performance or production guarantees.

Completed browser checks: all five pages in both languages and themes at 320/390/768/1024/1440px, unique IDs, valid section anchors, headings clear of the header, five-link navigation, menu/Escape/focus restoration, all 15 gallery images decoded, language changes preserving each page, footer links, theme switching, and short/reflow viewports. The actual email-draft destination preserved accented characters, ampersands and newlines; the debugger redirected it to `about:blank` before any email application could open. No message was sent. No application JavaScript errors were found; browser-injected ad-block errors were identified separately.

Completed accessibility checks: keyboard Enter/Space/Tab/Shift+Tab/Escape, skip link, computed text contrast in both languages/themes, native navigation and direct contact/donation links without JavaScript, forced colours and reduced-motion reflow. Refreshed light-theme screenshots of all five pages at 390 and 1440px were captured. The redundant header donation button was subsequently removed to keep one donation destination in the desktop navigation.

Completed final state checks: normal-motion hero entrance and photo-development completion on all five pages at 390/1440px; each footer photograph decoded after scrolling into view. Blocking the gallery image host produced a readable fallback while retaining the original-image link. The final desktop header screenshot confirms that the duplicate donation action is removed. Source images remain visible at rest.

The final skill-gate result is **GATE: OPEN 38 (rounds used up)**, down from 48 initial findings, with five specific waivers and 16 warnings. Source exclamation marks and the reference's 2025 copyright remain as requested. Native menu, skip-link and alternate split layouts are supported by the browser checks above. The final round uses full-screen minimum heights for the desktop mission and founding chapters. Every remaining finding is recorded below. Raw reports and screenshots are in ignored `.tools/` and `.taste-skill/` folders.

## 6. Decisions, assumptions and risks

The user's explicit request to reproduce full reference content takes precedence over skill guidance against copying reference wording and publishing real contacts. Source headings, statistical claims, testimonials, whale text and typos are retained. They were not independently verified. No organisation, testimonial or metric was invented.

Donation opens an email inquiry link. Contact prepares a draft that the visitor reviews and sends in their email application; it never sends or stores a message automatically. Direct links and native navigation remain available without JavaScript. No deployment or live messages were authorised or performed.

The hero is the reference gallery's fifteenth image, downloaded unchanged as an AVIF, 980 × 653 pixels, approximately 133 KiB. Other gallery photographs remain hosted by the reference site, with source credits in the footer. There are no stock stand-ins or newly generated images. External availability and publication rights remain outside this implementation's verification.

The legacy local turtle photo remains a hero fallback; the existing beach photo remains a footer asset. The copied taste modules are unchanged. Source media can be soft when cropped or displayed larger than its natural size; no artificial resolution enhancement was used.

Verdict: the concrete correctness issues identified above are resolved. Browser checks passed; the design gate remains open for 38 findings, recorded individually below. Not checked: live SMTP, payments, production deployment, traffic load, independent source claims or media rights. No dependency was added.

### Final design-gate record

**GATE: OPEN 38 (rounds used up)**

The finish gate is not a pass. The implementation keeps content-driven section heights, an open typography-led statistics band, native details/summary navigation, and varied photographic splits. Its remaining screen/grid constraints are recorded individually below. No checker files were edited and no content was hidden from the checker.

The gate completed 3 rounds. Its checks ran against the local English homepage at 1440/390px, including a 320px overflow walk; broader page, language, theme and state checks are described in section 5.

**Specific waivers**

- `copy-fact` — main#main-content > section.hero.home-hero > div.container.home-hero-copy > h1 "Save The Turtle". Reason: The user explicitly requested the full reference wording, including the source hero title Save The Turtle; the founding date and place remain in the next narrative section.
- `copy-headings` — div.home-mission-layout > div.home-mission-priorities > div.home-mission-priority:nth-of-type(1) > h3 "Global Network". Reason: The user explicitly requested all reference headings unchanged; the flagged Global Network and related initiative headings are source content.
- `copy-buttons` — section.hero.home-hero > div.container.home-hero-copy > div.actions > a.button.btn "Learn More". Reason: The user requested the reference content unchanged. Learn More is its actual hero action and links to the mission section.
- `phone-number` — footer.site-footer.closing > div.container.footer-layout > div.bulih-footer-contact > a:nth-of-type(1) "+6281338585755". Reason: This is the public telephone from the requested reference content, explicitly authorised by the user. Telephone and WhatsApp links derive from the same number.
- `menu-toggle` — details.site-menu > div.menu-content > div.menu-tools > button.theme-toggle "Use light theme". Reason: This button changes the colour theme and is not a menu toggle. Native details/summary exposes the actual menu state; keyboard and Escape behaviour passed browser verification.

**Every open finding**

1. `no-visual` — main#main-content > section.bulih-statistics.home-spacing "Turtles: Keepers of Ocean Balance and Li". no picture, effect or mock in this section; a feature section needs a visual. Checker recommendation: give the section a visual: a UI fragment on a ground, real icons, or a photograph that fits.
2. `section-height` — main#main-content > section.bulih-statistics.home-spacing "Turtles: Keepers of Ocean Balance and Li". the section is 624px tall (0.7 screens), 276px short of one screen (900px): every section after the hero is one screen or two, 2px either way (SR-2). Checker recommendation: set the section to one screen or two (height: calc(var(--h,1) * 100vh), --h 1 or 2) and cut or split its content to fit.
3. `section-height` — footer.site-footer.closing "Let’s Keep Our Oceans Alive Save the Tur". the section is 1079px tall (1.2 screens), 179px over one screen (900px): every section after the hero is one screen or two, 2px either way (SR-2). Checker recommendation: set the section to one screen or two (height: calc(var(--h,1) * 100vh), --h 1 or 2) and cut or split its content to fit.
4. `one-section` — h2#home-initiatives-title "Protecting Turtles and Restoring Oceans". the screen at scroll 2700px (stride 3) shows 276px of section 5 and the heading of section 5 whole and the content of 2 sections, over 24px each beside section 4: a screen shows one section (another may peek 8px, 24px WARN) (SR-4). Checker recommendation: make each section exactly one screen or two, so a screen shows one section and no neighbour peeks.
5. `one-section` — footer.site-footer.closing "Let’s Keep Our Oceans Alive Save the Tur". the screen at scroll 3600px (stride 4) shows 139px of section 6 and the content of 2 sections, over 24px each beside section 5: a screen shows one section (another may peek 8px, 24px WARN) (SR-4). Checker recommendation: make each section exactly one screen or two, so a screen shows one section and no neighbour peeks.
6. `one-heading` — footer.site-footer.closing > div.container.footer-layout > nav > h2.footer-heading "Menu". the section holds 3 h2 headings: one per section, first in its .wrap (SR-5). Checker recommendation: give each section one h2, first in its .wrap, and the hero only its h1.
7. `one-heading` — h2#home-statistics-title "Turtles: Keepers of Ocean Balance and Li". headings of two sections show whole on one screen at 5 of 91 scroll positions (5.5%; at scroll 2000, 2650, 2700, 2750px), here with "Bulih Bali Turtle Conservation N": at most 3% on a desktop (SR-5). Checker recommendation: make the sections one screen tall so their headings sit a screen apart and two never share one.
8. `container-edges` — header.site-header "Bulih Bali Home About Contact Donation G". the nav's content runs 72px from the left and 156px from the right (read from its outermost blocks: no .wrap): 72 and 156px are not one margin (one container, equal margins, 2px either way) (SR-6). Checker recommendation: use one container on every section and the nav (.wrap): one margin left and right, 64-120px on a desktop, 16-24px on a phone.
9. `container-edges` — a.skip-link "Skip to content". a <a> at the top of the page, outside header.nav, main, footer.closing and nav.actionbar (SR-6). Checker recommendation: build the page as header.nav, a main of sections (each one in-flow .wrap plus background layers) and footer.closing.
10. `container-edges` — footer.site-footer.closing > div.container.footer-bottom "Copyright © 2025. All rights reserved. s". a box runs 0-1440px, outside the container lines of section 6 at 72-1368px: full width is for background layers and grounds only (SR-6). Checker recommendation: keep it inside the container lines (.wrap): full width is for background layers and grounds only.
11. `container-edges` — footer.site-footer.closing > div.container.footer-layout > div.bulih-footer-contact > h2.footer-heading "Contact". the h2 starts 891px right of the container's left: every h1 and h2 starts on it, 2px either way (SR-6). Checker recommendation: start the text on the container's left, or on the one split line every split shares.
12. `container-edges` — footer.site-footer.closing > div.container.footer-layout > nav > h2.footer-heading "Menu". the h2 starts 547px right of the container's left: every h1 and h2 starts on it, 2px either way (SR-6). Checker recommendation: start the text on the container's left, or on the one split line every split shares.
13. `container-edges` — main#main-content > section.hero.home-hero > div.hero-photo > img.home-hero-image "Sea turtle swimming over a reef with div". a <img> over half the container wide runs 504-1368px, not on the container's lines at 72-1368px (SR-6). Checker recommendation: run the picture or box from the container's left line to its right line, or put it in a row or a split.
14. `split-pair` — section#more > div.home-mission-layout "Photograph unavailable. Open the origina". the split's left column starts with a picture or a box, not text: text left, the visual right, on every split (SR-8). Checker recommendation: put the text in the left column and the visual in the right, on every split.
15. `split-pair` — footer.site-footer.closing > section.home-visit-band > div.container.home-band-layout "Let’s Keep Our Oceans Alive Save the Tur". the split's columns are off the page's one pair of lines: its right column starts at x 768, the first split's at 824; its right column starts at x 768, on none of the split lines 732 (k=6) (SR-8). Checker recommendation: start every split's right column on one shared line (wrap.left + k x (width + 24) / 12, k 5, 6 or 7; 6 on a place page) and end the left one 24px before it.
16. `split-pair` — main#main-content > section.container.home-spacing:nth-of-type(5) > div.initiative-feature "Hatchery & Nest ProtectionEnsuring safe ". the split's columns are off the page's one pair of lines: its right column starts at x 763, the first split's at 824; its right column starts at x 763, on none of the split lines 732 (k=6) (SR-8). Checker recommendation: start every split's right column on one shared line (wrap.left + k x (width + 24) / 12, k 5, 6 or 7; 6 on a place page) and end the left one 24px before it.
17. `edge-right` — #more figure.photo-frame "Photograph unavailable. Open the". ends at x 737.3; the right line is 1368. Checker recommendation: end it on the .wrap right line.
18. `edge-left` — #more h3 "Global Network". starts at x 823.7; the lines are 72 and the column starts. Checker recommendation: start it on the .wrap left line.
19. `edge-left` — #more p "Connecting conservation efforts ". starts at x 823.7; the lines are 72 and the column starts. Checker recommendation: start it on the .wrap left line.
20. `edge-left` — #more h3 "Protect Cetaceans". starts at x 823.7; the lines are 72 and the column starts. Checker recommendation: start it on the .wrap left line.
21. `edge-left` — #more p "Dedicated to safeguarding sea tu". starts at x 823.7; the lines are 72 and the column starts. Checker recommendation: start it on the .wrap left line.
22. `edge-left` — #more h3 "Solid Community". starts at x 823.7; the lines are 72 and the column starts. Checker recommendation: start it on the .wrap left line.
23. `edge-left` — #more p "A united group committed to pres". starts at x 823.7; the lines are 72 and the column starts. Checker recommendation: start it on the .wrap left line.
24. `edge-left` — section.container.home-intro figure.photo-frame "Photograph unavailable. Open the". starts at x 868; the lines are 72 and the column starts. Checker recommendation: start it on the .wrap left line.
25. `edge-left` — section.container.home-spacing figure.photo-frame "Photograph unavailable. Open the". starts at x 763.2; the lines are 72 and the column starts. Checker recommendation: start it on the .wrap left line.
26. `edge-left` — footer.site-footer.closing div.home-band-photo. starts at x 768; the lines are 72 and the column starts. Checker recommendation: start it on the .wrap left line.
27. `edge-left` — footer.site-footer.closing nav "Menu Home About Contact Donation". starts at x 618.7; the lines are 72 and the column starts. Checker recommendation: start it on the .wrap left line.
28. `edge-left` — footer.site-footer.closing div.bulih-footer-contact "Contact Ped, Kec. Nusa Penida, K". starts at x 962.7; the lines are 72 and the column starts. Checker recommendation: start it on the .wrap left line.
29. `one-sided` — #more section.container.home-mission "Our Mission Protecting Turtles a". its visuals end at x 737.3, short of the right line 1368. Checker recommendation: let the row reach both .wrap edges.
30. `sparse` — section.container.home-intro section.container.home-intro "Bulih Bali Turtle Conservation N". its content fills 48% of its screen; merge it or give it its visual (0.55 is the aim). Checker recommendation: fill the section or make it a screen shorter.
31. `screen-short` — section.bulih-statistics.home-spacing section.bulih-statistics.home-spacing "Turtles: Keepers of Ocean Balanc". 624px tall; one screen under the nav is 900px. Checker recommendation: make the section one full screen (--h: 1, layout-v4.md section 2).
32. `screen-height` — section.bulih-statistics.home-spacing section.bulih-statistics.home-spacing "Turtles: Keepers of Ocean Balanc". 624px, 0.69 screens; a section is exactly one or two (--h). Checker recommendation: make the section exactly one or two screens (--h: 1 or 2).
33. `neighbour` — section.bulih-statistics.home-spacing section.bulih-statistics.home-spacing "Turtles: Keepers of Ocean Balanc". framed, 70px of section.container.home-spacing section.container.home-spacing "Our Initiatives Protecting Turtl" shows. Checker recommendation: keep the next section's heading and picture out of this screen.
34. `screen-height` — section.container.home-spacing section.container.home-spacing "Our Initiatives Protecting Turtl". 1037px, 1.15 screens; a section is exactly one or two (--h). Checker recommendation: make the section exactly one or two screens (--h: 1 or 2).
35. `screen-short` — section.container.home-intro section.container.home-intro "Bulih Bali Turtle Conservation N". 819px tall; one screen under the nav is 844px. Checker recommendation: make the section one full screen (--h: 1, layout-v4.md section 2).
36. `screen-height` — section.container.home-intro section.container.home-intro "Bulih Bali Turtle Conservation N". 819px, 0.97 screens; a section is exactly one or two (--h), or on a phone at least one that its content fills. Checker recommendation: make the section exactly one or two screens (--h: 1 or 2).
37. `neighbour-ground` — section.container.home-intro section.container.home-intro "Bulih Bali Turtle Conservation N". framed, 25px of section.bulih-statistics.home-spacing section.bulih-statistics.home-spacing "Turtles: Keepers of Ocean Balanc"'s ground shows. Checker recommendation: end the ground with the section.
38. `neighbour` — section.container.home-spacing section.container.home-spacing "Our Initiatives Protecting Turtl". framed, 175px of the footer shows. Checker recommendation: keep the next section's heading and picture out of this screen.

**Warnings retained**

- `scroll-reveal` — section#more > div.home-mission-layout > figure.photo-frame > a.m-zoom.mo-pd "Photograph unavailable. Open the origina". starts an animation (1.6 s) the moment it is scrolled into view (an IntersectionObserver) on img (inside a dealt moment's section, [data-moment]: an enter moment is expected on every kind; its still is judged under reduced motion).
- `copy-buttons` — div.container.navigation > div.navigation-actions > details.site-menu > summary "Menu". "Menu" does not start with a verb (book, buy, try, start, get, see...) (and 1 more like it: "donation").
- `copy-actions` — (the page). the main action "Learn More" does not read word for word the same in the closing section.
- `section-gaps` — section#more / main#main-content > section.container.home-intro. 352px between these sections, +43% against the median 247px.
- `section-gaps` — main#main-content > section.container.home-intro / main#main-content > section.bulih-statistics.home-spacing. 351px between these sections, +45% against the median 242px of gaps at a change of ground.
- `section-gaps` — main#main-content > section.container.home-spacing:nth-of-type(5) / footer.site-footer.closing. uneven space at the edge of a band: 143px outside its edge, 78px inside it (the space on either side of a change of ground reads as one gap only when the two match).
- `orphan` — footer.site-footer.closing > div.container.footer-layout > div.bulih-footer-contact > p "Ped, Kec. Nusa Penida, Kabupaten Klungku". its last line holds only "80771".
- `one-screen` — main#main-content > section.bulih-statistics.home-spacing "Turtles: Keepers of Ocean Balance and Li". 1 section is shorter than the screen, so the next one's heading or picture shows with it: "Turtles: Keepers of Ocean Balance and Li" is 624px of the 900px under the nav, and "Protecting Turtles and Restori" shows below it.
- `section-air` — main#main-content > section.container.home-intro "Bulih Bali Turtle Conservation Nusa Peno". the content fills 49.3% of the section's height (444 of 900px): 55% or more (40% WARN) (SR-3).
- `no-visual` — main#main-content > section.container.home-spacing:nth-of-type(5) "Protecting Turtles and Restoring Oceans". pictures, effects and mocks cover 18% of this section; a feature section needs a visual (about 25% or more).
- `button-styles` — a.skip-link "Skip to content". on the phone 2 buttons run the full width of their column, but "Skip to content" is 143px of 390px: one action in two sizes.
- `section-gaps` — main#main-content > section.hero.home-hero / section#more. 186px between these sections, +52% against the median 123px of gaps at a change of ground.
- `photo-set` — main#main-content > section.hero.home-hero > div.hero-photo > img.home-hero-image "bulih-hero.avif". 4 photographs in more than one look: lightness from 0.32 to 0.70; saturation from 0.29 to 0.73; warm and cool photographs mixed (b* -30 to +11); the odd one out is bulih-hero.avif.
- `section-tile` — main#main-content > section.container.home-intro "Bulih Bali Turtle Conservation Nusa Peno". the section is 819px tall (0.97 screens at 390x844), shorter than the screen: its tile (the screen from its top) shows 819px of it and only 25px of the next section's ground ("Turtles: Keepers of Ocean Bala"), none of its content.
- `copy-exclaim` — copy x2: "Save the Turtles, Pro...". 2 lines with an exclamation mark.
- `copy-stale-year` — copy x1: "2025". the copyright line says 2025.

Source exclamation marks and copyright year are preserved at the user’s request. Warnings about the photo moment, native controls, section height and frame sizing are assessed alongside the actual browser checks, rather than counted as passes. No assumed business facts, coined names or stock stand-ins were added. The deployed canonical domain is not configured or verified; production-only canonical tags use the configured HTTPS application URL.
