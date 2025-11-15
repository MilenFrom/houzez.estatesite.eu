<?php
/**
 * Houzez Data Manager - Web API
 * Provides JSON responses for dashboard interface
 */

// Set headers for JSON response
header('Content-Type: application/json');

// Error handling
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

// Response array
$response = [
    'success' => false,
    'message' => '',
    'logs' => [],
    'translationsCount' => 0,
    'fieldsCount' => 0
];

/**
 * Function to fetch JSON data from a URL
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
 * Function to get the Houzez theme options from the database
 */
function get_houzez_options() {
    global $response;
    $response['logs'][] = "Retrieving Houzez options from database";
    return get_option('houzez_options');
}

/**
 * Function to update the Houzez theme options in the database
 */
function update_houzez_options($options) {
    global $response;
    $response['logs'][] = "Updating Houzez options in database";
    return update_option('houzez_options', $options);
}

/**
 * Function to merge translations with Houzez options and save to database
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
 * Function to handle custom fields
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
 * Function to run both operations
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

// Main execution
try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Only POST requests are allowed');
    }

    $operation = isset($_POST['operation']) ? $_POST['operation'] : '';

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

        default:
            throw new Exception('Invalid operation. Use: translate, custom-fields, or both');
    }

} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
    $response['logs'][] = "✗ Critical Error: " . $e->getMessage();
}

// Output JSON response
echo json_encode($response, JSON_PRETTY_PRINT);
?>
