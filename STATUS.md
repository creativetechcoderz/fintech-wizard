# Fintech Wizard — site status

_Last updated: 30 Dec 2026_

## Theme
| | |
|---|---|
| Theme | FintechPro (`fintechpro/`) |
| Version in repo | 2.3.1 |
| Version live | 2.3.1 (deployed by GitHub Actions on 30 Dec 2026) |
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

## Open — needs the owner
- [x] FTP secrets set; deploy verified (30 Dec 2026).
- [x] Author name + bio; contact email; About page; WooCommerce pages (30 Dec 2026).
- [ ] Rank Math: click "Click here to reconnect" (needs your rankmath.com login).
- [ ] Newsletter email service: connect Hostinger Reach (wp-admin → Hostinger → Reach, needs your Hostinger login). Then export signups from wp-admin → Subscribers (CSV) and import them; afterwards the theme can be wired to send new signups to Reach automatically.
- [ ] Make sure the admin@fintech-wizard.com mailbox exists in Hostinger Email and is checked.
- [ ] Optional: add a photo for admin@fintech-wizard.com at gravatar.com (shows as the author avatar), and add real social links under Appearance → FintechPro Settings.
