<?php
// Diagnostic Script - Place this as test_connection.php in your root directory
// Access it via: https://administration.carehomesurvey.com/test_connection.php

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>CareHome System Diagnostics</h1>";
echo "<hr>";

// 1. PHP Version Check
echo "<h2>1. PHP Version</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Required: 7.4 or higher<br>";
echo "Status: " . (version_compare(phpversion(), '7.4.0', '>=') ? '<span style="color:green">✓ OK</span>' : '<span style="color:red">✗ FAIL</span>') . "<br>";
echo "<hr>";

// 2. Required Extensions
echo "<h2>2. Required PHP Extensions</h2>";
$required_extensions = ['pdo', 'pdo_mysql', 'mysqli', 'json', 'session', 'fileinfo'];
foreach ($required_extensions as $ext) {
    $loaded = extension_loaded($ext);
    echo "$ext: " . ($loaded ? '<span style="color:green">✓ Loaded</span>' : '<span style="color:red">✗ Missing</span>') . "<br>";
}
echo "<hr>";

// 3. Database Connection Test
echo "<h2>3. Database Connection Test</h2>";
$dbHost = 'localhost';
$dbUser = 'carehomesurvey_admin';
$dbPass = '#Jh[Z6]=tCGi';
$dbName = 'carehomesurvey_carehomedb';

try {
    // Test MySQLi Connection
    echo "<strong>Testing MySQLi:</strong><br>";
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($mysqli->connect_errno) {
        echo '<span style="color:red">✗ MySQLi Connection Failed: ' . $mysqli->connect_error . '</span><br>';
    } else {
        echo '<span style="color:green">✓ MySQLi Connected Successfully</span><br>';
        $mysqli->close();
    }
    
    // Test PDO Connection
    echo "<strong>Testing PDO:</strong><br>";
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo '<span style="color:green">✓ PDO Connected Successfully</span><br>';
    
    // Test database tables
    echo "<strong>Checking Tables:</strong><br>";
    $tables = ['admins', 'homes', 'residents', 'transactions'];
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "$table: <span style='color:green'>✓ Exists</span><br>";
        } else {
            echo "$table: <span style='color:red'>✗ Missing</span><br>";
        }
    }
    
} catch (Exception $e) {
    echo '<span style="color:red">✗ Database Error: ' . htmlspecialchars($e->getMessage()) . '</span><br>';
}
echo "<hr>";

// 4. Session Test
echo "<h2>4. Session Test</h2>";
try {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['test'] = 'working';
    echo "Session Status: <span style='color:green'>✓ Working</span><br>";
    echo "Session ID: " . session_id() . "<br>";
    echo "Session Save Path: " . session_save_path() . "<br>";
    $writable = is_writable(session_save_path());
    echo "Save Path Writable: " . ($writable ? '<span style="color:green">✓ Yes</span>' : '<span style="color:red">✗ No</span>') . "<br>";
} catch (Exception $e) {
    echo '<span style="color:red">✗ Session Error: ' . htmlspecialchars($e->getMessage()) . '</span><br>';
}
echo "<hr>";

// 5. File System Permissions
echo "<h2>5. File System Test</h2>";
echo "Current Directory: " . __DIR__ . "<br>";
echo "Current File: " . __FILE__ . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";

// Check uploads directory
$uploads_dir = __DIR__ . '/uploads';
if (file_exists($uploads_dir)) {
    echo "uploads/ directory: <span style='color:green'>✓ Exists</span><br>";
    echo "uploads/ writable: " . (is_writable($uploads_dir) ? '<span style="color:green">✓ Yes</span>' : '<span style="color:red">✗ No</span>') . "<br>";
} else {
    echo "uploads/ directory: <span style='color:red'>✗ Does not exist</span><br>";
    echo "Attempting to create...<br>";
    if (@mkdir($uploads_dir, 0755, true)) {
        echo "<span style='color:green'>✓ Created successfully</span><br>";
    } else {
        echo "<span style='color:red'>✗ Failed to create</span><br>";
    }
}
echo "<hr>";

// 6. PHP Configuration
echo "<h2>6. PHP Configuration</h2>";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "<br>";
echo "post_max_size: " . ini_get('post_max_size') . "<br>";
echo "max_execution_time: " . ini_get('max_execution_time') . "<br>";
echo "memory_limit: " . ini_get('memory_limit') . "<br>";
echo "display_errors: " . (ini_get('display_errors') ? 'On' : 'Off') . "<br>";
echo "log_errors: " . (ini_get('log_errors') ? 'On' : 'Off') . "<br>";
echo "error_log: " . ini_get('error_log') . "<br>";
echo "<hr>";

// 7. Server Information
echo "<h2>7. Server Information</h2>";
echo "Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";
echo "Server Name: " . $_SERVER['SERVER_NAME'] . "<br>";
echo "Protocol: " . ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'HTTPS' : 'HTTP') . "<br>";
echo "Request URI: " . $_SERVER['REQUEST_URI'] . "<br>";
echo "Script Name: " . $_SERVER['SCRIPT_NAME'] . "<br>";
echo "<hr>";

// 8. Test URL Generation
echo "<h2>8. URL Generation Test</h2>";
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$scriptDir = rtrim($scriptDir, '/');
$base_url = $protocol . "://" . $host . $scriptDir;

echo "Detected Base URL: <strong>" . htmlspecialchars($base_url) . "</strong><br>";
echo "Admin URL would be: " . htmlspecialchars($base_url . '/adminrole/adash.php') . "<br>";
echo "Staff URL would be: " . htmlspecialchars($base_url . '/carehome.role/sdash.php') . "<br>";
echo "<hr>";

echo "<h2>✓ Diagnostics Complete</h2>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ol>";
echo "<li>Review any red ✗ marks above</li>";
echo "<li>Fix any missing extensions or permissions</li>";
echo "<li>Check your server error logs for detailed errors</li>";
echo "<li>If all checks pass, try accessing index.php again</li>";
echo "</ol>";
?>