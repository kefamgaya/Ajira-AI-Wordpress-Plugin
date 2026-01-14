# Ajira AI WordPress Plugin

Display your company's job listings from Ajira AI on your WordPress website.

## Installation

1. Download `ajira-ai-wordpress-plugin.zip`
2. Go to WordPress Admin → Plugins → Add New → Upload Plugin
3. Select the zip file and click Install Now
4. Click Activate

## Setup

1. Go to WordPress Admin → Ajira AI
2. Enter your **Company UID** (find it in your Ajira AI dashboard → Settings → Account tab)
3. Click **Test Connection** to verify
4. Click **Save Changes**

## Usage

Add this shortcode to any page or post:

```
[ajira_jobs]
```

With options:
```
[ajira_jobs limit="10" columns="2"]
```

**Parameters:**
- `limit` - Number of jobs to show (default: 50, max: 50)
- `columns` - Number of columns: 1, 2, or 3

---

## Visual Editor

Customize how your job listings look without writing any code.

### Accessing the Visual Editor

1. Go to WordPress Admin → Ajira AI
2. Click the **Visual Editor** tab
3. Adjust settings on the left, see changes on the right

### Color Options

| Setting | Description |
|---------|-------------|
| Primary Color | Buttons and job title links |
| Secondary Color | Hover effects |
| Text Color | Job descriptions |
| Meta Color | Location, salary, deadline text |
| Background Color | Job card background |
| Border Color | Job card border |

### Font Options

| Setting | Description |
|---------|-------------|
| Font Family | Choose from Inter, Arial, Georgia, Times New Roman, Helvetica |
| Title Size | Job title size (12-32px) |
| Description Size | Description text size (12-18px) |

### Layout Options

| Setting | Description |
|---------|-------------|
| Columns | 1, 2, or 3 columns |
| Card Style | Default, Minimal (shadow), or Modern (gradient) |
| Spacing | Gap between job cards (10-40px) |
| Border Radius | Rounded corners (0-20px) |

### Button Options

| Setting | Description |
|---------|-------------|
| Button Text | Change "Apply Now" to anything |
| Button Style | Filled, Outlined, or Text Only |
| Button Size | Small, Medium, or Large |
| Button Radius | Button corner roundness |

### Show/Hide Options

Toggle what information appears on job cards:

- ✅ Company Logo
- ✅ Location
- ✅ Salary
- ✅ Deadline
- ✅ Job Type
- ✅ Category
- ✅ Description

### Live Preview

The right side shows a live preview that updates instantly as you make changes. Click **Save Changes** when you're happy with the design.

---

## Finding Your Company UID

1. Log in to your Ajira AI account at ajiraai.africa
2. Go to **Settings** (click your profile icon)
3. Click the **Account** tab
4. Copy your **Company UID**

---

## API Response Structure

When the plugin fetches your jobs, it receives this data:

```json
{
  "company": {
    "name": "Tech Solutions Ltd",
    "logo": "https://ajiraai.africa/uploads/logos/company-logo.png"
  },
  "jobs": [
    {
      "id": 123,
      "job_name": "Senior Software Developer",
      "slug": "123-senior-software-developer",
      "description": "We are looking for an experienced developer...",
      "location": "Dar es Salaam, Tanzania",
      "salary_min": 2000000,
      "salary_max": 3500000,
      "currency": "TZS",
      "type": "full-time",
      "category": "Technology",
      "deadline": "2025-12-31",
      "apply_link": "https://ajiraai.africa/jobs/123/apply",
      "posted_at": "2025-01-15T10:30:00Z"
    }
  ]
}
```

### Field Descriptions

**Company:**
- `name` - Your company name
- `logo` - URL to your company logo (or null)

**Jobs:**
- `id` - Unique job ID
- `job_name` - Job title
- `description` - Full job description
- `location` - Job location
- `salary_min` / `salary_max` - Salary range (or null)
- `currency` - Currency code (TZS, USD, KSH, etc.)
- `type` - full-time, part-time, contract, internship
- `category` - Job category
- `deadline` - Application deadline (or null)
- `apply_link` - Direct application URL

---

## Troubleshooting

**"Company UID is required"**
- Enter your Company UID in plugin settings

**"Company not found"**
- Double-check your Company UID is correct
- Make sure you copied it from Ajira AI dashboard → Settings → Account

**"No active jobs available"**
- Your company has no active job postings
- Check your Ajira AI dashboard to post jobs

**Jobs not updating**
- Jobs are cached for 5 minutes
- Wait a few minutes or clear your WordPress cache

---

## Support

Contact: support@ajiraai.africa
