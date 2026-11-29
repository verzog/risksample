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
 * Tests for the questionnaire definition, scoring and bands.
 *
 * @package    risk-prediction-tool
 * @copyright  2026 Vernon Spain
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Questionnaire and scoring.
 *
 * @covers Rpt_Questions
 */
class Test_Rpt_Questions extends Rpt_Test_Case {

	/**
	 * There are ten questions, each with a stable id and at least two options.
	 *
	 * @return void
	 */
	public function test_shape(): void {
		$questions = Rpt_Questions::all();
		$this->assertCount( 10, $questions );
		foreach ( $questions as $question ) {
			$this->assertArrayHasKey( 'id', $question );
			$this->assertNotSame( '', $question['id'] );
			$this->assertGreaterThanOrEqual( 2, count( $question['options'] ) );
			foreach ( $question['options'] as $option ) {
				$this->assertArrayHasKey( 'label', $option );
				$this->assertIsInt( $option['points'] );
			}
		}
	}

	/**
	 * The band thresholds are 0–3 Low, 4–8 Medium, 9+ High.
	 *
	 * @return void
	 */
	public function test_band_for(): void {
		$this->assertSame( 'low', Rpt_Questions::band_for( 0 ) );
		$this->assertSame( 'low', Rpt_Questions::band_for( 3 ) );
		$this->assertSame( 'medium', Rpt_Questions::band_for( 4 ) );
		$this->assertSame( 'medium', Rpt_Questions::band_for( 8 ) );
		$this->assertSame( 'high', Rpt_Questions::band_for( 9 ) );
		$this->assertSame( 'high', Rpt_Questions::band_for( 99 ) );
	}

	/**
	 * Choosing every zero-point option scores nothing and lands in Low.
	 *
	 * @return void
	 */
	public function test_all_lowest_is_zero(): void {
		$answers = [
			'gender'    => 1,
			'age'       => 2,
			'ancestry'  => 1,
			'tanning'   => 1,
			'sunburn'   => 2,
			'moles'     => 2,
			'family'    => 1,
			'sunspots'  => 2,
			'excisions' => 2,
			'melanoma'  => 1,
		];
		$score   = Rpt_Questions::score( $answers );
		$this->assertSame( 0, $score );
		$this->assertSame( 'low', Rpt_Questions::band_for( $score ) );
	}

	/**
	 * Choosing every heaviest option scores the maximum and lands in High.
	 *
	 * @return void
	 */
	public function test_all_highest_is_max(): void {
		$answers = [
			'gender'    => 0,
			'age'       => 0,
			'ancestry'  => 0,
			'tanning'   => 0,
			'sunburn'   => 0,
			'moles'     => 0,
			'family'    => 0,
			'sunspots'  => 0,
			'excisions' => 0,
			'melanoma'  => 0,
		];
		$score   = Rpt_Questions::score( $answers );
		$this->assertSame( Rpt_Questions::max_score(), $score );
		$this->assertGreaterThanOrEqual( 9, $score );
		$this->assertSame( 'high', Rpt_Questions::band_for( $score ) );
	}

	/**
	 * A mixed answer set totals the chosen options' points.
	 *
	 * @return void
	 */
	public function test_score_sums_chosen_points(): void {
		$answers = [
			'gender'    => 0,
			'age'       => 1,
			'ancestry'  => 0,
			'tanning'   => 0,
			'sunburn'   => 1,
			'moles'     => 1,
			'family'    => 0,
			'sunspots'  => 1,
			'excisions' => 2,
			'melanoma'  => 1,
		];
		$this->assertSame( 8, Rpt_Questions::score( $answers ) );
		$this->assertSame( 'medium', Rpt_Questions::band_for( Rpt_Questions::score( $answers ) ) );
	}

	/**
	 * Missing and out-of-range answers are ignored rather than fatal.
	 *
	 * @return void
	 */
	public function test_score_ignores_bad_answers(): void {
		$this->assertSame( 0, Rpt_Questions::score( [] ) );
		$this->assertSame(
			2,
			Rpt_Questions::score(
				[
					'age'      => 0,
					'melanoma' => 99,
				]
			)
		);
	}

	/**
	 * The data handed to the script carries the questions, the three bands and labels.
	 *
	 * @return void
	 */
	public function test_for_js(): void {
		$data = Rpt_Questions::for_js();
		$this->assertCount( 10, $data['questions'] );
		$this->assertCount( 3, $data['bands'] );
		$this->assertSame( [ 'low', 'medium', 'high' ], wp_list_pluck( $data['bands'], 'key' ) );
		$this->assertArrayHasKey( 'next', $data['i18n'] );
	}
}
