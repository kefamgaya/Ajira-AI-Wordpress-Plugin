<?php
class Ajira_Shortcode {
    private $api;

    public function __construct() {
        $this->api = new Ajira_API();
        add_shortcode('ajira_jobs', array($this, 'render_job_listings'));
    }

    public function render_job_listings($atts) {
        $company_uid = get_option('ajira_company_uid');

        if (empty($company_uid)) {
            return '<div class="ajira-error">Please configure your Company UID in Ajira AI settings.</div>';
        }

        $atts = shortcode_atts(array(
            'limit' => 50,
            'columns' => null
        ), $atts);

        $data = $this->api->get_company_jobs($company_uid, intval($atts['limit']));

        if (isset($data['error'])) {
            return '<div class="ajira-error">' . esc_html($data['error']) . '</div>';
        }

        if (empty($data['jobs'])) {
            return '<div class="ajira-no-jobs">No active jobs available.</div>';
        }

        $jobs = array_slice($data['jobs'], 0, intval($atts['limit']));
        $columns = $atts['columns'];
        $company_info = isset($data['company']) ? $data['company'] : null;
        $theme = 'default';

        ob_start();
        include AJIRA_PLUGIN_DIR . 'public/templates/job-listing.php';
        return ob_get_clean();
    }
}
