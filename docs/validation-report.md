# APES CIC validation report

- Validation date: `2026-12-30`
- Release: `v4.2.0` (version files stay `4.1.4` until the final release commit)
- Preview: `https://apes-cic-website.test`

## Automated and scripted checks

- PHP lint of tracked `.php` files with `herd php -l`
- `herd php scripts/check-site.php`
- `powershell -NoProfile -ExecutionPolicy Bypass -File scripts\validate-public-site.ps1`
- Optional static export: `powershell -NoProfile -ExecutionPolicy Bypass -File scripts\export-static-site.ps1` to `dist/static-export` (never deployed)

## Results

- PHP lint passed with no syntax errors.
- Site checks passed for VERSION alignment, sitemap, contact ticket link, retained phones, both MyAPES email-switch states, and the default OFF switch.
- Public-site validation passed against `https://apes-cic-website.test`, including `/contact-centre` and `/contact-centre/` 301 redirects to `/contact/`.
- Optional static export wrote 40 routes and did not write `/contact-centre/`.
- Combined browser QA used Cursor's built-in browser at `https://apes-cic-website.test`.

## Combined release checks

- `/contact/` shows the MyAPES form, live chat, the ticket link and the three retained phone numbers.
- Sitemap lists `/contact/` and not `/contact-centre/`.
- `/24-7-services/` still includes Open contact centre, WhatsApp and the retained emergency numbers.
- Footer keeps 01744 374 015, the registered office, CIC number, Newsroom hand-off and Change Log Hub.
- Branded 403/404/500 pages keep the refreshed chrome, contact page links and Gecko Guide.

## Known review items

- Chatwoot's loader remains on every page. `chatwoot.workspace.apes.org.uk` is currently NXDOMAIN on this workstation, so the widget itself did not open.
- Cloudron LAMP deploy is not part of this issue. Production still serves only `public/` from Apache and PHP 8.4.
- Historical changelog entries are left unchanged. The v4.2.0 record is written in the final release commit.
