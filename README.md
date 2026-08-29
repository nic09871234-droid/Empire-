# Prompt Empire — Self-Hosted Prompt Vault

A searchable, categorized prompt library you run on your own hosting.
Visitors browse and search by keyword or category and copy any prompt
with one click. You manage everything — categories, individual
prompts, and bulk CSV import — from a password-protected admin panel.

Ships with 21 sample prompts across 8 categories so the site is fully
browsable the moment it's installed. Replace them with your full
library through **Admin → Import CSV** — no code editing required.

## Requirements

- PHP 8.0 or later, with the `pdo_mysql` extension (standard on
  virtually all shared hosting)
- A MySQL or MariaDB database
- No Composer, no build step, no framework — upload and run

## Install

1. **Upload** the whole folder to your host (e.g. `public_html/` or a
   subfolder if you want it at `yoursite.com/prompts/`).
2. **Create a database** or use one already made — most hosts give
   you one for free.
3. **Import the schema.** In phpMyAdmin, open your database → *Import*
   → choose `database/schema.sql` → Go. From a terminal instead:
   `mysql -u YOUR_USER -p YOUR_DATABASE < database/schema.sql`
   This creates the three tables and loads the 21 sample prompts.
4. **Edit `config.php`** with your database host, name, username, and
   password. Also change `APP_KEY` to any random string of your own.
5. **Visit `setup.php`** on your live site (e.g.
   `yoursite.com/setup.php`). This is the one-time screen where you
   create your admin username and password. It automatically
   redirects to the login page once an account exists, so it's safe
   to leave the file in place — though deleting it afterward is fine
   too, if you'd rather.
6. **Log in at `admin/login.php`** and you're running.

## Loading your full library

Go to **Admin → Import CSV**. The file needs three columns, in any
order — matched by header name, not position:

```
category,title,prompt_text
```

- `category` — reused if the name already exists (case-insensitive
  match), created automatically if it doesn't. Keep spelling
  consistent across the file so you don't end up with near-duplicate
  categories.
- `title` — shown on the card and in search results.
- `prompt_text` — the full prompt. Wrap it in quotes if it contains
  commas or line breaks; a normal spreadsheet export does this for
  you automatically.

A ready-to-copy example is at `sample-import-template.csv`, also
downloadable from the Import screen itself. Save your spreadsheet as
**CSV UTF-8** if your software offers that option, so special
characters survive the round trip. The whole import runs as one
database transaction — if anything goes wrong partway through,
nothing is saved and you can fix the file and try again. Importing
is additive, though: running the same file twice creates duplicate
rows, so import each batch once.

## What's in the box

```
index.php              Homepage — search bar, category filters, prompt grid
search.php              Live-search endpoint used by the homepage (not a page you visit directly)
setup.php               One-time admin account creation
config.php              Your database credentials — edit this first
database/schema.sql      Table structure + the 21 sample prompts
admin/                  Password-protected management panel
  ├─ index.php            Dashboard
  ├─ categories.php        Add, rename, reorder, delete categories
  ├─ prompts.php           Add, edit, delete prompts, with search
  ├─ import.php            Bulk CSV import
  └─ login.php / logout.php
includes/               Shared PHP (db connection, helper functions, layout)
assets/                 CSS and JavaScript
```

## Before you sell or go fully live

- Open `config.php` and set `APP_DEBUG` to `false`. With it `true`,
  a failed database connection prints the raw error message — useful
  while you're setting up, not something to leave on for visitors.
- Pick a real `APP_KEY` value and a real admin password — both ship
  as placeholders you're expected to change.
- The admin panel has no password-recovery flow by design (no email
  sending to configure). Store your admin password somewhere safe;
  recovering it means resetting the row directly in the
  `admin_users` table.

## How search works

Typing in the search box queries `search.php` in the background and
swaps in the results — no page reload. It matches against both the
prompt title and body. If JavaScript is unavailable, pressing Enter
still submits a normal search to `index.php`, so the site works
either way.

## License

Licensed per your Codester purchase terms. See Codester's own
licensing pages for what's covered for personal vs. commercial use
and for resale/redistribution limits.
