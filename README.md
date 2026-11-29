# Risk Prediction Tool

A WordPress plugin that renders a public, step-by-step **skin-cancer risk
self-assessment**: ten questions, an instant Low / Medium / High result, and clear
advice. It is a rebuild of the Skin Cancer College Australasia "Risk Prediction Tool"
(originally a Gravity Forms Quiz on Scan Your Skin), designed to be **SEO and
answer-engine friendly** — the questions, risk bands and FAQ are server-rendered in
the page's own HTML with FAQPage structured data, not trapped in an iframe.

The repo root **is** the installable plugin: zip the root and upload it via
Plugins → Add New → Upload Plugin.

## Stack & layout

- PHP 8.1+, WordPress 6.6+. No build step, no Composer/npm at runtime.
- Plain JavaScript (shipped as-is) builds the quiz; scoring runs in the browser.

| Path | Role |
|------|------|
| `risk-prediction-tool.php` | Bootstrap: constants, loads classes, registers hooks |
| `includes/class-rpt-questions.php` | **Single source of truth**: questions, options, point weights, bands, scoring |
| `includes/class-rpt-plugin.php` | Registers the block, shortcode, assets and privacy text |
| `includes/class-rpt-shortcode.php` | `[risk_prediction_tool]` — enqueues assets, renders the template |
| `includes/class-rpt-settings.php` | Settings (intro text, "Find a doctor" URL); `directory_url()` falls back to Locate a Doctor's `lad_directory_url` |
| `templates/quiz.php` | Server-rendered markup: hero, quiz container, SEO/AEO content, JSON-LD |
| `blocks/risk-tool/` | "Risk Prediction Tool" block (wraps the shortcode) |
| `assets/js/risk-prediction-tool.js` | Front-end quiz (plain JS, reads `window.rptData`) |
| `assets/css/risk-prediction-tool.css` | Front-end styles (brand colours as CSS vars) |

## ⚠️ Scoring weights are placeholders

The per-answer point values in `Rpt_Questions::all()` are **illustrative placeholders**.
Before launch they must be replaced with Skin Cancer College Australasia's confirmed
Gravity Forms Quiz weightings (based on the QIMR Berghofer melanoma risk model) and
signed off by a clinician. The band thresholds are 0–3 Low, 4–8 Medium, 9+ High.

## House standard & licence

Follows the **verzog WordPress plugin standard** (reference plugin: `verzog/wormiss`).

- **Licence GPL-3.0-or-later.** Every PHP file opens with the GPLv3 boilerplate, then
  a docblock with `@copyright 2026 Vernon Spain` and the GPL v3 `@license`.
- **WordPress Coding Standards** via `phpcs.xml.dist` (WPCS + PHPCompatibilityWP,
  `testVersion 8.1-`): tab indentation, Yoda conditions. Run `composer phpcs`.
- **CI** (`.github/workflows/ci.yml`): a static stage (lint, phpcs, block.json
  validity, a header↔constant↔readme version match, an LF/trailing-whitespace guard)
  then a PHPUnit matrix (WP 6.6→latest, PHP 8.1→8.4, MySQL + MariaDB), `TZ`
  Australia/Sydney. Warnings fail. Keep the three versions in step.
- **Release** (`.github/workflows/release.yml`): publishing a tag `vX.Y.Z` (matching
  the plugin `Version`) builds `risk-prediction-tool-<tag>.zip` with a
  `risk-prediction-tool/` root folder and attaches it.

## Checks before committing

```bash
composer lint
composer phpcs
composer test
node --check assets/js/risk-prediction-tool.js
node --check blocks/risk-tool/index.js
```
