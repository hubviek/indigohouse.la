# SEO Checklist — Indigo House

## ✅ Implemented in this build

### New pages & structure
- [x] 5 new SEO landing pages added: `rooms.html`, `cafe.html`, `experiences.html`, `gallery.html`, `contact.html` — each targeting the keyword briefs in the original spec (boutique rooms/elevator, café/bakery, alms giving/Kuang Si Falls, photo gallery, Royal Palace/Hmong market)
- [x] Each new page: single `<h1>`, logical `<h2>`/`<h3>` hierarchy, semantic `<main>`/`<section>`/`<nav>`/`<footer>`
- [x] Breadcrumb navigation on all 5 new pages (visual + `BreadcrumbList` JSON-LD)
- [x] Internal linking between all pages with descriptive anchor text (no "click here")
- [x] All 5 new pages + all 15 of their language-suffixed variants generated (30 files total)

### Multilingual
- [x] 6 languages retained: English, Lao, Japanese, Korean, Thai, Vietnamese (no Chinese — the original spec's language list was reconciled with the site's existing real translations; see conversation history)
- [x] `hreflang` alternates (all 6 languages + `x-default`) on every one of the 5 new pages and their variants
- [x] `<html lang="...">` set correctly per file
- [x] Language switcher present and correct on all 30 new files (self-referencing option marked active, all 6 options link to the right sibling file)
- [x] Nav/drawer/footer chrome on the 25 non-English variants of the new pages reuses the site's existing, already-translated strings (not placeholders) for consistency with the rest of the site
- [x] Body content on the 25 non-English variants is clearly marked as an untranslated placeholder (gold banner + `[XX]` prefix on title/meta) rather than silently showing English or a machine translation — see README.md for how to finish these

### On-page SEO
- [x] Unique `<title>` (< 60 chars) and meta description (< 155 chars) per new page
- [x] Open Graph + Twitter Card tags on every new page
- [x] Self-referencing canonical tag on every page
- [x] Descriptive, keyword-natural alt text on all images (no stuffing)
- [x] Original content, not spun/AI-generic filler: rooms.html (960 words), cafe.html (802 words), experiences.html (1,393 words), contact.html (489 words) — all comfortably over the 500-word target; gallery.html is intentionally lighter since it's a visual page
- [x] FAQ sections with real traveler questions on rooms/cafe/experiences/contact, feeding both visible accordions and `FAQPage` schema

### Structured data (JSON-LD)
- [x] `LodgingBusiness` — already existed on `index.html` (name, address, geo, priceRange, checkin/out, amenities, star rating, `aggregateRating`, `sameAs`); a second, contact-specific `LodgingBusiness` block added to `contact.html`
- [x] `BreadcrumbList` on all 5 new pages
- [x] `FAQPage` on `rooms.html`, `cafe.html`, `experiences.html`, `contact.html` — every visible FAQ answer has a matching schema entry
- [x] `CafeOrCoffeeShop` on `cafe.html`

### Technical SEO
- [x] `sitemap.xml` — all 54 URLs (9 page types × 6 languages) with full hreflang cross-annotation
- [x] `robots.txt` — allows all crawling, points to the sitemap
- [x] `site.webmanifest` created and linked from every page (24 existing + 6 new-page templates)
- [x] `apple-touch-icon` link added to every existing page and every new page
- [x] `loading="lazy"` on all non-hero images across the new pages; hero images use `loading="eager" fetchpriority="high"` to protect LCP
- [x] Font loading already used a non-blocking `media="print" onload="this.media='all'"` swap trick site-wide (unchanged, already good practice)

### Content & trust signals
- [x] NAP (name/address/phone) kept byte-for-byte consistent between `contact.html` and the site-wide footer
- [x] Google Maps embed on `contact.html`
- [x] Repeated "Book Direct" CTAs, including a sticky mobile-only book bar on all 5 new pages
- [x] New, previously-undocumented USP (accessible elevator) surfaced prominently on `rooms.html` since it's a genuine differentiator most old-town competitors can't claim

## ⚠️ Manual next steps (not done in this build — needs a human decision or paid tool)

### Translation
- [ ] **Get the 25 placeholder pages professionally translated.** This is the single biggest open item. See README.md → "How to add a real translation to a placeholder page."

### Images
- [ ] **No WebP versions exist.** All images are `.jpg`/`.png`. Converting hero/above-the-fold images to WebP (with a `.jpg` fallback via `<picture>`) is the highest-leverage remaining Core Web Vitals win, especially for LCP on 4G.
- [ ] **No responsive `srcset`.** Every `<img>` serves one fixed-resolution file to all devices. Add `srcset`/`sizes` at minimum to hero images.
- [ ] **Proper icon set.** `site.webmanifest` and `apple-touch-icon` currently point at the existing `faviconlogo.png` (118×118, not square-safe-area padded). For correct rendering on iOS home-screen / Android splash screens, generate a real icon set (16×16, 32×32, 180×180 apple-touch, 192×192, 512×512 — a maskable variant too) via a tool like realfavicongenerator.net, since this session can't generate new raster art.

### Performance
- [ ] **No CSS/JS minification.** `css/main.css`, `css/room.css`, `css/pages.css`, and inline `<script>` blocks are all unminified. Run them through a minifier (or a build step) before final deploy.
- [ ] **Core Web Vitals have not been measured.** Run PageSpeed Insights / Lighthouse on the live URLs once deployed and confirm LCP < 2.5s, CLS < 0.1, INP < 200ms — this build followed best practices (lazy-loading, non-blocking fonts, no obvious layout-shift traps) but hasn't been benchmarked against real numbers.
- [ ] **WCAG AA contrast has not been formally audited.** Spot-check with a contrast checker, particularly the gold-on-dark (`--aged-gold` on `--deep`) text combinations used throughout.

### Structured data & content
- [ ] **Café opening hours are a placeholder** (`06:30–21:00`) — marked with an HTML comment in `cafe.html`'s `<head>`. Confirm real hours and update.
- [ ] **Airport-to-hotel distance/time on `contact.html` is stated as approximate** ("roughly 10-15 min by tuk-tuk") — confirm and firm up if you want to state it more precisely.
- [ ] Consider adding `Review` schema (individual reviews, not just the `aggregateRating` placeholder already on `index.html`) once you have a feed of real review text you're comfortable marking up.

### Off-page / manual SEO steps
- [ ] **Google Search Console**: verify the domain, submit `sitemap.xml`, request indexing for the 5 new pages once deployed, and monitor the Core Web Vitals + mobile usability reports.
- [ ] **Google Business Profile**: update the listing to mention the new elevator/accessibility, add the café as a listed amenity/service, and make sure the address/phone match the site's NAP exactly (character-for-character, including abbreviations like "Rd" vs "Road" — pick one and use it everywhere, including on the GBP listing).
- [ ] **Review generation**: the site says "400+ verified stays" and a 9.2/10 rating — set up a post-stay review-request flow (email/WhatsApp) pointing guests to Google/TripAdvisor/Booking.com to keep that number growing and keep the `aggregateRating` schema honest.
- [ ] **Blog SEO**: `blog.indigohouse.la` is a separate WordPress install not covered by this session's `sitemap.xml`. If it doesn't already have its own sitemap submitted in Search Console, do that separately.
- [ ] **Backlinks / local citations**: ensure NAP consistency across TripAdvisor, Booking.com, Agoda, and any Laos tourism directories — inconsistent address formatting across platforms is a common local-SEO leak.
