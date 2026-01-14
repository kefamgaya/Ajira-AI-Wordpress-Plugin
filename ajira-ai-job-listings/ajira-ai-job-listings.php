<?php
/**
 * Plugin Name: Ajira AI Job Listings
 * Plugin URI: https://ajiraai.africa
 * Description: Display your company's Ajira AI job listings with customizable themes
 * Version: 1.0.0
 * Author: Ajira AI
 * License: GPL v2 or later
 */

if (!defined('ABSPATH')) {
    exit;
}

define('AJIRA_PLUGIN_VERSION', '1.0.0');
define('AJIRA_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('AJIRA_PLUGIN_URL', plugin_dir_url(__FILE__));
define('AJIRA_API_BASE_URL', 'https://ajiraai.africa/api');

require_once AJIRA_PLUGIN_DIR . 'includes/class-ajira-api.php';
require_once AJIRA_PLUGIN_DIR . 'includes/class-ajira-shortcode.php';
require_once AJIRA_PLUGIN_DIR . 'includes/class-ajira-styles.php';
require_once AJIRA_PLUGIN_DIR . 'admin/class-ajira-admin.php';

function ajira_ai_init() {
    new Ajira_Admin();
    new Ajira_Shortcode();
    new Ajira_Styles();
}
add_action('plugins_loaded', 'ajira_ai_init');

function ajira_enqueue_assets() {
    wp_enqueue_style('ajira-styles', AJIRA_PLUGIN_URL . 'public/css/ajira-styles.css', array(), AJIRA_PLUGIN_VERSION);
    wp_enqueue_script('ajira-scripts', AJIRA_PLUGIN_URL . 'public/js/ajira-scripts.js', array('jquery'), AJIRA_PLUGIN_VERSION, true);
}
add_action('wp_enqueue_scripts', 'ajira_enqueue_assets');
