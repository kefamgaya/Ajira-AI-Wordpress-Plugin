<?php
class Ajira_Admin {
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
    }

    public function add_admin_menu() {
        add_menu_page(
            'Ajira AI Settings',
            'Ajira AI',
            'manage_options',
            'ajira-settings',
            array($this, 'render_settings_page'),
            'dashicons-businessman',
            30
        );
    }

    public function register_settings() {
        register_setting('ajira_settings', 'ajira_company_uid');
        register_setting('ajira_settings', 'ajira_default_theme');
        register_setting('ajira_settings', 'ajira_styles');
    }

    public function enqueue_admin_assets($hook) {
        if ($hook !== 'toplevel_page_ajira-settings') {
            return;
        }

        wp_enqueue_script('ajira-admin-js', AJIRA_PLUGIN_URL . 'admin/js/admin.js', array('jquery'), AJIRA_PLUGIN_VERSION, true);
        wp_localize_script('ajira-admin-js', 'ajiraAdmin', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('ajira_admin_nonce')
        ));
    }

    public function render_settings_page() {
        include AJIRA_PLUGIN_DIR . 'admin/views/settings.php';
    }
}
