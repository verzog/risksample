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
 * Settings: the optional intro text and the "Find a doctor" link shown after a result.
 *
 * @package    risk-prediction-tool
 * @copyright  2026 Vernon Spain
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined( 'ABSPATH' ) || exit;

/**
 * Stores and edits the plugin's options.
 */
class Rpt_Settings {

	/** Option name holding the settings array. */
	const OPTION = 'rpt_settings';

	/**
	 * The default settings.
	 *
	 * @return array Defaults.
	 */
	public static function defaults(): array {
		return [
			'intro'         => '',
			'directory_url' => '',
		];
	}

	/**
	 * Read one setting, falling back to its default.
	 *
	 * @param string $key Setting key.
	 * @return string Setting value.
	 */
	public static function get( string $key ): string {
		$settings = wp_parse_args( (array) get_option( self::OPTION, [] ), self::defaults() );
		return isset( $settings[ $key ] ) ? (string) $settings[ $key ] : '';
	}

	/**
	 * The URL the result's "Find a doctor" button points to.
	 *
	 * Prefers this plugin's own setting; when that is blank it falls back to the
	 * Locate a Doctor plugin's directory page (its lad_directory_url option), so the
	 * two plugins link together with no extra configuration. Returns '' when neither
	 * is set, which hides the button.
	 *
	 * @return string URL, or ''.
	 */
	public static function directory_url(): string {
		$url = self::get( 'directory_url' );
		if ( '' === $url ) {
			$lad = get_option( 'lad_directory_url', '' );
			$url = is_string( $lad ) ? $lad : '';
		}
		/**
		 * Filters the URL the result's "Find a doctor" button links to.
		 *
		 * @param string $url The resolved directory URL ( '' hides the button ).
		 */
		return (string) apply_filters( 'rpt_directory_url', $url );
	}

	/**
	 * Register the settings page and fields.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'admin_menu', [ __CLASS__, 'add_page' ] );
		add_action( 'admin_init', [ __CLASS__, 'register' ] );
	}

	/**
	 * Add the settings page under Settings.
	 *
	 * @return void
	 */
	public static function add_page(): void {
		add_options_page(
			__( 'Risk Prediction Tool', 'risk-prediction-tool' ),
			__( 'Risk Prediction Tool', 'risk-prediction-tool' ),
			'manage_options',
			'risk-prediction-tool',
			[ __CLASS__, 'render_page' ]
		);
	}

	/**
	 * Register the setting and its sanitiser.
	 *
	 * @return void
	 */
	public static function register(): void {
		register_setting(
			'rpt_settings_group',
			self::OPTION,
			[
				'type'              => 'array',
				'sanitize_callback' => [ __CLASS__, 'sanitize' ],
				'default'           => self::defaults(),
			]
		);
	}

	/**
	 * Sanitise the submitted settings.
	 *
	 * @param mixed $input Raw submitted value.
	 * @return array Clean settings.
	 */
	public static function sanitize( $input ): array {
		$input = is_array( $input ) ? $input : [];
		return [
			'intro'         => sanitize_text_field( $input['intro'] ?? '' ),
			'directory_url' => esc_url_raw( $input['directory_url'] ?? '' ),
		];
	}

	/**
	 * Render the settings page.
	 *
	 * @return void
	 */
	public static function render_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		?>
		<div class="wrap">
			<h1><?php echo esc_html__( 'Risk Prediction Tool', 'risk-prediction-tool' ); ?></h1>
			<p><?php echo esc_html__( 'Add the quiz to a page with the shortcode [risk_prediction_tool] or the "Risk Prediction Tool" block.', 'risk-prediction-tool' ); ?></p>
			<form method="post" action="options.php">
				<?php settings_fields( 'rpt_settings_group' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row">
							<label for="rpt-intro"><?php echo esc_html__( 'Intro text', 'risk-prediction-tool' ); ?></label>
						</th>
						<td>
							<input name="<?php echo esc_attr( self::OPTION ); ?>[intro]" id="rpt-intro" type="text" class="regular-text" value="<?php echo esc_attr( self::get( 'intro' ) ); ?>" />
							<p class="description"><?php echo esc_html__( 'Shown under the heading. Leave blank for the default.', 'risk-prediction-tool' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="rpt-directory"><?php echo esc_html__( 'Find a doctor link', 'risk-prediction-tool' ); ?></label>
						</th>
						<td>
							<input name="<?php echo esc_attr( self::OPTION ); ?>[directory_url]" id="rpt-directory" type="url" class="regular-text" value="<?php echo esc_attr( self::get( 'directory_url' ) ); ?>" placeholder="https://example.org/locate-a-doctor/" />
							<p class="description"><?php echo esc_html__( 'The result links here so people can find a skin check. Leave blank to use the Locate a Doctor plugin\'s directory page automatically; the button is hidden if neither is set.', 'risk-prediction-tool' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}
}
