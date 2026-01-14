<?php
$jobs = isset($jobs) ? $jobs : array();
$theme = isset($theme) ? $theme : 'default';
$columns = isset($columns) ? $columns : 1;
$company_info = isset($company_info) ? $company_info : null;

$s = get_option('ajira_styles', array());
$show = array(
    'logo' => !isset($s['show_logo']) || $s['show_logo'],
    'location' => !isset($s['show_location']) || $s['show_location'],
    'salary' => !isset($s['show_salary']) || $s['show_salary'],
    'deadline' => !isset($s['show_deadline']) || $s['show_deadline'],
    'type' => !empty($s['show_type']),
    'category' => !empty($s['show_category']),
    'description' => !isset($s['show_description']) || $s['show_description']
);
$btn_text = !empty($s['btn_text']) ? $s['btn_text'] : 'Apply Now';
$cols = !empty($s['columns']) ? $s['columns'] : $columns;
?>

<?php if ($company_info && !empty($company_info['name'])): ?>
    <div class="ajira-company-header">
        <h2 class="ajira-company-name"><?php echo esc_html($company_info['name']); ?></h2>
    </div>
<?php endif; ?>

<div class="ajira-job-listings ajira-theme-<?php echo esc_attr($theme); ?>" data-columns="<?php echo esc_attr($cols); ?>">
    <?php foreach ($jobs as $job): ?>
        <div class="ajira-job-item">
            <?php if ($show['logo'] && $company_info && !empty($company_info['logo'])): ?>
                <img src="<?php echo esc_url($company_info['logo']); ?>" alt="<?php echo esc_attr($company_info['name']); ?>" class="ajira-card-logo" />
            <?php endif; ?>
            
            <h3 class="ajira-job-title">
                <a href="<?php echo esc_url('https://ajiraai.africa/jobs/' . $job['id']); ?>" target="_blank">
                    <?php echo esc_html($job['job_name']); ?>
                </a>
            </h3>

            <div class="ajira-job-meta">
                <?php if ($show['location'] && !empty($job['location'])): ?>
                    <span class="ajira-meta-location"><?php echo esc_html($job['location']); ?></span>
                <?php endif; ?>

                <?php if ($show['salary'] && !empty($job['salary_min'])): ?>
                    <span class="ajira-meta-salary">
                        <?php
                        $currency = !empty($job['currency']) ? $job['currency'] : 'USD';
                        echo esc_html($currency . ' ' . number_format($job['salary_min']));
                        if (!empty($job['salary_max'])) {
                            echo ' - ' . esc_html(number_format($job['salary_max']));
                        }
                        ?>
                    </span>
                <?php endif; ?>

                <?php if ($show['type'] && !empty($job['type'])): ?>
                    <span class="ajira-meta-type"><?php echo esc_html(ucfirst($job['type'])); ?></span>
                <?php endif; ?>

                <?php if ($show['category'] && !empty($job['category'])): ?>
                    <span class="ajira-meta-category"><?php echo esc_html($job['category']); ?></span>
                <?php endif; ?>

                <?php if ($show['deadline'] && !empty($job['deadline'])): ?>
                    <span class="ajira-meta-deadline">Deadline: <?php echo esc_html(date('M d, Y', strtotime($job['deadline']))); ?></span>
                <?php endif; ?>
            </div>

            <?php if ($show['description'] && !empty($job['description'])): ?>
                <div class="ajira-job-description">
                    <?php echo wp_trim_words(wp_strip_all_tags($job['description']), 30, '...'); ?>
                </div>
            <?php endif; ?>

            <div class="ajira-job-footer">
                <?php $apply_url = !empty($job['apply_link']) ? $job['apply_link'] : 'https://ajiraai.africa/jobs/' . $job['id'] . '/apply'; ?>
                <a href="<?php echo esc_url($apply_url); ?>" class="ajira-apply-button" target="_blank"><?php echo esc_html($btn_text); ?></a>
            </div>
        </div>
    <?php endforeach; ?>
</div>
