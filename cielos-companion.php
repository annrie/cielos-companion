<?php
/**
 * Plugin Name: Cielos Companion
 * Plugin URI: https://github.com/annrie/cielos-companion
 * Description: Adds SEO meta tags, head cleanup and custom blocks to sites running the Cielos theme.
 * Version: 1.2.0
 * Requires at least: 6.0
 * Requires PHP: 8.0
 * Author: annrie
 * Author URI: https://phantomoon.com
 * Text Domain: cielos-companion
 * Domain Path: /languages
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package Cielos_Companion
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const CIELOS_COMPANION_VERSION = '1.2.0';
const CIELOS_COMPANION_FILE    = __FILE__;

add_action(
	'init',
	function (): void {
		load_plugin_textdomain( 'cielos-companion', false, dirname( plugin_basename( CIELOS_COMPANION_FILE ) ) . '/languages' );
	}
);

require_once __DIR__ . '/includes/seo-meta.php';
require_once __DIR__ . '/includes/share-image.php';
require_once __DIR__ . '/includes/head-cleanup.php';
require_once __DIR__ . '/includes/blocks.php';
require_once __DIR__ . '/includes/hero-showcase.php';
