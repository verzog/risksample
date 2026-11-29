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
 * The questionnaire: questions, answer options, point weights and the risk bands.
 *
 * This is the single source of truth. The front-end JavaScript is handed this same
 * data through for_js(), so questions and scoring are defined in one place only.
 *
 * IMPORTANT: the per-answer point values below are PLACEHOLDERS. The live tool must
 * use Skin Cancer College Australasia's confirmed Gravity Forms Quiz weightings
 * (based on the QIMR Berghofer melanoma risk model), signed off by a clinician,
 * before it is published. Only the numbers change; the structure stays the same.
 *
 * @package    risk-prediction-tool
 * @copyright  2026 Vernon Spain
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined( 'ABSPATH' ) || exit;

/**
 * Questionnaire definition and scoring.
 */
class Rpt_Questions {

	/**
	 * The questions, in order. Each option carries a placeholder point value.
	 *
	 * @return array List of questions, each with an id, question text and options.
	 */
	public static function all(): array {
		return [
			[
				'id'       => 'gender',
				'question' => __( 'What is your gender?', 'risk-prediction-tool' ),
				'options'  => [
					[
						'label'  => __( 'Male', 'risk-prediction-tool' ),
						'points' => 1,
					],
					[
						'label'  => __( 'Female', 'risk-prediction-tool' ),
						'points' => 0,
					],
				],
			],
			[
				'id'       => 'age',
				'question' => __( 'What is your age group?', 'risk-prediction-tool' ),
				'options'  => [
					[
						'label'  => __( '60+ years', 'risk-prediction-tool' ),
						'points' => 2,
					],
					[
						'label'  => __( '40–59 years', 'risk-prediction-tool' ),
						'points' => 1,
					],
					[
						'label'  => __( '39 years or less', 'risk-prediction-tool' ),
						'points' => 0,
					],
				],
			],
			[
				'id'       => 'ancestry',
				'question' => __( 'What is your ethnic origin based on the majority of your ancestors?', 'risk-prediction-tool' ),
				'options'  => [
					[
						'label'  => __( 'Northern European or UK', 'risk-prediction-tool' ),
						'points' => 1,
					],
					[
						'label'  => __( 'Other', 'risk-prediction-tool' ),
						'points' => 0,
					],
				],
			],
			[
				'id'       => 'tanning',
				'question' => __( 'When you went out in the sun without sunscreen, did you burn easily and never tan (or tan only a little bit)?', 'risk-prediction-tool' ),
				'options'  => [
					[
						'label'  => __( 'Yes', 'risk-prediction-tool' ),
						'points' => 1,
					],
					[
						'label'  => __( 'No, I could get a tan', 'risk-prediction-tool' ),
						'points' => 0,
					],
				],
			],
			[
				'id'       => 'sunburn',
				'question' => __( 'Since you were born, how many times have you been so severely sunburnt that you peeled and blistered?', 'risk-prediction-tool' ),
				'options'  => [
					[
						'label'  => __( 'More than 5', 'risk-prediction-tool' ),
						'points' => 2,
					],
					[
						'label'  => __( '2 to 5', 'risk-prediction-tool' ),
						'points' => 1,
					],
					[
						'label'  => __( 'Less than 2', 'risk-prediction-tool' ),
						'points' => 0,
					],
				],
			],
			[
				'id'       => 'moles',
				'question' => __( 'As a teenager, how many moles and freckles did you have?', 'risk-prediction-tool' ),
				'options'  => [
					[
						'label'  => __( 'Many', 'risk-prediction-tool' ),
						'points' => 2,
					],
					[
						'label'  => __( 'Some', 'risk-prediction-tool' ),
						'points' => 1,
					],
					[
						'label'  => __( 'Few or none', 'risk-prediction-tool' ),
						'points' => 0,
					],
				],
			],
			[
				'id'       => 'family',
				'question' => __( 'Has anyone in your immediate family had a melanoma?', 'risk-prediction-tool' ),
				'options'  => [
					[
						'label'  => __( 'Yes', 'risk-prediction-tool' ),
						'points' => 1,
					],
					[
						'label'  => __( 'No', 'risk-prediction-tool' ),
						'points' => 0,
					],
				],
			],
			[
				'id'       => 'sunspots',
				'question' => __( 'Have you had sunspots burnt or frozen off?', 'risk-prediction-tool' ),
				'options'  => [
					[
						'label'  => __( 'More than 10', 'risk-prediction-tool' ),
						'points' => 2,
					],
					[
						'label'  => __( '1 to 10', 'risk-prediction-tool' ),
						'points' => 1,
					],
					[
						'label'  => __( 'None', 'risk-prediction-tool' ),
						'points' => 0,
					],
				],
			],
			[
				'id'       => 'excisions',
				'question' => __( 'Have you had any type of skin cancer cut out? (e.g. BCC, SCC, Melanoma)', 'risk-prediction-tool' ),
				'options'  => [
					[
						'label'  => __( 'More than 10', 'risk-prediction-tool' ),
						'points' => 3,
					],
					[
						'label'  => __( '1 to 10', 'risk-prediction-tool' ),
						'points' => 2,
					],
					[
						'label'  => __( 'None', 'risk-prediction-tool' ),
						'points' => 0,
					],
				],
			],
			[
				'id'       => 'melanoma',
				'question' => __( 'Were any of the cancers in the previous question a Melanoma?', 'risk-prediction-tool' ),
				'options'  => [
					[
						'label'  => __( 'Yes', 'risk-prediction-tool' ),
						'points' => 2,
					],
					[
						'label'  => __( 'No', 'risk-prediction-tool' ),
						'points' => 0,
					],
				],
			],
		];
	}

	/**
	 * The three risk bands, lowest first, each with its lowest qualifying score and advice.
	 *
	 * @return array Bands keyed low, medium, high.
	 */
	public static function bands(): array {
		return [
			'low'    => [
				'min'    => 0,
				'chip'   => __( '0 – 3 · Low', 'risk-prediction-tool' ),
				'title'  => __( 'Low risk', 'risk-prediction-tool' ),
				'advice' => [
					__( 'See a doctor for a one-off skin check, or if you have any concerns.', 'risk-prediction-tool' ),
					__( 'SCAN your skin yourself at least once a year.', 'risk-prediction-tool' ),
					__( 'Remember — low risk doesn\'t mean NO risk.', 'risk-prediction-tool' ),
				],
			],
			'medium' => [
				'min'    => 4,
				'chip'   => __( '4 – 8 · Medium', 'risk-prediction-tool' ),
				'title'  => __( 'Medium risk', 'risk-prediction-tool' ),
				'advice' => [
					__( 'See a doctor for a full-body skin check.', 'risk-prediction-tool' ),
					__( 'SCAN your skin yourself at least twice a year.', 'risk-prediction-tool' ),
					__( 'Have a full-body skin check every 2–3 years.', 'risk-prediction-tool' ),
				],
			],
			'high'   => [
				'min'    => 9,
				'chip'   => __( '9 + · High', 'risk-prediction-tool' ),
				'title'  => __( 'High risk', 'risk-prediction-tool' ),
				'advice' => [
					__( 'See a doctor for a full-body skin check as soon as possible.', 'risk-prediction-tool' ),
					__( 'SCAN your skin yourself every 3 months.', 'risk-prediction-tool' ),
					__( 'Have a full-body skin check at least once a year.', 'risk-prediction-tool' ),
				],
			],
		];
	}

	/**
	 * Total an answer set. Answers map a question id to the chosen option's index.
	 *
	 * @param array $answers Map of question id => option index.
	 * @return int Total score.
	 */
	public static function score( array $answers ): int {
		$total = 0;
		foreach ( self::all() as $question ) {
			$choice = $answers[ $question['id'] ] ?? null;
			if ( null === $choice ) {
				continue;
			}
			$index = (int) $choice;
			if ( isset( $question['options'][ $index ] ) ) {
				$total += (int) $question['options'][ $index ]['points'];
			}
		}
		return $total;
	}

	/**
	 * The band key (low, medium, high) a score falls into.
	 *
	 * @param int $score Total score.
	 * @return string Band key.
	 */
	public static function band_for( int $score ): string {
		if ( 9 <= $score ) {
			return 'high';
		}
		if ( 4 <= $score ) {
			return 'medium';
		}
		return 'low';
	}

	/**
	 * The highest score the questionnaire can produce (the heaviest option of each question).
	 *
	 * @return int Maximum score.
	 */
	public static function max_score(): int {
		$total = 0;
		foreach ( self::all() as $question ) {
			$best = 0;
			foreach ( $question['options'] as $option ) {
				$best = max( $best, (int) $option['points'] );
			}
			$total += $best;
		}
		return $total;
	}

	/**
	 * The questionnaire and bands as plain data for the front-end script.
	 *
	 * @return array Data for window.rptData.
	 */
	public static function for_js(): array {
		$questions = [];
		foreach ( self::all() as $question ) {
			$options = [];
			foreach ( $question['options'] as $option ) {
				$options[] = [
					'label'  => $option['label'],
					'points' => (int) $option['points'],
				];
			}
			$questions[] = [
				'id'       => $question['id'],
				'question' => $question['question'],
				'options'  => $options,
			];
		}
		$bands = [];
		foreach ( self::bands() as $key => $band ) {
			$bands[] = [
				'key'    => $key,
				'min'    => (int) $band['min'],
				'chip'   => $band['chip'],
				'title'  => $band['title'],
				'advice' => array_values( $band['advice'] ),
			];
		}
		return [
			'questions'    => $questions,
			'bands'        => $bands,
			'directoryUrl' => Rpt_Settings::get( 'directory_url' ),
			'i18n'         => [
				// translators: %1$d is the current question number, %2$d is the total number of questions.
				'step'       => __( 'Question %1$d of %2$d', 'risk-prediction-tool' ),
				'back'       => __( 'Back', 'risk-prediction-tool' ),
				'next'       => __( 'Next', 'risk-prediction-tool' ),
				'result'     => __( 'See my result', 'risk-prediction-tool' ),
				'points'     => __( 'points', 'risk-prediction-tool' ),
				'advice'     => __( 'What you should do…', 'risk-prediction-tool' ),
				'findDoctor' => __( 'Find a skin doctor near you', 'risk-prediction-tool' ),
				'retake'     => __( 'Retake the quiz', 'risk-prediction-tool' ),
			],
		];
	}
}
