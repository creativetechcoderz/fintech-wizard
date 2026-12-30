# FintechPro — WordPress theme for FintechWizard

Custom WordPress theme for [fintech-wizard.com](https://fintech-wizard.com): dark navy editorial design with gold accents, Playfair Display serif, live ticker and dynamic homepage sections.

- **Version:** 2.3.1
- **Theme folder:** `fintechpro/`
- **License:** GPL v2 or later

## Structure

| Path | Purpose |
|---|---|
| `fintechpro/style.css` | Theme header and all styles |
| `fintechpro/functions.php` | Theme setup, enqueues, includes |
| `fintechpro/front-page.php` | Homepage template |
| `fintechpro/inc/page-builder.php` | Admin page builder |
| `fintechpro/inc/section-renderer.php` | Front-end rendering of builder sections |
| `fintechpro/inc/homepage-metabox.php` | Homepage meta box |
| `fintechpro/inc/reach.php` | Sends newsletter signups to Hostinger Reach when connected |
| `fintechpro/inc/theme-options.php` | Appearance → FintechPro Settings (ticker, social links) |
| `fintechpro/inc/template-tags.php` | Header, footer, ticker and helper tags |
| `fintechpro/inc/market-data.php` | Real crypto prices (CoinGecko, cached) + `/wp-json/fintechpro/v1/prices` |
| `fintechpro/inc/subscribers.php` | Newsletter signups saved to a DB table, **Subscribers** admin page, CSV export |
| `fintechpro/assets/fonts/` | Self-hosted fonts (SIL OFL) |
| `fintechpro/assets/js/main.js` | Front-end scripts |

## Deploy

Pushing changes under `fintechpro/` to `main` uploads the theme to Hostinger over FTP
(`.github/workflows/deploy-theme.yml`). The workflow only adds/overwrites files, never deletes,
and refuses to upload unless the target folder already holds the FintechPro theme.

One-time setup:
1. hPanel → Files → FTP Accounts → create an account whose directory is
   `public_html/wp-content/themes/fintechpro`.
2. GitHub → this repo → Settings → Secrets and variables → Actions → add
   `FTP_HOST` (e.g. `ftp.fintech-wizard.com` or the IP hPanel shows), `FTP_USER`, `FTP_PASSWORD`.
3. Run it: Actions → Deploy theme → Run workflow (or `gh workflow run deploy-theme.yml`).

See [STATUS.md](STATUS.md) for what is live and what is open.

## Install manually

Zip the `fintechpro/` folder and upload it via **Appearance → Themes → Add New → Upload Theme**, or copy it to `wp-content/themes/fintechpro/`.

## Changelog

### 2.5.4
- Rank Math JSON-LD output is post-processed: HTML entities in schema text are decoded (Rank Math encodes them while printing, after its filter).

### 2.5.3
- Schema text is decoded repeatedly, for titles that arrive encoded twice.

### 2.5.2
- Category intros can be several paragraphs with links (wrapper is a `div`, wider, styled links).
- Schema entity decoding runs after Rank Math has built every node, so article headlines no longer show `&amp;`.

### 2.5.1
- Rank Math schema: static pages also get WebSite, Organization and WebPage (AboutPage on /about/, ContactPage on /contact/) nodes; HTML entities in schema names/headlines are decoded.

### 2.5.0 (SEO audit fixes)
- Author archive: H1 is the author's name, with their bio (was a generic "Latest Fintech Intelligence").
- Builder pages without a hero: a first newsletter/CTA section heading is the page's H1 (fixes /newsletter/ having no H1).
- `/page/2/` on the static homepage 301s to the homepage instead of duplicating it.
- Contact Form 7 JS/CSS load only on content that contains a form; comment-reply.js no longer loads (no comment form is rendered).
- Brand spelled "Fintech Wizard" in theme text, matching the site title and schema.

### 2.4.2
- Favicon: FW icons in `assets/img/icons/` (ICO, 32/48/192/512 PNG, Apple touch icon). Used when no Site Icon is set in WordPress, including for `/favicon.ico`.

### 2.4.1
- Footer shows the contact email (default admin@fintech-wizard.com, encoded against spam bots). Change or hide it under Appearance → FintechPro Settings → Contact email.

### 2.4.0
- Newsletter signups are also sent to Hostinger Reach (`inc/reach.php`) when the Reach plugin is connected and its sign-up block is saved in a published page (the theme reads that block's form ID). Signups are still saved in the Subscribers table first.
- Subscribers page shows the Reach link status and a "Send all subscribers to Reach" button.

### 2.3.1
- After a new version is deployed, the theme creates the subscribers table and purges the LiteSpeed cache automatically.
- GitHub Actions FTP deploy.

### 2.3.0
- Ticker and sidebar show **real** crypto prices from CoinGecko (cached 5 min, refreshed in the browser so cached pages stay current); hidden if no data. Hard-coded "LIVE" prices removed.
- Removed unverifiable default claims (500+ articles, 50K readers, 25,000+ subscribers, "since 2019", CFA authors) and the fictional team, history and advertising figures in page-builder templates. Homepage stats now count real posts and topics.
- Newsletter signups are saved (Subscribers admin page, CSV export); hook `fintechpro_newsletter_subscribe` to connect an email service. Honeypot + rate limit on newsletter and contact forms; forms keep working on cached pages.
- Theme schema is skipped when Rank Math / Yoast / AIOSEO / SEOPress is active (no duplicate Article markup); fixed broken logo URL and placeholder social profiles.
- Internal links use trailing slashes (no 301s); empty topic categories hidden from navigation; duplicate topic icons fixed.
- Fixed "Trending" dropping posts saved with Featured unticked; fatal error when a post has no author.
- Articles show an "Updated" date and an author box (from the user's bio); notice in admin when the byline is a generic name like "admin".
- FAQ answers corrected (Sky/MakerDAO, open banking, removed unsourced figures).
- Fonts self-hosted (no Google Fonts request), with preload.
