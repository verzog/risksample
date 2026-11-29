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
 * Plugin bootstrap: registers the block, the shortcode and their assets.
 *
 * @package    risk-prediction-tool
 * @copyright  2026 Vernon Spain
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined( 'ABSPATH' ) || exit;

/**
 * Wires the plugin into WordPress.
 */
class Rpt_Plugin {

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'init', [ __CLASS__, 'register_content' ] );
		add_action( 'admin_init', [ __CLASS__, 'privacy_policy' ] );
		Rpt_Settings::init();
	}

	/**
	 * Register the assets, the block and the shortcode.
	 *
	 * @return void
	 */
	public static function register_content(): void {
		wp_register_style( 'rpt-style', plugins_url( 'assets/css/risk-prediction-tool.css', RPT_FILE ), [], RPT_VERSION );
		wp_register_script(
			'rpt-view',
			plugins_url( 'assets/js/risk-prediction-tool.js', RPT_FILE ),
			[],
			RPT_VERSION,
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);
		wp_localize_script( 'rpt-view', 'rptData', Rpt_Questions::for_js() );
		register_block_type( RPT_DIR . '/blocks/risk-tool' );
		add_shortcode( 'risk_prediction_tool', [ 'Rpt_Shortcode', 'render' ] );
	}

	/**
	 * Suggested text for the site's privacy policy (Settings > Privacy).
	 *
	 * @return void
	 */
	public static function privacy_policy(): void {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}
		wp_add_privacy_policy_content(
			__( 'Risk Prediction Tool', 'risk-prediction-tool' ),
			'<p>'
				. esc_html__( 'The skin-cancer risk self-assessment runs entirely in your browser.', 'risk-prediction-tool' )
				. ' ' . esc_html__( 'Your answers and your result are not sent to this website, stored or shared.', 'risk-prediction-tool' )
				. '</p>'
		);
	}
}
