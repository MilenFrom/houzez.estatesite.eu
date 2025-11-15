# Houzez Data Manager - Technical Documentation

This document provides technical details for developers, system administrators, and advanced users.

---

## Table of Contents

1. [Architecture Overview](#architecture-overview)
2. [File Structure](#file-structure)
3. [API Reference](#api-reference)
4. [Database Schema](#database-schema)
5. [Data Flow](#data-flow)
6. [Code Examples](#code-examples)
7. [Security Considerations](#security-considerations)
8. [Performance Optimization](#performance-optimization)
9. [Customization Guide](#customization-guide)
10. [Development Setup](#development-setup)
11. [Debugging](#debugging)

---

## Architecture Overview

### System Components

```
┌─────────────────────┐
│   dashboard.html    │  ← Frontend (User Interface)
│   (Client-side)     │
└──────────┬──────────┘
           │ AJAX POST
           ↓
┌─────────────────────┐
│    hzd-api.php      │  ← Backend API
│   (Server-side)     │
└──────────┬──────────┘
           │
           ├─→ WordPress Core (wp-load.php)
           │
           ├─→ Remote JSON Sources
           │   ├─ translations.json
           │   └─ custom_fields.json
           │
           ↓
┌─────────────────────┐
│  WordPress Database │
│    (wp_options)     │
└─────────────────────┘
```

### Technology Stack

**Frontend:**
- HTML5
- CSS3 (Vanilla, no frameworks)
- JavaScript (ES6+, Vanilla)
- Fetch API for AJAX

**Backend:**
- PHP 7.2+ (recommended: 7.4 or 8.0+)
- WordPress 5.0+
- MySQL/MariaDB

**External Dependencies:**
- WordPress Core Functions
- Houzez Theme (for option structure)

---

## File Structure

```
/wordpress-root/
│
├── dashboard.html          # Frontend interface
├── hzd-api.php            # Backend API endpoint
├── hzd.php                # CLI script (legacy)
│
├── custom_fields.json     # Field definitions (local copy)
├── translations.json      # Translation strings (local copy)
│
├── USER_GUIDE.md          # End-user documentation
├── TECHNICAL_DOCS.md      # This file
├── DASHBOARD_README.md    # Setup instructions
│
└── wp-load.php            # WordPress bootstrap (existing)
```

### File Details

#### dashboard.html (329 lines)
- **Purpose:** User interface
- **Dependencies:** None (standalone HTML)
- **Browser Support:** Modern browsers (Chrome 90+, Firefox 88+, Safari 14+)
- **Key Features:**
  - Responsive design
  - Real-time updates
  - AJAX communication
  - No external libraries

#### hzd-api.php (201 lines)
- **Purpose:** REST API endpoint
- **Dependencies:** WordPress core, wp-load.php
- **PHP Version:** 7.2+
- **Key Features:**
  - JSON response format
  - Error handling
  - Logging system
  - WordPress integration

#### hzd.php (83 lines)
- **Purpose:** Command-line interface
- **Dependencies:** WordPress core
- **Usage:** `php hzd.php -translate | -custom-fields`
- **Status:** Legacy, still functional

---

## API Reference

### Endpoint: hzd-api.php

**Base URL:** `https://your-domain.com/hzd-api.php`

**Method:** POST

**Content-Type:** `application/x-www-form-urlencoded`

### Request Parameters

| Parameter | Type | Required | Values | Description |
|-----------|------|----------|--------|-------------|
| operation | string | Yes | `translate`, `custom-fields`, `both` | Operation type to execute |

### Request Examples

#### Update Translations
```javascript
fetch('hzd-api.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: 'operation=translate'
})
```

#### Update Custom Fields
```javascript
fetch('hzd-api.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: 'operation=custom-fields'
})
```

#### Run Both Operations
```javascript
fetch('hzd-api.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: 'operation=both'
})
```

### Response Format

**Content-Type:** `application/json`

**Success Response:**
```json
{
    "success": true,
    "message": "Translations have been applied successfully (416 items)",
    "logs": [
        "=== Starting Translation Update ===",
        "Fetching data from: https://houzez.estatesite.eu/translations.json",
        "Data fetched successfully (21365 bytes)",
        "JSON parsed successfully",
        "Retrieving Houzez options from database",
        "Found 416 translation keys",
        "Updating Houzez options in database",
        "✓ Database updated successfully",
        "=== Translation Update Complete ==="
    ],
    "translationsCount": 416,
    "fieldsCount": 0
}
```

**Error Response:**
```json
{
    "success": false,
    "message": "Unable to fetch data from https://houzez.estatesite.eu/translations.json",
    "logs": [
        "=== Starting Translation Update ===",
        "Fetching data from: https://houzez.estatesite.eu/translations.json",
        "✗ Error: Unable to fetch data from https://houzez.estatesite.eu/translations.json"
    ],
    "translationsCount": 0,
    "fieldsCount": 0
}
```

### Response Fields

| Field | Type | Description |
|-------|------|-------------|
| success | boolean | Operation success status |
| message | string | Human-readable result message |
| logs | array | Detailed operation log entries |
| translationsCount | integer | Number of translations processed |
| fieldsCount | integer | Number of custom fields processed |

---

## Database Schema

### Tables Modified

#### wp_options (WordPress Core Table)

**Table Structure:**
```sql
CREATE TABLE wp_options (
  option_id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  option_name varchar(191) NOT NULL DEFAULT '',
  option_value longtext NOT NULL,
  autoload varchar(20) NOT NULL DEFAULT 'yes',
  PRIMARY KEY (option_id),
  UNIQUE KEY option_name (option_name)
);
```

### Option Records Created/Modified

#### 1. houzez_options
- **Type:** Serialized PHP array
- **Size:** ~50KB (with translations)
- **Autoload:** yes
- **Contains:** All Houzez theme settings including translations
- **Structure:**
```php
array(
    'cl_featured_label' => 'Топ',
    'cl_property' => 'Имот',
    'cl_properties' => 'Имоти',
    // ... 413+ more keys
)
```

#### 2. houzez_custom_field_{field_name}
- **Count:** 9 individual options
- **Type:** Serialized PHP array
- **Autoload:** yes
- **Example keys:**
  - `houzez_custom_field_floor`
  - `houzez_custom_field_floor_max`
  - `houzez_custom_field_furnishing`
  - `houzez_custom_field_build_type`
  - `houzez_custom_field_pricePerM`
  - `houzez_custom_field_heating_type`
  - `houzez_custom_field_new_construction`
  - `houzez_custom_field_balconyCount`
  - `houzez_custom_field_toiletCount`

**Field Structure Example:**
```php
array(
    'label' => 'Етаж',
    'type' => 'select',
    'values' => array(
        '1' => '1',
        '2' => '2',
        // ... up to 15
    )
)
```

### Database Queries

#### Read Operations
```php
// Get Houzez options
$houzez_opts = get_option('houzez_options');

// Get specific custom field
$floor_field = get_option('houzez_custom_field_floor');
```

#### Write Operations
```php
// Update Houzez options
update_option('houzez_options', $updated_options);

// Update custom field
update_option('houzez_custom_field_floor', $field_config);
```

**WordPress Functions Used:**
- `get_option($option_name)` - Retrieves option value
- `update_option($option_name, $value)` - Updates or creates option

**SQL Generated (Internal):**
```sql
-- Read
SELECT option_value FROM wp_options WHERE option_name = 'houzez_options';

-- Update
UPDATE wp_options SET option_value = '...' WHERE option_name = 'houzez_options';

-- Insert (if not exists)
INSERT INTO wp_options (option_name, option_value, autoload)
VALUES ('houzez_custom_field_floor', '...', 'yes');
```

---

## Data Flow

### Translation Update Flow

```
1. User clicks "Update Translations"
   ↓
2. JavaScript sends POST to hzd-api.php
   ↓
3. PHP validates request method
   ↓
4. PHP fetches translations.json from remote URL
   ↓
5. PHP validates JSON format
   ↓
6. PHP reads current houzez_options from database
   ↓
7. PHP merges new translations with existing options
   ↓
8. PHP writes updated options back to database
   ↓
9. PHP builds response with logs and counts
   ↓
10. JavaScript receives JSON response
   ↓
11. Dashboard updates UI with results
```

### Custom Fields Update Flow

```
1. User clicks "Update Custom Fields"
   ↓
2. JavaScript sends POST to hzd-api.php
   ↓
3. PHP validates request method
   ↓
4. PHP fetches custom_fields.json from remote URL
   ↓
5. PHP validates JSON format
   ↓
6. PHP loops through each field
   ↓
7. For each field:
   - PHP creates/updates individual option
   - PHP logs the result
   ↓
8. PHP builds response with logs and counts
   ↓
9. JavaScript receives JSON response
   ↓
10. Dashboard updates UI with results
```

### Error Handling Flow

```
Operation Start
   ↓
Try {
   ↓
   Fetch Remote Data
   ↓
   Parse JSON
   ↓
   Update Database
   ↓
   Success Response
}
   ↓
Catch (Exception) {
   ↓
   Log Error
   ↓
   Build Error Response
   ↓
   Return JSON Error
}
```

---

## Code Examples

### Customizing JSON Sources

Edit `hzd-api.php` to change data sources:

```php
// Line ~45 - Translation source
function translate_options() {
    global $response;

    // Change this URL to your custom source
    $translations_url = 'https://your-domain.com/your-translations.json';
    $theme_translations = fetch_json_data($translations_url);

    // ... rest of function
}

// Line ~75 - Custom fields source
function handle_custom_fields() {
    global $response;

    // Change this URL to your custom source
    $custom_fields_url = 'https://your-domain.com/your-fields.json';
    $custom_fields = fetch_json_data($custom_fields_url);

    // ... rest of function
}
```

### Adding New Operations

Add a new operation type to `hzd-api.php`:

```php
// Add new function
function my_custom_operation() {
    global $response;

    try {
        $response['logs'][] = "=== Starting Custom Operation ===";

        // Your custom logic here
        // ...

        $response['success'] = true;
        $response['message'] = "Custom operation completed";
        $response['logs'][] = "=== Custom Operation Complete ===";

    } catch (Exception $e) {
        $response['success'] = false;
        $response['message'] = $e->getMessage();
        $response['logs'][] = "✗ Error: " . $e->getMessage();
    }
}

// Add to switch statement (around line 165)
switch ($operation) {
    case 'translate':
        translate_options();
        break;

    case 'custom-fields':
        handle_custom_fields();
        break;

    case 'both':
        run_both_operations();
        break;

    case 'my-custom': // Add this
        my_custom_operation();
        break;

    default:
        throw new Exception('Invalid operation');
}
```

Add button to `dashboard.html`:

```html
<!-- Add in button-group section -->
<button class="btn btn-custom-op" onclick="runOperation('my-custom')" id="btnCustomOp">
    My Custom Operation
</button>
```

### Adding Authentication

Implement basic authentication in `hzd-api.php`:

```php
// Add at the beginning of the file, after headers

// Define allowed users (use environment variables in production)
$valid_users = [
    'admin' => 'your_secure_password_hash' // Use password_hash()
];

// Check for authentication
if (!isset($_SERVER['PHP_AUTH_USER']) || !isset($_SERVER['PHP_AUTH_PW'])) {
    header('WWW-Authenticate: Basic realm="Houzez Data Manager"');
    header('HTTP/1.0 401 Unauthorized');
    echo json_encode([
        'success' => false,
        'message' => 'Authentication required'
    ]);
    exit;
}

$username = $_SERVER['PHP_AUTH_USER'];
$password = $_SERVER['PHP_AUTH_PW'];

if (!isset($valid_users[$username]) ||
    !password_verify($password, $valid_users[$username])) {
    header('HTTP/1.0 401 Unauthorized');
    echo json_encode([
        'success' => false,
        'message' => 'Invalid credentials'
    ]);
    exit;
}
```

### WordPress User Authentication

Integrate WordPress user authentication:

```php
// Add after loading WordPress

// Check if user is logged in and is administrator
if (!is_user_logged_in()) {
    echo json_encode([
        'success' => false,
        'message' => 'You must be logged in to WordPress'
    ]);
    exit;
}

if (!current_user_can('manage_options')) {
    echo json_encode([
        'success' => false,
        'message' => 'You do not have permission to perform this action'
    ]);
    exit;
}
```

### Logging to File

Add persistent file logging:

```php
// Add logging function
function log_to_file($message) {
    $log_file = __DIR__ . '/hzd-operations.log';
    $timestamp = date('Y-m-d H:i:s');
    $entry = "[$timestamp] $message\n";
    file_put_contents($log_file, $entry, FILE_APPEND);
}

// Use in functions
function translate_options() {
    global $response;

    log_to_file("Translation update started");

    try {
        // ... operation code

        log_to_file("Translation update completed successfully");
    } catch (Exception $e) {
        log_to_file("Translation update failed: " . $e->getMessage());
    }
}
```

### Email Notifications

Send email on operation completion:

```php
function send_notification_email($operation, $success, $message) {
    $to = get_option('admin_email'); // WordPress admin email
    $subject = "Houzez Data Manager: $operation " . ($success ? 'Success' : 'Failed');

    $body = "Operation: $operation\n";
    $body .= "Status: " . ($success ? 'Completed Successfully' : 'Failed') . "\n";
    $body .= "Message: $message\n";
    $body .= "Time: " . date('Y-m-d H:i:s') . "\n";
    $body .= "User: " . (is_user_logged_in() ? wp_get_current_user()->user_login : 'Unknown') . "\n";

    wp_mail($to, $subject, $body);
}

// Call in operation functions
if ($response['success']) {
    send_notification_email($operation, true, $response['message']);
} else {
    send_notification_email($operation, false, $response['message']);
}
```

---

## Security Considerations

### Current Security Gaps

1. **No Authentication** - Anyone with URL access can run operations
2. **No Rate Limiting** - Vulnerable to abuse/flooding
3. **No CSRF Protection** - Cross-site request forgery possible
4. **Hardcoded URLs** - Remote sources not configurable
5. **No Input Validation** - Limited parameter sanitization

### Recommended Security Measures

#### 1. Implement Authentication

**Option A: .htaccess Protection**
```apache
<Files "hzd-api.php">
    AuthType Basic
    AuthName "Restricted Access"
    AuthUserFile /absolute/path/to/.htpasswd
    Require valid-user
</Files>
```

Generate `.htpasswd`:
```bash
htpasswd -c .htpasswd admin
```

**Option B: WordPress Integration**
See code example in previous section

#### 2. Add CSRF Protection

```php
// Generate token
session_start();
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Validate token
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) ||
        $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid security token'
        ]);
        exit;
    }
}
```

Update dashboard.html:
```javascript
// Get CSRF token from server
const csrfToken = '<?php echo $_SESSION['csrf_token']; ?>';

// Include in requests
body: `operation=${type}&csrf_token=${csrfToken}`
```

#### 3. Rate Limiting

```php
// Simple rate limiting
session_start();

$rate_limit = 10; // Max 10 requests
$time_window = 3600; // Per hour

if (!isset($_SESSION['request_count'])) {
    $_SESSION['request_count'] = 0;
    $_SESSION['window_start'] = time();
}

// Reset if window expired
if (time() - $_SESSION['window_start'] > $time_window) {
    $_SESSION['request_count'] = 0;
    $_SESSION['window_start'] = time();
}

// Check limit
if ($_SESSION['request_count'] >= $rate_limit) {
    echo json_encode([
        'success' => false,
        'message' => 'Rate limit exceeded. Try again later.'
    ]);
    exit;
}

$_SESSION['request_count']++;
```

#### 4. Input Validation

```php
// Whitelist validation
$allowed_operations = ['translate', 'custom-fields', 'both'];

$operation = isset($_POST['operation']) ? $_POST['operation'] : '';

if (!in_array($operation, $allowed_operations, true)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid operation specified'
    ]);
    exit;
}
```

#### 5. SSL/HTTPS Enforcement

```php
// Force HTTPS
if (!isset($_SERVER['HTTPS']) || $_SERVER['HTTPS'] !== 'on') {
    echo json_encode([
        'success' => false,
        'message' => 'HTTPS required for this operation'
    ]);
    exit;
}
```

---

## Performance Optimization

### Current Performance Metrics

- **Translation Update:** 5-10 seconds
- **Custom Fields Update:** 3-5 seconds
- **Memory Usage:** ~10-15 MB
- **Database Queries:** 2-10 queries

### Optimization Strategies

#### 1. Caching Remote Data

```php
function fetch_json_data_cached($url, $cache_time = 3600) {
    $cache_key = 'hzd_cache_' . md5($url);
    $cached = get_transient($cache_key);

    if ($cached !== false) {
        return $cached;
    }

    $data = fetch_json_data($url);
    set_transient($cache_key, $data, $cache_time);

    return $data;
}
```

#### 2. Database Query Optimization

```php
// Batch updates instead of individual
function handle_custom_fields_optimized() {
    global $response;

    $custom_fields_url = 'https://houzez.estatesite.eu/custom_fields.json';
    $custom_fields = fetch_json_data($custom_fields_url);

    // Prepare all updates
    $updates = [];
    foreach ($custom_fields as $key => $field) {
        $updates["houzez_custom_field_$key"] = $field;
    }

    // Single database transaction
    global $wpdb;
    $wpdb->query('START TRANSACTION');

    foreach ($updates as $option_name => $value) {
        update_option($option_name, $value);
    }

    $wpdb->query('COMMIT');
}
```

#### 3. Reduce Response Size

```php
// Option to disable logs in production
$verbose_logging = defined('WP_DEBUG') && WP_DEBUG;

if ($verbose_logging) {
    $response['logs'][] = "Detailed log message";
} else {
    // Only critical logs
}
```

#### 4. Asynchronous Processing

For very large datasets:

```php
// Use WordPress background processing
if (class_exists('WP_Background_Process')) {
    // Queue operation for background processing
    // Return immediately with job ID
    // Poll for status updates
}
```

---

## Customization Guide

### Changing Dashboard Colors

Edit `dashboard.html` CSS section:

```css
/* Primary gradient */
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
/* Change to your brand colors */
background: linear-gradient(135deg, #FF6B6B 0%, #4ECDC4 100%);

/* Button colors */
.btn-translate {
    background: linear-gradient(135deg, #your-color-1 0%, #your-color-2 100%);
}
```

### Adding Custom Statistics

Add new stat card to `dashboard.html`:

```html
<div class="stat-card">
    <h3>Last Update</h3>
    <div class="value" id="lastUpdate">Never</div>
</div>
```

Update in JavaScript:

```javascript
// After successful operation
const now = new Date().toLocaleString();
document.getElementById('lastUpdate').textContent = now;
localStorage.setItem('lastUpdate', now);

// On page load
const lastUpdate = localStorage.getItem('lastUpdate') || 'Never';
document.getElementById('lastUpdate').textContent = lastUpdate;
```

### Custom Field Types

Modify `custom_fields.json` structure:

```json
{
  "my_custom_field": {
    "label": "Custom Field Label",
    "type": "select",
    "values": {
      "option1": "Option 1",
      "option2": "Option 2"
    }
  },
  "numeric_field": {
    "label": "Numeric Field",
    "type": "number",
    "values": ""
  },
  "text_field": {
    "label": "Text Field",
    "type": "text",
    "values": ""
  }
}
```

---

## Development Setup

### Local Development Environment

1. **Install WordPress locally**
   ```bash
   # Using Local by Flywheel, XAMPP, or MAMP
   ```

2. **Install Houzez theme**
   - Purchase and download from ThemeForest
   - Install via WordPress admin

3. **Clone repository**
   ```bash
   cd /path/to/wordpress/root
   git clone <repository-url> .
   ```

4. **Set file permissions**
   ```bash
   chmod 644 dashboard.html hzd-api.php hzd.php
   chmod 644 *.json
   ```

5. **Enable debugging**
   Edit `wp-config.php`:
   ```php
   define('WP_DEBUG', true);
   define('WP_DEBUG_LOG', true);
   define('WP_DEBUG_DISPLAY', false);
   ```

6. **Test access**
   - Visit: `http://localhost/dashboard.html`
   - Open browser console (F12)
   - Monitor network requests

### Testing

#### Manual Testing

```bash
# Test CLI script
php hzd.php -translate
php hzd.php -custom-fields

# Test API endpoint
curl -X POST http://localhost/hzd-api.php \
  -d "operation=translate" \
  -H "Content-Type: application/x-www-form-urlencoded"
```

#### Browser Testing

1. Open dashboard in browser
2. Open Developer Tools (F12)
3. Click operation button
4. Monitor:
   - Console for errors
   - Network tab for requests
   - Application tab for storage

---

## Debugging

### Enable PHP Error Logging

```php
// Add to top of hzd-api.php
ini_set('display_errors', 1);
ini_set('log_errors', 1);
error_reporting(E_ALL);
```

### JavaScript Console Debugging

Add to `dashboard.html`:

```javascript
// Debug mode
const DEBUG = true;

function debugLog(message, data = null) {
    if (DEBUG) {
        console.log('[HZD Debug]', message, data);
    }
}

// Use throughout code
debugLog('Fetching data', {operation: type});
debugLog('Response received', data);
```

### Network Monitoring

Monitor requests in browser:
1. F12 → Network tab
2. Filter: XHR
3. Click operation
4. View request/response details

### Database Debugging

```php
// Add to hzd-api.php
global $wpdb;
$wpdb->show_errors();
$wpdb->print_error();

// Log queries
define('SAVEQUERIES', true);

// View queries
var_dump($wpdb->queries);
```

### Common Issues

**Issue:** WordPress not loading
```php
// Debug wp-load.php path
if (!file_exists('wp-load.php')) {
    die('wp-load.php not found. Current directory: ' . __DIR__);
}
```

**Issue:** JSON parsing fails
```php
// Debug JSON content
$json_string = file_get_contents($url);
echo "Raw JSON: " . $json_string;
echo "JSON Error: " . json_last_error_msg();
```

**Issue:** Database update fails
```php
// Debug option update
$result = update_option('test_option', 'test_value');
var_dump($result); // Should be true

// Check if option exists
$value = get_option('test_option');
var_dump($value);
```

---

## Version History

**v1.0** (2025-11-15)
- Initial release
- Dashboard interface
- API endpoint
- Translation updates
- Custom field updates
- Activity logging
- Statistics tracking

---

**For End-User Documentation:** See `USER_GUIDE.md`

**For Setup Instructions:** See `DASHBOARD_README.md`

**For Quick Start:** See `QUICK_START.md`

