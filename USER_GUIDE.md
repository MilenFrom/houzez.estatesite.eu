# Houzez Data Manager - Complete User Guide

Welcome to the Houzez Data Manager! This guide will help you understand and use all the features of the visual dashboard interface.

---

## Table of Contents

1. [Introduction](#introduction)
2. [What Does This Tool Do?](#what-does-this-tool-do)
3. [Getting Started](#getting-started)
4. [Dashboard Overview](#dashboard-overview)
5. [Using the Dashboard](#using-the-dashboard)
6. [Understanding the Operations](#understanding-the-operations)
7. [Reading the Dashboard](#reading-the-dashboard)
8. [Troubleshooting](#troubleshooting)
9. [Best Practices](#best-practices)
10. [FAQ](#faq)

---

## Introduction

The Houzez Data Manager is a visual web-based tool that helps you manage Bulgarian translations and custom real estate fields for your Houzez WordPress theme. Instead of running command-line scripts, you can now use a beautiful, user-friendly dashboard to perform updates with real-time feedback.

### Who is this for?

- **WordPress Site Administrators** managing Houzez real estate websites
- **Real Estate Agencies** using Houzez theme in Bulgaria
- **Web Developers** maintaining Houzez installations
- **Anyone** who needs to update Bulgarian translations and custom fields

---

## What Does This Tool Do?

### Primary Functions

The Houzez Data Manager performs two main operations:

#### 1. **Translation Updates**
- Updates all Bulgarian language strings in your Houzez theme
- Translates interface elements like buttons, labels, and messages
- Covers 416+ translation strings including:
  - Search forms (property type, bedrooms, location, etc.)
  - Property detail pages
  - Contact forms
  - User dashboard
  - Agent and agency profiles

#### 2. **Custom Field Management**
- Adds and updates Bulgarian-specific real estate fields
- Creates 9 custom property fields:
  - **Етаж** (Floor) - Floor number selector (1-15)
  - **Етажи** (Total Floors) - Building height (1-15)
  - **Обзавеждане** (Furnishing) - Furnished/Semi-furnished/Unfurnished
  - **Вид строителство** (Construction Type) - Brick/Panel/EPK/Metal/Other
  - **Цена кв.м.** (Price per m²) - Numeric field
  - **Отопление** (Heating Type) - District/Electric/Gas/Climate/etc.
  - **Ново строителство** (New Construction) - Yes/No
  - **Балкони (бр.)** (Balcony Count) - Numeric
  - **Тоалетни/Бани (бр.)** (Toilet/Bathroom Count) - Numeric

### How It Works

1. The tool fetches data from remote JSON files:
   - `https://houzez.estatesite.eu/translations.json` - Translation strings
   - `https://houzez.estatesite.eu/custom_fields.json` - Field definitions

2. Processes the data and validates it

3. Updates your WordPress database with the new values

4. Provides real-time feedback on progress and results

---

## Getting Started

### Prerequisites

Before using the dashboard, ensure:

- ✅ WordPress is installed and running
- ✅ Houzez theme is installed and activated
- ✅ You have administrator access to your WordPress site
- ✅ The files are in your WordPress root directory:
  - `dashboard.html`
  - `hzd-api.php`
  - `hzd.php`

### Accessing the Dashboard

1. Open your web browser
2. Navigate to: `https://your-domain.com/dashboard.html`
   - Replace `your-domain.com` with your actual domain
   - Example: `https://estatesite.eu/dashboard.html`

3. The dashboard will load and display "Status: Idle"

---

## Dashboard Overview

The dashboard consists of four main sections:

### 1. Header Section
**Location:** Top of the page
**Contains:**
- Title: "Houzez Data Manager Dashboard"
- Description: Brief explanation of the tool's purpose

### 2. Operations Control Panel
**Location:** Below header
**Contains:** Three action buttons

- **Update Translations** (Purple button)
  - Updates only the Bulgarian translations
  - Processes ~416 translation strings
  - Takes approximately 5-10 seconds

- **Update Custom Fields** (Pink button)
  - Updates only the custom real estate fields
  - Processes 9 custom fields
  - Takes approximately 3-5 seconds

- **Run Both Operations** (Blue button)
  - Executes both translations and custom fields
  - Runs operations sequentially
  - Takes approximately 10-15 seconds total

### 3. Status Panel
**Location:** Middle section
**Contains:**

#### Status Badge
- Shows current operation state
- Color-coded indicators:
  - **Gray (Idle)** - No operation running
  - **Blue (Processing)** - Operation in progress
  - **Green (Completed Successfully)** - Operation finished successfully
  - **Red (Operation Failed)** - Operation encountered an error

#### Loading Spinner
- Animated spinner appears when operations are running
- Disappears when operation completes

#### Statistics Cards (4 cards displaying metrics)

1. **Translations Processed**
   - Total number of translation strings updated
   - Increments with each translation operation

2. **Custom Fields Updated**
   - Total number of custom fields created/updated
   - Increments with each custom field operation

3. **Total Operations**
   - Count of all operations performed in current session
   - Includes both successful and failed attempts

4. **Success Rate**
   - Percentage of successful operations
   - Calculated as: (Successful Operations / Total Operations) × 100%

#### Progress Bar
- Visual indicator showing operation completion
- Fills from 0% to 100% during execution
- Displays percentage text inside the bar

### 4. Activity Log Panel
**Location:** Bottom section
**Contains:**

- **Dark terminal-style interface** - Easy to read logs
- **Timestamped entries** - Each log has a timestamp
- **Color-coded messages:**
  - **Blue** - Informational messages
  - **Green** - Success messages
  - **Orange** - Warning messages
  - **Red** - Error messages

- **Auto-scroll** - Automatically scrolls to newest entries
- **Detailed operation logs** - Shows each step of the process

---

## Using the Dashboard

### Running Your First Operation

#### Option 1: Update Translations Only

1. Click the **"Update Translations"** button
2. Watch the status change to "Processing"
3. Observe the progress bar fill to 100%
4. Check the activity log for detailed steps
5. When complete, status shows "Completed Successfully"
6. Statistics update to show number of translations processed

**When to use:** When you only need to update language strings, such as after:
- Changing translation text
- Adding new labels
- Fixing translation errors

#### Option 2: Update Custom Fields Only

1. Click the **"Update Custom Fields"** button
2. Monitor the real-time progress
3. Review the activity log for field updates
4. Verify completion status

**When to use:** When you only need to update property fields, such as:
- Adding new field options
- Modifying field types
- Changing field labels

#### Option 3: Run Both Operations

1. Click the **"Run Both Operations"** button
2. Operations run sequentially:
   - First: Translations
   - Second: Custom Fields
3. Watch both sets of statistics update
4. Review comprehensive logs for both operations

**When to use:**
- Initial setup of your Houzez site
- Major updates affecting both translations and fields
- Ensuring everything is synchronized

### Understanding the Process Flow

When you click any operation button:

**Step 1: Initialization** (Instant)
- Button becomes disabled (prevents double-clicking)
- Status changes to "Processing"
- Loading spinner appears
- Progress bar resets to 0%

**Step 2: Data Fetching** (2-3 seconds)
- Log shows: "Fetching data from: [URL]"
- Tool downloads JSON data from remote server
- Log shows: "Data fetched successfully (X bytes)"

**Step 3: Data Validation** (1 second)
- Log shows: "JSON parsed successfully"
- Data is validated for correct format
- Log shows: "Found X translation keys" or "Found X custom fields"

**Step 4: Database Update** (2-5 seconds)
- Progress bar fills gradually
- Log shows: "Retrieving Houzez options from database"
- Log shows: "Updating Houzez options in database"
- Individual field updates appear in log

**Step 5: Completion** (Instant)
- Progress bar reaches 100%
- Status changes to "Completed Successfully"
- Log shows: "✓ Database updated successfully"
- Statistics cards update with new counts
- After 2 seconds, status returns to "Idle"
- Button re-enables for next operation

### Reading the Activity Log

The activity log provides detailed information about each operation. Here's how to interpret it:

#### Log Entry Format
```
[HH:MM:SS] Message text
```

#### Example Successful Translation Update:
```
[14:23:45] Starting operation: translate
[14:23:45] === Starting Translation Update ===
[14:23:46] Fetching data from: https://houzez.estatesite.eu/translations.json
[14:23:47] Data fetched successfully (21365 bytes)
[14:23:47] JSON parsed successfully
[14:23:47] Retrieving Houzez options from database
[14:23:48] Found 416 translation keys
[14:23:49] Updating Houzez options in database
[14:23:50] ✓ Database updated successfully
[14:23:50] === Translation Update Complete ===
```

#### Example Custom Fields Update:
```
[14:25:12] Starting operation: custom-fields
[14:25:12] === Starting Custom Fields Update ===
[14:25:13] Fetching data from: https://houzez.estatesite.eu/custom_fields.json
[14:25:14] Data fetched successfully (2124 bytes)
[14:25:14] JSON parsed successfully
[14:25:14] Found 9 custom fields
[14:25:15] ✓ Updated field: floor
[14:25:15] ✓ Updated field: floor_max
[14:25:15] ✓ Updated field: furnishing
[14:25:16] ✓ Updated field: build_type
[14:25:16] ✓ Updated field: pricePerM
[14:25:16] ✓ Updated field: heating_type
[14:25:17] ✓ Updated field: new_construction
[14:25:17] ✓ Updated field: balconyCount
[14:25:17] ✓ Updated field: toiletCount
[14:25:18] === Custom Fields Update Complete ===
```

#### Log Symbols Meaning:
- **✓** - Success indicator
- **✗** - Error indicator
- **⚠** - Warning indicator
- **===** - Section separator

---

## Reading the Dashboard

### Status Indicators

#### Status Badge Colors
- **Gray background** - System is idle, ready for operations
- **Blue background** - Operation currently running
- **Green background** - Last operation completed successfully
- **Red background** - Last operation failed

### Statistics Interpretation

#### Translations Processed
- **Initial value:** 0
- **After first update:** 416 (or current count)
- **Accumulates** over multiple operations
- **Resets** when you refresh the page

#### Custom Fields Updated
- **Initial value:** 0
- **After first update:** 9 (or current count)
- **Accumulates** over multiple operations
- **Resets** when you refresh the page

#### Total Operations
- Counts every button click
- Includes both successful and failed operations
- Use to track dashboard usage

#### Success Rate
- **100%** - All operations successful
- **Below 100%** - Some operations failed
- **Formula:** (Successful / Total) × 100%

### Progress Bar States

- **0% (Empty)** - Operation not started or just initialized
- **1-99% (Filling)** - Operation in progress
- **100% (Full)** - Operation completed
- **Color:** Purple gradient when filled

---

## Understanding the Operations

### Translation Operation in Detail

**What it updates:**
The translation operation updates the `houzez_options` table in your WordPress database with Bulgarian language strings.

**Data source:**
`https://houzez.estatesite.eu/translations.json`

**Example translations included:**

| English Original | Bulgarian Translation | Usage |
|-----------------|---------------------|-------|
| Featured | Топ | Featured property label |
| Property | Имот | Property singular |
| Properties | Имоти | Property plural |
| Search | Търсене | Search button |
| Bedrooms | Спални | Bedroom label |
| Price | Цена | Price label |

**Database impact:**
- Table: `wp_options`
- Option name: `houzez_options`
- Action: Merge new values with existing
- Preserves: Other theme settings

**Where you'll see changes:**
- Property search forms
- Property detail pages
- Contact forms
- User dashboard
- Agent/agency profiles
- All frontend labels and buttons

### Custom Fields Operation in Detail

**What it creates:**
Individual WordPress options for each custom field with their configuration.

**Data source:**
`https://houzez.estatesite.eu/custom_fields.json`

**Field structure example:**
```json
{
  "floor": {
    "label": "Етаж",
    "type": "select",
    "values": {
      "1": "1",
      "2": "2",
      ...
      "15": "15"
    }
  }
}
```

**Database impact:**
- Creates options: `houzez_custom_field_floor`, `houzez_custom_field_furnishing`, etc.
- Each option stores the field configuration
- Fields become available in property submission forms

**Where you'll see changes:**
- Add/Edit Property page in admin
- Property submission forms
- Property detail pages
- Search filters (if configured)

### Both Operations

When running both operations:
1. **First:** Translations execute completely
2. **Then:** Custom fields execute
3. **Result:** Combined statistics and logs
4. **Benefit:** Ensures complete synchronization

---

## Troubleshooting

### Common Issues and Solutions

#### Issue: Dashboard shows "Connection Error"

**Possible causes:**
- `hzd-api.php` file is missing
- File permissions are incorrect
- WordPress is not properly installed

**Solutions:**
1. Verify `hzd-api.php` exists in the same directory as `dashboard.html`
2. Check file permissions: `chmod 644 hzd-api.php`
3. Verify `wp-load.php` is accessible
4. Check browser console (F12) for JavaScript errors

#### Issue: Operation fails with error message

**Possible causes:**
- JSON source URLs are unreachable
- Database write permissions issue
- WordPress options table locked

**Solutions:**
1. Test JSON URLs in browser:
   - Visit: `https://houzez.estatesite.eu/translations.json`
   - Visit: `https://houzez.estatesite.eu/custom_fields.json`
   - Should display JSON data
2. Check database user has UPDATE privileges
3. Review activity log for specific error messages
4. Check WordPress database connection

#### Issue: Progress bar stuck at certain percentage

**Possible causes:**
- JavaScript timeout
- Server timeout
- Network interruption

**Solutions:**
1. Refresh the page and try again
2. Check server error logs
3. Increase PHP `max_execution_time` if needed
4. Check network connectivity

#### Issue: Statistics don't update

**Possible causes:**
- Operation failed silently
- JavaScript error
- Browser cache issue

**Solutions:**
1. Check activity log for error messages
2. Open browser console (F12) for errors
3. Clear browser cache and refresh
4. Try in different browser

#### Issue: Changes don't appear on website

**Possible causes:**
- WordPress caching
- Theme cache
- Browser cache
- Wrong database/site

**Solutions:**
1. Clear WordPress cache (if using cache plugin)
2. Clear browser cache
3. Check you're updating the correct site
4. Verify Houzez theme is active
5. Check database options were actually updated

#### Issue: Buttons remain disabled

**Possible causes:**
- JavaScript error during operation
- Browser tab lost focus
- Operation timed out

**Solutions:**
1. Refresh the page
2. Check browser console for errors
3. Try in incognito/private window

---

## Best Practices

### When to Update

#### Run Translations Update:
- ✅ After installing Houzez theme
- ✅ After Houzez theme updates
- ✅ When translation files change
- ✅ When adding new language strings
- ✅ To fix translation errors

#### Run Custom Fields Update:
- ✅ After installing Houzez theme
- ✅ When adding new property fields
- ✅ When modifying field options
- ✅ When field definitions change

#### Run Both Operations:
- ✅ Initial Houzez installation
- ✅ Major system updates
- ✅ Moving to new server
- ✅ After database restoration

### Safety Recommendations

1. **Backup First**
   - Always backup your database before running operations
   - Use WordPress backup plugins or manual exports
   - Keep at least one working backup

2. **Test on Staging**
   - If you have a staging environment, test there first
   - Verify results before applying to production

3. **Monitor Logs**
   - Always review the activity log after operations
   - Look for any warning or error messages
   - Verify all expected items were updated

4. **Verify Results**
   - Check your website frontend after updates
   - Test property submission forms
   - Verify translations display correctly

5. **Keep Records**
   - Note which operations you run and when
   - Screenshot success messages for records
   - Keep track of custom modifications

### Security Best Practices

1. **Restrict Access**
   - Add password protection to dashboard
   - Use `.htaccess` authentication
   - Remove dashboard files when not in use

2. **Use HTTPS**
   - Always access dashboard via HTTPS
   - Ensures encrypted communication

3. **Monitor Usage**
   - Check activity logs regularly
   - Be aware of unauthorized access attempts

4. **Regular Updates**
   - Keep WordPress updated
   - Keep Houzez theme updated
   - Monitor for security advisories

---

## FAQ

### General Questions

**Q: How often should I run updates?**
A: Only when your translation or field definition files change. There's no need for regular updates unless you're making changes to the source JSON files.

**Q: Will this override my custom translations?**
A: Yes, if you've manually edited translations in the database that also exist in the JSON files, they will be overwritten. Custom translations not in the JSON files will be preserved.

**Q: Can I run operations multiple times?**
A: Yes, operations are idempotent - running them multiple times will produce the same result.

**Q: Do I need to run both operations?**
A: Not necessarily. Run only the operation you need. Use "Both" for initial setup or complete synchronization.

**Q: Will this work with other themes?**
A: No, this tool is specifically designed for the Houzez theme and its option structure.

### Technical Questions

**Q: What database tables are modified?**
A: Only the `wp_options` table is modified (prefix may vary).

**Q: Can I use different JSON sources?**
A: Currently, URLs are hardcoded in `hzd-api.php`. You can edit the file to change sources.

**Q: Does this support multisite?**
A: It works on the site where WordPress loads. For multisite, run from the specific site's directory.

**Q: What happens if the JSON source is unavailable?**
A: The operation will fail with a connection error message in the activity log.

**Q: Can I schedule automatic updates?**
A: Not currently. This is a planned feature for future versions.

### Error Messages

**Q: "Failed to load WordPress" - what does this mean?**
A: The `hzd-api.php` file cannot find or load WordPress. Verify `wp-load.php` exists and is accessible.

**Q: "Invalid JSON format" - what should I do?**
A: The source JSON file has syntax errors. Validate the JSON files using a JSON validator.

**Q: "Failed to update options in the database" - why?**
A: Database write failed. Check database permissions and WordPress database connection.

### Usage Questions

**Q: Can multiple users use this simultaneously?**
A: Yes, but it's not recommended. Run one operation at a time.

**Q: Do I need to be logged into WordPress?**
A: Currently no, but this is a security concern. Adding authentication is recommended.

**Q: Will this affect live site performance?**
A: Operations are quick (5-15 seconds) with minimal impact. However, run during low-traffic periods if possible.

**Q: Can I undo an operation?**
A: Not currently. Always backup before running operations. Rollback feature is planned.

**Q: Where are the logs stored?**
A: Logs are only displayed in the dashboard during operation. They're not permanently stored (this is a planned feature).

---

## Next Steps

Now that you understand the dashboard:

1. **Bookmark** the dashboard URL for easy access
2. **Backup** your database before first use
3. **Run** your first operation and observe the results
4. **Verify** changes on your website
5. **Keep** this guide handy for reference

For advanced features, technical documentation, and developer information, see:
- `TECHNICAL_DOCS.md` - Developer documentation
- `DASHBOARD_README.md` - Installation and setup guide
- `API_REFERENCE.md` - API endpoint documentation

---

## Support

If you encounter issues not covered in this guide:

1. Check the activity log for specific error messages
2. Review the troubleshooting section
3. Verify all prerequisites are met
4. Check WordPress and PHP error logs
5. Review browser console for JavaScript errors

---

**Version:** 1.0
**Last Updated:** 2025-11-15
**Maintained by:** Houzez Data Manager Team

