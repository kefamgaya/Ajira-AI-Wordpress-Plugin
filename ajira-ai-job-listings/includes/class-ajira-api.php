<?php
class Ajira_API {
    private $api_base_url;

    public function __construct() {
        $this->api_base_url = AJIRA_API_BASE_URL;
    }

    public function get_company_jobs($company_uid, $limit = 50) {
        if (empty($company_uid)) {
            return array('error' => 'Company UID is required');
        }

        $transient_key = 'ajira_company_jobs_' . md5($company_uid . $limit);
        $cached_jobs = get_transient($transient_key);

        if ($cached_jobs !== false) {
            return $cached_jobs;
        }

        $url = $this->api_base_url . '/embed/jobs/' . urlencode($company_uid);

        $response = wp_remote_get($url, array(
            'timeout' => 15,
            'headers' => array('Content-Type' => 'application/json')
        ));

        if (is_wp_error($response)) {
            return array('error' => $response->get_error_message());
        }

        $response_code = wp_remote_retrieve_response_code($response);

        if ($response_code !== 200) {
            $body = wp_remote_retrieve_body($response);
            $data = json_decode($body, true);
            $error_message = isset($data['error']) ? $data['error'] : 'Failed to fetch jobs';

            if ($response_code === 404) {
                return array('error' => 'Company not found. Please verify your Company UID.');
            }

            return array('error' => $error_message);
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        set_transient($transient_key, $data, 300);

        return $data;
    }

    public function test_connection($company_uid) {
        if (empty($company_uid)) {
            return array('error' => 'Company UID is required');
        }

        $result = $this->get_company_jobs($company_uid, 1);

        if (isset($result['error'])) {
            return $result;
        }

        if (isset($result['company'])) {
            return array(
                'success' => true,
                'message' => 'Connection successful! Found company: ' . $result['company']['name'],
                'company' => $result['company']
            );
        }

        return array('error' => 'Unexpected response format');
    }
}
