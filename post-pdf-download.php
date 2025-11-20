<?php
/**
 * Plugin Name: Post PDF Download
 * Description: Adds a button to download any post as a PDF in real-time.
 * Version: 1.0
 * Author: Mojtaba Mohammadi
 * Author URI: https://mojtaba.dev
 * Text Domain: post-pdf-download
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 8.1
 * License: GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Tags: pdf, download, post, button, real-time
 * Php version 8.1+
 * WordPress version 6.0+
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/vendor/autoload.php';

use PostPDFDownload\Core\DependencyInjection\DependencyInjection;
use PostPDFDownload\Core\Plugin;


add_action(
	'plugins_loaded',
	function () {
		$GLOBALS['post_pdf_plugin'] = new Plugin( new DependencyInjection() );
	}
);
