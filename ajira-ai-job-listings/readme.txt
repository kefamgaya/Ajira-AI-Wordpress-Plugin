=== Ajira AI Job Listings ===
Contributors: ajiraai
Tags: jobs, job listings, recruitment, ajira
Requires at least: 5.0
Tested up to: 6.4
Stable tag: 1.0.0
License: GPLv2 or later

Display your company's Ajira AI job listings with customizable themes.

== Description ==

Display your company's job listings from Ajira AI platform using a simple shortcode.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`
2. Activate the plugin
3. Go to Ajira AI → Settings and enter your Company UID
4. Add `[ajira_jobs]` shortcode to any page

== Shortcode Usage ==

`[ajira_jobs limit="10" theme="default" columns="2"]`

Parameters:
* limit - Number of jobs (default: 50)
* theme - default, modern, minimal
* columns - 1, 2, or 3
* show_location - yes/no
* show_salary - yes/no
* show_deadline - yes/no
