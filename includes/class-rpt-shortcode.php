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
 * The [risk_prediction_tool] shortcode: renders the quiz and the crawlable content.
 *
 * @package    risk-prediction-tool
 * @copyright  2026 Vernon Spain
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined( 'ABSPATH' ) || exit;

/**
 * Renders the tool.
 */
class Rpt_Shortcode {

	/**
	 * Render the shortcode.
	 *
	 * @param array|string $atts    Shortcode attributes.
	 * @param string|null  $content Enclosed content (unused).
	 * @return string HTML.
	 */
	public static function render( $atts = [], $content = null ): string {
		unset( $content );
		$atts = shortcode_atts(
			[ 'heading' => '' ],
			is_array( $atts ) ? $atts : [],
			'risk_prediction_tool'
		);

		wp_enqueue_style( 'rpt-style' );
		wp_enqueue_script( 'rpt-view' );

		$rpt_questions = Rpt_Questions::all();
		$rpt_bands     = Rpt_Questions::bands();
		$rpt_directory = Rpt_Settings::get( 'directory_url' );
		$rpt_heading   = '' !== $atts['heading']
			? $atts['heading']
			: __( 'What is your risk of developing skin cancer?', 'risk-prediction-tool' );
		$rpt_intro     = Rpt_Settings::get( 'intro' );
		if ( '' === $rpt_intro ) {
			$rpt_intro = __( 'Answer 10 quick questions about your skin, sun history and family. It takes about a minute and nothing is stored.', 'risk-prediction-tool' );
		}

		ob_start();
		require RPT_DIR . '/templates/quiz.php';
		return (string) ob_get_clean();
	}
}
