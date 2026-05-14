<?php

/**
 * Plugin Name:       Admin Bar Customizer
 * Plugin URI:        https://yourwebsite.com/my-awesome-plugin
 * Description:       A simple plugin to [what it does].
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Iftiar Hossain
 * Author URI:        https://www.iftiarhossain.com
 * License:           GPL-2.0-or-later
 * Text Domain:       admin-bar-customizer
 * Domain Path:       /languages
 */

// Prevent direct access
if (! defined('ABSPATH')) {
    exit;
}

define('ABC_VERSION', '1.0.0');
define('ABC_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('ABC_PLUGIN_URL', plugin_dir_url(__FILE__));

// Load the main class
require_once ABC_PLUGIN_DIR . 'includes/class-admin-bar-customizer.php';

// Initialize the plugin
function run_admin_bar_customizer()
{
    Admin_Bar_Customizer::get_instance()->run();
}
add_action('plugins_loaded', 'run_admin_bar_customizer');
