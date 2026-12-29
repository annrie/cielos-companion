<?php
/**
 * Plugin Name: Cielos Companion
 * Plugin URI: https://github.com/annrie/cielos-companion
 * Description: Adds SEO meta tags and head cleanup to sites running the Cielos theme.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Author: annrie
 * Author URI: https://phantomoon.com
 * Text Domain: cielos-companion
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package Cielos_Companion
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const CIELOS_COMPANION_VERSION = '1.0.0';
const CIELOS_COMPANION_FILE    = __FILE__;

require_once __DIR__ . '/includes/seo-meta.php';
require_once __DIR__ . '/includes/head-cleanup.php';
