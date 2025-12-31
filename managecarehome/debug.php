<?php
// Debug and troubleshooting script for cPanel deployment
session_start();

// Include configuration
require_once 'config.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>CareHome Management - Debug Information</h1>";

// Check PHP version
echo "<h2>PHP Information</h2>";
echo "<p><strong>PHP Version:</strong> " . phpversion() . "</p>";
echo "<p><strong>Server:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p><strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p><strong>Current Directory:</strong> " . __DIR__ . "</p>";

// Check file permissions
echo "<h2>File Permissions</h2>";
$files_to_check = [
    'config.php',
    'index.php',
    'adminrole/adash.php',
    'carehome.role/sdash.php',
    'uploads/'
];

foreach ($files_to_check as $file) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        $perms = substr(sprintf('%o', fileperms($path)), -4);
        echo "<p><strong>$file:</strong> Exists (Permissions: $perms)</p>";
    } else {
        echo "<p><strong>$file:</strong> <span style='color: red;'>NOT FOUND</span></p>";
    }
}

// Check database connection
echo "<h2>Database Connection Test</h2>";
try {
    $config = getDatabaseConfig();
    echo "<p><strong>Database Host:</strong> " . $config['host'] . "</p>";
    echo "<p><strong>Database Name:</strong> " . $config['database'] . "</p>";
    echo "<p><strong>Database Username:</strong> " . $config['username'] . "</p>";
    
    $conn = get_db_connection();
    if ($conn) {
        echo "<p style='color: green;'><strong>✓ Database Connection:</strong> SUCCESS</p>";
        
        // Test basic query
        $result = $conn->query("SHOW TABLES");
        if ($result) {
            echo "<p><strong>Tables in database:</strong></p><ul>";
            while ($row = $result->fetch_array()) {
                echo "<li>" . $row[0] . "</li>";
            }
            echo "</ul>";
        }
        $conn->close();
    } else {
        echo "<p style='color: red;'><strong>✗ Database Connection:</strong> FAILED</p>";
        echo "<p>Please check your database credentials in config.php</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>✗ Database Error:</strong> " . $e->getMessage() . "</p>";
}

// Check session functionality
echo "<h2>Session Test</h2>";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "<p style='color: green;'><strong>✓ Sessions:</strong> Working</p>";
    echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";
} else {
    echo "<p style='color: red;'><strong>✗ Sessions:</strong> Not working</p>";
}

// Check required PHP extensions
echo "<h2>PHP Extensions</h2>";
$required_extensions = ['mysqli', 'session', 'json', 'mbstring'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "<p style='color: green;'><strong>✓ $ext:</strong> Loaded</p>";
    } else {
        echo "<p style='color: red;'><strong>✗ $ext:</strong> NOT LOADED</p>";
    }
}

// Check uploads directory
echo "<h2>Upload Directory Test</h2>";
$upload_dir = __DIR__ . '/uploads/';
if (is_dir($upload_dir)) {
    if (is_writable($upload_dir)) {
        echo "<p style='color: green;'><strong>✓ Uploads Directory:</strong> Writable</p>";
    } else {
        echo "<p style='color: orange;'><strong>⚠ Uploads Directory:</strong> Not writable</p>";
    }
} else {
    echo "<p style='color: red;'><strong>✗ Uploads Directory:</strong> Does not exist</p>";
}

// Environment detection
echo "<h2>Environment Detection</h2>";
$isLocalhost = ($_SERVER['HTTP_HOST'] === 'localhost' || 
               $_SERVER['HTTP_HOST'] === '127.0.0.1' || 
               strpos($_SERVER['HTTP_HOST'], 'localhost') !== false);

if ($isLocalhost) {
    echo "<p><strong>Environment:</strong> Development (Localhost)</p>";
} else {
    echo "<p><strong>Environment:</strong> Production (Live Server)</p>";
    echo "<p><strong>Domain:</strong> " . $_SERVER['HTTP_HOST'] . "</p>";
}

echo "<hr>";
echo "<p><em>If you see any red ✗ marks above, those issues need to be fixed for the application to work properly on cPanel.</em></p>";
?>