# Ajira AI WordPress Plugin

[![WordPress](https://img.shields.io/badge/WordPress-5.0%2B-blue.svg)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)](https://php.net/)
[![License](https://img.shields.io/badge/License-GPL%20v2-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

Display job listings from [Ajira AI](https://ajiraai.africa) on your WordPress website with a simple shortcode and visual customization.

![Plugin Preview](https://via.placeholder.com/800x400?text=Ajira+AI+Job+Listings+Preview)

## Features

- **Visual Style Editor** - Customize colors, fonts, and layout without code
- **Responsive Design** - Looks great on desktop, tablet, and mobile
- **Easy Setup** - Just enter your Company UID and go
- **Auto-sync** - Jobs update automatically from Ajira AI
- **Shortcode Support** - Place job listings anywhere on your site
- **Company Branding** - Display your logo on job cards

## Installation

### Download

**[Download Latest Release (ajira-ai-wordpress-plugin.zip)](https://github.com/kefamgaya/Ajira-AI-Wordpress-Plugin/raw/main/ajira-ai-wordpress-plugin.zip)**

### From ZIP file

1. Download the ZIP file above
2. Go to **WordPress Admin → Plugins → Add New → Upload Plugin**
3. Select the ZIP file and click **Install Now**
4. Click **Activate**

### Manual Installation

1. Download and extract the plugin
2. Upload `ajira-ai-job-listings` folder to `/wp-content/plugins/`
3. Activate via **WordPress Admin → Plugins**

## Configuration

1. Go to **WordPress Admin → Ajira AI**
2. Enter your **Company UID**
3. Click **Save Changes**

### Finding Your Company UID

1. Log in to [ajiraai.africa](https://ajiraai.africa)
2. Go to **Settings → Account**
3. Copy your **Company UID**

## Usage

Add the shortcode to any page or post:

```
[ajira_jobs]
```

### Shortcode Parameters

| Parameter | Default | Description |
|-----------|---------|-------------|
| `limit` | 50 | Number of jobs to display (max: 50) |
| `columns` | 1 | Number of columns (1, 2, or 3) |

**Examples:**

```
[ajira_jobs limit="10"]
[ajira_jobs columns="2"]
[ajira_jobs limit="6" columns="3"]
```

## Visual Editor

Customize your job listings appearance without writing CSS:

### Colors
- Primary Color (buttons, links)
- Text Color
- Background Color
- Border Color

### Typography
- Font Family (Inter, Arial, Georgia, Helvetica, Times New Roman)
- Title Size (12-32px)
- Description Size (12-18px)

### Layout
- Columns (1-3)
- Card Style (Default, Minimal, Modern)
- Spacing & Border Radius

### Button
- Custom Text
- Style (Filled, Outlined, Text)
- Size (Small, Medium, Large)

### Show/Hide
- Company Logo
- Location
- Salary
- Deadline
- Job Type
- Category
- Description

## API Integration

The plugin connects to the Ajira AI public API:

```
GET https://ajiraai.africa/api/embed/jobs/{company_uid}
```

### Response Format

```json
{
  "company": {
    "name": "Company Name",
    "logo": "https://ajiraai.africa/uploads/logo.png"
  },
  "jobs": [
    {
      "id": 123,
      "job_name": "Software Developer",
      "description": "Job description...",
      "location": "Dar es Salaam, Tanzania",
      "salary_min": 2000000,
      "salary_max": 3500000,
      "currency": "TZS",
      "type": "full-time",
      "category": "Technology",
      "deadline": "2025-12-31",
      "apply_link": "https://ajiraai.africa/jobs/123/apply"
    }
  ]
}
```

## Requirements

- WordPress 5.0+
- PHP 7.4+
- Active Ajira AI company account

## Frequently Asked Questions

**Q: Where do I get my Company UID?**  
A: Log in to ajiraai.africa → Settings → Account tab

**Q: How often do jobs update?**  
A: Jobs are cached for 5 minutes, then refreshed automatically

**Q: Can I display jobs from multiple companies?**  
A: No, the plugin displays jobs from one company per WordPress site

**Q: Why are no jobs showing?**  
A: Ensure you have active, approved job postings on Ajira AI

## Changelog

### 1.0.0
- Initial release
- Visual style editor
- Shortcode support
- Responsive job cards
- Company logo display

## Support

- Email: support@ajiraai.africa
- Website: [ajiraai.africa](https://ajiraai.africa)

## License

GPL v2 or later - see [LICENSE](LICENSE) for details.

---

Made by [Ajira AI](https://ajiraai.africa)
