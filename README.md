# Indigo House — Website

Static HTML5/CSS3/vanilla-JS site for Indigo House, a boutique heritage hotel in Luang Prabang, Laos. No build step, no framework — every page is a plain `.html` file that can be opened directly or served by any static file host.

## File structure

```
index.html                  Landing page (single-page-app style: Home + Packages "pages" toggled by JS)
index-{lo,ja,ko,th,vi}.html Landing page, translated (fully translated, live)

deluxedouble.html           Room-type detail page
deluxedouble-{lo,ja,ko,th,vi}.html
deluxetwin.html             Room-type detail page
deluxetwin-{lo,ja,ko,th,vi}.html
superiordouble.html         Room-type detail page
superiordouble-{lo,ja,ko,th,vi}.html

rooms.html                  Rooms & Suites overview/hub page (links to the 3 room-type pages above)
rooms-{lo,ja,ko,th,vi}.html placeholder — English content shown until professionally translated

cafe.html                   Café & Bakery page
cafe-{lo,ja,ko,th,vi}.html  placeholder

experiences.html            Experiences & Packages page
experiences-{lo,ja,ko,th,vi}.html  placeholder

gallery.html                Photo gallery page (filterable grid)
gallery-{lo,ja,ko,th,vi}.html  placeholder

contact.html                Location & Contact page (map, NAP, FAQ)
contact-{lo,ja,ko,th,vi}.html  placeholder

terms.html                  Terms page (no per-language variants)

css/main.css                Styles for index.html (the SPA landing page)
css/room.css                Styles for all standalone pages: room-type pages + the 5 new pages
                             (nav, drawer, footer, lang-switcher all live here)
css/pages.css                Additional shared styles for the 5 new pages (hero banners,
                             breadcrumbs, content sections, FAQ accordion, gallery grid, contact
                             map layout, sticky mobile book bar). Always link room.css BEFORE
                             pages.css — pages.css depends on room.css's :root variables and
                             does not redeclare them.

assets/images/               All image assets (JPEG/PNG). No WebP conversions exist yet — see
                             SEO-CHECKLIST.md.

sitemap.xml                  All 54 URLs (9 page types × 6 languages) with hreflang annotations
robots.txt                   Allows all crawling, points to sitemap.xml
site.webmanifest             Web app manifest (uses the existing favicon as its only icon —
                             see SEO-CHECKLIST.md for the proper icon set this needs)

blog/                        A separate WordPress installation (blog.indigohouse.la), linked
                             from every page's nav as "Journal". This is NOT part of the static
                             site and was intentionally left alone — see note below.
```

## Local development

The pages are static, but the contact and package-enquiry forms POST to the
PHP endpoints in `mail/` (`send-contact.php`, `send-enquiry.php`). A static dev
server (Python `http.server`, VS Code Live Server, `npx serve`, …) **cannot run
those**, so it replies to the POST with an HTML `501`, which surfaces as
"Unexpected server response." The form now degrades to the WhatsApp / email
fallback in that case, but to actually test submissions run a PHP server from
the project root:

```bash
npm run dev        # php -S 127.0.0.1:8080  →  open http://localhost:8080
```

(Requires PHP — `brew install php`. On the live host it's already there.) The
form endpoints work as soon as `mail/config.php` has real credentials;
until then they return a clean "being set up" message with a WhatsApp/email
fallback — see the mail config note below.

## Deploying & cache-busting

The live host (Hostinger) sits behind a CDN that caches CSS/JS for 7 days, so
every local `css/*.css` and `js/*.js` link in the HTML carries a version query,
e.g. `css/main.css?v=20261017`. **When you change any CSS or JS, bump the
version** in all pages before deploying (use today's date):

```bash
grep -rl '?v=20261017' --include='*.html' . | grep -v blog/ \
  | xargs sed -i '' 's/?v=20261017/?v=NEWDATE/g'
```

Deploy (Hostinger): commit + push, then hPanel → Websites → Manage →
Advanced → Git → **Deploy** (or enable Auto Deployment via the GitHub webhook).
Hostinger deploys the whole repo into `public_html`; the root `.htaccess`
blocks the source-only files (README, sass/, blog/, package.json…).
`mail/config.php` is not in git — it lives only on the server (copy
`mail/config.example.php` and fill in the secrets). If you change CSS/JS,
also flush hPanel → Performance → CDN cache if the version bump is skipped.

## Site architecture notes

- **No subdirectories per language.** Every language variant is a sibling file with a suffix: `page.html` (English/default), `page-lo.html`, `page-ja.html`, `page-ko.html`, `page-th.html`, `page-vi.html`. This matches the site's existing convention (chosen deliberately over a `/lo/`, `/ja/` folder structure to avoid restructuring already-indexed URLs).
- **6 languages: English, Lao, Japanese, Korean, Thai, Vietnamese.** No Chinese variant exists.
- **`index.html` is a single-page app.** Its own nav/drawer/footer use `onclick="goPage(...)"` / `goAnchor(...)` JS to switch between internal `.page` divs (Home, Packages) without a real page load. The 5 new pages plus all room-type pages are NOT part of this SPA — they're ordinary standalone documents with a normal nav that links to `index.html#section` anchors. `index.html` has a `window.addEventListener('load', ...)` hash handler specifically so deep links like `index.html#rooms` arriving from another page correctly open the right section.
- **The WordPress blog is separate on purpose.** `blog.indigohouse.la` already exists and is linked from every page's nav as "Journal." No competing static blog system was built.

## How to add a real translation to a placeholder page

Each of the 5 new pages (`rooms`, `cafe`, `experiences`, `gallery`, `contact`) currently ships English content on its 5 non-English variants, with:
1. A gold banner right under `<body>` stating the page isn't translated yet (e.g. `[JA] このページはまだ日本語に翻訳されていません...`).
2. `<title>` and meta description prefixed with `[JA]` / `[KO]` / `[LO]` / `[TH]` / `[VI]`.
3. The nav, drawer, and **footer are already fully translated** (reusing the same translated strings already live on the room-type pages) — only the main body content (hero heading, paragraphs, FAQ, cards) is untranslated English.

To finish a translation:
1. Open e.g. `cafe-ja.html`.
2. Delete the gold placeholder banner `<div>` right after `<body>`.
3. Remove the `[JA] ` prefix from `<title>`, the `description`/`og:title`/`og:description`/`twitter:title`/`twitter:description` meta tags, and translate their text.
4. Translate the visible body content between `<!-- NAV -->`'s closing and `<footer>`: hero heading, intro paragraphs, card/FAQ text. Leave all HTML tags, classes, and `href`s untouched — only translate the human-readable text nodes.
5. If a FAQ section exists, its `FAQPage` JSON-LD block (in `<head>`) must be updated to match the translated question/answer text exactly, or removed if you're not confident keeping it in sync — mismatched visible-vs-schema text can trigger a Search Console structured-data warning.
6. Do the same for the other 4 language files.

## How to connect a real booking engine

Every "Book Direct" button/link across the site currently points to:
```
https://live.ipms247.com/booking/book-rooms-288738
```
This is the current live IPMS247 booking engine link — search the codebase for this exact string to find every instance (nav button, mobile drawer, room-type "Reserve" CTAs, footer Partners column, the new pages' CTA bands and sticky mobile book bars). Replace it site-wide if the booking engine ever changes.

## SEO checklist

See [SEO-CHECKLIST.md](SEO-CHECKLIST.md) for what's implemented and what still needs manual follow-up (Search Console, Google Business Profile, real icon assets, review generation, etc).
