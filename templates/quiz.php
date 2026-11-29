<?php
// This file is part of Risk Prediction Tool, a skin-cancer risk self-assessment for WordPress.
//
// Risk Prediction Tool is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Risk Prediction Tool is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Risk Prediction Tool.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Front-end template for the risk tool.
 *
 * The interactive quiz is built by the script into .rpt-app. Everything else here is
 * server-rendered so search engines and answer engines can read it: the questions, the
 * three risk bands, what the tool measures and the FAQ. The FAQ is also emitted as
 * FAQPage structured data.
 *
 * @package    risk-prediction-tool
 * @copyright  2026 Vernon Spain
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 *
 * @var array  $rpt_questions Questions from Rpt_Questions::all().
 * @var array  $rpt_bands     Bands from Rpt_Questions::bands().
 * @var string $rpt_directory "Find a doctor" URL, or empty.
 * @var string $rpt_heading   The heading.
 * @var string $rpt_intro     The intro paragraph.
 */

defined( 'ABSPATH' ) || exit;

$rpt_factors = [
	[
		'title' => __( 'Skin type & tanning', 'risk-prediction-tool' ),
		'body'  => __( 'Skin that burns easily and never tans has far less natural protection from UV.', 'risk-prediction-tool' ),
	],
	[
		'title' => __( 'Sunburn history', 'risk-prediction-tool' ),
		'body'  => __( 'Severe, blistering sunburns — especially when young — raise melanoma risk for life.', 'risk-prediction-tool' ),
	],
	[
		'title' => __( 'Moles & freckles', 'risk-prediction-tool' ),
		'body'  => __( 'Having many moles and freckles as a teenager is a strong marker of risk.', 'risk-prediction-tool' ),
	],
	[
		'title' => __( 'Family history', 'risk-prediction-tool' ),
		'body'  => __( 'A melanoma in an immediate family member increases your own risk.', 'risk-prediction-tool' ),
	],
	[
		'title' => __( 'Previous skin cancers', 'risk-prediction-tool' ),
		'body'  => __( 'Sunspots treated, or skin cancers already removed, signal cumulative sun damage.', 'risk-prediction-tool' ),
	],
	[
		'title' => __( 'Age, sex & ancestry', 'risk-prediction-tool' ),
		'body'  => __( 'Risk rises with age, and fair Northern-European skin carries higher baseline risk.', 'risk-prediction-tool' ),
	],
];

$rpt_faq = [
	[
		'q' => __( 'What does a HIGH risk result mean?', 'risk-prediction-tool' ),
		'a' => __( 'A score of 9 or more suggests you should see a doctor for a full-body skin check as soon as possible, check your own skin every 3 months, and have a professional skin check at least once a year.', 'risk-prediction-tool' ),
	],
	[
		'q' => __( 'What should I do with a MEDIUM result?', 'risk-prediction-tool' ),
		'a' => __( 'A score of 4 to 8 suggests seeing a doctor for a full-body skin check, checking your own skin at least twice a year, and having a professional skin check every 2 to 3 years.', 'risk-prediction-tool' ),
	],
	[
		'q' => __( 'Does a LOW result mean I am safe?', 'risk-prediction-tool' ),
		'a' => __( 'A score of 0 to 3 is lower risk, but low risk does not mean no risk. See a doctor for a one-off skin check or if you have any concerns, and check your own skin at least once a year.', 'risk-prediction-tool' ),
	],
	[
		'q' => __( 'Is this a medical diagnosis?', 'risk-prediction-tool' ),
		'a' => __( 'No. It is a general guide based on known risk factors. Always discuss your personal risk and results with a qualified doctor.', 'risk-prediction-tool' ),
	],
	[
		'q' => __( 'Is my information stored?', 'risk-prediction-tool' ),
		'a' => __( 'No. The questions are answered in your browser and your answers are not saved or shared.', 'risk-prediction-tool' ),
	],
];

$rpt_schema = [
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array_map(
		static function ( $item ) {
			return [
				'@type'          => 'Question',
				'name'           => $item['q'],
				'acceptedAnswer' => [
					'@type' => 'Answer',
					'text'  => $item['a'],
				],
			];
		},
		$rpt_faq
	),
];
?>
<div class="rpt">
	<header class="rpt-hero">
		<p class="rpt-eyebrow"><?php echo esc_html__( 'Scan Your Skin · Skin Cancer College Australasia', 'risk-prediction-tool' ); ?></p>
		<h2 class="rpt-title"><?php echo esc_html( $rpt_heading ); ?></h2>
		<p class="rpt-lede"><?php echo esc_html( $rpt_intro ); ?></p>
		<ul class="rpt-meta">
			<li><b>10</b> <?php echo esc_html__( 'questions', 'risk-prediction-tool' ); ?></li>
			<li><b>~1</b> <?php echo esc_html__( 'min', 'risk-prediction-tool' ); ?></li>
			<li><b><?php echo esc_html__( 'Anonymous', 'risk-prediction-tool' ); ?></b> — <?php echo esc_html__( 'no sign-in', 'risk-prediction-tool' ); ?></li>
		</ul>
	</header>

	<div class="rpt-app" data-rpt-app>
		<noscript>
			<p class="rpt-noscript"><?php echo esc_html__( 'Turn on JavaScript to use the interactive quiz. The questions and what each result means are listed below.', 'risk-prediction-tool' ); ?></p>
		</noscript>
	</div>

	<section class="rpt-seo rpt-bands">
		<h3><?php echo esc_html__( 'What your score means', 'risk-prediction-tool' ); ?></h3>
		<div class="rpt-band-grid">
			<?php foreach ( $rpt_bands as $rpt_key => $rpt_band ) : ?>
				<div class="rpt-band rpt-band--<?php echo esc_attr( $rpt_key ); ?>">
					<p class="rpt-band-chip"><?php echo esc_html( $rpt_band['chip'] ); ?></p>
					<p class="rpt-band-do"><?php echo esc_html__( 'What you should do…', 'risk-prediction-tool' ); ?></p>
					<ul>
						<?php foreach ( $rpt_band['advice'] as $rpt_line ) : ?>
							<li><?php echo esc_html( $rpt_line ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="rpt-seo">
		<h3><?php echo esc_html__( 'What this tool measures', 'risk-prediction-tool' ); ?></h3>
		<p class="rpt-sub"><?php echo esc_html__( 'Your skin cancer risk is shaped by factors you cannot change and some sun-exposure history you can. This tool weighs the ones most strongly linked to melanoma and other skin cancers in Australia and New Zealand.', 'risk-prediction-tool' ); ?></p>
		<div class="rpt-factors">
			<?php foreach ( $rpt_factors as $rpt_factor ) : ?>
				<div class="rpt-factor">
					<h4><?php echo esc_html( $rpt_factor['title'] ); ?></h4>
					<p><?php echo esc_html( $rpt_factor['body'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="rpt-seo">
		<h3><?php echo esc_html__( 'The questions', 'risk-prediction-tool' ); ?></h3>
		<ol class="rpt-qlist">
			<?php foreach ( $rpt_questions as $rpt_q ) : ?>
				<li>
					<span class="rpt-qtext"><?php echo esc_html( $rpt_q['question'] ); ?></span>
					<ul>
						<?php foreach ( $rpt_q['options'] as $rpt_opt ) : ?>
							<li><?php echo esc_html( $rpt_opt['label'] ); ?></li>
						<?php endforeach; ?>
					</ul>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>

	<section class="rpt-seo">
		<h3><?php echo esc_html__( 'Frequently asked questions', 'risk-prediction-tool' ); ?></h3>
		<?php foreach ( $rpt_faq as $rpt_item ) : ?>
			<details class="rpt-faq">
				<summary><?php echo esc_html( $rpt_item['q'] ); ?></summary>
				<p><?php echo esc_html( $rpt_item['a'] ); ?></p>
			</details>
		<?php endforeach; ?>
	</section>

	<p class="rpt-disclaimer"><strong><?php echo esc_html__( 'Note:', 'risk-prediction-tool' ); ?></strong> <?php echo esc_html__( 'The information provided by this tool is to be used as a general guide and not to be solely relied upon. It is highly recommended that you discuss your personal risk factors and results of this risk assessment with your doctor.', 'risk-prediction-tool' ); ?></p>

	<script type="application/ld+json">
		<?php echo wp_json_encode( $rpt_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_json_encode produces safe JSON for a ld+json script. ?>
	</script>
</div>
