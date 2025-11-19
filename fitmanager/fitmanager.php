<?php
/**
 * Plugin Name: FitManager
 * Plugin URI: https://your-site.com/fitmanager
 * Description: Complete fitness program management plugin with Persian language support
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://your-site.com
 * Text Domain: fitmanager
 * Domain Path: /languages
 * License: GPL v2 or later
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('FITMANAGER_VERSION', '1.0.0');
define('FITMANAGER_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('FITMANAGER_PLUGIN_URL', plugin_dir_url(__FILE__));
define('FITMANAGER_PLUGIN_FILE', __FILE__);

// Database version
define('FITMANAGER_DB_VERSION', '1.0.0');

// Load plugin text domain for translations
function fitmanager_load_textdomain() {
    load_plugin_textdomain('fitmanager', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('plugins_loaded', 'fitmanager_load_textdomain');

// Include core files
require_once FITMANAGER_PLUGIN_DIR . 'includes/class-fitmanager-activator.php';
require_once FITMANAGER_PLUGIN_DIR . 'includes/class-fitmanager-deactivator.php';
require_once FITMANAGER_PLUGIN_DIR . 'includes/class-fitmanager.php';

// Activation hook
register_activation_hook(__FILE__, array('FitManager_Activator', 'activate'));

// Deactivation hook
register_deactivation_hook(__FILE__, array('FitManager_Deactivator', 'deactivate'));

// Initialize the plugin
function run_fitmanager() {
    $plugin = new FitManager();
    $plugin->run();
}
run_fitmanager();