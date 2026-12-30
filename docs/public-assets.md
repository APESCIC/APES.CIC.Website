# Public website assets

Browser-served files live under `public/`. Design references in `docs/assets/` and the logo pack at the repository root are not deployed.

The primary APES logo is unchanged. This release keeps the existing derived navbar, feature, Open Graph and Twitter images, and adds Gecko Guide mascot sizes.

## Slots

| File | Use | Dimensions | Format and fallback | Bytes |
| --- | --- | --- | --- | --- |
| `public/assets/logos/apes-logo-navbar-72h.webp` | Header and error-page brand | 96×72 | WebP with PNG fallback | 7586 |
| `public/assets/logos/apes-logo-navbar-72h.png` | Header and error-page brand fallback | 96×72 | PNG | 15417 |
| `public/assets/logos/apes-logo-primary-trimmed-640w.webp` | Feature and error-page illustration | 640×474 | WebP with PNG fallback | 169672 |
| `public/assets/logos/apes-logo-primary-trimmed-640w.png` | Feature illustration and JSON-LD logo fallback | 640×474 | PNG | 497994 |
| `public/assets/logos/apes-og-image-1200x630.jpg` | Open Graph | 1200×630 | JPEG | 119563 |
| `public/assets/logos/apes-twitter-card-1200x600.jpg` | Twitter card | 1200×600 | JPEG | 115702 |
| `public/assets/images/apes/apes-homepage-hero.webp` | Homepage hero, high fetch priority | 1672×941 | WebP with PNG fallback | 147120 |
| `public/assets/images/apes/apes-homepage-hero.png` | Homepage hero fallback | 1672×941 | PNG | 2088891 |
| `public/assets/mascot/gecko-guide.svg` | Gecko Guide mascot, preferred | vector | SVG | 1613 |
| `public/assets/mascot/gecko-guide-128.webp` | Gecko Guide 1x WebP | 128×128 | WebP | 1594 |
| `public/assets/mascot/gecko-guide-256.webp` | Gecko Guide 2x WebP | 256×256 | WebP | 3376 |
| `public/assets/mascot/gecko-guide-128.png` | Gecko Guide 1x PNG fallback | 128×128 | PNG | 1566 |
| `public/assets/mascot/gecko-guide-256.png` | Gecko Guide 2x PNG fallback | 256×256 | PNG | 3036 |
| `public/assets/favicons/*` | Favicon, Apple touch and manifest icons | 16 to 512 | PNG and ICO | existing pack |

The mascot is shown at 72×72 CSS pixels with empty alternative text because the hint text names the guide. PNG and WebP mascot files have no Exif or text metadata chunks.

## Loading

Shared pictures prefer WebP and fall back to PNG. The homepage hero is not lazy-loaded and uses `fetchpriority="high"`. Other page pictures stay lazy. Above-the-fold weight on the homepage is the navbar logo WebP (7.6 KB), the hero WebP (147 KB) and the mascot SVG or 128 WebP (under 2 KB). The hero WebP is the same file already served before this release.

## Compact and monochrome

No separate compact or monochrome public files were required. The navbar derivative is the compact header mark, and the primary logo artwork is unchanged.
