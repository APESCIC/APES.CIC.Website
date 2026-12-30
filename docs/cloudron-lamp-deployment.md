# Cloudron LAMP deployment

- Target hostname: `www.apes.org.uk`
- Cloudron app ID: `cfeb1a50-eb8d-4cfd-ac84-a0606c6051ec`
- Target public webroot: `/app/data/public`
- Apache override path: `/app/data/apache/app.conf`
- PHP: 8.4, set by `/app/data/PHP_VERSION`
- MySQL, SMTP and phpMyAdmin: not used by this site

## Source-of-truth rendering workflow

- Shared PHP under `public/index.php` and `public/includes/` is the canonical source of truth.
- Local preview runs in Laravel Herd (`https://apes-cic-website.test`). Herd uses nginx, so the root `LocalValetDriver.php` applies the `public/.htaccess` redirects and forbidden paths locally; Cloudron's Apache reads the same file directly. See `docs/herd/profile.md`.
- Optional static snapshots: `powershell -ExecutionPolicy Bypass -File .\scripts\export-static-site.ps1` writes `dist/static-export`, which is never copied back into `public/` or deployed.

Do not publish `docs/`, root governance files, local logs or private notes. Only `public/` is deployed.

## Deploying a release

Work ships once per milestone (`.cursor/rules/version-shipping.mdc`). After the ship gate, with the release tag published:

```powershell
gh workflow run deploy-cloudron.yml -f tag=vX.Y.Z
gh run watch
```

The workflow:

1. checks the tag is on `main` and that its `public/VERSION` matches;
2. takes a Cloudron backup;
3. packs `public/` at the tag and uploads it;
4. swaps the folders under `/app/data/public`;
5. checks `https://www.apes.org.uk/VERSION` serves the tag's version.

GitHub environment `production` holds `CLOUDRON_FQDN`, `CLOUDRON_TOKEN`, `CLOUDRON_APP_ID`, `APP_URL` and `HEALTH_PATH`.

After the deploy, visit the homepage, Services hub, Donate page, Contact page, Change Log Hub, policy routes, one legacy news redirect and one missing route, or run `scripts\validate-public-site.ps1 -BaseUri https://www.apes.org.uk`.

## Rollback

1. Deploy the previous published tag with `gh workflow run deploy-cloudron.yml -f tag=vX.Y.Z`.
2. If that is not enough, restore the backup the deploy took.
3. Re-check the homepage, donate page, contact page, change-log route and policy routes.
