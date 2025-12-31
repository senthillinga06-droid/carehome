<?php
session_start();

// --- Database connection ---
$dbHost = 'localhost';
$dbUser = 'carehomesurvey_testing_carehome';
$dbPass = 'carehomesurvey_testing_carehome';
$dbName = 'carehomesurvey_testing_carehome';
$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

// --- Auth check ---
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
  header("Location: ../index.php");
  exit();
}

// --- Create medication_audit table if it doesn't exist ---
$createTableSQL = "
CREATE TABLE IF NOT EXISTS medication_audit (
    id INT PRIMARY KEY AUTO_INCREMENT,
    home_id INT,
    resident_id INT NULL,
    audit_month VARCHAR(50),
    audit_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    auditor_id INT,
    A1 VARCHAR(20) NULL,
    A2 VARCHAR(20) NULL,
    B1 VARCHAR(20) NULL,
    B2 VARCHAR(20) NULL,
    B3 VARCHAR(20) NULL,
    B4 VARCHAR(20) NULL,
    B5 VARCHAR(20) NULL,
    B6 VARCHAR(20) NULL,
    C1 VARCHAR(20) NULL,
    C2 VARCHAR(20) NULL,
    C3 VARCHAR(20) NULL,
    C4 VARCHAR(20) NULL,
    C5 VARCHAR(20) NULL,
    C6 VARCHAR(20) NULL,
    C7 VARCHAR(20) NULL,
    C8 VARCHAR(20) NULL,
    C9 VARCHAR(20) NULL,
    D1 VARCHAR(20) NULL,
    D2 VARCHAR(20) NULL,
    D3 VARCHAR(20) NULL,
    D4 VARCHAR(20) NULL,
    D5 VARCHAR(20) NULL,
    D6 VARCHAR(20) NULL,
    D7 VARCHAR(20) NULL,
    D8 VARCHAR(20) NULL,
    D9 VARCHAR(20) NULL,
    D10 VARCHAR(20) NULL,
    D11 VARCHAR(20) NULL,
    D12 VARCHAR(20) NULL,
    D13 VARCHAR(20) NULL,
    D14 VARCHAR(20) NULL,
    D15 VARCHAR(20) NULL,
    D16 VARCHAR(20) NULL,
    D17 VARCHAR(20) NULL,
    D18 VARCHAR(20) NULL,
    E1 VARCHAR(20) NULL,
    E2 VARCHAR(20) NULL,
    E3 VARCHAR(20) NULL,
    E4 VARCHAR(20) NULL,
    E5 VARCHAR(20) NULL,
    E6 VARCHAR(20) NULL,
    E7 VARCHAR(20) NULL,
    E8 VARCHAR(20) NULL,
    E9 VARCHAR(20) NULL,
    E10 VARCHAR(20) NULL,
    F1 VARCHAR(20) NULL,
    F2 VARCHAR(20) NULL,
    F3 VARCHAR(20) NULL,
    F4 VARCHAR(20) NULL,
    F5 VARCHAR(20) NULL,
    F6 VARCHAR(20) NULL,
    F7 VARCHAR(20) NULL,
    F8 VARCHAR(20) NULL,
    F9 VARCHAR(20) NULL,
    F10 VARCHAR(20) NULL,
    F11 VARCHAR(20) NULL,
    F12 VARCHAR(20) NULL,
    G1 VARCHAR(20) NULL,
    G2 VARCHAR(20) NULL,
    H1 VARCHAR(20) NULL,
    H2 VARCHAR(20) NULL,
    H3 VARCHAR(20) NULL,
    H4 VARCHAR(20) NULL,
    H5 VARCHAR(20) NULL,
    I1 VARCHAR(20) NULL,
    I2 VARCHAR(20) NULL,
    I3 VARCHAR(20) NULL,
    I4 VARCHAR(20) NULL,
    I5 VARCHAR(20) NULL,
    I6 VARCHAR(20) NULL,
    FOREIGN KEY (home_id) REFERENCES homes(id),
    FOREIGN KEY (resident_id) REFERENCES residents(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
";

// Debug: Log the table creation SQL
error_log("Creating table with SQL: " . substr($createTableSQL, 0, 200) . "...");

if (!$conn->query($createTableSQL)) {
    error_log("Table creation failed: " . $conn->error);
} else {
    error_log("Table created successfully or already exists");
}

// --- Handle Medication Audit Form Submission ---
error_log("REQUEST_METHOD: " . $_SERVER['REQUEST_METHOD']);
error_log("POST keys: " . implode(', ', array_keys($_POST)));
error_log("submit_medication_audit isset: " . (isset($_POST['submit_medication_audit']) ? 'YES' : 'NO'));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['submit_medication_audit']) || isset($_POST['home_id']))) {
    
    // Prepare data for insertion
    $home_id = !empty($_POST['home_id']) ? (int)$_POST['home_id'] : null;
    $resident_id = !empty($_POST['resident_id']) ? (int)$_POST['resident_id'] : null;
    $audit_month = !empty($_POST['audit_month']) ? $_POST['audit_month'] : null;
    $auditor_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 1; // Default to 1 if not set
    
    // Debug: Log the received data
    error_log("Audit submission - Home ID: " . $home_id . ", Resident ID: " . $resident_id . ", Month: " . $audit_month);
    
    // Prepare insert statement with all columns
    $columns = ['home_id', 'resident_id', 'audit_month', 'auditor_id'];
    $values = [$home_id, $resident_id, $audit_month, $auditor_id];
    $placeholders = ['?', '?', '?', '?'];
    
    // Add all audit question columns (A1-A2, B1-B6, C1-C9, D1-D18, E1-E10, F1-F12, G1-G2, H1-H5, I1-I6)
    $questions = [
        'A1', 'A2', 
        'B1', 'B2', 'B3', 'B4', 'B5', 'B6',
        'C1', 'C2', 'C3', 'C4', 'C5', 'C6', 'C7', 'C8', 'C9',
        'D1', 'D2', 'D3', 'D4', 'D5', 'D6', 'D7', 'D8', 'D9', 'D10',
        'D11', 'D12', 'D13', 'D14', 'D15', 'D16', 'D17', 'D18',
        'E1', 'E2', 'E3', 'E4', 'E5', 'E6', 'E7', 'E8', 'E9', 'E10',
        'F1', 'F2', 'F3', 'F4', 'F5', 'F6', 'F7', 'F8', 'F9', 'F10', 'F11', 'F12',
        'G1', 'G2',
        'H1', 'H2', 'H3', 'H4', 'H5',
        'I1', 'I2', 'I3', 'I4', 'I5', 'I6'
    ];
    
    foreach ($questions as $question) {
        $columns[] = $question;
        $values[] = !empty($_POST[$question]) ? $_POST[$question] : null;
        $placeholders[] = '?';
    }
    
    $sql = "INSERT INTO medication_audit (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $placeholders) . ")";
    
    // Debug: Log the SQL and data
    error_log("SQL: " . $sql);
    error_log("Values count: " . count($values));
    error_log("Questions count: " . count($questions));
    
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        // Create types string - 'i' for integers, 's' for strings
        // home_id (i), resident_id (i), audit_month (s), auditor_id (i) + all questions as strings (s)
        $types = 'iisi' . str_repeat('s', count($questions));
        
        error_log("Bind types: " . $types);
        error_log("Types length: " . strlen($types) . ", Values count: " . count($values));
        
        $stmt->bind_param($types, ...$values);
        
        if ($stmt->execute()) {
            $success_message = "Medication audit submitted successfully! Record ID: " . $conn->insert_id;
        } else {
            $error_message = "Error saving audit: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error_message = "Error preparing statement: " . $conn->error;
    }
}

// --- Fetch all homes ---
$homes = [];
$homesQuery = '
    SELECT 
        h.id, h.name, h.address, 
        COALESCE(COUNT(r.id), 0) as actual_residents
    FROM homes h 
    LEFT JOIN residents r ON h.id = r.home_id 
    GROUP BY h.id, h.name, h.address
    ORDER BY h.name ASC
';

$homesResult = $conn->query($homesQuery);
if ($homesResult) {
    while ($row = $homesResult->fetch_assoc()) {
        $homes[] = [
            'id' => (int)$row['id'],
            'name' => $row['name'],
            'address' => $row['address'],
            'residents' => (int)$row['actual_residents']
        ];
    }
}

// --- Fetch all residents ---
$residents = [];
$residentsQuery = '
    SELECT 
        r.id, r.first_name, r.last_name, r.room_number, r.home_id,
        h.name as home_name
    FROM residents r 
    LEFT JOIN homes h ON r.home_id = h.id 
    WHERE r.status = "active"
    ORDER BY h.name ASC, r.first_name ASC, r.last_name ASC
';

$residentsResult = $conn->query($residentsQuery);
if ($residentsResult) {
    while ($row = $residentsResult->fetch_assoc()) {
        $residents[] = [
            'id' => (int)$row['id'],
            'first_name' => $row['first_name'],
            'last_name' => $row['last_name'],
            'room_number' => $row['room_number'],
            'home_id' => (int)$row['home_id'],
            'home_name' => $row['home_name']
        ];
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Staff Leave Summary</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{margin:0;font-family:'Segoe UI', system-ui, -apple-system, sans-serif;background:#f4f6f9;color:#333;}
        .main-content { 
            flex: 1; 
            padding: 22px; 
            overflow-x: hidden;
            transition: all 0.3s ease;
        }
        
        .main-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            font-weight: bold;         
            margin-bottom: 20px; 
            padding-bottom: 15px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .staff-nav {
            display: flex;
            gap: 20px;
        }
        
        .staff-nav-link {
            padding: 10px 16px;
            background: #f8f9fa;
            color: #2c3e50;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
        }
        
        .staff-nav-link:hover {
            background: #3498db;
            color: white;
            transform: translateY(-2px);
        }
        
        .staff-nav-link.active {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }
        
        
        .main-header h1 {
            margin: 0;
            color: #2c3e50;
            font-weight: 800;
            font-size: 1.8rem;
        }
        
        .user-info { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            color: #2c3e50; 
            font-weight: 500;
        }
        
        .logout-btn {
            padding: 10px 15px;
            border: none;
            background: #e74c3c;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
        }
        
        .logout-btn:hover {
            background: #c0392b;
        }
 
        .dashboard-container { 
            display: flex; 
            min-height: 100vh; 
        }
        
        .sidebar{width:240px;background:linear-gradient(to bottom,#2c3e50,#3498db);color:#fff;box-shadow:2px 0 10px rgba(0,0,0,0.1);transition:all 0.3s ease;z-index:100;}
        
        .sidebar-header{padding:20px;font-size:1.2rem;background:rgba(0,0,0,0.2);border-bottom:1px solid rgba(255,255,255,0.1);position:relative;}
        .sidebar-header h2{margin:0;display:flex;align-items:center;gap:10px;font-weight:600;line-height:1.6;}
        
        .sidebar-menu { 
            list-style: none; 
            margin: 0; 
            padding: 10px 0;
        }
        
        .menu-item a { 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            padding: 14px 20px; 
            color: #ecf0f1; 
            text-decoration: none; 
            margin-bottom: 4px;
            margin-top: 1.5px;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .menu-item.active a, 
        .menu-item a:hover { 
            background: rgba(255,255,255,0.1); 
            border-left-color: #3498db;
        }
        
        .mobile-menu-toggle {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 101;
            background: #2c3e50;
            color: white;
            border: none;
            border-radius: 5px;
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .user-info { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            color: #2c3e50; 
            font-weight: 500;
        }
        
        .staff-nav {
            display: flex;
            gap: 20px;
        }
        
        .staff-nav-link {
            padding: 8px 16px;
            background: #f8f9fa;
            color: #2c3e50;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
        }
        
        .staff-nav-link:hover {
            background: #3498db;
            color: white;
            transform: translateY(-2px);
        }
        
        .staff-nav-link.active {
            background: #3498db;
            color: white;
            border-color: #3498db;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .dashboard-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                position: fixed;
                height: 100vh;
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                padding: 15px;
                margin-left: 0;
            }
            
            .mobile-menu-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }
            
            .main-header {
                margin-top: 60px;
            }
        }
        
        @media (max-width: 768px) {
            .main-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .staff-nav {
                flex-wrap: wrap;
                gap: 10px;
                width: 100%;
            }
            
            .staff-nav-link {
                flex: 1;
                text-align: center;
                min-width: calc(50% - 5px);
            }
            
            .main-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
        

        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Sub-content navigation */
        .sub-content-nav {
            display: flex;
            background: white;
            border-radius: 8px;
            padding: 5px;
            margin-bottom: 25px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            flex-wrap: wrap;
        }
        
        .sub-nav-btn {
            flex: 1;
            padding: 12px 20px;
            border: none;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            border-radius: 5px;
            transition: all 0.3s;
            color: #7f8c8d;
            font-weight: 500;
            min-width: 150px;
        }
        
        .sub-nav-btn.active {
            background: #3498db;
            color: white;
            box-shadow: 0 2px 5px rgba(52, 152, 219, 0.3);
        }
        
        /* Sub-content sections */
        .sub-content {
            display: none;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .sub-content.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        .sub-content-header {
            background: linear-gradient(to right, #3498db, #2c3e50);
            color: white;
            padding: 15px 25px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .sub-content-body { 
            padding: 25px; 
        }
        
        /* Home Selection Dropdown Styles */
        .home-selector {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .home-selector label {
            font-size: 0.9rem;
            font-weight: 500;
            color: white;
            margin: 0;
        }
        
        .home-selector select {
            padding: 6px 12px;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 6px;
            background: rgba(255,255,255,0.9);
            color: #2c3e50;
            font-size: 0.85rem;
            font-weight: 500;
            min-width: 180px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .home-selector select:hover {
            background: white;
            border-color: rgba(255,255,255,0.5);
        }
        
        .home-selector select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }
        
        /* Resident Selector Styles */
        .resident-selector {
            margin-left: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .resident-selector label {
            font-size: 0.9rem;
            font-weight: 500;
            color: white;
            margin: 0;
        }
        
        .resident-selector-container {
            position: relative;
            min-width: 180px;
        }
        
        .resident-selector-input {
            width: 100%;
            padding: 6px 12px;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 6px;
            background: rgba(255,255,255,0.9);
            color: #2c3e50;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }
        
        .resident-selector-input:hover {
            background: white;
            border-color: rgba(255,255,255,0.5);
        }
        
        .resident-selector-input:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }
        
        .resident-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 6px 6px;
            max-height: 260px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .resident-dropdown.show {
            display: block;
        }
        
        .resident-option {
            padding: 10px 12px;
            cursor: pointer;
            transition: background-color 0.2s;
            color: #2c3e50;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .resident-selector-input:disabled {
            background: rgba(255,255,255,0.5);
            cursor: not-allowed;
            color: #7f8c8d;
        }
        
        .resident-option:hover, .resident-option.selected {
            background-color: #f8f9fa;
        }
        
        /* Month Selector Styles */
        .month-selector {
            margin-left: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .month-selector label {
            font-size: 0.9rem;
            font-weight: 500;
            color: white;
            margin: 0;
        }
        
        .month-selector select {
            padding: 6px 12px;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 6px;
            background: rgba(255,255,255,0.9);
            color: #2c3e50;
            font-size: 0.85rem;
            font-weight: 500;
            min-width: 160px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .month-selector select:hover {
            background: white;
            border-color: rgba(255,255,255,0.5);
        }
        
        .month-selector select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }
        
        /* Selection Status Message */
        .selection-status-message {
            text-align: center;
            padding: 60px 40px;
            color: #7f8c8d;
            font-size: 18px;
            font-weight: 500;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            margin: 20px 0;
            border: 2px dashed #bdc3c7;
        }
        
        .selection-status-message i {
            font-size: 24px;
            margin-right: 10px;
            color: #3498db;
        }
        
        /* Medication Audit Specific Styles */
        .medication-audit-container {
            padding: 20px 0;
        }
        
        .progress-container {
            margin-bottom: 30px;
        }
        
        .progress-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
            color: #7c7c7c;
        }
        
        .progress-bar {
            height: 8px;
            background: #d9d9d9;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 5px;
        }
        
        .progress {
            height: 100%;
            width: 0%;
            background: linear-gradient(to right, #4a67ff, #a04bff);
            transition: all 0.3s ease;
        }
        
        .steps-nav {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            position: relative;
        }
        
        .steps-nav::before {
            content: '';
            position: absolute;
            top: 19px;
            left: 0;
            right: 0;
            height: 2px;
            background: #d9d9d9;
            z-index: 1;
        }
        
        .step-item {
            text-align: center;
            width: 11%;
            position: relative;
            z-index: 2;
        }
        
        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid #d9d9d9;
            color: #7c7c7c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            background: white;
            font-size: 16px;
            margin: 0 auto 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .step-circle:hover {
            transform: scale(1.05);
        }
        
        .active-circle {
            background: #4a67ff !important;
            color: white !important;
            border-color: #4a67ff !important;
            box-shadow: 0 0 0 4px #eef0ff;
        }
        
        .step-label {
            font-size: 12px;
            color: #7c7c7c;
            font-weight: 500;
        }
        
        .active-label {
            color: #4a67ff;
            font-weight: 600;
        }
        
        .med-step {
            display: none;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .med-step.active {
            display: block;
        }
        
        .step-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .step-title {
            color: #e67e22;
            font-size: 22px;
            margin: 0;
        }
        
        .audit-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .audit-table th,
        .audit-table td {
            padding: 14px 16px;
            border: 1px solid #e0e0e0;
            text-align: left;
            background: white;
        }
        
        .audit-table th {
            background: #eef0ff;
            font-weight: 600;
            color: #4a67ff;
        }
        
        .audit-table tr:nth-child(even) td {
            background: #f9f9f9;
        }
        
        .audit-table tr:hover td {
            background: #f0f4ff;
        }
        
        .audit-dropdown {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #d9d9d9;
            background: white;
            font-size: 14px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .audit-dropdown:focus {
            outline: none;
            border-color: #4a67ff;
            box-shadow: 0 0 0 2px #eef0ff;
        }
        
        .nav-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            gap: 15px;
        }
        
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: #4a67ff;
            color: white;
        }
        
        .btn-primary:hover:not(:disabled) {
            background: #3a57ef;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(74, 103, 255, 0.3);
        }
        
        .btn-secondary {
            background: white;
            color: #4a67ff;
            border: 1px solid #4a67ff;
        }
        
        .btn-secondary:hover:not(:disabled) {
            background: #eef0ff;
        }
        
        .btn:disabled {
            background: #d9d9d9;
            color: #7c7c7c;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .btn-finish {
            background: #2ecc71;
        }
        
        .btn-finish:hover {
            background: #27ae60;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(46, 204, 113, 0.3);
        }
        
        /* Responsive Design for Medication Audit */
        @media (max-width: 768px) {
            .steps-nav {
                flex-wrap: wrap;
                gap: 10px;
                justify-content: center;
            }
            
            .step-item {
                width: 18%;
            }
            
            .step-title {
                font-size: 18px;
            }
            
            .audit-table {
                font-size: 14px;
            }
            
            .audit-table th,
            .audit-table td {
                padding: 10px 12px;
            }
            
            .nav-buttons {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
        
        @media (max-width: 480px) {
            .step-item {
                width: 30%;
            }
            
            .step-circle {
                width: 36px;
                height: 36px;
                font-size: 14px;
            }
            
            .step-label {
                font-size: 10px;
            }
        }
        
        /* Toast Notification Styles */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 10000;
        }
        
        .toast {
            display: none;
            min-width: 300px;
            max-width: 400px;
            padding: 16px 20px;
            margin-bottom: 10px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            border-left: 4px solid #28a745;
            animation: slideInRight 0.3s ease-out;
            position: relative;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        
        .toast.show {
            display: block;
        }
        
        .toast.success {
            border-left-color: #28a745;
        }
        
        .toast.error {
            border-left-color: #dc3545;
        }
        
        .toast.warning {
            border-left-color: #ffc107;
        }
        
        .toast.info {
            border-left-color: #17a2b8;
        }
        
        .toast-header {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
        }
        
        .toast-icon {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            color: white;
        }
        
        .toast.success .toast-icon {
            background: #28a745;
        }
        
        .toast.error .toast-icon {
            background: #dc3545;
        }
        
        .toast.warning .toast-icon {
            background: #ffc107;
        }
        
        .toast.info .toast-icon {
            background: #17a2b8;
        }
        
        .toast-body {
            color: #333;
            font-size: 14px;
            line-height: 1.4;
        }
        
        .toast-close {
            position: absolute;
            top: 8px;
            right: 12px;
            background: none;
            border: none;
            font-size: 18px;
            color: #999;
            cursor: pointer;
            padding: 0;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .toast-close:hover {
            color: #666;
        }
        
        .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: rgba(0,0,0,0.1);
            border-radius: 0 0 8px 8px;
            overflow: hidden;
        }
        
        .toast-progress-bar {
            height: 100%;
            width: 100%;
            background: #28a745;
            transform: translateX(-100%);
            transition: transform linear;
        }
        
        .toast.success .toast-progress-bar {
            background: #28a745;
        }
        
        .toast.error .toast-progress-bar {
            background: #dc3545;
        }
        
        .toast.warning .toast-progress-bar {
            background: #ffc107;
        }
        
        .toast.info .toast-progress-bar {
            background: #17a2b8;
        }
        
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
</style>
</head>
<body>

<!-- Toast Container -->
<div class="toast-container" id="toast-container"></div>

<script>
// Toast Notification Functions
function showToast(message, type = 'success', duration = 5000) {
    const container = document.getElementById('toast-container');
    if (!container) return;
    
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    
    const iconMap = {
        'success': '✓',
        'error': '✕',
        'warning': '⚠',
        'info': 'ℹ'
    };
    
    const titleMap = {
        'success': 'Success',
        'error': 'Error', 
        'warning': 'Warning',
        'info': 'Info'
    };
    
    toast.innerHTML = `
        <div class="toast-header">
            <div class="toast-icon">${iconMap[type] || '✓'}</div>
            <span>${titleMap[type] || 'Notification'}</span>
        </div>
        <div class="toast-body">${message}</div>
        <button class="toast-close" onclick="hideToast(this.parentElement)">&times;</button>
        <div class="toast-progress">
            <div class="toast-progress-bar"></div>
        </div>
    `;
    
    container.appendChild(toast);
    
    // Show toast with animation
    setTimeout(() => {
        toast.classList.add('show');
        
        // Start progress bar animation
        const progressBar = toast.querySelector('.toast-progress-bar');
        if (progressBar) {
            progressBar.style.transitionDuration = duration + 'ms';
            progressBar.style.transform = 'translateX(0%)';
        }
    }, 10);
    
    // Auto hide after duration
    setTimeout(() => {
        hideToast(toast);
    }, duration);
    
    return toast;
}

function hideToast(toast) {
    if (!toast) return;
    
    toast.style.animation = 'slideOutRight 0.3s ease-in';
    setTimeout(() => {
        if (toast.parentElement) {
            toast.parentElement.removeChild(toast);
        }
    }, 300);
}

// Clear all toasts
function clearAllToasts() {
    const container = document.getElementById('toast-container');
    if (container) {
        container.innerHTML = '';
    }
}

// Tab switching functionality
document.addEventListener('DOMContentLoaded', function() {
    const subNavButtons = document.querySelectorAll('.sub-nav-btn');
    const subContents = document.querySelectorAll('.sub-content');

    // Switch between sub-content sections
    subNavButtons.forEach(button => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-target');
            
            // Update active button
            subNavButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');
            
            // Show target content
            subContents.forEach(content => {
                content.classList.remove('active');
                if (content.id === targetId) {
                    content.classList.add('active');
                }
            });
        });
    });
    
    // Initialize resident selectors
    initializeResidentSelector('med-audit-resident', 'med-audit-resident-dropdown', 'med-audit-resident-id');
    initializeResidentSelector('no2-audit-resident', 'no2-audit-resident-dropdown', 'no2-audit-resident-id');
    initializeResidentSelector('no3-audit-resident', 'no3-audit-resident-dropdown', 'no3-audit-resident-id');
    initializeResidentSelector('no4-audit-resident', 'no4-audit-resident-dropdown', 'no4-audit-resident-id');
    initializeResidentSelector('no5-audit-resident', 'no5-audit-resident-dropdown', 'no5-audit-resident-id');
    
    // Initialize home-resident filtering
    initializeHomeResidentFiltering();
});

// Function to initialize resident selector functionality
function initializeResidentSelector(inputId, dropdownId, hiddenId) {
    const input = document.getElementById(inputId);
    const dropdown = document.getElementById(dropdownId);
    const hiddenInput = document.getElementById(hiddenId);
    const options = dropdown ? dropdown.querySelectorAll('.resident-option') : [];
    
    if (!input || !dropdown || !hiddenInput) return;
    
    // Toggle dropdown on input click
    input.addEventListener('click', function(e) {
        e.stopPropagation();
        // Close all other dropdowns
        document.querySelectorAll('.resident-dropdown.show').forEach(dd => {
            if (dd.id !== dropdownId) dd.classList.remove('show');
        });
        dropdown.classList.toggle('show');
    });
    
    // Filter options on input
    input.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        let hasVisibleOptions = false;
        
        options.forEach(option => {
            const name = option.textContent.toLowerCase();
            const isMatch = name.includes(searchTerm) || option.dataset.value === '';
            
            option.style.display = isMatch ? 'block' : 'none';
            if (isMatch && option.dataset.value !== '') hasVisibleOptions = true;
        });
        
        dropdown.classList.add('show');
    });
    
    // Handle option selection
    options.forEach(option => {
        option.addEventListener('click', function(e) {
            e.stopPropagation();
            input.value = this.dataset.value;
            hiddenInput.value = this.dataset.id;
            dropdown.classList.remove('show');
            
            // Update selected state
            options.forEach(opt => opt.classList.remove('selected'));
            this.classList.add('selected');
            
            // Check medication audit form visibility if this is the medication audit resident selector
            if (hiddenInput.id === 'med-audit-resident-id') {
                checkMedicationAuditSelections();
            }
        });
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!input.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.classList.remove('show');
        }
    });
    
    // Allow typing for search
    input.readOnly = false;
}

// Function to filter residents based on selected home
function initializeHomeResidentFiltering() {
    const homeSelectors = [
        'med-audit-home',
        'no2-audit-home', 
        'no3-audit-home',
        'no4-audit-home',
        'no5-audit-home'
    ];
    
    const residentSelectors = [
        { input: 'med-audit-resident', dropdown: 'med-audit-resident-dropdown', hidden: 'med-audit-resident-id' },
        { input: 'no2-audit-resident', dropdown: 'no2-audit-resident-dropdown', hidden: 'no2-audit-resident-id' },
        { input: 'no3-audit-resident', dropdown: 'no3-audit-resident-dropdown', hidden: 'no3-audit-resident-id' },
        { input: 'no4-audit-resident', dropdown: 'no4-audit-resident-dropdown', hidden: 'no4-audit-resident-id' },
        { input: 'no5-audit-resident', dropdown: 'no5-audit-resident-dropdown', hidden: 'no5-audit-resident-id' }
    ];
    
    homeSelectors.forEach((homeSelectId, index) => {
        const homeSelect = document.getElementById(homeSelectId);
        const residentSelector = residentSelectors[index];
        
        if (homeSelect && residentSelector) {
            homeSelect.addEventListener('change', function() {
                filterResidentsByHome(this.value, residentSelector);
                
                // Check medication audit form visibility if this is the medication audit home selector
                if (homeSelectId === 'med-audit-home') {
                    checkMedicationAuditSelections();
                }
            });
        }
    });
    
    // Add specific event listeners for medication audit month selector
    const medMonthSelect = document.getElementById('med-audit-month');
    if (medMonthSelect) {
        medMonthSelect.addEventListener('change', function() {
            checkMedicationAuditSelections();
        });
    }
}

// Function to filter residents by selected home
function filterResidentsByHome(homeId, residentSelector) {
    const input = document.getElementById(residentSelector.input);
    const dropdown = document.getElementById(residentSelector.dropdown);
    const hiddenInput = document.getElementById(residentSelector.hidden);
    
    if (!input || !dropdown || !hiddenInput) return;
    
    // Clear current selection
    input.value = '';
    hiddenInput.value = '';
    
    // Enable/disable resident selector based on home selection
    if (!homeId) {
        input.disabled = true;
        input.placeholder = 'Select a home first...';
        dropdown.classList.remove('show');
        return;
    } else {
        input.disabled = false;
        input.placeholder = 'Search or select a resident...';
    }
    
    // Get all resident options
    const options = dropdown.querySelectorAll('.resident-option');
    
    options.forEach(option => {
        const optionHomeId = option.dataset.home;
        
        // Show "All Residents" option always
        if (option.dataset.value === '') {
            option.style.display = 'block';
            return;
        }
        
        // Show only residents from selected home
        if (optionHomeId === homeId) {
            option.style.display = 'block';
        } else {
            option.style.display = 'none';
        }
    });
}

// Function to check if all medication audit selections are made
function checkMedicationAuditSelections() {
    const homeSelect = document.getElementById('med-audit-home');
    const residentInput = document.getElementById('med-audit-resident-id');
    const monthSelect = document.getElementById('med-audit-month');
    const form = document.getElementById('medication-audit-form');
    const statusMessage = document.getElementById('selection-status-message');
    
    if (!homeSelect || !residentInput || !monthSelect || !form || !statusMessage) return;
    
    const homeSelected = homeSelect.value !== '';
    const residentSelected = residentInput.value !== '';
    const monthSelected = monthSelect.value !== '';
    
    if (homeSelected && residentSelected && monthSelected) {
        // All selections made - show form, hide message
        form.style.display = 'block';
        statusMessage.style.display = 'none';
        
        // Update hidden form inputs
        document.getElementById('medication-audit-home-id').value = homeSelect.value;
        document.getElementById('medication-audit-resident-id').value = residentInput.value;
        document.getElementById('medication-audit-month-value').value = monthSelect.value;
        
        console.log('All selections made - form now visible');
    } else {
        // Not all selections made - hide form, show message
        form.style.display = 'none';
        statusMessage.style.display = 'block';
        
        // Update status message based on what's missing
        let missingItems = [];
        if (!homeSelected) missingItems.push('Home');
        if (!residentSelected) missingItems.push('Resident');
        if (!monthSelected) missingItems.push('Month');
        
        statusMessage.innerHTML = `
            <i class="fas fa-info-circle"></i>
            Please select ${missingItems.join(', ')} to begin the medication audit
        `;
        
        console.log('Missing selections:', missingItems.join(', '));
    }
}

// Medication Audit Form Functionality
let medCurrentStep = 0;
let medSteps, medCircles, medLabels, medProgress, medProgressPercent;

function initializeMedicationAudit() {
    // Get elements specific to medication audit
    medSteps = document.querySelectorAll(".med-step");
    medCircles = document.querySelectorAll("#med-steps-nav .step-circle");
    medLabels = document.querySelectorAll("#med-steps-nav .step-label");
    medProgress = document.getElementById("med-progress");
    medProgressPercent = document.getElementById("med-progress-percent");
    
    console.log('Med steps found:', medSteps.length); // Debug log
    
    if (!medSteps.length) return;

    const nextBtn = document.getElementById("med-next-btn");
    const backBtn = document.getElementById("med-back-btn");
    
    if (nextBtn) {
        // Remove any existing event listeners
        nextBtn.replaceWith(nextBtn.cloneNode(true));
        const newNextBtn = document.getElementById("med-next-btn");
        
        newNextBtn.addEventListener("click", () => {
            console.log('Next clicked, current step:', medCurrentStep, 'total steps:', medSteps.length); // Debug log
            if (medCurrentStep < medSteps.length - 1) {
                medCurrentStep++;
                showMedStep();
            } else {
                // Form completion action
                alert("Medication Audit completed! In a real application, this would submit the data.");
            }
        });
    }

    if (backBtn) {
        // Remove any existing event listeners
        backBtn.replaceWith(backBtn.cloneNode(true));
        const newBackBtn = document.getElementById("med-back-btn");
        
        newBackBtn.addEventListener("click", () => {
            if (medCurrentStep > 0) {
                medCurrentStep--;
                showMedStep();
            }
        });
    }

    // Allow clicking on circles to navigate
    medCircles.forEach((circle, index) => {
        circle.addEventListener("click", () => {
            medCurrentStep = index;
            showMedStep();
        });
    });

    // Initialize
    showMedStep();
}

function showMedStep() {
    if (!medSteps || !medSteps.length) return;
    
    medSteps.forEach((step, i) => {
        step.classList.toggle("active", i === medCurrentStep);
    });

    if (medCircles) {
        medCircles.forEach((circle, i) => {
            circle.classList.toggle("active-circle", i === medCurrentStep);
        });
    }
    
    if (medLabels) {
        medLabels.forEach((label, i) => {
            label.classList.toggle("active-label", i === medCurrentStep);
        });
    }

    const progressValue = ((medCurrentStep) / (medSteps.length - 1)) * 100;
    if (medProgress) medProgress.style.width = progressValue + "%";
    if (medProgressPercent) medProgressPercent.textContent = Math.round(progressValue) + "%";

    const backBtn = document.getElementById("med-back-btn");
    const nextBtn = document.getElementById("med-next-btn");
    const submitBtn = document.getElementById("med-submit-btn");
    
    if (backBtn) backBtn.disabled = medCurrentStep === 0;
    
    if (nextBtn && submitBtn) {
        if (medCurrentStep === medSteps.length - 1) {
            nextBtn.style.display = 'none';
            submitBtn.style.display = 'inline-block';
        } else {
            nextBtn.style.display = 'inline-block';
            submitBtn.style.display = 'none';
            nextBtn.innerHTML = `
                Next
                <i class="fas fa-arrow-right"></i>
            `;
            nextBtn.classList.remove("btn-finish");
        }
    }
}

// Function to update hidden form fields before submission
function updateMedicationAuditFormData() {
    // Get selected home
    const homeSelect = document.getElementById('med-audit-home');
    const homeIdField = document.getElementById('medication-audit-home-id');
    if (homeSelect && homeIdField) {
        homeIdField.value = homeSelect.value;
        console.log('Updated home ID:', homeSelect.value);
    }
    
    // Get selected resident
    const residentIdField = document.getElementById('medication-audit-resident-id');
    const residentHiddenInput = document.getElementById('med-audit-resident-id');
    if (residentIdField && residentHiddenInput) {
        residentIdField.value = residentHiddenInput.value;
        console.log('Updated resident ID:', residentHiddenInput.value);
    }
    
    // Get selected month
    const monthSelect = document.getElementById('med-audit-month');
    const monthField = document.getElementById('medication-audit-month-value');
    if (monthSelect && monthField) {
        monthField.value = monthSelect.value;
        console.log('Updated month:', monthSelect.value);
    }
}

// Add form submission handler
document.addEventListener('DOMContentLoaded', function() {
    const medicationForm = document.getElementById('medication-audit-form');
    if (medicationForm) {
        medicationForm.addEventListener('submit', function(e) {
            // Update hidden fields before submission
            updateMedicationAuditFormData();
            
            // Validate that home and month are selected
            const homeId = document.getElementById('medication-audit-home-id').value;
            const auditMonth = document.getElementById('medication-audit-month-value').value;
            const residentId = document.getElementById('medication-audit-resident-id').value;
            
            // Debug: Log form data
            console.log('Form submission data:', {
                homeId: homeId,
                residentId: residentId,
                auditMonth: auditMonth
            });
            
            if (!homeId) {
                e.preventDefault();
                alert('Please select a home before submitting the audit.');
                return false;
            }
            
            if (!auditMonth) {
                e.preventDefault();
                alert('Please select a month before submitting the audit.');
                return false;
            }
            
            // Debug: Log that form is being submitted
            console.log('Medication audit form being submitted with data:', {
                homeId: homeId,
                residentId: residentId,
                auditMonth: auditMonth
            });
            
            // Show loading state
            const submitBtn = document.getElementById('med-submit-btn');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
                submitBtn.disabled = true;
            }
        });
    }
});

// Initialize medication audit functionality when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Initialize form visibility check
    setTimeout(() => {
        checkMedicationAuditSelections();
    }, 100);
    
    // Initialize medication audit when the medication tab is clicked
    const medicationTab = document.querySelector('[data-target="medication-audit"]');
    if (medicationTab) {
        medicationTab.addEventListener('click', function() {
            setTimeout(() => {
                initializeMedicationAudit();
                checkMedicationAuditSelections();
            }, 200); // Small delay to ensure tab content is visible
        });
    }
    
    // Also initialize if medication tab is already active (default state)
    const medicationTabContent = document.getElementById('medication-audit');
    if (medicationTabContent && medicationTabContent.classList.contains('active')) {
        setTimeout(initializeMedicationAudit, 200);
    }
    
    // Add to existing sub-nav button functionality
    const subNavButtons = document.querySelectorAll('.sub-nav-btn');
    subNavButtons.forEach(button => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-target');
            if (targetId === 'medication-audit') {
                setTimeout(initializeMedicationAudit, 200);
            }
        });
    });
});
</script>

    <!-- Mobile Menu Toggle -->
    <button class="mobile-menu-toggle" id="mobileMenuToggle">
        <i class="fas fa-bars"></i>
    </button>
    
    <div class="dashboard-container">
        <nav class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-home"></i> Master Admin</h2>
            </div>
            <ul class="sidebar-menu">
              <li class="menu-item"><a href="adash.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li class="menu-item"><a href="residents.php"><i class="fas fa-users"></i> Residents</a></li>
                <li class="menu-item"><a href="accounts.php"><i class="fas fa-file-invoice-dollar"></i> Accounts</a></li>
                <li class="menu-item"><a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
                <li class="menu-item"><a href="response.php"><i class="fas fa-comment-dots"></i> Response</a></li>
                <li class="menu-item"><a href="responseCount.php"><i class="fas fa-chart-pie"></i> survey</a></li>
                <li class="menu-item"><a href="peddyCash.php"><i class="fas fa-money-bill-wave"></i> Petty Cash</a></li>
                <li class="menu-item"><a href="notification.php"><i class="fas fa-bell"></i> Notification</a></li>
                <li class="menu-item"><a href="staffAdd.php"><i class="fas fa-bell"></i> Staff</a></li>
                <li class="menu-item active"><a href="auditView.php"><i class="fas fa-bell"></i> Audit</a></li>
            </ul>
        </nav>
        
        <!-- Main Content -->
        <main class="main-content">
            <header class="main-header">
                <h1>Care Home Audit Dashboard</h1>
                <div class="staff-nav">
                    <a href="audit.php" class="staff-nav-link active">Add Audit Log</a>
                    <a href="auditView.php" class="staff-nav-link">View Audit Log</a>
                </div>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin User'); ?></span> 
                   
                    <a href="../logout.php" class="logout-btn">Logout <i class="fas fa-sign-out-alt"></i></a>
                </div>
            </header>

            <!-- Audit Navigation Tabs -->
            <div class="sub-content-nav">
                <button class="sub-nav-btn active" data-target="medication-audit">
                    <i class="fas fa-pills"></i>
                    Medication Audit
                </button>
                <button class="sub-nav-btn" data-target="no2-audit">
                    <i class="fas fa-clipboard-check"></i>
                    No2 Audit
                </button>
                <button class="sub-nav-btn" data-target="no3-audit">
                    <i class="fas fa-file-medical"></i>
                    No3 Audit
                </button>
                <button class="sub-nav-btn" data-target="no4-audit">
                    <i class="fas fa-stethoscope"></i>
                    No4 Audit
                </button>
                <button class="sub-nav-btn" data-target="no5-audit">
                    <i class="fas fa-heartbeat"></i>
                    No5 Audit
                </button>
            </div>

            <!-- Medication Audit Tab Content -->
            <div id="medication-audit" class="sub-content active">
                <div class="sub-content-header">
                    <i class="fas fa-pills"></i>
                    Medication Audit
                    <div class="home-selector">
                        <label for="med-audit-home">Select Home:</label>
                        <select id="med-audit-home" name="home_id" required>
                            <option value="">All Homes</option>
                            <?php foreach ($homes as $home): ?>
                                <option value="<?= $home['id'] ?>"><?= htmlspecialchars($home['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="resident-selector">
                        <label for="med-audit-resident">Select Resident:</label>
                        <div class="resident-selector-container">
                            <input type="text" 
                                   id="med-audit-resident" 
                                   name="resident_display" 
                                   class="resident-selector-input" 
                                   placeholder="Select a home first..." 
                                   autocomplete="off" 
                                   disabled>
                            <input type="hidden" name="resident_id" id="med-audit-resident-id">
                            <div class="resident-dropdown" id="med-audit-resident-dropdown">
                                <div class="resident-option" data-value="" data-id="" data-home="">
                                    All Residents
                                </div>
                                <?php foreach ($residents as $resident): ?>
                                    <div class="resident-option" 
                                         data-value="<?php echo htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']); ?>" 
                                         data-id="<?php echo $resident['id']; ?>"
                                         data-home="<?php echo $resident['home_id']; ?>">
                                        <?php echo htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="month-selector">
                        <label for="med-audit-month">Select Month:</label>
                        <select id="med-audit-month" name="audit_month" required>
                            <option value="">Select Month</option>
                            <?php 
                            $currentYear = date('Y');
                            $currentMonth = date('F');
                            $months = [
                                'January', 'February', 'March', 'April', 'May', 'June',
                                'July', 'August', 'September', 'October', 'November', 'December'
                            ];
                            
                            foreach ($months as $month) {
                                $monthValue = $month . ' ' . $currentYear;
                                $selected = ($month === $currentMonth) ? 'selected' : '';
                                echo "<option value=\"$monthValue\" $selected>$monthValue</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="sub-content-body">
                    <!-- Toast Messages (handled by JavaScript) -->
                    <?php if (isset($success_message)): ?>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                showToast('<?php echo addslashes($success_message); ?>', 'success');
                            });
                        </script>
                    <?php endif; ?>
                    <?php if (isset($error_message)): ?>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                showToast('<?php echo addslashes($error_message); ?>', 'error');
                            });
                        </script>
                    <?php endif; ?>
                    
                    <!-- Selection Status Message -->
                    <div id="selection-status-message" class="selection-status-message">
                        <i class="fas fa-info-circle"></i>
                        Please select Home, Resident, and Month to begin the medication audit
                    </div>
                    
                    <!-- Medication Audit Form Content (Initially Hidden) -->
                    <form method="POST" action="" id="medication-audit-form" style="display: none;">
                        <input type="hidden" name="home_id" id="medication-audit-home-id">
                        <input type="hidden" name="resident_id" id="medication-audit-resident-id">
                        <input type="hidden" name="audit_month" id="medication-audit-month-value">
                        
                        <div class="medication-audit-container">
                        <!-- PROGRESS BAR -->
                        <div class="progress-container">
                            <div class="progress-info">
                                <span>Progress</span>
                                <span id="med-progress-percent">0%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress" id="med-progress"></div>
                            </div>
                        </div>

                        <!-- STEP NAVIGATION -->
                        <div class="steps-nav" id="med-steps-nav">
                            <div class="step-item">
                                <div class="step-circle active-circle">A</div>
                                <div class="step-label active-label">Supply</div>
                            </div>
                            <div class="step-item">
                                <div class="step-circle">B</div>
                                <div class="step-label">Receiving</div>
                            </div>
                            <div class="step-item">
                                <div class="step-circle">C</div>
                                <div class="step-label">Storage</div>
                            </div>
                            <div class="step-item">
                                <div class="step-circle">D</div>
                                <div class="step-label">Administration</div>
                            </div>
                            <div class="step-item">
                                <div class="step-circle">E</div>
                                <div class="step-label">Controlled Drugs</div>
                            </div>
                            <div class="step-item">
                                <div class="step-circle">F</div>
                                <div class="step-label">Support</div>
                            </div>
                            <div class="step-item">
                                <div class="step-circle">G</div>
                                <div class="step-label">Disposal</div>
                            </div>
                            <div class="step-item">
                                <div class="step-circle">H</div>
                                <div class="step-label">Non-Prescribed</div>
                            </div>
                            <div class="step-item">
                                <div class="step-circle">I</div>
                                <div class="step-label">Dysphagia</div>
                            </div>
                        </div>

                        <!-- STEP 1: Supply & Ordering -->
                        <div class="med-step active">
                            <div class="step-header">
                                <h2 class="step-title">A. Supply & Ordering of Medicines</h2>
                            </div>
                            <table class="audit-table">
                                <thead>
                                    <tr>
                                        <th style="width: 70%">Question</th>
                                        <th style="width: 30%">Response</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>A1.</strong> Is there at least 7 days medicine supply?</td>
                                        <td>
                                            <select class="audit-dropdown" name="A1">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>A2.</strong> Have any issues with ordering and supply of medicines been resolved with the GP or Pharmacy?</td>
                                        <td>
                                            <select class="audit-dropdown" name="A2">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- STEP 2: Receiving Medicines -->
                        <div class="med-step">
                            <div class="step-header">
                                <h2 class="step-title">B. Receiving Medicines & Medicines Reconciliation</h2>
                            </div>
                            <table class="audit-table">
                                <thead>
                                    <tr>
                                        <th style="width: 70%">Question</th>
                                        <th style="width: 30%">Response</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>B1.</strong> Are medicines received in appropriate, pharmacy labelled containers with clear, unambiguous instructions (for example, there are no "as directed" dose instructions)?</td>
                                        <td>
                                            <select class="audit-dropdown" name="B1">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>B2.</strong> Is a patient information leaflet (PIL) available for each medicine in a format that the person can easily read (for example, large print/ in a language that the person can read)?</td>
                                        <td>
                                            <select class="audit-dropdown" name="B2">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>B3.</strong> If a stock of medicine is already available, when a new supply arrives, does the existing stock have the most up to date instructions for use, is it in
                                        date and is stock being rotated appropriately?</td>
                                        <td>
                                            <select class="audit-dropdown" name="B3">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>B4.</strong> Are remaining stocks of in-use medicines (especially PRNs) carried forward and recorded on the new MAR?</td>
                                        <td>
                                            <select class="audit-dropdown" name="B4">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>B5.</strong> Are medicines received for the new cycle reconciled with the prescription and the new MAR?</td>
                                        <td>
                                            <select class="audit-dropdown" name="B5">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>B6.</strong> Are new and old MARs compared to ensure all current medicines are listed on the MAR and any discontinued medicines have been removed?</td>
                                        <td>
                                            <select class="audit-dropdown" name="B6">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- STEP 3: Storage of Medicines -->
                        <div class="med-step">
                            <div class="step-header">
                                <h2 class="step-title">C. Storage of Medicines</h2>
                            </div>
                            <table class="audit-table">
                                <thead>
                                    <tr>
                                        <th style="width: 70%">Question</th>
                                        <th style="width: 30%">Response</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>C1.</strong> Are medicines stored in a designated area which is safe, secure and accessible only to the person (for example, if the person self-administers) or authorised staff (as appropriate)?</td>
                                        <td>
                                            <select class="audit-dropdown" name="C1">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>C2.</strong> Are external and internal medicines stored separately?</td>
                                        <td>
                                            <select class="audit-dropdown" name="C2">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>C3.</strong> Where a person has more than one bottle/box of the same medicine, are the medicine label instructions the same on all the containers, is the stock in date and is stock being rotated appropriately?</td>
                                        <td>
                                            <select class="audit-dropdown" name="C3">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>C4.</strong> Are labels on liquids clean and easy to read (i.e. no spillage)?</td>
                                        <td>
                                            <select class="audit-dropdown" name="C4">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>C5.</strong> Are dates of opening clearly recorded on medicines that have "once opened" expiry dates (for example, eye/nose/ear drops, creams, some liquids)?</td>
                                        <td>
                                            <select class="audit-dropdown" name="C5">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>C6.</strong> Are expiry dates of medicines checked and recorded?<br><br><em>Include expiry date checks for:</em><br>• PRNs<br>• Fridge medicines<br>• External medicines</td>
                                        <td>
                                            <select class="audit-dropdown" name="C6">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>C7.</strong> Are appropriate quantities of medicines being stored (i.e. to avoid running out or overstocking of medicines)?</td>
                                        <td>
                                            <select class="audit-dropdown" name="C7">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>C8.</strong> Are medicines requiring refrigeration stored appropriately in a secure area?</td>
                                        <td>
                                            <select class="audit-dropdown" name="C8">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>C9.</strong> Are emergency medicines (for example, buccal midazolam for seizures or adrenaline auto-injector pens for a severe allergic reaction) easily accessible at all times (including when the person is away from the service)?</td>
                                        <td>
                                            <select class="audit-dropdown" name="C9">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- STEP 4: Medicines Administration -->
                        <div class="med-step">
                            <div class="step-header">
                                <h2 class="step-title">D. Medicines Administration</h2>
                            </div>
                            <table class="audit-table">
                                <thead>
                                    <tr>
                                        <th style="width: 70%">Question</th>
                                        <th style="width: 30%">Response</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>D1.</strong> Are staff signatures on MARs clear so that the staff member administering can be identified (including
                                        agency and bank staff)?
                                        </td>
                                        <td>
                                            <select class="audit-dropdown" name="D1">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D2.</strong> Are medicines administered only from labelled
                                        containers supplied by the pharmacy?</td>
                                        <td>
                                            <select class="audit-dropdown" name="D2">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D3.</strong> Are all directions clear and unambiguous?</td>
                                        <td>
                                            <select class="audit-dropdown" name="D3">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D4.</strong> Has information about the name, strength and form of the medicine on the medicine label been correctly copied onto the MAR?</td>
                                        <td>
                                            <select class="audit-dropdown" name="D4">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D5.</strong> Has the full dosage instruction appearing on the medicine label been correctly copied onto the MAR?</td>
                                        <td>
                                            <select class="audit-dropdown" name="D5">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D6.</strong> Have any special instructions on the medicine label been correctly copied onto the MAR (for example, ‘Take with or after food’)?</td>
                                        <td>
                                            <select class="audit-dropdown" name="D6">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D7.</strong> Are records of refusal/ non-administration made
                                        immediately along with an explanation (i.e. appropriate coding and description of the omitted dose(s))?</td>
                                        <td>
                                            <select class="audit-dropdown" name="D7">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D8.</strong> Are refusals of medicines reported to the manager?</td>
                                        <td>
                                            <select class="audit-dropdown" name="D8">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D9.</strong> Is there evidence that the reason for refusals have been explored, and that the person has been given information to help them to make a decision about taking their medicines?</td>
                                        <td>
                                            <select class="audit-dropdown" name="D9">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D10.</strong> Are regular refusals of medicines raised with the GP?</td>
                                        <td>
                                            <select class="audit-dropdown" name="D10">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D11.</strong> Is there evidence that gap monitoring and MAR audits are being carried out regularly?</td>
                                        <td>
                                            <select class="audit-dropdown" name="D11">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D12.</strong> Does the number of/ amount of prescribed medicine (tablets/ liquids/ patches etc) remaining for a person tally with the MAR? </td>
                                        <td>
                                            <select class="audit-dropdown" name="D12">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D13.</strong> Is additional information available to support administration of PRN or variable dose medicine?<br><br><em>For example:</em><br>• What the medicine is for<br>• How much to give/ maximum dose<br>• Minimum time between doses<br>• Use of an appropriate assessments tool where appropriate (for example, a pain assessment tool)</td>
                                        <td>
                                            <select class="audit-dropdown" name="D13">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D14.</strong> Are PRN Protocols in place for every PRN medicine?</td>
                                        <td>
                                            <select class="audit-dropdown" name="D14">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D15.</strong> Are PRN medicines being given according to the protocol and care/support plan details?</td>
                                        <td>
                                            <select class="audit-dropdown" name="D15">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D16.</strong> If a PRN medicine has been administered, are evaluations of the effectiveness of the PRN medicine to achieve the intended purpose being documented?</td>
                                        <td>
                                            <select class="audit-dropdown" name="D16">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D17.</strong> Has the manager been informed if PRN medicines are being given regularly?</td>
                                        <td>
                                            <select class="audit-dropdown" name="D17">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>D18.</strong> If a separate administration record is used for the administration of certain medicines (for example, Topical MAR (TMAR) for creams, Warfarin Administration Record, PRN Record), is this signposted appropriately on the main MAR?</td>
                                        <td>
                                            <select class="audit-dropdown" name="D18">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- STEP 5: Management of Controlled Drugs -->
                        <div class="med-step">
                            <div class="step-header">
                                <h2 class="step-title">E. Management of Controlled Drugs</h2>
                            </div>
                            <table class="audit-table">
                                <thead>
                                    <tr>
                                        <th style="width: 70%">Question</th>
                                        <th style="width: 30%">Response</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>E1.</strong> Are CDs requiring safe storage stored in a locked cabinet which meets the requirements of the Misuse of Drugs (Safe Custody) regulations?</td>
                                        <td>
                                            <select class="audit-dropdown" name="E1">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>E2.</strong> Does the CD register contain a separate sheet for each CD for each person and is the index up to date?</td>
                                        <td>
                                            <select class="audit-dropdown" name="E2">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>E3.</strong> Does the register contain complete records of the receipt, administration and disposal of CDs?</td>
                                        <td>
                                            <select class="audit-dropdown" name="E3">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>E4.</strong> Are all entries complete, clear and legible?</td>
                                        <td>
                                            <select class="audit-dropdown" name="E4">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>E5.</strong> When CDs are administered and witnessed, are MARs being signed by two members of staff?</td>
                                        <td>
                                            <select class="audit-dropdown" name="E5">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>E6.</strong> Are records in the CD register signed by the same two members of staff who administered and witnessed the medicine being administered?</td>
                                        <td>
                                            <select class="audit-dropdown" name="E6">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>E7.</strong> Does the register contain running balances of CDs?</td>
                                        <td>
                                            <select class="audit-dropdown" name="E7">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>E8.</strong> Are the stock levels of all CDs correct?</td>
                                        <td>
                                            <select class="audit-dropdown" name="E8">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>E9.</strong> If the balance is incorrect in the CD register, has this been reported to and investigated by the Manager / designated person?</td>
                                        <td>
                                            <select class="audit-dropdown" name="E9">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>E10.</strong> Are alterations to CD entries annotated with footnotes (initialled and dated) rather than by crossing out the initial entry?</td>
                                        <td>
                                            <select class="audit-dropdown" name="E10">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- STEP 6: Medicines Support -->
                        <div class="med-step">
                            <div class="step-header">
                                <h2 class="step-title">F. Medicines Support</h2>
                            </div>
                            <table class="audit-table">
                                <thead>
                                    <tr>
                                        <th style="width: 70%">Question</th>
                                        <th style="width: 30%">Response</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>F1.</strong> Does the instruction in the care/support plan accurately reflect the support needed and being provided (for example, prompt, administer,selfadministration etc)?</td>
                                        <td>
                                            <select class="audit-dropdown" name="F1">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>F2.</strong> Does the care/support plan cater for personcentred considerations about a person’s preference for when, where and how they want to take their medicines?<br><strong>Please note:</strong> There may be specific requirements of the medicine or condition(s) the person is living with that need to be considered. Please seek support from a healthcare professional if you are unsure about the suitability of any requests made by a person regarding when, where and how they take their medicines.</td>
                                        <td>
                                            <select class="audit-dropdown" name="F2">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>F3.</strong> Does the care/support plan provide evidence that matters relating to equality and diversity have been considered in regards to support with medicines (for example, support with hearing or sight loss, different languages, mental health considerations, religious and cultural considerations (for example, fasting))?</td>
                                        <td>
                                            <select class="audit-dropdown" name="F3">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>F4.</strong> Does the care/support plan clearly indicate how the person will provide consent to taking their medicines and how this will be obtained and recorded?</td>
                                        <td>
                                            <select class="audit-dropdown" name="F4">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>F5.</strong> Does the care/support plan contain information about any allergies a person may have, including the type and severity of the reaction?</td>
                                        <td>
                                            <select class="audit-dropdown" name="F5">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>F6.</strong> If the person has been prescribed medicines that are considered ‘high-risk’ (for example, anticoagulants, lithium, valproate, clozapine), has this been identified and are appropriate safeguards in place to manage this risk?<br><Strong>Please note:</Strong> Seek assistance from a healthcare professional such as a GP or pharmacist if you are unsure of the safeguards required for a specific medicine</td>
                                        <td>
                                            <select class="audit-dropdown" name="F6">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>F7.</strong> If the person is on any medicines which increase the risk of falls, is this risk being managed appropriately (for example, by carrying out a falls risk assessment)?</td>
                                        <td>
                                            <select class="audit-dropdown" name="F7">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>F8.</strong> If the person has been prescribed any antipsychotic/psychotropic/ sedating medicines, are these being used appropriately and not overused (for example, by following the principles of STOMP (stopping over medication of people with a learning disability, autism or both))?</td>
                                        <td>
                                            <select class="audit-dropdown" name="F8">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>F9.</strong> If the person needs any end of life/anticipatory medicines, are these available and being used?</td>
                                        <td>
                                            <select class="audit-dropdown" name="F9">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>F10.</strong> Are assessments and support needs reviewed and is this done with the involvement of the person (or their representative) to find out if the support being provided continues to suit the person?</td>
                                        <td>
                                            <select class="audit-dropdown" name="F10">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>F11.</strong> Are medicine reviews (a structured, critical examination of a person’s medicines by a healthcare professional) carried out at least once a year (or more often based on the health and care needs of the person)?</td>
                                        <td>
                                            <select class="audit-dropdown" name="F11">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>F12.</strong> If medicine(s) are being administered covertly to a person, is the correct, documented authorisation (i.e., assessment of capacity, best interest meeting) in place in the person's care/support plan <strong>for each medicine</strong> being administered covertly?</td>
                                        <td>
                                            <select class="audit-dropdown" name="F12">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- STEP 7: Disposal of Medicines -->
                        <div class="med-step">
                            <div class="step-header">
                                <h2 class="step-title">G. Disposal of Medicines</h2>
                            </div>
                            <table class="audit-table">
                                <thead>
                                    <tr>
                                        <th style="width: 70%">Question</th>
                                        <th style="width: 30%">Response</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>G1.</strong> Are medicines awaiting disposal stored safely and securely (for example, in a tamper proof bin) and are they separated from medicines in-use?</td>
                                        <td>
                                            <select class="audit-dropdown" name="G1">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>G2.</strong> Are appropriate records(person's name, medicine, quantity, date of disposal) maintained of all medicines that are disposed of?</td>
                                        <td>
                                            <select class="audit-dropdown" name="G2">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- STEP 8: Non-Prescribed Medicines & Homely Remedies -->
                        <div class="med-step">
                            <div class="step-header">
                                <h2 class="step-title">H. Non-Prescribed Medicines & Homely Remedies</h2>
                            </div>
                            <table class="audit-table">
                                <thead>
                                    <tr>
                                        <th style="width: 70%">Question</th>
                                        <th style="width: 30%">Response</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>H1.</strong> Has documented authorisation and advice been obtained from the person's GP/ nurse/ pharmacist prior to staff administering any non-prescribed medicines to a person?</td>
                                        <td>
                                            <select class="audit-dropdown" name="H1">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>H2.</strong> Is administration of non-prescribed medicines by staff recorded on a MAR?</td>
                                        <td>
                                            <select class="audit-dropdown" name="H2">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>H3.</strong> Are homely remedies administered only to people named in the homely remedy policy?</td>
                                        <td>
                                            <select class="audit-dropdown" name="H3">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>H4.</strong> Are their records of administration of homely remedies on both the homely remedy record and the person's MAR?</td>
                                        <td>
                                            <select class="audit-dropdown" name="H4">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>H5.</strong> Are homely remedies only being given for the length of time specified in the homely remedies policy (for example, up to 2 days) after which the GP is contacted?</td>
                                        <td>
                                            <select class="audit-dropdown" name="H5">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- STEP 9: Dysphagia & Thickeners -->
                        <div class="med-step">
                            <div class="step-header">
                                <h2 class="step-title">I. Dysphagia & Thickeners</h2>
                            </div>
                            <table class="audit-table">
                                <thead>
                                    <tr>
                                        <th style="width: 70%">Question</th>
                                        <th style="width: 30%">Response</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>I1.</strong> If the person has any swallowing difficulties, has a Speech and Language Therapist (SALT) assessment been undertaken and are the results of the SALT assessment available?</td>
                                        <td>
                                            <select class="audit-dropdown" name="I1">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>I2.</strong> Is a scare/support plan in place that has been developed/ made available as a result of the SALT assessment?</td>
                                        <td>
                                            <select class="audit-dropdown" name="I2">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>I3.</strong> Are thickeners stored correctly?</td>
                                        <td>
                                            <select class="audit-dropdown" name="I3">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>I4.</strong> Are thickeners administered correctly according to the SALT assessment and the detail in the care/support plan (for example, only using the scoop provided with the thickener)?</td>
                                        <td>
                                            <select class="audit-dropdown" name="I4">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>I5.</strong> Are thickeners recorded correctly?</td>
                                        <td>
                                            <select class="audit-dropdown" name="I5">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>I6.</strong> Are issues relating to a person’s swallowing difficulties being addressed appropriately (for example, by seeking further assistance and support from the SALT or other healthcare professional)?</td>
                                        <td>
                                            <select class="audit-dropdown" name="I6">
                                                <option value="" disabled selected>Select</option>
                                                <option value="Compliance">Compliance</option>
                                                <option value="Non Compliance">Non Compliance</option>
                                                <option value="Not Applicable">Not Applicable</option>
                                            </select>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- NAVIGATION BUTTONS -->
                        <div class="nav-buttons">
                            <button id="med-back-btn" class="btn btn-secondary" type="button" disabled>
                                <i class="fas fa-arrow-left"></i>
                                Back
                            </button>
                            <button id="med-next-btn" class="btn btn-primary" type="button">
                                Next
                                <i class="fas fa-arrow-right"></i>
                            </button>
                            <button id="med-submit-btn" class="btn btn-success" type="submit" name="submit_medication_audit" style="display: none;">
                                <i class="fas fa-check"></i>
                                Submit Audit
                            </button>
                        </div>
                    </div>
                    </form>
                </div>
            </div>

            <!-- No2 Audit Tab Content -->
            <div id="no2-audit" class="sub-content">
                <div class="sub-content-header">
                    <i class="fas fa-clipboard-check"></i>
                    No2 Audit
                    <div class="home-selector">
                        <label for="no2-audit-home">Select Home:</label>
                        <select id="no2-audit-home" name="home_id">
                            <option value="">All Homes</option>
                            <?php foreach ($homes as $home): ?>
                                <option value="<?= $home['id'] ?>"><?= htmlspecialchars($home['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="resident-selector">
                        <label for="no2-audit-resident">Select Resident:</label>
                        <div class="resident-selector-container">
                            <input type="text" 
                                   id="no2-audit-resident" 
                                   name="resident_display" 
                                   class="resident-selector-input" 
                                   placeholder="Select a home first..." 
                                   autocomplete="off" 
                                   disabled>
                            <input type="hidden" name="resident_id" id="no2-audit-resident-id">
                            <div class="resident-dropdown" id="no2-audit-resident-dropdown">
                                <div class="resident-option" data-value="" data-id="" data-home="">
                                    All Residents
                                </div>
                                <?php foreach ($residents as $resident): ?>
                                    <div class="resident-option" 
                                         data-value="<?php echo htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']); ?>" 
                                         data-id="<?php echo $resident['id']; ?>"
                                         data-home="<?php echo $resident['home_id']; ?>">
                                        <?php echo htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="month-selector">
                        <label for="no2-audit-month">Select Month:</label>
                        <select id="no2-audit-month" name="audit_month">
                            <option value="">Select Month</option>
                            <?php 
                            $currentYear = date('Y');
                            $currentMonth = date('F');
                            $months = [
                                'January', 'February', 'March', 'April', 'May', 'June',
                                'July', 'August', 'September', 'October', 'November', 'December'
                            ];
                            
                            foreach ($months as $month) {
                                $monthValue = $month . ' ' . $currentYear;
                                $selected = ($month === $currentMonth) ? 'selected' : '';
                                echo "<option value=\"$monthValue\" $selected>$monthValue</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="sub-content-body">
                    <!-- Content will be added here -->
                </div>
            </div>

            <!-- No3 Audit Tab Content -->
            <div id="no3-audit" class="sub-content">
                <div class="sub-content-header">
                    <i class="fas fa-file-medical"></i>
                    No3 Audit
                    <div class="home-selector">
                        <label for="no3-audit-home">Select Home:</label>
                        <select id="no3-audit-home" name="home_id">
                            <option value="">All Homes</option>
                            <?php foreach ($homes as $home): ?>
                                <option value="<?= $home['id'] ?>"><?= htmlspecialchars($home['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="resident-selector">
                        <label for="no3-audit-resident">Select Resident:</label>
                        <div class="resident-selector-container">
                            <input type="text" 
                                   id="no3-audit-resident" 
                                   name="resident_display" 
                                   class="resident-selector-input" 
                                   placeholder="Select a home first..." 
                                   autocomplete="off" 
                                   disabled>
                            <input type="hidden" name="resident_id" id="no3-audit-resident-id">
                            <div class="resident-dropdown" id="no3-audit-resident-dropdown">
                                <div class="resident-option" data-value="" data-id="" data-home="">
                                    All Residents
                                </div>
                                <?php foreach ($residents as $resident): ?>
                                    <div class="resident-option" 
                                         data-value="<?php echo htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']); ?>" 
                                         data-id="<?php echo $resident['id']; ?>"
                                         data-home="<?php echo $resident['home_id']; ?>">
                                        <?php echo htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="month-selector">
                        <label for="no3-audit-month">Select Month:</label>
                        <select id="no3-audit-month" name="audit_month">
                            <option value="">Select Month</option>
                            <?php 
                            $currentYear = date('Y');
                            $currentMonth = date('F');
                            $months = [
                                'January', 'February', 'March', 'April', 'May', 'June',
                                'July', 'August', 'September', 'October', 'November', 'December'
                            ];
                            
                            foreach ($months as $month) {
                                $monthValue = $month . ' ' . $currentYear;
                                $selected = ($month === $currentMonth) ? 'selected' : '';
                                echo "<option value=\"$monthValue\" $selected>$monthValue</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="sub-content-body">
                    <!-- Content will be added here -->
                </div>
            </div>

            <!-- No4 Audit Tab Content -->
            <div id="no4-audit" class="sub-content">
                <div class="sub-content-header">
                    <i class="fas fa-stethoscope"></i>
                    No4 Audit
                    <div class="home-selector">
                        <label for="no4-audit-home">Select Home:</label>
                        <select id="no4-audit-home" name="home_id">
                            <option value="">All Homes</option>
                            <?php foreach ($homes as $home): ?>
                                <option value="<?= $home['id'] ?>"><?= htmlspecialchars($home['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="resident-selector">
                        <label for="no4-audit-resident">Select Resident:</label>
                        <div class="resident-selector-container">
                            <input type="text" 
                                   id="no4-audit-resident" 
                                   name="resident_display" 
                                   class="resident-selector-input" 
                                   placeholder="Select a home first..." 
                                   autocomplete="off" 
                                   disabled>
                            <input type="hidden" name="resident_id" id="no4-audit-resident-id">
                            <div class="resident-dropdown" id="no4-audit-resident-dropdown">
                                <div class="resident-option" data-value="" data-id="" data-home="">
                                    All Residents
                                </div>
                                <?php foreach ($residents as $resident): ?>
                                    <div class="resident-option" 
                                         data-value="<?php echo htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']); ?>" 
                                         data-id="<?php echo $resident['id']; ?>"
                                         data-home="<?php echo $resident['home_id']; ?>">
                                        <?php echo htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="month-selector">
                        <label for="no4-audit-month">Select Month:</label>
                        <select id="no4-audit-month" name="audit_month">
                            <option value="">Select Month</option>
                            <?php 
                            $currentYear = date('Y');
                            $currentMonth = date('F');
                            $months = [
                                'January', 'February', 'March', 'April', 'May', 'June',
                                'July', 'August', 'September', 'October', 'November', 'December'
                            ];
                            
                            foreach ($months as $month) {
                                $monthValue = $month . ' ' . $currentYear;
                                $selected = ($month === $currentMonth) ? 'selected' : '';
                                echo "<option value=\"$monthValue\" $selected>$monthValue</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="sub-content-body">
                    <!-- Content will be added here -->
                </div>
            </div>

            <!-- No5 Audit Tab Content -->
            <div id="no5-audit" class="sub-content">
                <div class="sub-content-header">
                    <i class="fas fa-heartbeat"></i>
                    No5 Audit
                    <div class="home-selector">
                        <label for="no5-audit-home">Select Home:</label>
                        <select id="no5-audit-home" name="home_id">
                            <option value="">All Homes</option>
                            <?php foreach ($homes as $home): ?>
                                <option value="<?= $home['id'] ?>"><?= htmlspecialchars($home['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="resident-selector">
                        <label for="no5-audit-resident">Select Resident:</label>
                        <div class="resident-selector-container">
                            <input type="text" 
                                   id="no5-audit-resident" 
                                   name="resident_display" 
                                   class="resident-selector-input" 
                                   placeholder="Select a home first..." 
                                   autocomplete="off" 
                                   disabled>
                            <input type="hidden" name="resident_id" id="no5-audit-resident-id">
                            <div class="resident-dropdown" id="no5-audit-resident-dropdown">
                                <div class="resident-option" data-value="" data-id="" data-home="">
                                    All Residents
                                </div>
                                <?php foreach ($residents as $resident): ?>
                                    <div class="resident-option" 
                                         data-value="<?php echo htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']); ?>" 
                                         data-id="<?php echo $resident['id']; ?>"
                                         data-home="<?php echo $resident['home_id']; ?>">
                                        <?php echo htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="month-selector">
                        <label for="no5-audit-month">Select Month:</label>
                        <select id="no5-audit-month" name="audit_month">
                            <option value="">Select Month</option>
                            <?php 
                            $currentYear = date('Y');
                            $currentMonth = date('F');
                            $months = [
                                'January', 'February', 'March', 'April', 'May', 'June',
                                'July', 'August', 'September', 'October', 'November', 'December'
                            ];
                            
                            foreach ($months as $month) {
                                $monthValue = $month . ' ' . $currentYear;
                                $selected = ($month === $currentMonth) ? 'selected' : '';
                                echo "<option value=\"$monthValue\" $selected>$monthValue</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="sub-content-body">
                    <!-- Content will be added here -->
                </div>
            </div>
        </main>
    </div>
</body>
</html>
<?php $conn->close(); ?>
