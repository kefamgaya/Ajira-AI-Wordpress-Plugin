<?php
if (!current_user_can('manage_options')) {
    wp_die('Unauthorized');
}

$api = new Ajira_API();
$company_uid = get_option('ajira_company_uid', '');
$test_result = null;

if (isset($_POST['test_connection']) && check_admin_referer('ajira_test_connection')) {
    $test_uid = sanitize_text_field($_POST['test_company_uid']);
    if (!empty($test_uid)) {
        delete_transient('ajira_company_jobs_' . md5($test_uid . '50'));
        $test_result = $api->test_connection($test_uid);
    }
}

$styles = get_option('ajira_styles', array(
    'primary_color' => '#399942',
    'secondary_color' => '#2d7a35',
    'text_color' => '#333333',
    'meta_color' => '#666666',
    'bg_color' => '#ffffff',
    'border_color' => '#e0e0e0',
    'font_family' => 'Inter',
    'title_size' => '20',
    'desc_size' => '14',
    'columns' => '1',
    'card_style' => 'default',
    'card_spacing' => '20',
    'border_radius' => '8',
    'btn_text' => 'Apply Now',
    'btn_style' => 'filled',
    'btn_size' => 'medium',
    'btn_radius' => '5',
    'show_logo' => '1',
    'show_location' => '1',
    'show_salary' => '1',
    'show_deadline' => '1',
    'show_type' => '1',
    'show_category' => '1',
    'show_description' => '1'
));
?>

<div class="wrap">
    <h1>Ajira AI Job Listings Settings</h1>

    <?php if (isset($_GET['settings-updated'])): ?>
        <div class="notice notice-success"><p>Settings saved!</p></div>
    <?php endif; ?>

    <h2 class="nav-tab-wrapper">
        <a href="#settings" class="nav-tab nav-tab-active" data-tab="settings">Settings</a>
        <a href="#visual-editor" class="nav-tab" data-tab="visual-editor">Visual Editor</a>
    </h2>

    <form method="post" action="options.php">
        <?php settings_fields('ajira_settings'); ?>

        <!-- Settings Tab -->
        <div id="tab-settings" class="tab-content">
            <h2>Company Configuration</h2>
            <table class="form-table">
                <tr>
                    <th><label for="ajira_company_uid">Company UID</label></th>
                    <td>
                        <input type="text" id="ajira_company_uid" name="ajira_company_uid" value="<?php echo esc_attr($company_uid); ?>" class="regular-text" placeholder="Enter your Company UID" />
                        <p class="description">Your unique Company ID. Find it in Ajira AI dashboard → Settings → Account tab.</p>
                    </td>
                </tr>
            </table>

            <h2>Shortcode</h2>
            <p><code>[ajira_jobs]</code> or <code>[ajira_jobs limit="10" columns="2"]</code></p>
        </div>

        <!-- Visual Editor Tab -->
        <div id="tab-visual-editor" class="tab-content" style="display:none;">
            <div style="display:flex; gap:30px; flex-wrap:wrap;">
                <!-- Controls -->
                <div style="flex:1; min-width:320px; max-width:450px;">
                    
                    <h3>Colors</h3>
                    <table class="form-table compact">
                        <tr><th>Primary</th><td><input type="color" name="ajira_styles[primary_color]" value="<?php echo esc_attr($styles['primary_color']); ?>" class="style-input" data-css="primary" /></td></tr>
                        <tr><th>Secondary</th><td><input type="color" name="ajira_styles[secondary_color]" value="<?php echo esc_attr($styles['secondary_color']); ?>" class="style-input" data-css="secondary" /></td></tr>
                        <tr><th>Text</th><td><input type="color" name="ajira_styles[text_color]" value="<?php echo esc_attr($styles['text_color']); ?>" class="style-input" data-css="text" /></td></tr>
                        <tr><th>Meta</th><td><input type="color" name="ajira_styles[meta_color]" value="<?php echo esc_attr($styles['meta_color']); ?>" class="style-input" data-css="meta" /></td></tr>
                        <tr><th>Background</th><td><input type="color" name="ajira_styles[bg_color]" value="<?php echo esc_attr($styles['bg_color']); ?>" class="style-input" data-css="bg" /></td></tr>
                        <tr><th>Border</th><td><input type="color" name="ajira_styles[border_color]" value="<?php echo esc_attr($styles['border_color']); ?>" class="style-input" data-css="border" /></td></tr>
                    </table>

                    <h3>Typography</h3>
                    <table class="form-table compact">
                        <tr><th>Font</th><td>
                            <select name="ajira_styles[font_family]" class="style-input" data-css="font">
                                <?php foreach(['Inter','Arial','Georgia','Times New Roman','Helvetica'] as $f): ?>
                                <option value="<?php echo $f; ?>" <?php selected($styles['font_family'], $f); ?>><?php echo $f; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td></tr>
                        <tr><th>Title Size</th><td><input type="range" name="ajira_styles[title_size]" value="<?php echo esc_attr($styles['title_size']); ?>" min="12" max="32" class="style-input" data-css="title_size" /> <span class="val"><?php echo $styles['title_size']; ?>px</span></td></tr>
                        <tr><th>Desc Size</th><td><input type="range" name="ajira_styles[desc_size]" value="<?php echo esc_attr($styles['desc_size']); ?>" min="12" max="18" class="style-input" data-css="desc_size" /> <span class="val"><?php echo $styles['desc_size']; ?>px</span></td></tr>
                    </table>

                    <h3>Layout</h3>
                    <table class="form-table compact">
                        <tr><th>Columns</th><td>
                            <select name="ajira_styles[columns]" class="style-input" data-css="columns">
                                <option value="1" <?php selected($styles['columns'], '1'); ?>>1 Column</option>
                                <option value="2" <?php selected($styles['columns'], '2'); ?>>2 Columns</option>
                                <option value="3" <?php selected($styles['columns'], '3'); ?>>3 Columns</option>
                            </select>
                        </td></tr>
                        <tr><th>Card Style</th><td>
                            <select name="ajira_styles[card_style]" class="style-input" data-css="card_style">
                                <option value="default" <?php selected($styles['card_style'], 'default'); ?>>Default</option>
                                <option value="minimal" <?php selected($styles['card_style'], 'minimal'); ?>>Minimal</option>
                                <option value="modern" <?php selected($styles['card_style'], 'modern'); ?>>Modern</option>
                            </select>
                        </td></tr>
                        <tr><th>Spacing</th><td><input type="range" name="ajira_styles[card_spacing]" value="<?php echo esc_attr($styles['card_spacing']); ?>" min="10" max="40" class="style-input" data-css="spacing" /> <span class="val"><?php echo $styles['card_spacing']; ?>px</span></td></tr>
                        <tr><th>Border Radius</th><td><input type="range" name="ajira_styles[border_radius]" value="<?php echo esc_attr($styles['border_radius']); ?>" min="0" max="20" class="style-input" data-css="radius" /> <span class="val"><?php echo $styles['border_radius']; ?>px</span></td></tr>
                    </table>

                    <h3>Button</h3>
                    <table class="form-table compact">
                        <tr><th>Text</th><td><input type="text" name="ajira_styles[btn_text]" value="<?php echo esc_attr($styles['btn_text']); ?>" class="style-input" data-css="btn_text" /></td></tr>
                        <tr><th>Style</th><td>
                            <select name="ajira_styles[btn_style]" class="style-input" data-css="btn_style">
                                <option value="filled" <?php selected($styles['btn_style'], 'filled'); ?>>Filled</option>
                                <option value="outlined" <?php selected($styles['btn_style'], 'outlined'); ?>>Outlined</option>
                                <option value="text" <?php selected($styles['btn_style'], 'text'); ?>>Text Only</option>
                            </select>
                        </td></tr>
                        <tr><th>Size</th><td>
                            <select name="ajira_styles[btn_size]" class="style-input" data-css="btn_size">
                                <option value="small" <?php selected($styles['btn_size'], 'small'); ?>>Small</option>
                                <option value="medium" <?php selected($styles['btn_size'], 'medium'); ?>>Medium</option>
                                <option value="large" <?php selected($styles['btn_size'], 'large'); ?>>Large</option>
                            </select>
                        </td></tr>
                        <tr><th>Radius</th><td><input type="range" name="ajira_styles[btn_radius]" value="<?php echo esc_attr($styles['btn_radius']); ?>" min="0" max="20" class="style-input" data-css="btn_radius" /> <span class="val"><?php echo $styles['btn_radius']; ?>px</span></td></tr>
                    </table>

                    <h3>Show/Hide</h3>
                    <table class="form-table compact">
                        <tr><td><label><input type="checkbox" name="ajira_styles[show_logo]" value="1" <?php checked($styles['show_logo'], '1'); ?> class="style-input" data-css="show_logo" /> Company Logo</label></td></tr>
                        <tr><td><label><input type="checkbox" name="ajira_styles[show_location]" value="1" <?php checked($styles['show_location'], '1'); ?> class="style-input" data-css="show_location" /> Location</label></td></tr>
                        <tr><td><label><input type="checkbox" name="ajira_styles[show_salary]" value="1" <?php checked($styles['show_salary'], '1'); ?> class="style-input" data-css="show_salary" /> Salary</label></td></tr>
                        <tr><td><label><input type="checkbox" name="ajira_styles[show_deadline]" value="1" <?php checked($styles['show_deadline'], '1'); ?> class="style-input" data-css="show_deadline" /> Deadline</label></td></tr>
                        <tr><td><label><input type="checkbox" name="ajira_styles[show_type]" value="1" <?php checked($styles['show_type'], '1'); ?> class="style-input" data-css="show_type" /> Job Type</label></td></tr>
                        <tr><td><label><input type="checkbox" name="ajira_styles[show_category]" value="1" <?php checked($styles['show_category'], '1'); ?> class="style-input" data-css="show_category" /> Category</label></td></tr>
                        <tr><td><label><input type="checkbox" name="ajira_styles[show_description]" value="1" <?php checked($styles['show_description'], '1'); ?> class="style-input" data-css="show_description" /> Description</label></td></tr>
                    </table>

                    <p><button type="button" id="reset-defaults" class="button">Reset to Defaults</button></p>
                </div>

                <!-- Live Preview -->
                <div style="flex:1.5; min-width:400px;">
                    <h3>Live Preview</h3>
                    <div id="preview-wrap" style="background:#f0f0f0; padding:20px; border-radius:8px;">
                        <div id="preview-grid" style="display:grid; gap:<?php echo esc_attr($styles['card_spacing']); ?>px; grid-template-columns:1fr;">
                            <!-- Card 1 -->
                            <div class="preview-card" style="background:<?php echo esc_attr($styles['bg_color']); ?>; border:1px solid <?php echo esc_attr($styles['border_color']); ?>; border-radius:<?php echo esc_attr($styles['border_radius']); ?>px; padding:20px; font-family:<?php echo esc_attr($styles['font_family']); ?>;">
                                <img class="preview-card-logo" src="https://via.placeholder.com/100x40?text=Logo" style="max-height:40px; margin-bottom:12px;" />
                                <h3 class="preview-title" style="margin:0 0 10px; font-size:<?php echo esc_attr($styles['title_size']); ?>px;"><a href="#" style="color:<?php echo esc_attr($styles['primary_color']); ?>; text-decoration:none;">Senior Software Developer</a></h3>
                                <div class="preview-meta" style="color:<?php echo esc_attr($styles['meta_color']); ?>; font-size:13px; margin-bottom:12px;">
                                    <span class="meta-location">Dar es Salaam, Tanzania</span>
                                    <span class="meta-salary"> • TZS 2,000,000 - 3,500,000</span>
                                    <span class="meta-type"> • Full-time</span>
                                    <span class="meta-category"> • Technology</span>
                                    <span class="meta-deadline"> • Deadline: Dec 31, 2025</span>
                                </div>
                                <p class="preview-desc" style="color:<?php echo esc_attr($styles['text_color']); ?>; font-size:<?php echo esc_attr($styles['desc_size']); ?>px; margin:0 0 15px; line-height:1.5;">We are looking for an experienced software developer to join our team...</p>
                                <a href="#" class="preview-btn" style="display:inline-block; background:<?php echo esc_attr($styles['primary_color']); ?>; color:#fff; padding:10px 20px; border-radius:<?php echo esc_attr($styles['btn_radius']); ?>px; text-decoration:none;"><?php echo esc_html($styles['btn_text']); ?></a>
                            </div>
                            <!-- Card 2 -->
                            <div class="preview-card" style="background:<?php echo esc_attr($styles['bg_color']); ?>; border:1px solid <?php echo esc_attr($styles['border_color']); ?>; border-radius:<?php echo esc_attr($styles['border_radius']); ?>px; padding:20px; font-family:<?php echo esc_attr($styles['font_family']); ?>;">
                                <img class="preview-card-logo" src="https://via.placeholder.com/100x40?text=Logo" style="max-height:40px; margin-bottom:12px;" />
                                <h3 class="preview-title" style="margin:0 0 10px; font-size:<?php echo esc_attr($styles['title_size']); ?>px;"><a href="#" style="color:<?php echo esc_attr($styles['primary_color']); ?>; text-decoration:none;">Marketing Manager</a></h3>
                                <div class="preview-meta" style="color:<?php echo esc_attr($styles['meta_color']); ?>; font-size:13px; margin-bottom:12px;">
                                    <span class="meta-location">Nairobi, Kenya</span>
                                    <span class="meta-salary"> • KSH 150,000 - 250,000</span>
                                    <span class="meta-type"> • Full-time</span>
                                    <span class="meta-category"> • Marketing</span>
                                    <span class="meta-deadline"> • Deadline: Nov 30, 2025</span>
                                </div>
                                <p class="preview-desc" style="color:<?php echo esc_attr($styles['text_color']); ?>; font-size:<?php echo esc_attr($styles['desc_size']); ?>px; margin:0 0 15px; line-height:1.5;">Lead our marketing team and develop strategies to grow our brand...</p>
                                <a href="#" class="preview-btn" style="display:inline-block; background:<?php echo esc_attr($styles['primary_color']); ?>; color:#fff; padding:10px 20px; border-radius:<?php echo esc_attr($styles['btn_radius']); ?>px; text-decoration:none;"><?php echo esc_html($styles['btn_text']); ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php submit_button('Save Changes'); ?>
    </form>

    <!-- Test Connection (separate form) -->
    <div style="background:#fff; padding:20px; margin-top:20px; border:1px solid #ccd0d4; border-radius:4px;">
        <h2 style="margin-top:0;">Test Connection</h2>
        <form method="post">
            <?php wp_nonce_field('ajira_test_connection'); ?>
            <input type="text" name="test_company_uid" value="<?php echo esc_attr($company_uid); ?>" class="regular-text" placeholder="Company UID" />
            <button type="submit" name="test_connection" class="button">Test Connection</button>
        </form>
        <?php if ($test_result): ?>
            <div style="margin-top:15px; padding:10px; border-radius:4px; <?php echo isset($test_result['error']) ? 'background:#f8d7da; color:#721c24;' : 'background:#d4edda; color:#155724;'; ?>">
                <?php echo isset($test_result['error']) ? esc_html($test_result['error']) : esc_html($test_result['message']); ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.form-table.compact th, .form-table.compact td { padding: 8px 10px 8px 0; }
.form-table.compact th { width: 100px; }
.nav-tab-wrapper { margin-bottom: 20px; }
</style>

<script>
jQuery(document).ready(function($) {
    // Tabs
    $('.nav-tab').click(function(e) {
        e.preventDefault();
        $('.nav-tab').removeClass('nav-tab-active');
        $(this).addClass('nav-tab-active');
        $('.tab-content').hide();
        $('#tab-' + $(this).data('tab')).show();
    });

    // Live preview updates
    $('.style-input').on('input change', function() {
        var css = $(this).data('css'), val = $(this).val();
        var cards = $('.preview-card'), grid = $('#preview-grid'), btn = $('.preview-btn');

        // Update range value display
        $(this).siblings('.val').text(val + 'px');

        switch(css) {
            case 'primary': $('.preview-title a').css('color', val); btn.css('background', val); break;
            case 'text': $('.preview-desc').css('color', val); break;
            case 'meta': $('.preview-meta').css('color', val); break;
            case 'bg': cards.css('background', val); break;
            case 'border': cards.css('border-color', val); break;
            case 'font': cards.css('font-family', val); break;
            case 'title_size': $('.preview-title').css('font-size', val + 'px'); break;
            case 'desc_size': $('.preview-desc').css('font-size', val + 'px'); break;
            case 'columns': grid.css('grid-template-columns', 'repeat(' + val + ', 1fr)'); break;
            case 'spacing': grid.css('gap', val + 'px'); break;
            case 'radius': cards.css('border-radius', val + 'px'); break;
            case 'btn_text': btn.text(val); break;
            case 'btn_radius': btn.css('border-radius', val + 'px'); break;
            case 'btn_style':
                if (val === 'filled') btn.css({background: $('[data-css="primary"]').val(), color: '#fff', border: 'none'});
                else if (val === 'outlined') btn.css({background: 'transparent', color: $('[data-css="primary"]').val(), border: '2px solid ' + $('[data-css="primary"]').val()});
                else btn.css({background: 'transparent', color: $('[data-css="primary"]').val(), border: 'none'});
                break;
            case 'btn_size':
                var p = val === 'small' ? '6px 12px' : (val === 'large' ? '14px 28px' : '10px 20px');
                btn.css('padding', p);
                break;
            case 'card_style':
                if (val === 'minimal') cards.css({border: 'none', boxShadow: '0 2px 8px rgba(0,0,0,0.1)'});
                else if (val === 'modern') cards.css({border: 'none', boxShadow: '0 4px 15px rgba(0,0,0,0.1)', background: 'linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%)'});
                else cards.css({border: '1px solid ' + $('[data-css="border"]').val(), boxShadow: 'none', background: $('[data-css="bg"]').val()});
                break;
            case 'show_logo': $('.preview-card-logo').toggle(this.checked); break;
            case 'show_location': $('.meta-location').toggle(this.checked); break;
            case 'show_salary': $('.meta-salary').toggle(this.checked); break;
            case 'show_deadline': $('.meta-deadline').toggle(this.checked); break;
            case 'show_type': $('.meta-type').toggle(this.checked); break;
            case 'show_category': $('.meta-category').toggle(this.checked); break;
            case 'show_description': $('.preview-desc').toggle(this.checked); break;
        }
    });

    // Initialize visibility
    $('[data-css^="show_"]').each(function() { $(this).trigger('change'); });

    // Reset defaults
    $('#reset-defaults').click(function() {
        if (confirm('Reset all styles to defaults?')) location.reload();
    });
});
</script>
