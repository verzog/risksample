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
 * Plugin Name:       Risk Prediction Tool
 * Plugin URI:        https://github.com/verzog/risksample
 * Description:       A step-by-step skin-cancer risk self-assessment with an instant Low/Medium/High result. Server-rendered and schema-marked for SEO and answer engines; shortcode and block.
 * Version:           0.1.0
 * Requires at least: 6.6
 * Requires PHP:      8.1
 * Author:            Vernon Spain
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       risk-prediction-tool
 *
 * @package    risk-prediction-tool
 * @copyright  2026 Vernon Spain
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined( 'ABSPATH' ) || exit;

define( 'RPT_VERSION', '0.1.0' );
define( 'RPT_FILE', __FILE__ );
define( 'RPT_DIR', __DIR__ );

require_once __DIR__ . '/includes/class-rpt-questions.php';
require_once __DIR__ . '/includes/class-rpt-settings.php';
require_once __DIR__ . '/includes/class-rpt-shortcode.php';
require_once __DIR__ . '/includes/class-rpt-plugin.php';

Rpt_Plugin::init();
