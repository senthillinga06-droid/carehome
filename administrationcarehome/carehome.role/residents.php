<?php
session_start();

// Database configuration
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'carehome_management';

// Check if user is logged in and has staff role
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'staff') {
    header("Location: ../index.php");
    exit();
}

// Get carehome information for logged-in user
function get_carehome_info($dbHost, $dbUser, $dbPass, $dbName, $username) {
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($mysqli->connect_errno) {
        return false;
    }
    
    $stmt = $mysqli->prepare("SELECT id, name FROM homes WHERE user_name = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $carehome = $result->fetch_assoc();
    
    $stmt->close();
    $mysqli->close();
    
    return $carehome;
}

// Get residents for specific carehome
function get_residents($dbHost, $dbUser, $dbPass, $dbName, $home_id) {
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($mysqli->connect_errno) {
        return [];
    }
    
    $stmt = $mysqli->prepare("SELECT * FROM residents WHERE home_id = ? ORDER BY first_name, last_name");
    $stmt->bind_param("i", $home_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $residents = [];
    while ($row = $result->fetch_assoc()) {
        $residents[] = $row;
    }
    
    $stmt->close();
    $mysqli->close();
    
    return $residents;
}

// Add new resident
function add_resident($dbHost, $dbUser, $dbPass, $dbName, $resident_data) {
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($mysqli->connect_errno) {
        return false;
    }
    
    $stmt = $mysqli->prepare("INSERT INTO residents (home_id, first_name, last_name, date_of_birth, gender, nhs_number, nok_name, phone, nok_number, address, medical_conditions, medications, admission_date, room_number) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("isssssssssssss",
        $resident_data['home_id'],
        $resident_data['first_name'],
        $resident_data['last_name'],
        $resident_data['date_of_birth'],
        $resident_data['gender'],
        $resident_data['nhs_number'],
        $resident_data['nok_name'],
        $resident_data['phone'],
        $resident_data['nok_number'],
        $resident_data['address'],
        $resident_data['medical_conditions'],
        $resident_data['medications'],
        $resident_data['admission_date'],
        $resident_data['room_number']
    );
    
    $success = $stmt->execute();
    $inserted_id = $stmt->insert_id;
    
    $stmt->close();
    $mysqli->close();
    
    return $success ? $inserted_id : false;
}

// Handle form submission
$message = '';
$message_type = ''; // success or error

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_resident') {
    $carehome_info = get_carehome_info($dbHost, $dbUser, $dbPass, $dbName, $_SESSION['username']);
    
    if ($carehome_info) {
        $resident_data = [
            'home_id' => $carehome_info['id'],
            'first_name' => trim($_POST['firstName']),
            'last_name' => trim($_POST['lastName']),
            'date_of_birth' => $_POST['dateOfBirth'],
            'gender' => $_POST['gender'],
            'nhs_number' => trim($_POST['nhsNumber']),
            'nok_name' => trim($_POST['nokName']),
            'phone' => trim($_POST['phone']),
            'nok_number' => trim($_POST['nokNumber']),
            'address' => trim($_POST['address']),
            'medical_conditions' => trim($_POST['medicalConditions']),
            'medications' => trim($_POST['medications']),
            'admission_date' => $_POST['admissionDate'],
            'room_number' => trim($_POST['roomNumber'])
        ];
        
        // Validate required fields
        $required_fields = ['first_name', 'last_name', 'date_of_birth', 'gender', 'nhs_number', 'nok_name', 'phone', 'admission_date', 'room_number'];
        $valid = true;
        
        foreach ($required_fields as $field) {
            if (empty($resident_data[$field])) {
                $valid = false;
                break;
            }
        }
        
        if ($valid) {
            $result = add_resident($dbHost, $dbUser, $dbPass, $dbName, $resident_data);
            if ($result) {
                $message = "Resident added successfully!";
                $message_type = "success";
            } else {
                $message = "Error adding resident. Please try again.";
                $message_type = "error";
            }
        } else {
            $message = "Please fill in all required fields.";
            $message_type = "error";
        }
    } else {
        $message = "Error: Unable to verify carehome information.";
        $message_type = "error";
    }
}

// Get carehome information for display
$carehome_info = get_carehome_info($dbHost, $dbUser, $dbPass, $dbName, $_SESSION['username']);
$carehome_name = $carehome_info ? $carehome_info['name'] : 'CareHome';
$home_id = $carehome_info ? $carehome_info['id'] : null;

// Get residents for this carehome
$residents = $home_id ? get_residents($dbHost, $dbUser, $dbPass, $dbName, $home_id) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Residents - CareHome Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }

        /* Dashboard layout */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar styles */
        .sidebar {
            width: 250px;
            background: linear-gradient(to bottom, #2c3e50, #3498db);
            color: white;
            height: 100vh;
            position: fixed;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 100;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .sidebar-header h2 {
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }

        .menu-item {
            margin-bottom: 5px;
        }

        .menu-item a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
        }

        .menu-item a:hover, .menu-item.active a {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 4px solid #e74c3c;
        }

        .menu-item a i {
            width: 25px;
            margin-right: 10px;
        }

        /* Main content styles */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 0;
            width: calc(100% - 250px);
        }

        .main-header {
            background-color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .main-header h1 {
            font-size: 1.5rem;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #7f8c8d;
        }

        .content-area {
            padding: 30px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h2 {
            font-size: 1.8rem;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .page-header p {
            color: #7f8c8d;
        }

        /* Message styles */
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: 500;
        }

        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Sub-content navigation */
        .sub-content-nav {
            display: flex;
            background: white;
            border-radius: 8px;
            padding: 5px;
            margin-bottom: 25px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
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

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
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

        /* Form styles */
        .resident-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-row {
            display: flex;
            gap: 20px;
        }

        .form-group {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2c3e50;
        }

        .form-group input, .form-group select, .form-group textarea {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border 0.3s;
        }

        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        /* Table controls */
        .residents-controls {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .search-box {
            position: relative;
            flex: 1;
            min-width: 250px;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #7f8c8d;
        }

        .search-box input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }

        .filter-controls {
            display: flex;
            gap: 10px;
        }

        .filter-controls select {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            min-width: 150px;
        }

        /* Table styles */
        .residents-table-container {
            overflow-x: auto;
            border-radius: 5px;
            border: 1px solid #eee;
        }

        .residents-table {
            width: 100%;
            border-collapse: collapse;
        }

        .residents-table th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
            border-bottom: 1px solid #eee;
        }

        .residents-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .residents-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .resident-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .resident-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #3498db;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            width: 35px;
            height: 35px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .btn-edit {
            background: #f39c12;
            color: white;
        }

        .btn-edit:hover {
            background: #e67e22;
        }

        .btn-view {
            background: #3498db;
            color: white;
        }

        .btn-view:hover {
            background: #2980b9;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .btn-delete:hover {
            background: #c0392b;
        }

        /* Responsive styles */
        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
            }
            
            .sidebar-header h2 span, .menu-item a span {
                display: none;
            }
            
            .main-content {
                margin-left: 70px;
                width: calc(100% - 70px);
            }
            
            .form-row {
                flex-direction: column;
                gap: 15px;
            }
        }

        @media (max-width: 768px) {
            .residents-controls {
                flex-direction: column;
            }
            
            .filter-controls {
                flex-direction: column;
            }
            
            .filter-controls select {
                min-width: 100%;
            }
            
            .residents-table {
                font-size: 0.9rem;
            }
            
            .residents-table th, .residents-table td {
                padding: 10px 5px;
            }
        }

        @media (max-width: 576px) {
            .content-area {
                padding: 15px;
            }
            
            .main-header {
                padding: 15px;
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
            
            .sub-content-nav {
                flex-direction: column;
            }
            
            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-home"></i> <span>CareHome Staff</span></h2>
            </div>
            <ul class="sidebar-menu">
                <li class="menu-item">
                    <a href="sdash.php">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="menu-item active">
                    <a href="residents.php">
                        <i class="fas fa-users"></i>
                        <span>Residents</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="accounts.php">
                        <i class="fas fa-calculator"></i>
                        <span>Accounts</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="reports.php">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reports</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <header class="main-header">
                <h1><i class="fas fa-users"></i> Residents Management - <?php echo htmlspecialchars($carehome_name); ?></h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>  
                     <a href="../logout.php"><button type="submit" class="logout-btn">Logout <i class="fas fa-sign-out-alt"></i></button></a>


<style>
.logout-btn {
    padding: 8px 15px;
    border: none;
    background: #e74c3c;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}
.logout-btn:hover {
    background: #c0392b;
}
</style>
                </div>
            </header>

            <div class="content-area">
                <div class="page-header">
                    <h2>Resident Management System</h2>
                    <p>Manage resident information, admissions, and records</p>
                </div>

                <?php if (!empty($message)): ?>
                    <div class="message <?php echo $message_type; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <!-- Sub-content Navigation -->
                <div class="sub-content-nav">
                    <button class="sub-nav-btn active" data-target="add-resident">
                        <i class="fas fa-user-plus"></i>
                        Add Resident
                    </button>
                    <button class="sub-nav-btn" data-target="list-residents">
                        <i class="fas fa-list"></i>
                        List of Residents
                    </button>
                </div>

                <!-- Add Resident Sub-content -->
                <div id="add-resident" class="sub-content active">
                    <div class="sub-content-header">
                        <i class="fas fa-user-plus"></i>
                        Add New Resident
                    </div>
                    <div class="sub-content-body">
                        <form class="resident-form" id="residentForm" method="POST" action="">
                            <input type="hidden" name="action" value="add_resident">
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="firstName">
                                        <i class="fas fa-user"></i>
                                        First Name
                                    </label>
                                    <input type="text" id="firstName" name="firstName" required>
                                </div>
                                <div class="form-group">
                                    <label for="lastName">
                                        <i class="fas fa-user"></i>
                                        Last Name
                                    </label>
                                    <input type="text" id="lastName" name="lastName" required>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="dateOfBirth">
                                        <i class="fas fa-calendar"></i>
                                        Date of Birth
                                    </label>
                                    <input type="date" id="dateOfBirth" name="dateOfBirth" required>
                                </div>
                                <div class="form-group">
                                    <label for="gender">
                                        <i class="fas fa-venus-mars"></i>
                                        Gender
                                    </label>
                                    <select id="gender" name="gender" required>
                                        <option value="">Select Gender</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="nhsNumber">
                                        <i class="fas fa-id-card"></i>
                                        NHS Number
                                    </label>
                                    <input type="text" id="nhsNumber" name="nhsNumber" pattern="\d{10}" title="Enter 10 digit NHS Number" required>
                                </div>
                                <div class="form-group">
                                    <label for="nokName">
                                        <i class="fas fa-user-friends"></i>
                                        NOK Name
                                    </label>
                                    <input type="text" id="nokName" name="nokName" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="phone">
                                        <i class="fas fa-phone"></i>
                                        Phone Number
                                    </label>
                                    <input type="tel" id="phone" name="phone" required>
                                </div>
                                <div class="form-group">
                                    <label for="nokNumber">
                                        <i class="fas fa-phone-alt"></i>
                                        NOK Number
                                    </label>
                                    <input type="tel" id="nokNumber" name="nokNumber" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="address">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Address
                                </label>
                                <textarea id="address" name="address" rows="3" required></textarea>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="medicalConditions">
                                        <i class="fas fa-heartbeat"></i>
                                        Medical Conditions
                                    </label>
                                    <textarea id="medicalConditions" name="medicalConditions" rows="2" placeholder="Any existing medical conditions..."></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="medications">
                                        <i class="fas fa-pills"></i>
                                        Current Medications
                                    </label>
                                    <textarea id="medications" name="medications" rows="2" placeholder="Current medications..."></textarea>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="admissionDate">
                                        <i class="fas fa-calendar-check"></i>
                                        Admission Date
                                    </label>
                                    <input type="date" id="admissionDate" name="admissionDate" required>
                                </div>
                                <div class="form-group">
                                    <label for="roomNumber">
                                        <i class="fas fa-bed"></i>
                                        Room Number
                                    </label>
                                    <input type="text" id="roomNumber" name="roomNumber" required>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i>
                                    Add Resident
                                </button>
                                <button type="reset" class="btn btn-secondary">
                                    <i class="fas fa-undo"></i>
                                    Reset Form
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- List of Residents Sub-content -->
                <div id="list-residents" class="sub-content">
                    <div class="sub-content-header">
                        <i class="fas fa-list"></i>
                        List of Residents
                    </div>
                    <div class="sub-content-body">
                        <div class="residents-controls">
                            <div class="search-box">
                                <i class="fas fa-search"></i>
                                <input type="text" placeholder="Search residents..." id="searchResidents">
                            </div>
                            <div class="filter-controls">
                                <select id="filterRoom">
                                    <option value="">All Rooms</option>
                                    <?php
                                    // Get unique room numbers for this carehome
                                    $rooms = [];
                                    foreach ($residents as $resident) {
                                        if (!in_array($resident['room_number'], $rooms)) {
                                            $rooms[] = $resident['room_number'];
                                            echo '<option value="' . htmlspecialchars($resident['room_number']) . '">Room ' . htmlspecialchars($resident['room_number']) . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                                <select id="filterGender">
                                    <option value="">All Genders</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="residents-table-container">
                            <table class="residents-table">
                                <thead>
                                    <tr>
                                        <th><i class="fas fa-user"></i> Name</th>
                                        <th><i class="fas fa-calendar"></i> Age</th>
                                        <th><i class="fas fa-bed"></i> Room</th>
                                        <th><i class="fas fa-phone"></i> Contact</th>
                                        <th><i class="fas fa-calendar-check"></i> Admission Date</th>
                                        <th><i class="fas fa-cogs"></i> Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="residentsTableBody">
                                    <?php if (empty($residents)): ?>
                                        <tr>
                                            <td colspan="6" style="text-align: center; padding: 20px;">
                                                <i class="fas fa-info-circle"></i> No residents found. Add your first resident above.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($residents as $resident): ?>
                                            <?php
                                            // Calculate age from date of birth
                                            $birth_date = new DateTime($resident['date_of_birth']);
                                            $today = new DateTime();
                                            $age = $birth_date->diff($today)->y;
                                            
                                            // Format admission date
                                            $admission_date = date('M j, Y', strtotime($resident['admission_date']));
                                            ?>
                                            <tr>
                                                <td>
                                                    <div class="resident-info">
                                                        <div class="resident-avatar">
                                                            <i class="fas fa-user"></i>
                                                        </div>
                                                        <div>
                                                            <strong><?php echo htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']); ?></strong>
                                                            <small>ID: RES<?php echo str_pad($resident['id'], 3, '0', STR_PAD_LEFT); ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><?php echo $age; ?></td>
                                                <td>Room <?php echo htmlspecialchars($resident['room_number']); ?></td>
                                                <td><?php echo htmlspecialchars($resident['phone']); ?></td>
                                                <td><?php echo $admission_date; ?></td>
                                                <td>
                                                    <div class="action-buttons">
                                                        <button class="btn-action btn-edit" title="Edit" data-id="<?php echo $resident['id']; ?>">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class="btn-action btn-view" title="View Details" data-id="<?php echo $resident['id']; ?>">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <button class="btn-action btn-delete" title="Delete" data-id="<?php echo $resident['id']; ?>">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // DOM elements
        const subNavButtons = document.querySelectorAll('.sub-nav-btn');
        const subContents = document.querySelectorAll('.sub-content');
        const searchInput = document.getElementById('searchResidents');
        const roomFilter = document.getElementById('filterRoom');
        const genderFilter = document.getElementById('filterGender');

        // Calculate age from date of birth
        function calculateAge(dateOfBirth) {
            const today = new Date();
            const birthDate = new Date(dateOfBirth);
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            
            return age;
        }

        // Format date for display
        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'short', day: 'numeric' };
            return new Date(dateString).toLocaleDateString('en-GB', options);
        }

        // Filter and search residents
        function filterResidents() {
            const searchTerm = searchInput.value.toLowerCase();
            const roomValue = roomFilter.value;
            const genderValue = genderFilter.value;
            
            const rows = document.querySelectorAll('#residentsTableBody tr');
            
            rows.forEach(row => {
                if (row.querySelector('td')) { // Skip the "no residents" row
                    const name = row.querySelector('td:first-child strong').textContent.toLowerCase();
                    const room = row.querySelector('td:nth-child(3)').textContent.toLowerCase();
                    const genderCell = row.querySelector('td:nth-child(2)'); // Age cell, we don't have gender in table
                    
                    const matchesSearch = name.includes(searchTerm) || 
                                         room.includes(searchTerm);
                    const matchesRoom = roomValue === '' || room.includes(roomValue.toLowerCase());
                    // Note: Gender filtering would require gender data in the table
                    const matchesGender = genderValue === ''; // Simplified for now
                    
                    row.style.display = (matchesSearch && matchesRoom && matchesGender) ? '' : 'none';
                }
            });
        }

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

        // Search and filter event listeners
        searchInput.addEventListener('input', filterResidents);
        roomFilter.addEventListener('change', filterResidents);
        genderFilter.addEventListener('change', filterResidents);

        // Placeholder functions for resident actions
        function editResident(id) {
            alert(`Edit functionality for resident ${id} would be implemented here.`);
        }

        function viewResident(id) {
            // This would typically make an AJAX call to get full resident details
            alert(`View details functionality for resident ${id} would be implemented here.`);
        }

        function deleteResident(id) {
            if (confirm('Are you sure you want to delete this resident?')) {
                // This would typically make an AJAX call to delete the resident
                alert(`Delete functionality for resident ${id} would be implemented here.`);
            }
        }

        // Add event listeners to action buttons
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.btn-edit').forEach(btn => {
                btn.addEventListener('click', () => editResident(btn.dataset.id));
            });
            
            document.querySelectorAll('.btn-view').forEach(btn => {
                btn.addEventListener('click', () => viewResident(btn.dataset.id));
            });
            
            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', () => deleteResident(btn.dataset.id));
            });
        });

        // Auto-hide success message after 5 seconds
        setTimeout(() => {
            const successMessage = document.querySelector('.message.success');
            if (successMessage) {
                successMessage.style.display = 'none';
            }
        }, 5000);
    </script>
</body>
</html>