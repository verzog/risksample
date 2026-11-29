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
 * Tests for the settings, including the Locate a Doctor directory fallback.
 *
 * @package    risk-prediction-tool
 * @copyright  2026 Vernon Spain
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Settings and the "Find a doctor" URL resolution.
 *
 * @covers Rpt_Settings
 */
class Test_Rpt_Settings extends Rpt_Test_Case {

	/**
	 * Clear both plugins' options between tests.
	 *
	 * @return void
	 */
	public function tear_down(): void {
		delete_option( Rpt_Settings::OPTION );
		delete_option( 'lad_directory_url' );
		remove_all_filters( 'rpt_directory_url' );
		parent::tear_down();
	}

	/**
	 * This plugin's own setting is used when present.
	 *
	 * @return void
	 */
	public function test_directory_url_prefers_own_setting(): void {
		update_option( Rpt_Settings::OPTION, [ 'directory_url' => 'https://example.org/own/' ] );
		update_option( 'lad_directory_url', 'https://example.org/lad/' );
		$this->assertSame( 'https://example.org/own/', Rpt_Settings::directory_url() );
	}

	/**
	 * With no own setting, it falls back to Locate a Doctor's directory page.
	 *
	 * @return void
	 */
	public function test_directory_url_falls_back_to_locate_a_doctor(): void {
		update_option( Rpt_Settings::OPTION, [ 'directory_url' => '' ] );
		update_option( 'lad_directory_url', 'https://example.org/maps-au/' );
		$this->assertSame( 'https://example.org/maps-au/', Rpt_Settings::directory_url() );
	}

	/**
	 * With neither set, the URL is empty so the button is hidden.
	 *
	 * @return void
	 */
	public function test_directory_url_empty_when_neither_set(): void {
		$this->assertSame( '', Rpt_Settings::directory_url() );
	}

	/**
	 * The rpt_directory_url filter can override the resolved URL.
	 *
	 * @return void
	 */
	public function test_directory_url_filter_overrides(): void {
		update_option( 'lad_directory_url', 'https://example.org/lad/' );
		add_filter(
			'rpt_directory_url',
			static function () {
				return 'https://example.org/filtered/';
			}
		);
		$this->assertSame( 'https://example.org/filtered/', Rpt_Settings::directory_url() );
	}
}
