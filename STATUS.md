# Fintech Wizard — site status

_Last updated: 30 Dec 2026_

## Theme
| | |
|---|---|
| Theme | FintechPro (`fintechpro/`) |
| Version in repo | 2.5.2 |
| Version live | 2.5.2 (deployed by GitHub Actions on 30 Dec 2026) |
| Deploy | Push to `main` → GitHub Actions uploads `fintechpro/` over FTP (`.github/workflows/deploy-theme.yml`). Skips until the FTP secrets are set. Manual run: `gh workflow run deploy-theme.yml`. Fallback: upload the theme zip in wp-admin. |
| After deploy | Theme detects the new version, creates the subscribers table if needed and purges LiteSpeed automatically. |

## Done on the live site (30 Dec 2026, wp-admin)
- About, Advertise, Write for Us and Contact pages: removed unverifiable figures (reader/subscriber counts, audience breakdown, open rate, "since 2019", "SEO value" promise). Prices on Advertise unchanged.
- Newsletter page: signup section added. Categories page: intro + automatic topic list.
- Posts moved out of "Blog" into AI in Finance (and Banking for the trends post).
- `/open-banking-guide-2025/` → `/open-banking-explained/` (301 redirect by WordPress).
- Deactivated (not deleted): WooCommerce (0 products, 0 orders), Slider Revolution (unused), FintechWizard Setup (one-time plugin).
- LiteSpeed cache purged.

## Done on the live site (30 Dec 2026, second pass)
- Author: display name **Sam K**, short bio, author URL `/author/sam-k/` (old `/author/admin/` 301s there via Rank Math Redirections). All 5 posts now credited to Sam K (3 were under the "Site Admin" account).
- Contact email everywhere is **admin@fintech-wizard.com** (Contact page cards + FAQ, Write for Us). hello@/editorial@/advertise@ removed.
- About page: unverified timeline removed; team section is now one card for Sam K (Founder & Editor); "professionals and researchers" / "expert-led" wording replaced with what is true; CTA no longer claims a "growing global audience".
- WooCommerce leftover pages (Shop, Cart, Checkout, My account, Refund draft) moved to Trash (restorable for 30 days).

## Newsletter → Hostinger Reach (30 Dec 2026)
- Reach **Starter (free trial)** started for fintech-wizard.com: free 12 months, then renews at ₹129/mo (100 contacts, 200 emails/month). Turn off auto-renew in hPanel if you don't want it.
- Workspace "FintechWizard". Sender **`FintechWizard <admin@fintech-wizard.com>`**, sent from the main domain (switched from send.fintech-wizard.com on 30 Dec 2026 with owner approval, so replies land in the admin@ inbox). Root SPF now includes both Hostinger Mail and Reach; MX unchanged. To go back to a subdomain: Reach → Settings → Domain → Set up subdomain.
- WordPress plugin connected. A Reach sign-up block sits in the **Newsletter page's block content** (hidden — the page uses builder sections). **Don't delete it**: the theme reads its form ID to send signups to Reach.
- Theme 2.4.0 sends every signup from the theme's forms to Reach (tags: WordPress, newsletter). Tested end to end with a logged-out signup; test contacts removed. admin@fintech-wizard.com is in Reach as a contact for sending yourself test campaigns.
- Status + "Send all subscribers to Reach" button: wp-admin → Subscribers.

## Maintenance (30 Dec 2026)
- Updated Easy MCP AI plugin (2.9.1) and the default themes. Site Health: no critical issues.
- Deleted (free to reinstall from WordPress.org): WooCommerce plugin (0 products/orders), Twenty Twenty-Three and Twenty Twenty-Four themes. Twenty Twenty-Five kept as fallback.
- Still installed but inactive (owner to decide; inactive plugin code is still reachable on the server, so removing unused ones is safer): plugins Slider Revolution, WPBakery Page Builder, Theme Support, FintechWizard Setup. Unused themes (dynamic, ipsum, 4 old fintech-wizard-* versions) deleted 30 Dec 2026 with owner approval; installed themes are now FintechPro (active) and Twenty Twenty-Five (fallback).

## Favicon (30 Dec 2026)
- Theme 2.4.2 ships the FW icon (gold square, navy FW) and outputs icon + Apple touch icon tags on every page. Verified live.
- `/favicon.ico` copied into `public_html/` via hPanel File Manager; returns 200 image/x-icon.

## SEO audit fixes (ON PAGE CHIKU, 30 Dec 2026)
- Theme 2.5.0–2.5.2: author archive H1 and bio; H1 on builder pages without a hero (/newsletter/); /page/2/ 301s home; CF7 and comment-reply scripts only where needed; full schema graph on static pages (AboutPage, ContactPage); entities decoded in schema.
- Rank Math: knowledge-graph logo and email set; author archives indexed; article SEO titles shortened (Agentic AI, AI in Fintech, Open Banking, Fintech Trends); About title and description; Advertise title.
- Pages: "Fintech Wizard" spelling on About, Contact, Advertise, Write for Us, Newsletter. About copy no longer claims tools or verified experts. Advertise sponsor topics and Write for Us topics list only the 4 categories with articles.
- Categories: plain-English intros with internal links on AI in Finance (renamed "AI in Finance: News & Guides"), Digital Payments, Crypto & Blockchain, Banking & Neobanks.
- Posts: sections after the conclusion moved into the body; duplicate FAQ (AI in Fintech) and duplicate Sources (Agentic AI) merged; old /open-banking-guide-2025/ links point to /open-banking-explained/; new links between the trends, open banking, AI and DeFi guides; link to the empty RegTech category removed.

## Open — needs the owner
- [x] FTP secrets set; deploy verified (30 Dec 2026).
- [x] Author name + bio; contact email; About page; WooCommerce pages (30 Dec 2026).
- [x] Rank Math: stale account link disconnected and the "site URL changed" notice dismissed (30 Dec 2026). Rank Math stays installed; SEO titles, schema, sitemap and redirects keep working without an account. Reconnect later only if you want its account features (Content AI, Search Console analytics).
- [x] Newsletter email service: Hostinger Reach connected and wired (30 Dec 2026).
- [x] Reach brand profile corrected (30 Dec 2026): accurate description (Sam K, sourced explainers, not advice), privacy policy URL set, removed false claims ("domain experts", "25,000 professionals", "reviewed quarterly"). Reach's AI uses this profile when it writes emails.
- [ ] Reach: add a business address (Settings → Brand details → Business); it appears in email footers. Send it to Claude or enter it yourself.
- [x] admin@fintech-wizard.com mailbox exists and is the Reach sender, so newsletter replies reach it (30 Dec 2026).
- [x] admin@fintech-wizard.com shown in the site footer (theme 2.4.1; change under Appearance → FintechPro Settings → Contact email).
- [ ] Delete the leftover `woocommerce-placeholder` image in Media (unused since WooCommerce was removed).
- [ ] Decide whether to delete the inactive plugins: Slider Revolution, WPBakery Page Builder, Theme Support, FintechWizard Setup.
- [ ] Optional: WebP versions of the two heaviest post images (about 700 KB and 513 KB PNGs); unique featured images per post.
- [ ] Optional: add a photo for admin@fintech-wizard.com at gravatar.com (shows as the author avatar), and add real social links under Appearance → FintechPro Settings.
