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
 * PHPUnit bootstrap: loads the WordPress test library (wp-phpunit) and the plugin.
 *
 * @package    risk-prediction-tool
 * @copyright  2026 Vernon Spain
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$rpt_root  = dirname( __DIR__ );
$rpt_tests = getenv( 'WP_PHPUNIT__DIR' );
if ( ! $rpt_tests ) {
	$rpt_tests = $rpt_root . '/vendor/wp-phpunit/wp-phpunit';
}

require_once $rpt_root . '/vendor/autoload.php';
define( 'WP_TESTS_PHPUNIT_POLYFILLS_PATH', $rpt_root . '/vendor/yoast/phpunit-polyfills' );

require_once $rpt_tests . '/includes/functions.php';

tests_add_filter(
	'muplugins_loaded',
	static function () use ( $rpt_root ) {
		require $rpt_root . '/risk-prediction-tool.php';
	}
);

require $rpt_tests . '/includes/bootstrap.php';

require_once __DIR__ . '/class-rpt-test-case.php';
