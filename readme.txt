=== Risk Prediction Tool ===
Contributors: verzog
Tags: skin cancer, melanoma, risk, quiz, health
Requires at least: 6.6
Tested up to: 6.7
Requires PHP: 8.1
Stable tag: 0.1.1
License: GPL-3.0-or-later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

A step-by-step skin-cancer risk self-assessment with an instant Low/Medium/High result. Built for SEO and answer engines.

== Description ==

Risk Prediction Tool adds a flashy, accessible skin-cancer risk questionnaire to any
page, as a shortcode or a block. A visitor answers ten short questions about their
skin, sun history and family, and gets an instant Low, Medium or High result with
clear advice.

Unlike an embedded third-party form, the questions, the three risk bands and a
frequently-asked-questions section are rendered in the page's own HTML, with
FAQPage structured data, so search engines and AI answer engines can read and cite
them.

* **Shortcode:** `[risk_prediction_tool]`
* **Block:** "Risk Prediction Tool"
* The quiz runs entirely in the browser; no answers are stored or sent anywhere.
* Optional "Find a doctor" link shown with the result (Settings > Risk Prediction Tool). If left blank, the Locate a Doctor plugin's directory page is used automatically when that plugin is installed.

The per-answer scoring is configurable in code and should be confirmed against the
Skin Cancer College Australasia weightings (QIMR Berghofer melanoma risk model)
before the tool is published.

== Installation ==

1. Upload the plugin zip via Plugins > Add New > Upload Plugin, or copy the
   `risk-prediction-tool` folder into `wp-content/plugins/`.
2. Activate it.
3. Add `[risk_prediction_tool]` to a page, or insert the "Risk Prediction Tool" block.
4. Optionally set the intro text and "Find a doctor" link under
   Settings > Risk Prediction Tool.

== Frequently Asked Questions ==

= Does it store anyone's answers? =

No. The questionnaire runs in the visitor's browser and nothing is sent to the site.

= Is the result medical advice? =

No. It is a general guide based on known risk factors and includes a note to discuss
results with a doctor.

== Changelog ==

= 0.1.1 =
* The result's "Find a doctor" button now falls back to the Locate a Doctor
  plugin's directory page (the lad_directory_url option) when no URL is set here,
  so the two plugins link together with no extra configuration. A new
  rpt_directory_url filter allows overriding the link (e.g. per region).

= 0.1.0 =
* Initial scaffold: shortcode, block, settings, server-rendered SEO/AEO content and
  FAQPage structured data, with placeholder scoring weights pending clinical sign-off.
