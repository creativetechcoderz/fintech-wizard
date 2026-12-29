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

## Open — needs the owner
- [x] FTP secrets set; deploy verified (30 Dec 2026).
- [ ] Real author display name + bio (bylines say "Admin").
- [ ] Confirm which mailboxes exist: hello@, editorial@, advertise@ (listed on Contact/Write for Us).
- [ ] About page timeline (2021/2023/2024 claims) and unnamed team cards: confirm or remove.
- [ ] Trash leftover WooCommerce pages (Cart, Checkout, My account, Shop, Refund draft)?
- [ ] Rank Math: "site URL changed — reconnect" notice.
- [ ] Choose an email service for the newsletter (signups are stored under wp-admin → Subscribers).
