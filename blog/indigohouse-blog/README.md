# Indigo House Journal — Theme Documentation (v2.0)

Classic WordPress theme for the Indigo House Journal (blog.indigohouse.la).  
Image-led layout: navy `#142B45` + gold `#D9BF8C`, Playfair Display headings, Jost body text (17px / 1.6).

## Home page, top to bottom

1. Header — logo, category menu, **Book direct** button (navy).
2. Intro — site title (H1) and tagline.
3. Featured story — sticky post if set, else the newest post, with image, category, excerpt, read time and **Read the guide**.
4. This week's tip — sand box, edited in the Customizer; hidden when empty.
5. Latest stories — category filter + 3/2/1-column photo cards. While fewer than 7 posts are published, the featured post also appears in the grid so it is never empty.
6. Stay with us — Deluxe Double photo, **Book direct** + **Ask on WhatsApp**.
7. Newsletter — "Get our monthly Luang Prabang letter". Signups are emailed to the hotel and listed under **Tools → Journal setup**.
8. Gallery strip — 4 photos, then the footer.

Single posts: featured image, read time, share links (Facebook, WhatsApp, copy link), a compact Stay with us box, comments, and 3 related posts from the same category.

Rate wording used everywhere: "our direct rate is never higher than a third party's". Never write "always lower".

## Tools → Journal setup (one-time)

1. **Create categories** — Things to do, Food & coffee, Culture, Travel tips, Hotel news, plus a "Journal categories" header menu.
2. **Update title and tagline** — "Indigo House Journal" / "Travel stories from the heart of Luang Prabang".
3. **Turn bold section titles into headings** — preview first, then apply. The original of every changed post is saved as a revision (Edit post → Revisions) so it can be restored.
4. **Newsletter signups** — every address, ready to copy into your mailing list.

---

## Requirements

| Item | Minimum |
|------|---------|
| WordPress | 6.0 |
| PHP | 7.4 |
| Browser support | Last 2 versions of Chrome, Firefox, Safari, Edge |

---

## Installation

### Option A — Upload via Admin (recommended)

1. Locate `indigohouse-blog.zip` in this project folder.
2. In WordPress Admin go to **Appearance → Themes → Add New → Upload Theme**.
3. Choose the zip file and click **Install Now**.
4. Click **Activate**.

### Option B — FTP / SFTP

1. Upload the entire `indigohouse-blog/` folder to `/wp-content/themes/`.
2. Go to **Appearance → Themes** and activate *Indigo House Blog*.

---

## First-Time Setup Checklist

Work through these steps in order after activation.

### 1. Reading Settings

Go to **Settings → Reading**.

- Set **"Blog pages show at most"** to **9** posts per page.  
  This fills the desktop 3-column grid evenly (3 rows) and keeps pagination clean.
- If you have a static front page, make sure a **Posts page** is assigned so WordPress uses `home.php`.

---

### 2. Customizer — Indigo House Settings

Go to **Appearance → Customize → Indigo House Settings**.

#### Site URLs

| Setting | Description | Default |
|---------|-------------|---------|
| Main Site URL | Full URL of the main Indigo House website. Used in nav links and footer. | `https://indigohouse.la` |
| Booking Engine URL | Direct link to the booking engine. Used in all "Book direct" buttons. | `https://live.ipms247.com/booking/book-rooms-288738` |

#### Contact Details

| Setting | Description | Example |
|---------|-------------|---------|
| Phone Number | With country code. Shown in mobile drawer and footer. | `+8562012345678` |
| WhatsApp Number | Digits only (no `+`). Used in `wa.me/` link. Default `8562091222818`. | `8562091222818` |

#### This week's tip / Stay with us / Gallery strip / Newsletter

| Section | Fields |
|---------|--------|
| This week's tip | Heading, tip text (empty = hidden), optional link and link text. Change weekly. |
| Stay with us | Room photo (default: Deluxe Double from indigohouse.la) and its alt text. |
| Gallery strip | 4 photos and their alt text (defaults from indigohouse.la). Upload your own to the Media Library for faster loading. |
| Newsletter | Email address that receives each signup (default `sales@indigohouse.la`). Install **WP Mail SMTP** so these emails are delivered reliably. |

#### Social Links

Enter full URLs for Facebook, Instagram, and YouTube.  
Leave blank to hide the icon. Icons appear in the footer social row.

---

### 3. Custom Logo

Go to **Appearance → Customize → Site Identity → Logo**.

- Recommended size: **220 × 72 px**, transparent PNG.
- If no logo is uploaded, the theme displays the styled text fallback:  
  `INDIGO` in white + `HOUSE` in aged gold (Playfair Display, letter-spacing .28em).

---

### 4. Navigation Menus

Go to **Appearance → Menus**.

#### Primary Navigation (`primary` location)

Shown in the desktop center nav and the mobile drawer.  
Recommended links (external links point to main site anchors):

| Label | URL |
|-------|-----|
| Home | `https://indigohouse.la` |
| Rooms | `https://indigohouse.la/#rooms` |
| Dining | `https://indigohouse.la/#dining` |
| Packages | `https://indigohouse.la/#packages` |
| Journal | `https://blog.indigohouse.la/` *(mark as Current Page)* |
| Reviews | `https://indigohouse.la/#reviews` |
| Location | `https://indigohouse.la/#location` |

Set the **Journal** item as the current page so the gold underline indicator activates.

#### Footer Navigation (`footer` location)

Shown in the footer *Navigate* column. Keep it short — 4–6 links.

---

### 5. Sidebar Widgets

Go to **Appearance → Widgets → Main Sidebar**.

Recommended widget stack:

1. **Text** — short "About the Journal" blurb (optional hotel photo).
2. **Recent Posts** — 5 posts, no dates.
3. **Categories** — styled as gold-tinted pills automatically.
4. **Tag Cloud** — pill cloud, font sizes are normalised by CSS.

The **Ready to Visit?** booking card is hard-coded below all widgets and always appears — no widget needed for it.

---

### 6. Featured / Hero Post

The journal home (`home.php`) shows a large featured story at the top.

- **Sticky post:** Edit any post → check **Stick this post to the front page** to feature it.
- **Default:** the most recently published post.

With 7 or more published posts, the featured post is left out of the grid below (in the query, so pagination stays even). With fewer, it also appears in the grid.

---

### 7. Featured Images

Every post should have a featured image set.

| Image size | Dimensions | Used in |
|------------|------------|---------|
| `indigo-card` | 700 × 438 px (cropped, 16:10) | Post grid cards |
| `indigo-hero` | 1200 × 675 px (cropped) | Featured post, single post hero |

Upload images at least 1200 × 675 px so both sizes are generated cleanly.  
Run **Regenerate Thumbnails** (plugin) after activation to reprocess existing media.

---

### 8. Post Categories & Tags

- Assign **one primary category** per post — it shows as the gold eyebrow label on cards and single posts.
- Use tags freely — they appear at the bottom of single posts and in the tag cloud widget.

---

## Writing for the Theme

### Recommended post structure

```
H1 — set by WordPress (post title field, rendered in the hero)

H2 — major section headings  (Playfair Display, large)
H3 — sub-headings            (Playfair Display, medium)

Blockquote — Playfair Display italic, gold left border — use for pull quotes

<!--nextpage-->  — inserts a page break if the post is very long
```

### Blockquote with attribution

```html
<blockquote>
  The light on the Mekong at dusk is unlike anywhere else on earth.
  <cite>— Guest, February 2024</cite>
</blockquote>
```

### Image alignment classes

| Class | Effect |
|-------|--------|
| `alignleft` | Float left with margin |
| `alignright` | Float right with margin |
| `aligncenter` | Centered block |
| `alignwide` | Breaks slightly outside the reading column |
| `alignfull` | Full viewport width breakout |

---

## Pagination

The theme handles four pagination types automatically:

| Context | Method | Notes |
|---------|--------|-------|
| Blog index / archives | `the_posts_pagination()` | Prev/Newer + numbered pills |
| Blog index — JS active | Load More button | `fetch()` appends cards; `pushState` updates URL |
| Single post with `<!--nextpage-->` | `wp_link_pages()` | Numbered gold-border squares |
| Comments | `the_comments_pagination()` | Smaller 32 px pills |

**Load More progressive enhancement:** When JavaScript is enabled, the native numbered pagination is replaced by a "Load More Stories" button. If JS fails or is disabled, the numbered pagination is the no-JS fallback — SEO and accessibility are unaffected.

---

## Customizer — Advanced Color Overrides

The theme uses CSS custom properties. To override any colour without editing theme files, add a rule in **Appearance → Customize → Additional CSS**:

```css
:root {
  --aged-gold: #c4a060;   /* warmer gold */
  --parchment: #faf7f2;   /* lighter background */
}
```

Full token list is at the top of `style.css` under `/* 1. DESIGN TOKENS */`.

---

## Translation

The theme is fully translation-ready.

- Text domain: `indigohouse-blog`
- POT file: `languages/indigohouse-blog.pot`

To add a language:

1. Open the POT file in [Poedit](https://poedit.net/).
2. Create a new translation, save as `indigohouse-blog-lo_LA.po` (for Lao).
3. Compile to `indigohouse-blog-lo_LA.mo`.
4. Upload both files to `wp-content/themes/indigohouse-blog/languages/`.
5. Set **Settings → General → Site Language** to match.

---

## Performance Notes

- Google Fonts are loaded with `font-display: swap` and a `preconnect` hint — no render-blocking.
- `main.js` is enqueued with `defer` — never blocks the parser.
- Featured hero image uses `fetchpriority="high"` and `loading="eager"`; all other images use `loading="lazy"`.
- All image containers use `aspect-ratio` so there is zero Cumulative Layout Shift (CLS).
- No jQuery, no external JS libraries.

---

## File Reference

```
indigohouse-blog/
├── style.css                 All CSS (design tokens → responsive breakpoints)
├── functions.php             Theme setup entry point
├── index.php                 WordPress fallback template
├── home.php                  Journal home (intro, featured, tip, grid, stay, newsletter, gallery)
├── single.php                Single post (hero, content, share, stay box, author, comments, related)
├── page.php                  Static pages
├── archive.php               Category / tag / date / author archives
├── search.php                Search results
├── 404.php                   Error page
├── header.php                Fixed nav + mobile drawer
├── footer.php                4-column dark footer
├── sidebar.php               Dynamic widgets + booking card
├── searchform.php            Accessible search form
├── comments.php              Comments list, pagination, reply form
├── template-parts/
│   ├── content.php           Story card used in all grids (H3 title, read time)
│   ├── content-single.php    Full article body (used in single.php)
│   ├── content-none.php      Empty-state message
│   ├── posts-grid.php        Grid + pagination
│   ├── category-filter.php   Filter buttons above the home grid
│   ├── weekly-tip.php        This week's tip box
│   ├── stay-with-us.php      Room photo + Book direct / WhatsApp (full and compact)
│   ├── newsletter.php        Monthly letter signup form
│   ├── gallery-strip.php     4-photo strip above the footer
│   ├── share-links.php       Facebook / WhatsApp / copy link
│   ├── related-posts.php     3 related posts (same category first)
│   └── featured-hero.php     Standalone featured post partial (unused)
├── inc/
│   ├── journal.php           Helpers, home query, newsletter signup handler
│   ├── admin-tools.php       Tools → Journal setup page
│   ├── customizer.php        All Customizer panels / settings / controls
│   ├── template-tags.php     indigo_reading_time(), indigo_posted_on(),
│   │                         indigo_category_eyebrow(), indigo_post_thumbnail(),
│   │                         indigo_posts_pagination()
│   └── enqueue.php           Google Fonts, style.css, main.js, wp_localize_script
├── js/
│   └── main.js               Nav, drawer, reveal, Load more, category filter, copy link
├── languages/
│   └── indigohouse-blog.pot  Translation template
└── screenshot.png            Theme preview (1200 × 900 px)
```

---

## Support

Theme built for Indigo House, Luang Prabang.  
Main site: [https://indigohouse.la](https://indigohouse.la)
