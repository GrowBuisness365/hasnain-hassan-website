# Webgrowth – Code Map

A quick "where is what" guide. If you want to change something on the site,
find the item in the tables below and open the linked file. Nothing here needs
to be memorised — just search this file for a keyword (e.g. "menu", "colour",
"SEO title").

---

## 1. How a page is built (the flow)

Every page follows the same 4 steps:

1. The page file (e.g. `frontend/pages/about.php`) sets `$pageKey` and any per-page data.
2. It calls `require dirname(__DIR__, 2) . '/bootstrap.php';`
   - `bootstrap.php` loads the config, the content data, the helper components,
     then renders `<head>` (via `frontend/includes/head.php`) and the header
     (via `frontend/includes/header.php`).
3. The page renders its own body content (usually using `frontend/components/…`).
4. It ends by including `page-footer.php` (which pulls in `frontend/includes/footer.php`).

So: **`bootstrap.php` = the universal "start of page"**, and everything shared
lives under `frontend/includes/` and `frontend/components/`.

### Folder layout at a glance

```
webgrowth-production/
  index.php  bootstrap.php  page-footer.php        root entry points
  not-found.php  subscribe.php  xml-sitemap.php
  .htaccess  vercel.json  robots.txt  MAP.md        config / docs
  frontend/
    pages/        every content page
    components/   reusable page pieces
    includes/     shared building blocks + content data
    assets/       css, fonts, images
  admin/  api/  storage/  supabase/  database/  _backups/
```

Public URLs are **unchanged** — `.htaccess` (XAMPP) and `api/index.php` (Vercel)
serve `frontend/pages/*.php` and `/assets/*` transparently. A request to a
physical path such as `/frontend/pages/about.php` redirects to `/about`.

---

## 2. The pages (`frontend/pages/`)

All public content pages live in **`frontend/pages/`** so they are easy to find. Only the
homepage (`index.php`) and the root-level entry points (`not-found.php`,
`xml-sitemap.php`, `subscribe.php`, `bootstrap.php`, `page-footer.php`) stay in
the project root.

| File | What it is | Public URL |
| --- | --- | --- |
| `index.php` (root) | Homepage | `/` |
| `frontend/pages/about.php` | About page | `/about` |
| `frontend/pages/services.php` | Services listing | `/services` |
| `frontend/pages/service-detail.php` | A single service (`/services/service-<slug>`) | `/services/service-*` |
| `frontend/pages/web-development.php` | Web development hub (`/web-development/<section>`) | `/web-development` |
| `frontend/pages/seo.php` | SEO hub (`/seo/<section>`) | `/seo` |
| `frontend/pages/blog.php` | Blog listing | `/blog` |
| `frontend/pages/blog-detail.php` | A single article (`/blog/<slug>`) | `/blog/*` |
| `frontend/pages/resources.php` | Resources hub (`/resources/resource-<type>`) | `/resources` |
| `frontend/pages/property.php` | Projects listing | `/property` |
| `frontend/pages/property-detail.php` | A single project | `/property/*` |
| `frontend/pages/team.php` / `frontend/pages/team-detail.php` | Team listing / profile | `/team` |
| `frontend/pages/contact.php` | Contact page + form | `/contact` |
| `frontend/pages/faq.php` | FAQ page | `/faq` |
| `frontend/pages/sitemap.php` | Human-readable sitemap page | `/sitemap` |
| `xml-sitemap.php` (root) | Machine sitemap for search engines | `/sitemap.xml` |
| `not-found.php` (root) | 404 page | (error page) |
| `subscribe.php` (root) | Newsletter subscribe endpoint | (form POST) |

The URLs above are produced by the rewrites in `.htaccess` (clean, extensionless
URLs). Old `*.php` and `?slug=` URLs 301-redirect to these. The
`frontend/pages/` directory is never served directly — a request to
`/frontend/pages/about.php` redirects to `/about`.

---

## 3. `frontend/includes/` – shared building blocks

| File | Controls |
| --- | --- |
| `frontend/includes/config.php` | **The single source of truth.** Site name/URL, contact details, mail settings, the footer link lists, and `$seo_pages` (each page's `<title>`, meta description, keywords). Re-branding starts here. |
| `frontend/includes/head.php` | Everything inside `<head>`: title, meta, canonical, Open Graph/Twitter, structured-data hook, and the **stylesheet links**. Also adds the `page-<key>` class to `<body>`. |
| `frontend/includes/header.php` | The top header/logo bar. |
| `frontend/includes/nav.php` | The **main menu** and all its dropdown links (Services, Web Development, SEO, Resources). |
| `frontend/includes/footer.php` | The footer: links, contact block, copyright. |
| `frontend/includes/scripts.php` | All `<script>` tags loaded at the end of the page. |
| `frontend/includes/schema.php` | JSON-LD structured data (Organization, Article, Breadcrumb…). |
| `frontend/includes/data/content.php` | The default site content: services, projects, posts, team, testimonials. |
| `frontend/includes/content-store.php` | Reads overrides from the CMS/Supabase store and applies them to the content above. |
| `frontend/includes/form-security.php` | CSRF token + spam/rate-limit protection for forms. |
| `frontend/includes/contact-handler.php` / `comment-handler.php` / `newsletter.php` | Handle form submissions. |
| `frontend/includes/mailer.php` | Sends email over SMTP. |
| `frontend/includes/search-popup.php` | The site search overlay. |

---

## 4. `frontend/components/` – reusable page pieces

| File | Renders |
| --- | --- |
| `frontend/components/page-title.php` | The hero band + breadcrumb at the top of interior pages (per-page image/title set in its arrays). |
| `frontend/components/cards.php` | The service / project / post / team / testimonial cards. |
| `frontend/components/page-cta.php` | The "call to action" band near the bottom. |
| `frontend/components/contact-form.php` | The contact form markup. |
| `frontend/components/comment-form.php` / `sidebar-widgets.php` / `sidebar-cart.php` | Blog comments + sidebar widgets. |
| `frontend/components/technology-slider.php` | The scrolling technology logos. |
| `frontend/components/seo-website-audit.php` | The SEO audit marketing block. |
| `frontend/components/guide-sections.php` | The shared **Home / About / Services style sections** (process band, benefits, related articles, FAQs) reused on the SEO, Resources and Web Development hubs and their sub pages. A page sets `$guideProcess` / `$guideBenefits` / `$guideRelated` / `$guideFaqs` (usually via its `$…HubGuide` / `$…SectionGuide` arrays) **before** including it; each section renders only when it has content. |

Interior pages include these with:
`<?php include dirname(__DIR__) . '/components/page-title.php'; ?>`

---

## 5. `frontend/assets/` – CSS, fonts, images

```
frontend/assets/
  css/     stylesheets (see below)
  fonts/   icon + web font files
  images/  all images
```

Images are grouped by purpose:

| Folder | Holds |
| --- | --- |
| `frontend/assets/images/hero/` | `.svg` hero illustrations (architecture, code, database…). |
| `frontend/assets/images/resource/` | Photos (`.jpg` / `.webp`) used in content, cards, hero photos. |
| `frontend/assets/images/icons/` | Small UI icons. |
| `frontend/assets/images/clients/`, `gallery/`, `main-slider/` | Misc sections. |

**Hero images rule:** in `frontend/components/page-title.php`, a `.svg` hero is loaded
from `hero/`, anything else (`.jpg`/`.webp`) from `resource/`. Keep new hero
files in the matching folder.

### Stylesheets

Loaded in `frontend/includes/head.php` (readable `.css` sources are served directly —
there are no `*.min.css` duplicates of the site stylesheets anymore):

| File | Purpose |
| --- | --- |
| `bootstrap.css` | Grid utilities. |
| `global.css` | Global base styles (theme colour variables, buttons, forms). |
| `header.css` | **Header & navigation only** (desktop nav, dropdowns, mobile panel). |
| `style.css` | Shared theme styles: base typography, hero/banner, home & editorial sections, ticker, About/Blog/FAQ, contact, motion + responsive breakpoints. |
| `responsive.css` | Extra responsive/mobile rules. |
| **`pages.css`** | **All the per-page styles (one block per page).** |
| `footer.css` | **Footer only** — vendor `.main-footer` styles + the `hassan-footer` theme overrides. |
| `font-awesome.min.css`, `flaticon_palace-icons.min.css` | Icon fonts (lazy-loaded). |

Layout of the theme files: `header.css` = header/nav, `footer.css` = footer, `style.css`
= everything shared, `pages.css` = per-page, `responsive.css` = mobile. Edit the
relevant file directly — the site serves these `.css` sources as-is.

Editing a single page's look: open `frontend/assets/css/pages.css` and search for the
banner comment, e.g. `Page: services.php`. Everything under it is scoped to
`.page-services`, so it can never leak onto other pages. The matching body class
(`page-services`) is added automatically in `frontend/includes/head.php`.

---

## 6. Other folders

| Path | What it is |
| --- | --- |
| `admin/` | The CMS admin UI (separate styling; not part of the public pages). |
| `api/` | Small API endpoint(s). |
| `database/`, `supabase/` | Database schema + migrations for the CMS content store. |
| `_backups/` | **Archived old files** (former `*.backup-*` files, the unused `style.min.test.css`). Blocked from the web by `.htaccess`, and ignored by git + Vercel. Safe to keep, never served. |
| `CMS-SETUP.md`, `SEO-AUDIT.md`, `SEO-IMPLEMENTATION-REPORT.md` | Project documentation. |

---

## 7. "I want to change…" cheat-sheet

| I want to change… | Edit this |
| --- | --- |
| Site name, phone, email, address | `frontend/includes/config.php` (top section) |
| A page's SEO title / description / keywords | `frontend/includes/config.php` → `$seo_pages` |
| The main menu or a dropdown link | `frontend/includes/nav.php` |
| Footer links / copyright | `frontend/includes/footer.php` |
| The hero image/title of an interior page | `frontend/components/page-title.php` |
| The look of ONE page only | `frontend/assets/css/pages.css` (search `Page: <file>`) |
| The look of the header / navigation | `frontend/assets/css/header.css` |
| The look of the footer | `frontend/assets/css/footer.css` |
| The sections on the SEO / Resources / Web Development hubs and sub pages | the page's `$…HubGuide` / `$…SectionGuide` arrays in `frontend/pages/seo.php`, `frontend/pages/resources.php`, `frontend/pages/web-development.php` (+ the shared `frontend/components/guide-sections.php`) |
| A blog post's reading layout (table of contents, related articles) | `frontend/pages/blog-detail.php` + `frontend/assets/css/pages.css` (search `Page: blog-detail.php`) |
| The look of ALL pages | `frontend/assets/css/style.css` (main theme) |
| Default page content (services, posts, team…) | `frontend/includes/data/content.php` |
| Form spam/security rules | `frontend/includes/form-security.php` |
| URL redirects / clean URLs | `.htaccess` |

---

## 8. Local run & deploy (quick notes)

- Local: served by XAMPP at `http://localhost/webgrowth-production`.
- PHP binary: `C:\xampp\php\php.exe` (`php` is not on PATH in PowerShell).
- Syntax-check a file: `C:\xampp\php\php.exe -l path\to\file.php`.
- Deploy: Vercel (see `vercel.json`, `.vercelignore`). `SITE_URL` switches
  automatically based on the `VERCEL` environment variable.
