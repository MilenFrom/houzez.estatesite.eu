# Houzez Data Manager - Dashboard

A visual web interface for tracking and managing Houzez theme translations and custom fields.

## Features

- **Real-time Progress Tracking** - Visual progress bars and status indicators
- **Activity Logging** - Detailed logs of all operations with timestamps
- **Statistics Dashboard** - Track translations, custom fields, and success rates
- **Beautiful UI** - Modern gradient design with smooth animations
- **AJAX-Powered** - No page reloads, seamless user experience

## Files

- `dashboard.html` - Main dashboard interface
- `hzd-api.php` - Backend API for processing operations
- `hzd.php` - Original CLI script (still functional)

## Setup

### 1. Place Files in WordPress Root

All files should be in your WordPress installation root directory:

```
/your-wordpress-site/
├── wp-load.php
├── dashboard.html
├── hzd-api.php
├── hzd.php
├── custom_fields.json
└── translations.json
```

### 2. Ensure WordPress is Loaded

The `hzd-api.php` file requires WordPress to be properly installed and the `wp-load.php` file to be accessible.

### 3. Access the Dashboard

Navigate to: `https://your-domain.com/dashboard.html`

## Usage

### Dashboard Interface

The dashboard provides three operation buttons:

1. **Update Translations** - Updates all Bulgarian translations from `translations.json`
2. **Update Custom Fields** - Updates custom real estate fields from `custom_fields.json`
3. **Run Both Operations** - Executes both operations sequentially

### Features Overview

#### Status Panel
- **Real-time Status Badge** - Shows current operation state (Idle, Processing, Success, Error)
- **Progress Bar** - Visual indication of operation progress
- **Statistics Cards**:
  - Translations Processed
  - Custom Fields Updated
  - Total Operations
  - Success Rate

#### Activity Log
- Color-coded log entries (Info, Success, Warning, Error)
- Timestamps for all operations
- Auto-scrolling to latest entry
- Dark terminal-style interface

### Operations

#### Translate Operation
- Fetches translations from `https://houzez.estatesite.eu/translations.json`
- Merges ~416 Bulgarian translation strings
- Updates `houzez_options` in WordPress database
- Covers: Search forms, property details, contact forms, dashboards

#### Custom Fields Operation
- Fetches field definitions from `https://houzez.estatesite.eu/custom_fields.json`
- Updates 9 custom Bulgarian real estate fields:
  - Floor (Етаж)
  - Total Floors (Етажи)
  - Furnishing (Обзавеждане)
  - Construction Type (Вид строителство)
  - Price per m² (Цена кв.м.)
  - Heating Type (Отопление)
  - New Construction (Ново строителство)
  - Balcony Count (Балкони)
  - Toilet/Bathroom Count (Тоалетни/Бани)

## Command Line (Original Method)

The original CLI script still works:

```bash
# Update translations
php hzd.php -translate

# Update custom fields
php hzd.php -custom-fields
```

## Technical Details

### API Endpoint: hzd-api.php

**Request:**
```
POST /hzd-api.php
Content-Type: application/x-www-form-urlencoded

operation=translate|custom-fields|both
```

**Response:**
```json
{
  "success": true,
  "message": "Translations have been applied successfully (416 items)",
  "logs": [
    "=== Starting Translation Update ===",
    "Fetching data from: https://houzez.estatesite.eu/translations.json",
    "Data fetched successfully (21365 bytes)",
    "JSON parsed successfully",
    "Found 416 translation keys",
    "✓ Database updated successfully",
    "=== Translation Update Complete ==="
  ],
  "translationsCount": 416,
  "fieldsCount": 0
}
```

### Security Considerations

⚠️ **Important Security Notes:**

1. **No Authentication** - Currently, anyone can access the dashboard
2. **Recommended Actions**:
   - Add `.htaccess` password protection
   - Implement WordPress authentication
   - Restrict access by IP address
   - Remove dashboard files after use

### Example .htaccess Protection

Create a `.htaccess` file in the same directory:

```apache
<FilesMatch "^(dashboard\.html|hzd-api\.php)$">
    AuthType Basic
    AuthName "Restricted Access"
    AuthUserFile /path/to/.htpasswd
    Require valid-user
</FilesMatch>
```

## Troubleshooting

### Dashboard Shows Connection Error

1. Check that `hzd-api.php` is in the correct directory
2. Ensure WordPress is properly installed
3. Check browser console for JavaScript errors
4. Verify file permissions (644 for PHP files)

### Operations Fail

1. Check `wp-load.php` is accessible
2. Verify JSON URLs are reachable:
   - `https://houzez.estatesite.eu/translations.json`
   - `https://houzez.estatesite.eu/custom_fields.json`
3. Ensure database write permissions
4. Check PHP error logs

### No Data Updates

1. Verify WordPress `houzez_options` table exists
2. Check database user has UPDATE privileges
3. Ensure Houzez theme is installed and active

## Browser Compatibility

- Chrome/Edge 90+
- Firefox 88+
- Safari 14+
- Opera 76+

## Version History

- **v1.0** - Initial release with dashboard interface
  - Visual progress tracking
  - Real-time logging
  - Statistics dashboard
  - AJAX-powered operations

## Support

For issues related to:
- **Houzez Theme** - Contact Favethemes support
- **WordPress** - Check WordPress documentation
- **This Dashboard** - Review the code and logs for debugging

## License

This tool is provided as-is for managing Houzez theme localization.
