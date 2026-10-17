# Running the Indigo House Blog on a Local Server

This covers testing the **indigohouse-blog** WordPress theme locally before
packaging/deploying `indigohouse-blog.zip` to a real server.

## How it's set up

- `wp-local/` is a full local WordPress install used only for previewing the
  theme. It uses the **SQLite Database Integration** plugin as a drop-in
  (`wp-local/wp-content/db.php`) — there is no MySQL to configure or start.
- The theme files under `wp-local/wp-content/themes/indigohouse-blog/` are
  **symlinks** back to `indigohouse-blog/` (the real theme source, one level
  up). Edit files in `indigohouse-blog/`, not inside `wp-local/` — the
  symlinks make changes show up immediately either way, but the source of
  truth is `indigohouse-blog/`.
- The site was already installed and seeded with sample posts (see
  `wp-local/cli-install.php` and `wp-local/seed-posts.php`). The SQLite
  database file is `wp-local/wp-content/database/.ht.sqlite`.

## 1. Start the server

The site's URL is baked into the database as `http://localhost:8890`
(set during install), so **the server must run on port 8890** — a different
port will cause broken links/assets.

```bash
cd blog/wp-local
php -S localhost:8890
```

Leave this running in a terminal. Open **http://localhost:8890/** in a
browser to see the blog homepage.

## 2. Log into wp-admin (optional, for editing content/settings)

- URL: http://localhost:8890/wp-login.php
- Username: `admin`
- Password: `admin123`

## 3. Everyday theme editing loop

1. Edit PHP/CSS/JS in `blog/indigohouse-blog/` (not the symlinked copy).
2. Refresh the browser — no build step required, it's plain PHP/CSS/JS.
3. Pretty permalinks (e.g. `/night-market-eats/`) work out of the box with
   the built-in PHP server; no `.htaccess` or router script needed.

## 4. Re-seeding or reinstalling from scratch

Only needed if you delete `wp-local/wp-content/database/.ht.sqlite` or start
from a fresh clone without it:

```bash
cd blog/wp-local
php cli-install.php   # creates the site, sets admin/admin123, activates the theme
php seed-posts.php    # adds sample posts/categories for pagination & related-posts testing
```

## 5. Before deploying to a real server

After testing locally, re-zip the theme with the same steps used previously:

```bash
cd blog
rm -f indigohouse-blog.zip
zip -r -X indigohouse-blog.zip indigohouse-blog -x "*.DS_Store"
```

Upload `indigohouse-blog.zip` via WP Admin → Appearance → Themes →
Add New → Upload Theme on the real server. (The local `wp-local/` install,
its database, and seeded posts are dev-only and are not part of the zip.)

## Testing the static site (non-blog pages)

The rest of the site (`index.html`, `index-lo.html`, room pages, etc.) is
plain static HTML/CSS — no server required, but if you want one (e.g. to
avoid `file://` quirks):

```bash
cd "/Users/macbookpro/Documents/Web folder/indigohouse2026"
python3 -m http.server 8080
```

Then open http://localhost:8080/index.html (or any other page) in a browser.
