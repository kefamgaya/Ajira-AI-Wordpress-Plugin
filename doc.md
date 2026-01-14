# WordPress Plugin Guide: Ajira AI Job Listings

## Overview

This guide explains how to create a WordPress plugin that displays Ajira AI job listings on your WordPress site. The plugin allows companies to:
- Display only their own active jobs using a shortcode
- Style their own job listings with custom themes
- Redirect job applications to Ajira AI platform
- Configure using Company UID (no authentication required)

## Plugin Structure

```
ajira-ai-job-listings/
├── ajira-ai-job-listings.php (Main plugin file)
├── includes/
│   ├── class-ajira-api.php (API integration)
│   ├── class-ajira-shortcode.php (Shortcode handler)
│   └── class-ajira-styles.php (Styling manager)
├── admin/
│   ├── class-ajira-admin.php (Admin settings)
│   └── views/
│       └── settings.php (Settings page)
├── public/
│   ├── css/
│   │   └── ajira-styles.css (Default styles)
│   ├── js/
│   │   └── ajira-scripts.js (Frontend scripts)
│   └── templates/
│       └── job-listing.php (Job listing template)
└── readme.txt
```

## Step 1: Main Plugin File

Create `ajira-ai-job-listings.php`:

```php
<?php
/**
 * Plugin Name: Ajira AI Job Listings
 * Plugin URI: https://ajiraai.africa
 * Description: Display your company's Ajira AI job listings with customizable themes
 * Version: 1.0.0
 * Author: Ajira AI
 * License: GPL v2 or later
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('AJIRA_PLUGIN_VERSION', '1.0.0');
define('AJIRA_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('AJIRA_PLUGIN_URL', plugin_dir_url(__FILE__));
define('AJIRA_API_BASE_URL', 'https://ajiraai.africa/api');

// Include required files
require_once AJIRA_PLUGIN_DIR . 'includes/class-ajira-api.php';
require_once AJIRA_PLUGIN_DIR . 'includes/class-ajira-shortcode.php';
require_once AJIRA_PLUGIN_DIR . 'includes/class-ajira-styles.php';
require_once AJIRA_PLUGIN_DIR . 'admin/class-ajira-admin.php';

// Initialize plugin
function ajira_ai_init() {
    new Ajira_Admin();
    new Ajira_Shortcode();
}
add_action('plugins_loaded', 'ajira_ai_init');

// Enqueue frontend scripts and styles
function ajira_enqueue_assets() {
    wp_enqueue_style('ajira-styles', AJIRA_PLUGIN_URL . 'public/css/ajira-styles.css', array(), AJIRA_PLUGIN_VERSION);
    wp_enqueue_script('ajira-scripts', AJIRA_PLUGIN_URL . 'public/js/ajira-scripts.js', array('jquery'), AJIRA_PLUGIN_VERSION, true);
}
add_action('wp_enqueue_scripts', 'ajira_enqueue_assets');
```

## Step 2: API Integration Class

Create `includes/class-ajira-api.php`:

```php
<?php
class Ajira_API {
    private $api_base_url;
    
    public function __construct() {
        $this->api_base_url = AJIRA_API_BASE_URL;
    }
    
    /**
     * Fetch company's active jobs using Company UID
     * Uses the public embed endpoint: /api/embed/jobs/[uid]
     */
    public function get_company_jobs($company_uid, $limit = 50) {
        if (empty($company_uid)) {
            return array('error' => 'Company UID is required');
        }
        
        // Cache key includes UID for company-specific caching
        $transient_key = 'ajira_company_jobs_' . md5($company_uid . $limit);
        $cached_jobs = get_transient($transient_key);
        
        if ($cached_jobs !== false) {
            return $cached_jobs;
        }
        
        // Use the embed endpoint which filters by company UID
        $url = $this->api_base_url . '/embed/jobs/' . urlencode($company_uid);
        
        $response = wp_remote_get($url, array(
            'timeout' => 15,
            'headers' => array(
                'Content-Type' => 'application/json',
            )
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
        
        // Cache for 5 minutes
        set_transient($transient_key, $data, 300);
        
        return $data;
    }
    
    /**
     * Test connection and validate Company UID
     */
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
```

## Step 3: Shortcode Handler

Create `includes/class-ajira-shortcode.php`:

```php
<?php
class Ajira_Shortcode {
    private $api;
    
    public function __construct() {
        $this->api = new Ajira_API();
        add_shortcode('ajira_jobs', array($this, 'render_job_listings'));
    }
    
    /**
     * Render job listings shortcode
     * Usage: [ajira_jobs limit="10" theme="default" columns="2"]
     */
    public function render_job_listings($atts) {
        // Get Company UID from settings
        $company_uid = get_option('ajira_company_uid');
        
        if (empty($company_uid)) {
            return '<div class="ajira-error">Please configure your Company UID in Ajira AI plugin settings (WordPress Admin → Ajira AI → Settings).</div>';
        }
        
        $atts = shortcode_atts(array(
            'limit' => 50,
            'theme' => get_option('ajira_default_theme', 'default'),
            'columns' => 1,
            'show_company' => 'yes',
            'show_location' => 'yes',
            'show_salary' => 'yes',
            'show_deadline' => 'yes'
        ), $atts);
        
        // Fetch company's jobs
        $data = $this->api->get_company_jobs($company_uid, intval($atts['limit']));
        
        if (isset($data['error'])) {
            return '<div class="ajira-error">Error loading jobs: ' . esc_html($data['error']) . '</div>';
        }
        
        if (empty($data['jobs']) || !is_array($data['jobs'])) {
            return '<div class="ajira-no-jobs">No active jobs available at the moment.</div>';
        }
        
        // Limit jobs if needed (API returns up to 50, but shortcode might request fewer)
        $jobs = array_slice($data['jobs'], 0, intval($atts['limit']));
        
        $theme = sanitize_text_field($atts['theme']);
        $columns = intval($atts['columns']);
        $company_info = isset($data['company']) ? $data['company'] : null;
        
        ob_start();
        include AJIRA_PLUGIN_DIR . 'public/templates/job-listing.php';
        return ob_get_clean();
    }
}
```

## Step 4: Job Listing Template

Create `public/templates/job-listing.php`:

```php
<?php
/**
 * Template for displaying job listings
 */

$jobs = isset($jobs) ? $jobs : array();
$theme = isset($theme) ? $theme : 'default';
$columns = isset($columns) ? $columns : 1;
$atts = isset($atts) ? $atts : array();
$company_info = isset($company_info) ? $company_info : null;
?>

<?php if ($company_info && !empty($company_info['name'])): ?>
    <div class="ajira-company-header" style="margin-bottom: 20px;">
        <?php if (!empty($company_info['logo'])): ?>
            <img src="<?php echo esc_url($company_info['logo']); ?>" 
                 alt="<?php echo esc_attr($company_info['name']); ?>" 
                 class="ajira-company-logo" 
                 style="max-height: 50px; margin-bottom: 10px;" />
        <?php endif; ?>
        <h2 class="ajira-company-name"><?php echo esc_html($company_info['name']); ?></h2>
    </div>
<?php endif; ?>

<div class="ajira-job-listings ajira-theme-<?php echo esc_attr($theme); ?>" data-columns="<?php echo esc_attr($columns); ?>">
    <?php foreach ($jobs as $job): ?>
        <div class="ajira-job-item">
            <div class="ajira-job-header">
                <h3 class="ajira-job-title">
                    <a href="<?php echo esc_url('https://ajiraai.africa/jobs/' . $job['id']); ?>" target="_blank">
                        <?php echo esc_html($job['job_name']); ?>
                    </a>
                </h3>
            </div>
            
            <div class="ajira-job-meta">
                <?php if ($atts['show_location'] === 'yes' && !empty($job['location'])): ?>
                    <span class="ajira-job-location">
                        <i class="ajira-icon-location"></i> <?php echo esc_html($job['location']); ?>
                    </span>
                <?php endif; ?>
                
                <?php if ($atts['show_salary'] === 'yes' && !empty($job['salary_min'])): ?>
                    <span class="ajira-job-salary">
                        <i class="ajira-icon-salary"></i> 
                        <?php 
                        $currency = $job['currency'] || 'USD';
                        echo esc_html($currency . ' ' . number_format($job['salary_min']));
                        if (!empty($job['salary_max'])) {
                            echo ' - ' . esc_html(number_format($job['salary_max']));
                        }
                        ?>
                    </span>
                <?php endif; ?>
                
                <?php if ($atts['show_deadline'] === 'yes' && !empty($job['deadline'])): ?>
                    <span class="ajira-job-deadline">
                        <i class="ajira-icon-deadline"></i> 
                        Deadline: <?php echo esc_html(date('M d, Y', strtotime($job['deadline']))); ?>
                    </span>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($job['description'])): ?>
                <div class="ajira-job-description">
                    <?php echo wp_trim_words(wp_strip_all_tags($job['description']), 30, '...'); ?>
                </div>
            <?php endif; ?>
            
            <div class="ajira-job-footer">
                <?php if (!empty($job['apply_link'])): ?>
                    <a href="<?php echo esc_url($job['apply_link']); ?>" 
                       class="ajira-apply-button" 
                       target="_blank">
                        Apply Now
                    </a>
                <?php else: ?>
                    <a href="<?php echo esc_url('https://ajiraai.africa/jobs/' . $job['id'] . '/apply'); ?>" 
                       class="ajira-apply-button" 
                       target="_blank">
                        Apply Now
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
```

## Step 5: Styling Manager

Create `includes/class-ajira-styles.php`:

```php
<?php
class Ajira_Styles {
    public function __construct() {
        add_action('wp_head', array($this, 'output_custom_styles'));
    }
    
    /**
     * Output custom styles from settings
     */
    public function output_custom_styles() {
        $custom_css = get_option('ajira_custom_css', '');
        if (!empty($custom_css)) {
            echo '<style id="ajira-custom-styles">' . wp_strip_all_tags($custom_css) . '</style>';
        }
    }
}
```

## Step 6: Default CSS Styles

Create `public/css/ajira-styles.css`:

```css
/* Ajira AI Job Listings - Default Styles */

.ajira-company-header {
    text-align: center;
    margin-bottom: 30px;
}

.ajira-company-logo {
    max-height: 60px;
    margin-bottom: 10px;
}

.ajira-company-name {
    margin: 0;
    font-size: 24px;
    color: #333;
}

.ajira-job-listings {
    display: grid;
    gap: 20px;
    margin: 20px 0;
}

.ajira-job-listings[data-columns="1"] {
    grid-template-columns: 1fr;
}

.ajira-job-listings[data-columns="2"] {
    grid-template-columns: repeat(2, 1fr);
}

.ajira-job-listings[data-columns="3"] {
    grid-template-columns: repeat(3, 1fr);
}

.ajira-job-item {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 20px;
    background: #fff;
    transition: transform 0.2s;
}

.ajira-job-item:hover {
    transform: translateY(-2px);
}

.ajira-job-header {
    margin-bottom: 15px;
}

.ajira-job-title {
    margin: 0 0 10px 0;
    font-size: 20px;
    line-height: 1.3;
}

.ajira-job-title a {
    color: #399942;
    text-decoration: none;
}

.ajira-job-title a:hover {
    text-decoration: underline;
}

.ajira-job-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 15px;
    font-size: 14px;
    color: #666;
}

.ajira-job-meta span {
    display: flex;
    align-items: center;
    gap: 5px;
}

.ajira-job-description {
    color: #555;
    line-height: 1.6;
    margin-bottom: 15px;
}

.ajira-job-footer {
    margin-top: 15px;
}

.ajira-apply-button {
    display: inline-block;
    background: #399942;
    color: #fff;
    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.2s;
}

.ajira-apply-button:hover {
    background: #2d7a35;
    color: #fff;
}

.ajira-error,
.ajira-no-jobs {
    padding: 20px;
    background: #f5f5f5;
    border-radius: 5px;
    text-align: center;
    color: #666;
}

.ajira-error {
    background: #fff3cd;
    border: 1px solid #ffc107;
    color: #856404;
}

/* Responsive */
@media (max-width: 768px) {
    .ajira-job-listings[data-columns="2"],
    .ajira-job-listings[data-columns="3"] {
        grid-template-columns: 1fr;
    }
}
```

## Step 7: Admin Settings

Create `admin/class-ajira-admin.php`:

```php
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
        register_setting('ajira_settings', 'ajira_custom_css');
        register_setting('ajira_settings', 'ajira_default_theme');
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
```

Create `admin/views/settings.php`:

```php
<?php
if (!current_user_can('manage_options')) {
    wp_die('Unauthorized');
}

$api = new Ajira_API();
$company_uid = get_option('ajira_company_uid', '');
$test_result = null;

// Handle test connection
if (isset($_POST['test_connection']) && check_admin_referer('ajira_test_connection')) {
    $test_uid = sanitize_text_field($_POST['test_company_uid']);
    if (!empty($test_uid)) {
        $test_result = $api->test_connection($test_uid);
    }
}
?>

<div class="wrap">
    <h1>Ajira AI Job Listings Settings</h1>
    
    <?php if (isset($_GET['settings-updated'])): ?>
        <div class="notice notice-success"><p>Settings saved!</p></div>
    <?php endif; ?>
    
    <form method="post" action="options.php">
        <?php settings_fields('ajira_settings'); ?>
        
        <h2>Company Configuration</h2>
        
        <table class="form-table">
            <tr>
                <th><label for="ajira_company_uid">Company UID</label></th>
                <td>
                    <input type="text" 
                           id="ajira_company_uid" 
                           name="ajira_company_uid" 
                           value="<?php echo esc_attr($company_uid); ?>" 
                           class="regular-text" 
                           placeholder="Enter your Firebase Auth UID" />
                    <p class="description">
                        Your Firebase Auth UID (also called Company UID). 
                        <br><strong>To find it:</strong> Log in to your Ajira AI dashboard → Go to Settings → Click the "Account" tab → Your Company UID will be displayed there (click "Copy" to copy it).
                        <br><strong>Example:</strong> abc123xyz456def789
                    </p>
                    <?php if (!empty($company_uid)): ?>
                        <p style="color: #46b450; margin-top: 5px;">
                            ✓ Company UID configured
                        </p>
                    <?php else: ?>
                        <p style="color: #dc3232; margin-top: 5px;">
                            ⚠ Company UID is required to display jobs
                        </p>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
        
        <h2>Display Settings</h2>
        
        <table class="form-table">
            <tr>
                <th><label for="ajira_default_theme">Default Theme</label></th>
                <td>
                    <select id="ajira_default_theme" name="ajira_default_theme">
                        <option value="default" <?php selected(get_option('ajira_default_theme'), 'default'); ?>>Default</option>
                        <option value="modern" <?php selected(get_option('ajira_default_theme'), 'modern'); ?>>Modern</option>
                        <option value="minimal" <?php selected(get_option('ajira_default_theme'), 'minimal'); ?>>Minimal</option>
                    </select>
                    <p class="description">Default theme for job listings (can be overridden in shortcode)</p>
                </td>
            </tr>
            
            <tr>
                <th><label for="ajira_custom_css">Custom CSS</label></th>
                <td>
                    <textarea id="ajira_custom_css" 
                              name="ajira_custom_css" 
                              rows="10" 
                              class="large-text code"><?php echo esc_textarea(get_option('ajira_custom_css')); ?></textarea>
                    <p class="description">Add custom CSS to style your job listings</p>
                </td>
            </tr>
        </table>
        
        <?php submit_button(); ?>
    </form>
    
    <!-- Test Connection Section -->
    <div style="background: #fff; padding: 20px; margin: 20px 0; border: 1px solid #ccd0d4;">
        <h2>Test Connection</h2>
        <p>Test if your Company UID is valid and can fetch jobs:</p>
        
        <form method="post" action="">
            <?php wp_nonce_field('ajira_test_connection'); ?>
            <table class="form-table">
                <tr>
                    <th><label for="test_company_uid">Company UID to Test</label></th>
                    <td>
                        <input type="text" 
                               id="test_company_uid" 
                               name="test_company_uid" 
                               value="<?php echo esc_attr($company_uid); ?>" 
                               class="regular-text" />
                        <button type="submit" name="test_connection" class="button button-secondary">Test Connection</button>
                    </td>
                </tr>
            </table>
        </form>
        
        <?php if ($test_result): ?>
            <div style="margin-top: 15px; padding: 10px; border-radius: 4px; <?php echo isset($test_result['error']) ? 'background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24;' : 'background: #d4edda; border: 1px solid #c3e6cb; color: #155724;'; ?>">
                <?php if (isset($test_result['error'])): ?>
                    <strong>Error:</strong> <?php echo esc_html($test_result['error']); ?>
                <?php else: ?>
                    <strong>Success:</strong> <?php echo esc_html($test_result['message']); ?>
                    <?php if (isset($test_result['company'])): ?>
                        <br>Company: <?php echo esc_html($test_result['company']['name']); ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <h2>Shortcode Usage</h2>
    <p>Use the following shortcode to display your company's job listings on any page or post:</p>
    <code>[ajira_jobs limit="10" theme="default" columns="2"]</code>
    
    <h3>Shortcode Parameters:</h3>
    <ul>
        <li><strong>limit</strong> - Number of jobs to display (default: 50, max: 50)</li>
        <li><strong>theme</strong> - Theme name: default, modern, minimal (default: uses plugin setting)</li>
        <li><strong>columns</strong> - Number of columns: 1, 2, or 3 (default: 1)</li>
        <li><strong>show_location</strong> - Show location: yes/no (default: yes)</li>
        <li><strong>show_salary</strong> - Show salary: yes/no (default: yes)</li>
        <li><strong>show_deadline</strong> - Show deadline: yes/no (default: yes)</li>
    </ul>
    
    <h3>Examples:</h3>
    <ul>
        <li><code>[ajira_jobs]</code> - Display all jobs with default settings</li>
        <li><code>[ajira_jobs limit="5" columns="1"]</code> - Display 5 jobs in 1 column</li>
        <li><code>[ajira_jobs theme="modern" columns="3"]</code> - Modern theme in 3 columns</li>
        <li><code>[ajira_jobs show_salary="no"]</code> - Hide salary information</li>
    </ul>
</div>
```

Create `admin/js/admin.js`:

```javascript
jQuery(document).ready(function($) {
    // Test connection button handler (if needed for AJAX)
    // Currently handled via form submission in settings.php
});
```

## Step 8: Frontend JavaScript

Create `public/js/ajira-scripts.js`:

```javascript
jQuery(document).ready(function($) {
    // Frontend scripts for job listings (if needed)
    // Currently no frontend interactions required
});
```

## Installation Instructions

1. **Create Plugin Directory**: Upload the entire `ajira-ai-job-listings` folder to `/wp-content/plugins/`

2. **Activate Plugin**: Go to WordPress Admin → Plugins → Activate "Ajira AI Job Listings"

3. **Configure Company UID**: 
   - Go to WordPress Admin → Ajira AI → Settings
   - Enter your Company UID (Firebase Auth UID)
   - **To find your Company UID**: Log in to your Ajira AI dashboard → Go to Settings → Click the "Account" tab → Your Company UID will be displayed there (click "Copy" to copy it)
   - Click "Test Connection" to verify your UID is correct
   - Save settings

4. **Configure Display Settings** (Optional):
   - Set default theme (default, modern, minimal)
   - Add custom CSS if needed

5. **Add Shortcode to Page**: Add `[ajira_jobs limit="10" columns="2"]` to any page or post where you want to display your company's job listings

## How to Find Your Company UID

Your Company UID is your Firebase Auth UID. You can find it easily:

1. **From Ajira AI Dashboard** (Recommended):
   - Log in to your Ajira AI account
   - Go to **Dashboard → Settings** (or click your profile icon → Settings)
   - Click on the **"Account"** tab
   - Your Company UID will be displayed in the "Company UID" field
   - Click the **"Copy"** button to copy it to your clipboard

2. **From Browser Console** (Alternative method):
   - Open browser developer tools (F12)
   - Go to Console tab
   - Type: `firebase.auth().currentUser.uid`
   - Press Enter to see your UID

3. **From Firebase Console** (Alternative method):
   - Log in to Firebase Console
   - Go to Authentication → Users
   - Find your user and copy the UID

## Customization

### Custom Themes

Create custom CSS in the admin settings or add to your theme's `style.css`:

```css
.ajira-theme-modern .ajira-job-item {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    border: none;
}

.ajira-theme-minimal .ajira-job-item {
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
```

### API Endpoint Configuration

The plugin uses the public embed endpoint `/api/embed/jobs/[uid]` which:
- Requires no authentication
- Returns only your company's active, approved jobs
- Includes company information (name, logo)
- Automatically filters expired jobs
- Caches responses for 5 minutes

## Security Notes

- Company UID is safe to store in WordPress options (it's public information)
- The embed endpoint validates the UID exists before returning data
- Only approved, active jobs are returned
- No sensitive credentials are stored
- All API communications use HTTPS
- Responses are cached to reduce API calls

## Troubleshooting

### "Company UID is required" error
- Make sure you've entered your Company UID in plugin settings
- Verify the UID is correct using the "Test Connection" button

### "Company not found" error
- Verify your Company UID is correct
- Make sure your company account exists in Ajira AI
- Check that you're using the Firebase Auth UID, not the company name

### "No active jobs available"
- Your company may not have any active jobs posted
- Jobs must be approved and have a valid deadline
- Check your Ajira AI dashboard to see your job postings

### Jobs not displaying correctly
- Clear WordPress cache if using a caching plugin
- Check browser console for JavaScript errors
- Verify your custom CSS isn't conflicting with plugin styles

## Support

For issues or questions, contact support at support@ajiraai.africa
