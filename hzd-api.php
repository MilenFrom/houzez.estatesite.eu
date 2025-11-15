<?php
/**
 * Houzez Data Manager - Web API
 *
 * REST API endpoint for managing Houzez WordPress theme translations and custom fields.
 * This file provides a JSON-based interface for the dashboard.html frontend.
 *
 * @package    HouzezDataManager
 * @version    1.0.0
 * @author     Houzez Data Manager Team
 * @link       https://houzez.estatesite.eu
 *
 * @requires   WordPress 5.0+
 * @requires   PHP 7.2+
 * @requires   Houzez Theme
 *
 * Usage:
 *   POST /hzd-api.php
 *   Body: operation=translate|custom-fields|both
 *
 * Response Format:
 *   {
 *     "success": boolean,
 *     "message": string,
 *     "logs": array,
 *     "translationsCount": integer,
 *     "fieldsCount": integer
 *   }
 *
 * Operations:
 *   - translate: Updates Bulgarian translation strings in houzez_options
 *   - custom-fields: Creates/updates 9 Bulgarian real estate custom fields
 *   - both: Runs both operations sequentially
 *
 * Security Note:
 *   This file has NO authentication by default. Add .htaccess protection
 *   or WordPress authentication before deploying to production.
 */

// Set headers for JSON response
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff'); // Security: Prevent MIME sniffing

/**
 * Global error handler
 * Converts PHP errors to exceptions for better error handling
 */
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    throw new ErrorException($errstr, 0, $errno, $errfile, $errline);
});

// Load WordPress environment
try {
    require_once('wp-load.php');
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to load WordPress: ' . $e->getMessage()
    ]);
    exit;
}

/**
 * Global response array
 * Stores operation results, logs, and counts for JSON output
 *
 * @var array {
 *     @type bool   $success            Operation success status
 *     @type string $message            Human-readable result message
 *     @type array  $logs               Detailed operation logs (array of strings)
 *     @type int    $translationsCount  Number of translation strings processed
 *     @type int    $fieldsCount        Number of custom fields processed
 * }
 */
$response = [
    'success' => false,
    'message' => '',
    'logs' => [],
    'translationsCount' => 0,
    'fieldsCount' => 0
];

/**
 * Fetches and parses JSON data from a remote URL
 *
 * Downloads JSON data from a specified URL, validates the format,
 * and returns the parsed array. Logs each step to the global response.
 *
 * @since  1.0.0
 * @global array $response Updates global response logs
 *
 * @param  string $url The URL to fetch JSON data from
 *
 * @return array       The decoded JSON data as associative array
 *
 * @throws Exception   If URL fetch fails or JSON is invalid
 *
 * @example
 *   $data = fetch_json_data('https://example.com/data.json');
 *   // Returns: ['key' => 'value', ...]
 */
function fetch_json_data($url) {
    global $response;

    $response['logs'][] = "Fetching data from: $url";

    $context = stream_context_create([
        'http' => [
            'timeout' => 30,
            'user_agent' => 'Houzez Data Manager/1.0'
        ]
    ]);

    $data = @file_get_contents($url, false, $context);

    if ($data === FALSE) {
        throw new Exception("Unable to fetch data from $url");
    }

    $response['logs'][] = "Data fetched successfully (" . strlen($data) . " bytes)";

    $decoded = json_decode($data, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Invalid JSON format: " . json_last_error_msg());
    }

    $response['logs'][] = "JSON parsed successfully";

    return $decoded;
}

/**
 * Retrieves Houzez theme options from WordPress database
 *
 * Wrapper around WordPress get_option() that adds logging
 * for the 'houzez_options' setting.
 *
 * @since  1.0.0
 * @global array $response Updates global response logs
 *
 * @return mixed The houzez_options value (typically an array), or false if not found
 *
 * @example
 *   $options = get_houzez_options();
 *   // Returns: ['cl_featured_label' => 'Топ', ...]
 */
function get_houzez_options() {
    global $response;
    $response['logs'][] = "Retrieving Houzez options from database";
    return get_option('houzez_options');
}

/**
 * Updates Houzez theme options in WordPress database
 *
 * Wrapper around WordPress update_option() that adds logging
 * for the 'houzez_options' setting.
 *
 * @since  1.0.0
 * @global array $response Updates global response logs
 *
 * @param  array $options  The complete options array to save
 *
 * @return bool            True on success, false on failure
 *
 * @example
 *   $updated = update_houzez_options($new_options);
 *   // Returns: true if successful
 */
function update_houzez_options($options) {
    global $response;
    $response['logs'][] = "Updating Houzez options in database";
    return update_option('houzez_options', $options);
}

/**
 * Updates Bulgarian translation strings in Houzez theme options
 *
 * Main translation operation that:
 * 1. Fetches translations from remote JSON source
 * 2. Retrieves existing Houzez options from database
 * 3. Merges new translations with existing options
 * 4. Saves updated options back to database
 * 5. Updates global response with results
 *
 * Source: https://houzez.estatesite.eu/translations.json
 * Updates: wp_options table, option_name='houzez_options'
 * Count: ~416 translation strings
 *
 * @since  1.0.0
 * @global array $response Updates success, message, logs, and translationsCount
 *
 * @return void Modifies global $response array
 *
 * @throws Exception If fetch fails, JSON invalid, or database update fails
 *
 * @example
 *   translate_options();
 *   // Global $response will contain:
 *   // [
 *   //   'success' => true,
 *   //   'message' => 'Translations have been applied successfully (416 items)',
 *   //   'translationsCount' => 416,
 *   //   ...
 *   // ]
 */
function translate_options() {
    global $response;

    try {
        $response['logs'][] = "=== Starting Translation Update ===";

        $translations_url = 'https://houzez.estatesite.eu/translations.json';
        $theme_translations = fetch_json_data($translations_url);

        // Get existing Houzez options
        $houzez_opts = get_houzez_options();

        if (!is_array($houzez_opts)) {
            $houzez_opts = [];
            $response['logs'][] = "Warning: No existing options found, creating new";
        }

        // Check if the translations are valid
        if (is_array($theme_translations)) {
            $count = count($theme_translations);
            $response['logs'][] = "Found $count translation keys";

            // Merge translations with existing options
            $updated_options = array_merge($houzez_opts, $theme_translations);

            // Update the options in the database
            if (update_houzez_options($updated_options)) {
                $response['success'] = true;
                $response['translationsCount'] = $count;
                $response['message'] = "Translations have been applied successfully ($count items)";
                $response['logs'][] = "✓ Database updated successfully";
            } else {
                throw new Exception("Failed to update options in the database");
            }
        } else {
            throw new Exception("Invalid translation data format");
        }

        $response['logs'][] = "=== Translation Update Complete ===";

    } catch (Exception $e) {
        $response['success'] = false;
        $response['message'] = $e->getMessage();
        $response['logs'][] = "✗ Error: " . $e->getMessage();
    }
}

/**
 * Creates and updates Bulgarian custom real estate fields
 *
 * Main custom fields operation that:
 * 1. Fetches field definitions from remote JSON source
 * 2. Loops through each field configuration
 * 3. Creates/updates individual WordPress options for each field
 * 4. Logs results for each field update
 * 5. Updates global response with results
 *
 * Source: https://houzez.estatesite.eu/custom_fields.json
 * Creates: Individual wp_options entries (houzez_custom_field_{field_name})
 * Count: 9 custom fields
 *
 * Fields created:
 * - floor: Floor number (1-15)
 * - floor_max: Total building floors (1-15)
 * - furnishing: Furnished/Semi-furnished/Unfurnished
 * - build_type: Construction type (Brick/Panel/EPK/etc.)
 * - pricePerM: Price per square meter
 * - heating_type: Heating system type
 * - new_construction: New construction yes/no
 * - balconyCount: Number of balconies
 * - toiletCount: Number of toilets/bathrooms
 *
 * @since  1.0.0
 * @global array $response Updates success, message, logs, and fieldsCount
 *
 * @return void Modifies global $response array
 *
 * @throws Exception If fetch fails, JSON invalid, or data format incorrect
 *
 * @example
 *   handle_custom_fields();
 *   // Global $response will contain:
 *   // [
 *   //   'success' => true,
 *   //   'message' => 'Custom fields have been updated successfully (9/9 updated)',
 *   //   'fieldsCount' => 9,
 *   //   ...
 *   // ]
 */
function handle_custom_fields() {
    global $response;

    try {
        $response['logs'][] = "=== Starting Custom Fields Update ===";

        $custom_fields_url = 'https://houzez.estatesite.eu/custom_fields.json';
        $custom_fields = fetch_json_data($custom_fields_url);

        if (!is_array($custom_fields)) {
            throw new Exception("Invalid custom fields data format");
        }

        $count = count($custom_fields);
        $response['logs'][] = "Found $count custom fields";

        $updated = 0;
        foreach ($custom_fields as $key => $field) {
            $option_name = "houzez_custom_field_$key";
            if (update_option($option_name, $field)) {
                $updated++;
                $response['logs'][] = "✓ Updated field: $key";
            } else {
                $response['logs'][] = "⚠ Field unchanged: $key (already up to date)";
            }
        }

        $response['success'] = true;
        $response['fieldsCount'] = $count;
        $response['message'] = "Custom fields have been updated successfully ($updated/$count updated)";
        $response['logs'][] = "=== Custom Fields Update Complete ===";

    } catch (Exception $e) {
        $response['success'] = false;
        $response['message'] = $e->getMessage();
        $response['logs'][] = "✗ Error: " . $e->getMessage();
    }
}

/**
 * Executes both translation and custom fields operations sequentially
 *
 * Combined operation that:
 * 1. Runs translation update
 * 2. Stores first operation results
 * 3. Runs custom fields update
 * 4. Combines results from both operations
 * 5. Sets overall success status based on both outcomes
 *
 * Success scenarios:
 * - Both succeed: success=true, message shows both counts
 * - One succeeds: success=true, message shows which succeeded
 * - Both fail: success=false, message directs to logs
 *
 * This is the recommended operation for initial setup or complete synchronization.
 *
 * @since  1.0.0
 * @global array $response Updates success, message, logs, translationsCount, and fieldsCount
 *
 * @return void Modifies global $response array
 *
 * @example
 *   run_both_operations();
 *   // Global $response will contain combined results:
 *   // [
 *   //   'success' => true,
 *   //   'message' => 'Both operations completed successfully. Translations: 416, Fields: 9',
 *   //   'translationsCount' => 416,
 *   //   'fieldsCount' => 9,
 *   //   ...
 *   // ]
 */
function run_both_operations() {
    global $response;

    $response['logs'][] = "=== Running Both Operations ===";

    // Run translations
    translate_options();

    // Store first operation result
    $trans_success = $response['success'];
    $trans_count = $response['translationsCount'];

    // Reset success for second operation
    $response['success'] = false;

    // Run custom fields
    handle_custom_fields();

    // Combine results
    $fields_success = $response['success'];
    $fields_count = $response['fieldsCount'];

    if ($trans_success && $fields_success) {
        $response['success'] = true;
        $response['message'] = "Both operations completed successfully. Translations: $trans_count, Fields: $fields_count";
    } elseif ($trans_success || $fields_success) {
        $response['success'] = true;
        $response['message'] = "Partial success. " . ($trans_success ? "Translations OK. " : "") . ($fields_success ? "Fields OK." : "");
    } else {
        $response['success'] = false;
        $response['message'] = "Both operations failed. Check logs for details.";
    }

    $response['logs'][] = "=== All Operations Complete ===";
}

/**
 * Main execution block
 *
 * Entry point for all API requests. Validates request method,
 * extracts operation parameter, routes to appropriate function,
 * and outputs JSON response.
 *
 * Request validation:
 * - Only POST requests accepted
 * - Operation parameter required
 * - Valid operations: translate, custom-fields, both
 *
 * Flow:
 * 1. Check request method (must be POST)
 * 2. Extract operation parameter from POST data
 * 3. Route to appropriate operation function
 * 4. Catch any exceptions and update response
 * 5. Output JSON response with pretty printing
 *
 * Error handling:
 * All exceptions are caught and converted to error responses
 * with success=false and error message populated.
 */
try {
    // Validate request method
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Only POST requests are allowed');
    }

    // Extract and validate operation parameter
    $operation = isset($_POST['operation']) ? $_POST['operation'] : '';

    // Route to appropriate operation handler
    switch ($operation) {
        case 'translate':
            // Update translations only
            translate_options();
            break;

        case 'custom-fields':
            // Update custom fields only
            handle_custom_fields();
            break;

        case 'both':
            // Run both operations sequentially
            run_both_operations();
            break;

        default:
            // Invalid operation specified
            throw new Exception('Invalid operation. Use: translate, custom-fields, or both');
    }

} catch (Exception $e) {
    // Handle any critical errors
    $response['success'] = false;
    $response['message'] = $e->getMessage();
    $response['logs'][] = "✗ Critical Error: " . $e->getMessage();
}

// Output JSON response with pretty printing for readability
echo json_encode($response, JSON_PRETTY_PRINT);
?>

