<?php
session_start();

// Database configuration
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'carehome_management';

// Check if user is logged in and has staff role
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Create uploads directory if it doesn't exist
if (!file_exists('uploads')) {
    mkdir('uploads', 0777, true);
}

// Database connection
function getDBConnection() {
    global $dbHost, $dbUser, $dbPass, $dbName;
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($mysqli->connect_errno) {
        die("Database connection failed: " . $mysqli->connect_error);
    }
    return $mysqli;
}

// Get all care homes
function getCareHomes() {
    $mysqli = getDBConnection();
    $query = "SELECT id, name FROM homes ORDER BY name";
    $result = $mysqli->query($query);
    $homes = [];
    while ($row = $result->fetch_assoc()) {
        $homes[] = $row;
    }
    $mysqli->close();
    return $homes;
}

// Get residents by care home with optional search and filters
function getResidents($home_id, $search = '', $room_filter = '', $gender_filter = '') {
    $mysqli = getDBConnection();
    
    $query = "SELECT * FROM residents WHERE home_id = ?";
    $params = ["i", $home_id];
    
    if (!empty($search)) {
        $query .= " AND (first_name LIKE ? OR last_name LIKE ? OR nhs_number LIKE ?)";
        $search_term = "%$search%";
        $params[0] .= "sss";
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
    }
    
    if (!empty($room_filter)) {
        $query .= " AND room_number = ?";
        $params[0] .= "s";
        $params[] = $room_filter;
    }
    
    if (!empty($gender_filter)) {
        $query .= " AND gender = ?";
        $params[0] .= "s";
        $params[] = $gender_filter;
    }
    
    $query .= " ORDER BY first_name, last_name";
    
    $stmt = $mysqli->prepare($query);
    
    if (count($params) > 1) {
        $stmt->bind_param(...$params);
    }
    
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

// Get resident by ID
function getResidentById($id) {
    $mysqli = getDBConnection();
    $stmt = $mysqli->prepare("SELECT * FROM residents WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $resident = $result->fetch_assoc();
    $stmt->close();
    $mysqli->close();
    return $resident;
}

// Add new resident
function addResident($data, $proof_path = null) {
    $mysqli = getDBConnection();
    
    $query = "INSERT INTO residents (home_id, first_name, last_name, date_of_birth, gender, nhs_number, nok_name, phone, nok_number, address, medical_conditions, medications, admission_date, room_number) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ? )";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("isssssssssssss",
        $data['home_id'],
        $data['first_name'],
        $data['last_name'],
        $data['date_of_birth'],
        $data['gender'],
        $data['nhs_number'],
        $data['nok_name'],
        $data['phone'],
        $data['nok_number'],
        $data['address'],
        $data['medical_conditions'],
        $data['medications'],
        $data['admission_date'],
        $data['room_number'],
    );
    
    $success = $stmt->execute();
    $inserted_id = $stmt->insert_id;
    
    $stmt->close();
    $mysqli->close();
    
    return $success ? $inserted_id : false;
}

// Update resident
function updateResident($id, $data, $proof_path = null) {
    $mysqli = getDBConnection();
    
    if ($proof_path) {
        $query = "UPDATE residents SET first_name = ?, last_name = ?, date_of_birth = ?, gender = ?, nhs_number = ?, nok_name = ?, phone = ?, nok_number = ?, address = ?, medical_conditions = ?, medications = ?, admission_date = ?, room_number = ?, proof_path = ? WHERE id = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("ssssssssssssssi",
            $data['first_name'],
            $data['last_name'],
            $data['date_of_birth'],
            $data['gender'],
            $data['nhs_number'],
            $data['nok_name'],
            $data['phone'],
            $data['nok_number'],
            $data['address'],
            $data['medical_conditions'],
            $data['medications'],
            $data['admission_date'],
            $data['room_number'],
            $proof_path,
            $id
        );
    } else {
        $query = "UPDATE residents SET first_name = ?, last_name = ?, date_of_birth = ?, gender = ?, nhs_number = ?, nok_name = ?, phone = ?, nok_number = ?, address = ?, medical_conditions = ?, medications = ?, admission_date = ?, room_number = ? WHERE id = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param("sssssssssssssi",
            $data['first_name'],
            $data['last_name'],
            $data['date_of_birth'],
            $data['gender'],
            $data['nhs_number'],
            $data['nok_name'],
            $data['phone'],
            $data['nok_number'],
            $data['address'],
            $data['medical_conditions'],
            $data['medications'],
            $data['admission_date'],
            $data['room_number'],
            $id
        );
    }
    
    $success = $stmt->execute();
    $stmt->close();
    $mysqli->close();
    
    return $success;
}

// Delete resident
function deleteResident($id) {
    $mysqli = getDBConnection();
    $stmt = $mysqli->prepare("DELETE FROM residents WHERE id = ?");
    $stmt->bind_param("i", $id);
    $success = $stmt->execute();
    $stmt->close();
    $mysqli->close();
    return $success;
}

// Handle file upload
function handleFileUpload($file, $resident_id) {
    if ($file['error'] === UPLOAD_ERR_OK) {
        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $allowed_extensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array(strtolower($file_extension), $allowed_extensions)) {
            $file_name = "resident_" . $resident_id . "_" . time() . "." . $file_extension;
            $file_path = "uploads/" . $file_name;
            
            if (move_uploaded_file($file['tmp_name'], $file_path)) {
                return $file_path;
            }
        }
    }
    return null;
}

// Get unique rooms for filter
function getUniqueRooms($home_id) {
    $mysqli = getDBConnection();
    $stmt = $mysqli->prepare("SELECT DISTINCT room_number FROM residents WHERE home_id = ? ORDER BY room_number");
    $stmt->bind_param("i", $home_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $rooms = [];
    while ($row = $result->fetch_assoc()) {
        $rooms[] = $row['room_number'];
    }
    
    $stmt->close();
    $mysqli->close();
    return $rooms;
}

// Process form submissions
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        $selected_home_id = $_POST['home_id'] ?? ($_GET['home_id'] ?? null);
        
        if ($action === 'add_resident') {
            $proof_path = null;
            if (isset($_FILES['proof_document']) && $_FILES['proof_document']['error'] === UPLOAD_ERR_OK) {
                $proof_path = handleFileUpload($_FILES['proof_document'], 'new');
            }
            
            $resident_data = [
                'home_id' => $selected_home_id,
                'first_name' => trim($_POST['first_name']),
                'last_name' => trim($_POST['last_name']),
                'date_of_birth' => $_POST['date_of_birth'],
                'gender' => $_POST['gender'],
                'nhs_number' => trim($_POST['nhs_number']),
                'nok_name' => trim($_POST['nok_name']),
                'phone' => trim($_POST['phone']),
                'nok_number' => trim($_POST['nok_number']),
                'address' => trim($_POST['address']),
                'medical_conditions' => trim($_POST['medical_conditions']),
                'medications' => trim($_POST['medications']),
                'admission_date' => $_POST['admission_date'],
                'room_number' => trim($_POST['room_number'])
            ];
            
            $result = addResident($resident_data, $proof_path);
            if ($result) {
                $message = "Resident added successfully!";
                $message_type = "success";
            } else {
                $message = "Error adding resident.";
                $message_type = "error";
            }
        }
        elseif ($action === 'update_resident') {
            $resident_id = $_POST['resident_id'];
            $proof_path = null;
            
            if (isset($_FILES['proof_document']) && $_FILES['proof_document']['error'] === UPLOAD_ERR_OK) {
                $proof_path = handleFileUpload($_FILES['proof_document'], $resident_id);
            }
            
            $resident_data = [
                'first_name' => trim($_POST['first_name']),
                'last_name' => trim($_POST['last_name']),
                'date_of_birth' => $_POST['date_of_birth'],
                'gender' => $_POST['gender'],
                'nhs_number' => trim($_POST['nhs_number']),
                'nok_name' => trim($_POST['nok_name']),
                'phone' => trim($_POST['phone']),
                'nok_number' => trim($_POST['nok_number']),
                'address' => trim($_POST['address']),
                'medical_conditions' => trim($_POST['medical_conditions']),
                'medications' => trim($_POST['medications']),
                'admission_date' => $_POST['admission_date'],
                'room_number' => trim($_POST['room_number'])
            ];
            
            $result = updateResident($resident_id, $resident_data, $proof_path);
            if ($result) {
                $message = "Resident updated successfully!";
                $message_type = "success";
            } else {
                $message = "Error updating resident.";
                $message_type = "error";
            }
        }
        elseif ($action === 'delete_resident') {
            $resident_id = $_POST['resident_id'];
            $result = deleteResident($resident_id);
            if ($result) {
                $message = "Resident deleted successfully!";
                $message_type = "success";
            } else {
                $message = "Error deleting resident.";
                $message_type = "error";
            }
        }
    }
}

// Get selected care home
$selected_home_id = $_GET['home_id'] ?? ($_POST['home_id'] ?? null);
$care_homes = getCareHomes();

// Get residents for selected care home
$residents = [];
$unique_rooms = [];
if ($selected_home_id) {
    $search = $_GET['search'] ?? '';
    $room_filter = $_GET['room_filter'] ?? '';
    $gender_filter = $_GET['gender_filter'] ?? '';
    
    $residents = getResidents($selected_home_id, $search, $room_filter, $gender_filter);
    $unique_rooms = getUniqueRooms($selected_home_id);
}

// Get resident for editing
$edit_resident = null;
if (isset($_GET['edit_id'])) {
    $edit_resident = getResidentById($_GET['edit_id']);
}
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
    
    <style>
        /* Your existing CSS styles remain exactly the same */
        /* ... (all the CSS from your original file) ... */
        
        /* Add these additional styles for file upload and messages */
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

        
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-home"></i> <span>CareHome Admin</span></h2>
            </div>
            <ul class="sidebar-menu">
                <li class="menu-item">
                    <a href="index.php">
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
                <h1><i class="fas fa-users"></i> Residents Management</h1>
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

            <!-- Care Home Selector -->
            <div class="content-area" style="padding-top:0;">
                <div class="carehome-selector" style="background:#fff;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,0.08);padding:16px 18px;margin:20px;margin-bottom:20px;">
                    <form method="GET" action="" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                        <label style="display:flex;align-items:center;gap:8px;font-weight:600;color:#2c3e50;">
                            <i class="fas fa-home"></i> Select Care Home:
                        </label>
                        <select id="carehomeSelector" name="home_id" style="padding:8px 12px;border:1px solid #ddd;border-radius:6px;min-width:200px;font-size:14px;" onchange="this.form.submit()">
                            <option value="">Choose a care home...</option>
                            <?php foreach ($care_homes as $home): ?>
                                <option value="<?php echo $home['id']; ?>" <?php echo $selected_home_id == $home['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($home['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn" style="background:#27ae60;color:#fff;padding:8px 12px;border:none;border-radius:6px;cursor:pointer;display:flex;align-items:center;gap:6px;">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                    </form>
                </div>
            </div>

            <div class="content-area">
                <?php if (!empty($message)): ?>
                    <div class="message <?php echo $message_type; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <div class="page-header">
                    <h2>Resident Management System</h2>
                    <p>Manage resident information, admissions, and records</p>
                </div>

                <!-- Show warning if no care home selected -->
                <?php if (!$selected_home_id): ?>
                    <div class="message" style="background: #fff3cd; color: #856404; border: 1px solid #ffeaa7;">
                        <i class="fas fa-exclamation-triangle"></i> Please select a care home to manage residents.
                    </div>
                <?php endif; ?>

                <!-- Sub-content Navigation -->
                <div class="sub-content-nav">
                    <button class="sub-nav-btn active" data-target="add-resident">
                        <i class="fas fa-user-plus"></i>
                        <?php echo $edit_resident ? 'Edit Resident' : 'Add Resident'; ?>
                    </button>
                    <button class="sub-nav-btn" data-target="list-residents">
                        <i class="fas fa-list"></i>
                        List of Residents
                    </button>
                </div>

                <!-- Add/Edit Resident Sub-content -->
                <div id="add-resident" class="sub-content active">
                    <div class="sub-content-header">
                        <i class="fas fa-user-plus"></i>
                        <?php echo $edit_resident ? 'Edit Resident' : 'Add New Resident'; ?>
                    </div>
                    <div class="sub-content-body">
                        <?php if ($selected_home_id): ?>
                        <form class="resident-form" id="residentForm" method="POST" action="" enctype="multipart/form-data">
                            <input type="hidden" name="home_id" value="<?php echo $selected_home_id; ?>">
                            <input type="hidden" name="action" value="<?php echo $edit_resident ? 'update_resident' : 'add_resident'; ?>">
                            <?php if ($edit_resident): ?>
                                <input type="hidden" name="resident_id" value="<?php echo $edit_resident['id']; ?>">
                            <?php endif; ?>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="firstName">
                                        <i class="fas fa-user"></i>
                                        First Name
                                    </label>
                                    <input type="text" id="firstName" name="first_name" value="<?php echo $edit_resident ? htmlspecialchars($edit_resident['first_name']) : ''; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="lastName">
                                        <i class="fas fa-user"></i>
                                        Last Name
                                    </label>
                                    <input type="text" id="lastName" name="last_name" value="<?php echo $edit_resident ? htmlspecialchars($edit_resident['last_name']) : ''; ?>" required>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="dateOfBirth">
                                        <i class="fas fa-calendar"></i>
                                        Date of Birth
                                    </label>
                                    <input type="date" id="dateOfBirth" name="date_of_birth" value="<?php echo $edit_resident ? $edit_resident['date_of_birth'] : ''; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="gender">
                                        <i class="fas fa-venus-mars"></i>
                                        Gender
                                    </label>
                                    <select id="gender" name="gender" required>
                                        <option value="">Select Gender</option>
                                        <option value="male" <?php echo ($edit_resident && $edit_resident['gender'] == 'male') ? 'selected' : ''; ?>>Male</option>
                                        <option value="female" <?php echo ($edit_resident && $edit_resident['gender'] == 'female') ? 'selected' : ''; ?>>Female</option>
                                        <option value="other" <?php echo ($edit_resident && $edit_resident['gender'] == 'other') ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="nhsNumber">
                                        <i class="fas fa-id-card"></i>
                                        NHS Number
                                    </label>
                                    <input type="text" id="nhsNumber" name="nhs_number" value="<?php echo $edit_resident ? htmlspecialchars($edit_resident['nhs_number']) : ''; ?>" pattern="\d{10}" title="Enter 10 digit NHS Number" required>
                                </div>
                                <div class="form-group">
                                    <label for="nokName">
                                        <i class="fas fa-user-friends"></i>
                                        NOK Name
                                    </label>
                                    <input type="text" id="nokName" name="nok_name" value="<?php echo $edit_resident ? htmlspecialchars($edit_resident['nok_name']) : ''; ?>" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="phone">
                                        <i class="fas fa-phone"></i>
                                        Phone Number
                                    </label>
                                    <input type="tel" id="phone" name="phone" value="<?php echo $edit_resident ? htmlspecialchars($edit_resident['phone']) : ''; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="nokNumber">
                                        <i class="fas fa-phone-alt"></i>
                                        NOK Number
                                    </label>
                                    <input type="tel" id="nokNumber" name="nok_number" value="<?php echo $edit_resident ? htmlspecialchars($edit_resident['nok_number']) : ''; ?>" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="address">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Address
                                </label>
                                <textarea id="address" name="address" rows="3" required><?php echo $edit_resident ? htmlspecialchars($edit_resident['address']) : ''; ?></textarea>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="medicalConditions">
                                        <i class="fas fa-heartbeat"></i>
                                        Medical Conditions
                                    </label>
                                    <textarea id="medicalConditions" name="medical_conditions" rows="2" placeholder="Any existing medical conditions..."><?php echo $edit_resident ? htmlspecialchars($edit_resident['medical_conditions']) : ''; ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="medications">
                                        <i class="fas fa-pills"></i>
                                        Current Medications
                                    </label>
                                    <textarea id="medications" name="medications" rows="2" placeholder="Current medications..."><?php echo $edit_resident ? htmlspecialchars($edit_resident['medications']) : ''; ?></textarea>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="admissionDate">
                                        <i class="fas fa-calendar-check"></i>
                                        Admission Date
                                    </label>
                                    <input type="date" id="admissionDate" name="admission_date" value="<?php echo $edit_resident ? $edit_resident['admission_date'] : ''; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="roomNumber">
                                        <i class="fas fa-bed"></i>
                                        Room Number
                                    </label>
                                    <input type="text" id="roomNumber" name="room_number" value="<?php echo $edit_resident ? htmlspecialchars($edit_resident['room_number']) : ''; ?>" required>
                                </div>
                            </div>

                            

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i>
                                    <?php echo $edit_resident ? 'Update Resident' : 'Add Resident'; ?>
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="resetForm()">
                                    <i class="fas fa-undo"></i>
                                    Reset Form
                                </button>
                                <?php if ($edit_resident): ?>
                                    <a href="residents.php?home_id=<?php echo $selected_home_id; ?>" class="btn btn-secondary">
                                        <i class="fas fa-times"></i>
                                        Cancel Edit
                                    </a>
                                <?php endif; ?>
                            </div>
                        </form>
                        <?php else: ?>
                            <div style="text-align: center; padding: 40px; color: #7f8c8d;">
                                <i class="fas fa-home" style="font-size: 3rem; margin-bottom: 20px;"></i>
                                <p>Please select a care home to add residents.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- List of Residents Sub-content -->
                <div id="list-residents" class="sub-content">
                    <div class="sub-content-header">
                        <i class="fas fa-list"></i>
                        List of Residents
                    </div>
                    <div class="sub-content-body">
                        <?php if ($selected_home_id): ?>
                        <form method="GET" action="">
                            <input type="hidden" name="home_id" value="<?php echo $selected_home_id; ?>">
                            <div class="residents-controls">
                                <div class="search-box">
                                    <i class="fas fa-search"></i>
                                    <input type="text" name="search" placeholder="Search by name or NHS number..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                                </div>
                                <div class="filter-controls">
                                    <select name="room_filter">
                                        <option value="">All Rooms</option>
                                        <?php foreach ($unique_rooms as $room): ?>
                                            <option value="<?php echo htmlspecialchars($room); ?>" <?php echo ($_GET['room_filter'] ?? '') == $room ? 'selected' : ''; ?>>
                                                Room <?php echo htmlspecialchars($room); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <select name="gender_filter">
                                        <option value="">All Genders</option>
                                        <option value="male" <?php echo ($_GET['gender_filter'] ?? '') == 'male' ? 'selected' : ''; ?>>Male</option>
                                        <option value="female" <?php echo ($_GET['gender_filter'] ?? '') == 'female' ? 'selected' : ''; ?>>Female</option>
                                        <option value="other" <?php echo ($_GET['gender_filter'] ?? '') == 'other' ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary" style="padding: 8px 15px;">
                                        <i class="fas fa-filter"></i> Apply
                                    </button>
                                    <a href="residents.php?home_id=<?php echo $selected_home_id; ?>" class="btn btn-secondary" style="padding: 8px 15px;">
                                        <i class="fas fa-times"></i> Clear
                                    </a>
                                </div>
                            </div>
                        </form>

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
                                            <td colspan="7" style="text-align: center; padding: 20px;">
                                                <i class="fas fa-info-circle"></i> No residents found.
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($residents as $resident): ?>
                                            <?php
                                            $age = '';
                                            if ($resident['date_of_birth']) {
                                                $dob = new DateTime($resident['date_of_birth']);
                                                $today = new DateTime();
                                                $age = $dob->diff($today)->y;
                                            }
                                            ?>
                                            <tr>
                                                <td>
                                                    <div class="resident-info">
                                                        <div class="resident-avatar">
                                                            <i class="fas fa-user"></i>
                                                        </div>
                                                        <div>
                                                            <strong><?php echo htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']); ?></strong>
                                                            <small>NHS: <?php echo htmlspecialchars($resident['nhs_number']); ?></small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><?php echo $age; ?></td>
                                                <td>Room <?php echo htmlspecialchars($resident['room_number']); ?></td>
                                                <td><?php echo htmlspecialchars($resident['phone']); ?></td>
                                                <td><?php echo date('M j, Y', strtotime($resident['admission_date'])); ?></td>
                                                
                                                <td>
                                                    <div class="action-buttons">
                                                        <a href="residents.php?home_id=<?php echo $selected_home_id; ?>&edit_id=<?php echo $resident['id']; ?>" class="btn-action btn-edit" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        
                                                        <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this resident?')">
                                                            <input type="hidden" name="home_id" value="<?php echo $selected_home_id; ?>">
                                                            <input type="hidden" name="resident_id" value="<?php echo $resident['id']; ?>">
                                                            <input type="hidden" name="action" value="delete_resident">
                                                            <button type="submit" class="btn-action btn-delete" title="Delete">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                            <div style="text-align: center; padding: 40px; color: #7f8c8d;">
                                <i class="fas fa-home" style="font-size: 3rem; margin-bottom: 20px;"></i>
                                <p>Please select a care home to view residents.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // DOM elements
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

        // Reset form function
        function resetForm() {
            document.getElementById('residentForm').reset();
        }

        // View resident details
        function viewResident(residentId) {
            // This would typically open a modal or redirect to a details page
            alert('View details for resident ID: ' + residentId + '\n\nIn a full implementation, this would show detailed resident information.');
        }

        // Auto-hide success message after 5 seconds
        setTimeout(() => {
            const successMessage = document.querySelector('.message.success');
            if (successMessage) {
                successMessage.style.display = 'none';
            }
        }, 5000);

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            // If we're editing a resident, switch to the add/edit tab
            <?php if ($edit_resident): ?>
                document.querySelector('[data-target="add-resident"]').click();
            <?php endif; ?>
        });
    </script>
</body>
</html>