<?php
class Ajira_Styles {
    public function __construct() {
        add_action('wp_head', array($this, 'output_custom_styles'));
    }

    public function output_custom_styles() {
        $s = get_option('ajira_styles', array());
        $d = array(
            'primary_color' => '#399942', 'secondary_color' => '#2d7a35', 'text_color' => '#333333',
            'meta_color' => '#666666', 'bg_color' => '#ffffff', 'border_color' => '#e0e0e0',
            'font_family' => 'Inter', 'title_size' => '20', 'desc_size' => '14',
            'card_spacing' => '20', 'border_radius' => '8', 'card_style' => 'default',
            'btn_style' => 'filled', 'btn_size' => 'medium', 'btn_radius' => '5'
        );
        $s = wp_parse_args($s, $d);

        $shadow = $s['card_style'] === 'minimal' ? 'box-shadow:0 2px 8px rgba(0,0,0,0.1);border:none;' : 
                 ($s['card_style'] === 'modern' ? 'box-shadow:0 4px 15px rgba(0,0,0,0.1);border:none;background:linear-gradient(135deg,#f5f7fa 0%,#c3cfe2 100%);' : '');
        
        $btn_padding = $s['btn_size'] === 'small' ? '6px 12px' : ($s['btn_size'] === 'large' ? '14px 28px' : '10px 20px');
        $btn_bg = $s['btn_style'] === 'filled' ? "background:{$s['primary_color']};color:#fff;" : 
                 ($s['btn_style'] === 'outlined' ? "background:transparent;color:{$s['primary_color']};border:2px solid {$s['primary_color']};" : "background:transparent;color:{$s['primary_color']};");
        ?>
        <style id="ajira-custom-styles">
        .ajira-job-listings{gap:<?php echo esc_attr($s['card_spacing']); ?>px;font-family:<?php echo esc_attr($s['font_family']); ?>,sans-serif;}
        .ajira-job-item{background:<?php echo esc_attr($s['bg_color']); ?>;border:1px solid <?php echo esc_attr($s['border_color']); ?>;border-radius:<?php echo esc_attr($s['border_radius']); ?>px;<?php echo $shadow; ?>}
        .ajira-job-title{font-size:<?php echo esc_attr($s['title_size']); ?>px;}
        .ajira-job-title a{color:<?php echo esc_attr($s['primary_color']); ?>;}
        .ajira-job-description{color:<?php echo esc_attr($s['text_color']); ?>;font-size:<?php echo esc_attr($s['desc_size']); ?>px;}
        .ajira-job-meta{color:<?php echo esc_attr($s['meta_color']); ?>;}
        .ajira-apply-button{<?php echo $btn_bg; ?>padding:<?php echo $btn_padding; ?>;border-radius:<?php echo esc_attr($s['btn_radius']); ?>px;}
        .ajira-apply-button:hover{filter:brightness(0.9);}
        </style>
        <?php
    }
}
