<?php
// Database configuration for different environments
function getDatabaseConfig() {
    // Check if we're on localhost (development) or live server (production)
    $isLocalhost = ($_SERVER['HTTP_HOST'] === 'localhost' || 
                   $_SERVER['HTTP_HOST'] === '127.0.0.1' || 
                   strpos($_SERVER['HTTP_HOST'], 'localhost') !== false);
    
    if ($isLocalhost) {
        // Local development settings
        return [
            'host' => 'localhost',
            'username' => 'root',
            'password' => '',
            'database' => 'carehome_management'
        ];
    } else {
        // Production/cPanel settings - Update these with your actual cPanel database details
        return [
            'host' => 'localhost', // Usually localhost on cPanel
            'username' => 'carehomesurvey_vithu', // Replace with your cPanel database username
            'password' => 'pHsR~!0xTXK&', // Replace with your cPanel database password
            'database' => 'carehomesurvey_carehome' // Replace with your cPanel database name
        ];
    }
}

// Enhanced database connection function with better error handling
function get_db_connection() {
    $config = getDatabaseConfig();
    
    try {
        $mysqli = new mysqli($config['host'], $config['username'], $config['password'], $config['database']);
        
        if ($mysqli->connect_errno) {
            error_log("Database connection failed: " . $mysqli->connect_error);
            return false;
        }
        
        $mysqli->set_charset('utf8mb4');
        return $mysqli;
        
    } catch (Exception $e) {
        error_log("Database connection exception: " . $e->getMessage());
        return false;
    }
}

// Function to check if database connection is working
function testDatabaseConnection() {
    $conn = get_db_connection();
    if (!$conn) {
        return false;
    }
    
    $result = $conn->query("SELECT 1");
    $conn->close();
    
    return $result !== false;
}
?>