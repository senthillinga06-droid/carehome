<?php
ob_start(); // start output buffering to avoid "headers already sent" issues
session_start();

// Database configuration
$dbHost = 'localhost';
$dbUser = 'carehomesurvey_admin';
$dbPass = '#Jh[Z6]=tCGi';
$dbName = 'carehomesurvey_carehomedb';

/**
 * Return mysqli connection or false on failure.
 */
function get_db_connection($dbHost, $dbUser, $dbPass, $dbName) {
    $mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($mysqli->connect_errno) {
        error_log("Database connection failed: " . $mysqli->connect_error);
        return false;
    }
    $mysqli->set_charset('utf8mb4');
    return $mysqli;
}

/**
 * Send JSON to client safely. If headers already sent, we'll still output JSON body,
 * but we won't attempt to call header() again (to avoid warnings).
 *
 * @param mixed $data
 * @param int $http_status
 */
function send_json($data, $http_status = 200) {
    $json = json_encode($data, JSON_UNESCAPED_UNICODE);

    if (!headers_sent()) {
        http_response_code($http_status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-cache, must-revalidate');
    } else {
        error_log('Headers already sent. Cannot set Content-Type header for JSON response.');
        // We still send the JSON body; client will usually parse it correctly.
    }

    echo $json;
    // flush & end output buffering to ensure nothing else is appended unexpectedly
    if (ob_get_length() !== false) {
        @ob_end_flush();
    }
    exit();
}

// Check if it's an API request (action param)
$is_api_request = isset($_GET['action']);

// Session check
if ($is_api_request) {
    // For API, require logged-in admin
    if (!isset($_SESSION['logged_in']) || ($_SESSION['role'] ?? '') !== 'admin') {
        // Use send_json to output JSON even if headers were already sent
        send_json(['success' => false, 'error' => 'Unauthorized'], 401);
    }
} else {
    // For regular page requests require logged in admin
    if (!isset($_SESSION['logged_in']) || ($_SESSION['role'] ?? '') !== 'admin') {
        header("Location: ../index.php");
        exit();
    }
}

// Only for API requests, handle actions
if ($is_api_request) {
    $conn = get_db_connection($dbHost, $dbUser, $dbPass, $dbName);
    if (!$conn) {
        send_json(['success' => false, 'error' => 'Database connection failed'], 500);
    }

    $action = $_GET['action'] ?? '';

    try {
        if ($action === 'fetch_homes') {
            $sql = 'SELECT id, name, address, total_rooms, single_rooms, double_rooms, beds, residents, bank, cash, balance, user_name, user_password, last_action FROM homes ORDER BY id ASC';
            $result = $conn->query($sql);
            if (!$result) {
                throw new Exception('Query failed: ' . $conn->error);
            }

            $homes = [];
            while ($row = $result->fetch_assoc()) {
                $homes[] = [
                    'id' => (int)$row['id'],
                    'name' => $row['name'],
                    'address' => $row['address'],
                    'totalRooms' => (int)$row['total_rooms'],
                    'singleRooms' => (int)$row['single_rooms'],
                    'doubleRooms' => (int)$row['double_rooms'],
                    'beds' => (int)$row['beds'],
                    'residents' => (int)$row['residents'],
                    'bank' => (float)$row['bank'],
                    'cash' => (float)$row['cash'],
                    'balance' => (float)$row['balance'],
                    'userName' => $row['user_name'],
                    'userPassword' => $row['user_password'],
                    'lastAction' => $row['last_action'] ?? ''
                ];
            }
            $result->free();
            $conn->close();
            send_json(['success' => true, 'data' => $homes], 200);
        }

        if ($action === 'insert_home' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['homeName'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $totalRooms = (int)($_POST['totalRooms'] ?? 0);
            $singleRooms = (int)($_POST['singleRooms'] ?? 0);
            $doubleRooms = (int)($_POST['doubleRooms'] ?? 0);
            $beds = (int)($_POST['beds'] ?? 0);
            $userName = trim($_POST['userName'] ?? '');
            $userPassword = trim($_POST['userPassword'] ?? '');

            if (empty($name) || empty($address) || $totalRooms < 1 || $beds < 1 || empty($userName) || empty($userPassword)) {
                throw new Exception('All fields are required');
            }

            // Check if username already exists
            $check_stmt = $conn->prepare('SELECT id FROM homes WHERE user_name = ?');
            if (!$check_stmt) {
                throw new Exception('Prepare failed: ' . $conn->error);
            }

            $check_stmt->bind_param('s', $userName);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();

            if ($check_result && $check_result->num_rows > 0) {
                $check_stmt->close();
                $conn->close();
                throw new Exception('Username already exists');
            }
            $check_stmt->close();

            $stmt = $conn->prepare('INSERT INTO homes (name, address, total_rooms, single_rooms, double_rooms, beds, residents, bank, cash, balance, user_name, user_password, last_action) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
            if (!$stmt) {
                throw new Exception('Prepare failed: ' . $conn->error);
            }

            $residents = 0;
            $bank = 0.00;
            $cash = 0.00;
            $balance = 0.00;
            $lastAction = 'Home created - just now';

            // types: s name, s address, i total_rooms, i single_rooms, i double_rooms, i beds, i residents, d bank, d cash, d balance, s user_name, s user_password, s last_action
            $stmt->bind_param('ssiiiiidddsss',
                $name, $address, $totalRooms, $singleRooms, $doubleRooms, $beds, $residents, $bank, $cash, $balance, $userName, $userPassword, $lastAction
            );

            if (!$stmt->execute()) {
                throw new Exception('Execute failed: ' . $stmt->error);
            }

            $insertedId = $stmt->insert_id;
            $stmt->close();
            $conn->close();

            send_json(['success' => true, 'id' => $insertedId], 201);
        }

        if ($action === 'update_home' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['homeName'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $totalRooms = (int)($_POST['totalRooms'] ?? 0);
            $singleRooms = (int)($_POST['singleRooms'] ?? 0);
            $doubleRooms = (int)($_POST['doubleRooms'] ?? 0);
            $beds = (int)($_POST['beds'] ?? 0);
            $userName = trim($_POST['userName'] ?? '');
            $userPassword = trim($_POST['userPassword'] ?? '');

            if ($id < 1 || $name === '' || $address === '' || $totalRooms < 1 || $beds < 1 || $userName === '' || $userPassword === '') {
                throw new Exception('Invalid input');
            }

            $stmt = $conn->prepare('UPDATE homes SET name=?, address=?, total_rooms=?, single_rooms=?, double_rooms=?, beds=?, user_name=?, user_password=?, updated_at=NOW() WHERE id=?');
            if (!$stmt) {
                throw new Exception('Prepare failed: ' . $conn->error);
            }

            // types: s name, s address, i total_rooms, i single_rooms, i double_rooms, i beds, s user_name, s user_password, i id
            $stmt->bind_param('ssiiiissi', $name, $address, $totalRooms, $singleRooms, $doubleRooms, $beds, $userName, $userPassword, $id);

            if (!$stmt->execute()) {
                throw new Exception('Execute failed: ' . $stmt->error);
            }

            $stmt->close();
            $conn->close();
            send_json(['success' => true], 200);
        }

        if ($action === 'delete_home' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id < 1) {
                throw new Exception('Invalid id');
            }

            $stmt = $conn->prepare('DELETE FROM homes WHERE id=?');
            if (!$stmt) {
                throw new Exception('Prepare failed: ' . $conn->error);
            }

            $stmt->bind_param('i', $id);

            if (!$stmt->execute()) {
                throw new Exception('Execute failed: ' . $stmt->error);
            }

            $stmt->close();
            $conn->close();
            send_json(['success' => true], 200);
        }

        // Unknown action
        $conn->close();
        throw new Exception('Unknown action or method');

    } catch (Exception $e) {
        if (isset($conn) && $conn) {
            $conn->close();
        }
        // Use send_json to return the error
        send_json(['success' => false, 'error' => $e->getMessage()], 400);
    }
}

// End of file - no closing PHP tag to avoid accidental whitespace




// // Handle API actions
// if ($is_api_request) {
//     // Set headers FIRST before any output
//     header('Content-Type: application/json');
//     header('Cache-Control: no-cache, must-revalidate');
    
//     $conn = get_db_connection($dbHost, $dbUser, $dbPass, $dbName);
//     if (!$conn) {
//         http_response_code(500);
//         echo json_encode(['success' => false, 'error' => 'Database connection failed']);
//         exit();
//     }

//     $action = $_GET['action'] ?? '';

//     try {
//         if ($action === 'fetch_homes') {
//             $result = $conn->query('SELECT id, name, address, total_rooms, single_rooms, double_rooms, beds, residents, bank, cash, balance, user_name, user_password, last_action FROM homes ORDER BY id ASC');
//             if (!$result) {
//                 throw new Exception('Query failed: ' . $conn->error);
//             }
            
//             $homes = [];
//             while ($row = $result->fetch_assoc()) {
//                 $homes[] = [
//                     'id' => (int)$row['id'],
//                     'name' => $row['name'],
//                     'address' => $row['address'],
//                     'totalRooms' => (int)$row['total_rooms'],
//                     'singleRooms' => (int)$row['single_rooms'],
//                     'doubleRooms' => (int)$row['double_rooms'],
//                     'beds' => (int)$row['beds'],
//                     'residents' => (int)$row['residents'],
//                     'bank' => (float)$row['bank'],
//                     'cash' => (float)$row['cash'],
//                     'balance' => (float)$row['balance'],
//                     'userName' => $row['user_name'],
//                     'userPassword' => $row['user_password'],
//                     'lastAction' => $row['last_action'] ?? ''
//                 ];
//             }
//             $conn->close();
//             echo json_encode(['success' => true, 'data' => $homes]);
//             exit();
//         }

//         if ($action === 'insert_home' && $_SERVER['REQUEST_METHOD'] === 'POST') {
//             $name = trim($_POST['homeName'] ?? '');
//             $address = trim($_POST['address'] ?? '');
//             $totalRooms = (int)($_POST['totalRooms'] ?? 0);
//             $singleRooms = (int)($_POST['singleRooms'] ?? 0);
//             $doubleRooms = (int)($_POST['doubleRooms'] ?? 0);
//             $beds = (int)($_POST['beds'] ?? 0);
//             $userName = trim($_POST['userName'] ?? '');
//             $userPassword = trim($_POST['userPassword'] ?? '');

//             if (empty($name) || empty($address) || $totalRooms < 1 || $beds < 1 || empty($userName) || empty($userPassword)) {
//                 throw new Exception('All fields are required');
//             }

//             // Check if username already exists
//             $check_stmt = $conn->prepare('SELECT id FROM homes WHERE user_name = ?');
//             if (!$check_stmt) {
//                 throw new Exception('Prepare failed: ' . $conn->error);
//             }
            
//             $check_stmt->bind_param('s', $userName);
//             $check_stmt->execute();
//             $check_result = $check_stmt->get_result();
            
//             if ($check_result->num_rows > 0) {
//                 $check_stmt->close();
//                 $conn->close();
//                 throw new Exception('Username already exists');
//             }
//             $check_stmt->close();

//             $stmt = $conn->prepare('INSERT INTO homes (name, address, total_rooms, single_rooms, double_rooms, beds, residents, bank, cash, balance, user_name, user_password, last_action) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
//             if (!$stmt) {
//                 throw new Exception('Prepare failed: ' . $conn->error);
//             }
            
//             $residents = 0;
//             $bank = 0.00;
//             $cash = 0.00;
//             $balance = 0.00;
//             $lastAction = 'Home created - just now';
            
//             $stmt->bind_param('ssiiiiidddsss',
//                 $name, $address, $totalRooms, $singleRooms, $doubleRooms, $beds, $residents, $bank, $cash, $balance, $userName, $userPassword, $lastAction
//             );
            
//             if (!$stmt->execute()) {
//                 throw new Exception('Execute failed: ' . $stmt->error);
//             }
            
//             $insertedId = $stmt->insert_id;
//             $stmt->close();
//             $conn->close();
            
//             echo json_encode(['success' => true, 'id' => $insertedId]);
//             exit();
//         }

//         if ($action === 'update_home' && $_SERVER['REQUEST_METHOD'] === 'POST') {
//             $id = (int)($_POST['id'] ?? 0);
//             $name = trim($_POST['homeName'] ?? '');
//             $address = trim($_POST['address'] ?? '');
//             $totalRooms = (int)($_POST['totalRooms'] ?? 0);
//             $singleRooms = (int)($_POST['singleRooms'] ?? 0);
//             $doubleRooms = (int)($_POST['doubleRooms'] ?? 0);
//             $beds = (int)($_POST['beds'] ?? 0);
//             $userName = trim($_POST['userName'] ?? '');
//             $userPassword = trim($_POST['userPassword'] ?? '');

//             if ($id < 1 || $name === '' || $address === '' || $totalRooms < 1 || $beds < 1 || $userName === '' || $userPassword === '') {
//                 throw new Exception('Invalid input');
//             }

//             $stmt = $conn->prepare('UPDATE homes SET name=?, address=?, total_rooms=?, single_rooms=?, double_rooms=?, beds=?, user_name=?, user_password=?, updated_at=NOW() WHERE id=?');
//             if (!$stmt) {
//                 throw new Exception('Prepare failed: ' . $conn->error);
//             }
            
//             $stmt->bind_param('ssiiiiisi', $name, $address, $totalRooms, $singleRooms, $doubleRooms, $beds, $userName, $userPassword, $id);
            
//             if (!$stmt->execute()) {
//                 throw new Exception('Execute failed: ' . $stmt->error);
//             }
            
//             $stmt->close();
//             $conn->close();
//             echo json_encode(['success' => true]);
//             exit();
//         }

//         if ($action === 'delete_home' && $_SERVER['REQUEST_METHOD'] === 'POST') {
//             $id = (int)($_POST['id'] ?? 0);
//             if ($id < 1) {
//                 throw new Exception('Invalid id');
//             }

//             $stmt = $conn->prepare('DELETE FROM homes WHERE id=?');
//             if (!$stmt) {
//                 throw new Exception('Prepare failed: ' . $conn->error);
//             }
            
//             $stmt->bind_param('i', $id);
            
//             if (!$stmt->execute()) {
//                 throw new Exception('Execute failed: ' . $stmt->error);
//             }
            
//             $stmt->close();
//             $conn->close();
//             echo json_encode(['success' => true]);
//             exit();
//         }

//         // If we get here, unknown action
//         $conn->close();
//         throw new Exception('Unknown action or method');

//     } catch (Exception $e) {
//         if (isset($conn) && $conn) {
//             $conn->close();
//         }
//         http_response_code(400);
//         echo json_encode(['success' => false, 'error' => $e->getMessage()]);
//         exit();
//     }
// }



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareHome Management Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { margin:0; font-family:Arial, sans-serif; background:#f4f6f9; }
        .dashboard-container { display:flex; min-height:100vh; }
        .sidebar { width:240px; background:#2c3e50; color:#fff; }
        .sidebar-header { padding:20px; font-size:1.2rem; background:#1a252f; }
        .sidebar-menu { list-style:none; margin:0; padding:0; }
        .menu-item a { display:flex; align-items:center; gap:10px; padding:14px 20px; color:#ecf0f1; text-decoration:none; }
        .menu-item.active, .menu-item a:hover { background:#34495e; }
        .main-content { flex:1; padding:20px; }
        .main-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; }
        .user-info { display:flex; align-items:center; gap:8px; color:#2c3e50; }
        table th, table td { font-size:14px; }
        .btn { transition:background .3s; }
        .btn:hover { opacity:.9; }
        
        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        .modal-content {
            background: white;
            border-radius: 10px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .modal-header {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .modal-body {
            padding: 20px;
        }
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
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-home"></i> CareHome Admin</h2>
            </div>
            <ul class="sidebar-menu">
                <li class="menu-item active"><a href="adash.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li class="menu-item"><a href="residents.php"><i class="fas fa-users"></i> Residents</a></li>
                <li class="menu-item"><a href="accounts.php"><i class="fas fa-calculator"></i> Accounts</a></li>
                <li class="menu-item"><a href="reports.php"><i class="fas fa-chart-bar"></i> Reports</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <header class="main-header">
                <h1>CareHome Management Dashboard</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin User'); ?></span> 
                    <a href="../logout.php"><button type="submit" class="logout-btn">Logout <i class="fas fa-sign-out-alt"></i></button></a>
                </div>
            </header>

            <!-- Top Actions -->
            <div class="content-area" style="padding-top:0;">
                <div class="top-actions" style="display:flex; gap:10px; flex-wrap:wrap; margin:16px 0;">
                    <button id="btnAddHome" class="btn" style="background:#3498db;color:#fff;padding:10px 16px;border:none;border-radius:6px;cursor:pointer;display:flex;align-items:center;gap:8px;">
                        <i class="fas fa-plus"></i> Add Home
                    </button>
                    <button id="btnViewHome" class="btn" style="background:#2ecc71;color:#fff;padding:10px 16px;border:none;border-radius:6px;cursor:pointer;display:flex;align-items:center;gap:8px;">
                        <i class="fas fa-eye"></i> View All Homes
                    </button>
                    <button id="btnTechnicalContact" class="btn" style="background:#9b59b6;color:#fff;padding:10px 16px;border:none;border-radius:6px;cursor:pointer;display:flex;align-items:center;gap:8px;">
                        <i class="fas fa-headset"></i> Technical Contact
                    </button>
                </div>
            </div>

            <!-- Homes Table -->
            <div class="content-area">
                <div class="homes-card" style="background:#fff;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,0.08);overflow:hidden;">
                    <div style="padding:14px 18px;border-bottom:1px solid #eee;display:flex;align-items:center;gap:8px;">
                        <i class="fas fa-house"></i>
                        <h2 style="margin:0;font-size:1.1rem;color:#2c3e50;">Homes Details</h2>
                    </div>
                    <div style="padding:12px; overflow-x:auto;">
                        <table class="residents-table" style="width:100%;border-collapse:collapse;">
                            <thead>
                                <tr style="background:#f8f9fa;">
                                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">#</th>
                                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Home Name</th>
                                    <th style="text-align:right;padding:10px;border-bottom:1px solid #eee;">Bank</th>
                                    <th style="text-align:right;padding:10px;border-bottom:1px solid #eee;">Cash</th>
                                    <th style="text-align:right;padding:10px;border-bottom:1px solid #eee;">Total</th>
                                    <th style="text-align:right;padding:10px;border-bottom:1px solid #eee;">Residents</th>
                                    <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Last Action</th>
                                    <th style="text-align:center;padding:10px;border-bottom:1px solid #eee;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="homesTableBody">
                                <tr>
                                    <td colspan="8" style="padding:20px;text-align:center;">
                                        <i class="fas fa-spinner fa-spin"></i> Loading homes...
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

<script>
let allCareHomes = [];

// Enhanced fetch function with better error handling
async function fetchHomesAndRender() {
    try {
        console.log('Fetching homes...');
        const res = await fetch('adash.php?action=fetch_homes&t=' + Date.now(), { 
            credentials: 'same-origin',
            headers: {
                'Cache-Control': 'no-cache'
            }
        });
        
        console.log('Response status:', res.status);
        
        if (!res.ok) {
            if (res.status === 401) {
                window.location.href = '../index.php';
                return;
            }
            throw new Error(`HTTP ${res.status}: ${res.statusText}`);
        }
        
        const text = await res.text();
        console.log('Raw response:', text);
        
        if (!text) {
            throw new Error('Empty response from server');
        }
        
        let data;
        try {
            data = JSON.parse(text);
        } catch (parseError) {
            console.error('JSON parse error:', parseError);
            throw new Error('Invalid JSON response from server');
        }
        
        if (!data.success) {
            throw new Error(data.error || 'Fetch failed');
        }
        
        allCareHomes = data.data || [];
        updateMainTable();
        attachViewButtons();
    } catch (err) {
        console.error('Homes fetch error:', err);
        document.getElementById('homesTableBody').innerHTML = `
            <tr>
                <td colspan="8" style="padding:20px;text-align:center;color:#e74c3c;">
                    <i class="fas fa-exclamation-triangle"></i> Failed to load homes: ${err.message}
                </td>
            </tr>`;
    }
}

// Enhanced API call function
async function makeApiCall(url, options = {}) {
    try {
        const response = await fetch(url, {
            credentials: 'same-origin',
            ...options
        });
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }
        
        const text = await response.text();
        if (!text) {
            throw new Error('Empty response from server');
        }
        
        const data = JSON.parse(text);
        if (!data.success) {
            throw new Error(data.error || 'Operation failed');
        }
        
        return data;
    } catch (error) {
        console.error('API call failed:', error);
        throw error;
    }
}

// Attach event listeners to view buttons
function attachViewButtons() {
    document.querySelectorAll('.btnViewMore').forEach(btn => {
        btn.addEventListener('click', function() {
            try {
                const home = JSON.parse(this.getAttribute('data-home'));
                openHomeModal(home);
            } catch(e) {
                alert('Unable to open details.');
            }
        });
    });
}

// View All Homes Modal
function openAllHomesModal() {
    const overlay = document.createElement('div');
    overlay.className = 'modal-overlay';
    
    const modal = document.createElement('div');
    modal.className = 'modal-content';
    
    const homeRows = allCareHomes.map(home => `
        <tr>
            <td style="padding:12px;border-bottom:1px solid #eee;">${home.id}</td>
            <td style="padding:12px;border-bottom:1px solid #eee;">${home.name}</td>
            <td style="padding:12px;border-bottom:1px solid #eee;">${home.address}</td>
            <td style="padding:12px;border-bottom:1px solid #eee;text-align:center;">${home.beds}</td>
            <td style="padding:12px;border-bottom:1px solid #eee;text-align:center;">${home.residents}</td>
            <td style="padding:12px;border-bottom:1px solid #eee;text-align:right;">$${Number(home.bank||0).toLocaleString(undefined,{minimumFractionDigits:2})}</td>
            <td style="padding:12px;border-bottom:1px solid #eee;text-align:right;">$${Number(home.cash||0).toLocaleString(undefined,{minimumFractionDigits:2})}</td>
            <td style="padding:12px;border-bottom:1px solid #eee;text-align:right;font-weight:600;">$${Number(home.balance||0).toLocaleString(undefined,{minimumFractionDigits:2})}</td>
            <td style="padding:12px;border-bottom:1px solid #eee;text-align:center;">
                <button class="btnEditHome" data-home='${JSON.stringify(home)}' style="background:#f39c12;color:#fff;border:none;border-radius:4px;padding:6px 10px;cursor:pointer;margin-right:5px;font-size:12px;">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button class="btnDeleteHome" data-home='${JSON.stringify(home)}' style="background:#e74c3c;color:#fff;border:none;border-radius:4px;padding:6px 10px;cursor:pointer;font-size:12px;">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </td>
        </tr>
    `).join('');

    modal.innerHTML = `
        <div class="modal-header">
            <h3 style="margin:0;font-size:1.1rem;color:#2c3e50;display:flex;gap:8px;align-items:center;">
                <i class="fas fa-eye"></i> All Care Homes
            </h3>
            <button id="allHomesCloseBtn" style="background:#e74c3c;color:#fff;border:none;border-radius:6px;padding:6px 10px;cursor:pointer;">Close</button>
        </div>
        <div style="padding:16px 18px;overflow-y:auto;max-height:60vh;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">#</th>
                        <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Home Name</th>
                        <th style="text-align:left;padding:10px;border-bottom:1px solid #eee;">Address</th>
                        <th style="text-align:center;padding:10px;border-bottom:1px solid #eee;">Beds</th>
                        <th style="text-align:center;padding:10px;border-bottom:1px solid #eee;">Residents</th>
                        <th style="text-align:right;padding:10px;border-bottom:1px solid #eee;">Bank</th>
                        <th style="text-align:right;padding:10px;border-bottom:1px solid #eee;">Cash</th>
                        <th style="text-align:right;padding:10px;border-bottom:1px solid #eee;">Total</th>
                        <th style="text-align:center;padding:10px;border-bottom:1px solid #eee;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    ${homeRows}
                </tbody>
            </table>
        </div>`;
    
    overlay.appendChild(modal);
    document.body.appendChild(overlay);

    // Close modal
    document.getElementById('allHomesCloseBtn').addEventListener('click', () => {
        document.body.removeChild(overlay);
    });
    
    overlay.addEventListener('click', (e) => {
        if(e.target === overlay) {
            document.body.removeChild(overlay);
        }
    });

    // Add edit and delete functionality
    document.querySelectorAll('.btnEditHome').forEach(btn => {
        btn.addEventListener('click', function() {
            const home = JSON.parse(this.getAttribute('data-home'));
            openEditHomeModal(home);
            document.body.removeChild(overlay);
        });
    });

    document.querySelectorAll('.btnDeleteHome').forEach(btn => {
        btn.addEventListener('click', function() {
            const home = JSON.parse(this.getAttribute('data-home'));
            if(confirm(`Are you sure you want to delete "${home.name}"? This action cannot be undone.`)) {
                deleteHome(home.id);
                document.body.removeChild(overlay);
            }
        });
    });
}

// View Single Home Modal
function openHomeModal(home) {
    const overlay = document.createElement('div');
    overlay.className = 'modal-overlay';
    
    const modal = document.createElement('div');
    modal.className = 'modal-content';
    
    modal.innerHTML = `
        <div class="modal-header">
            <h3 style="margin:0;font-size:1.1rem;color:#2c3e50;display:flex;gap:8px;align-items:center;">
                <i class="fas fa-house"></i> Home Details
            </h3>
            <button id="homeCloseBtn" style="background:#e74c3c;color:#fff;border:none;border-radius:6px;padding:6px 10px;cursor:pointer;">Close</button>
        </div>
        <div style="padding:20px;display:grid;grid-template-columns:1fr 1fr;gap:15px;">
            <div><strong>Home Name:</strong><br>${home.name || '-'}</div>
            <div><strong>Address:</strong><br>${home.address || '-'}</div>
            <div><strong>Total Rooms:</strong><br>${home.totalRooms || '-'}</div>
            <div><strong>Single Rooms:</strong><br>${home.singleRooms || '-'}</div>
            <div><strong>Double Rooms:</strong><br>${home.doubleRooms || '-'}</div>
            <div><strong>Total Beds:</strong><br>${home.beds}</div>
            <div><strong>Current Residents:</strong><br>${home.residents}</div>
            <div><strong>Vacant Beds:</strong><br>${home.beds - home.residents}</div>
            <div><strong>Bank Balance:</strong><br>$${Number(home.bank||0).toLocaleString(undefined,{minimumFractionDigits:2})}</div>
            <div><strong>Cash Balance:</strong><br>$${Number(home.cash||0).toLocaleString(undefined,{minimumFractionDigits:2})}</div>
            <div><strong>Total Balance:</strong><br>$${Number((home.bank||0)+(home.cash||0)).toLocaleString(undefined,{minimumFractionDigits:2})}</div>
            <div><strong>Username:</strong><br>${home.userName || '-'}</div>
            <div><strong>Password:</strong><br>${home.userPassword || '-'}</div>
            <div><strong>Last Action:</strong><br>${home.lastAction || 'No recent activity'}</div>
        </div>`;
    
    overlay.appendChild(modal);
    document.body.appendChild(overlay);

    document.getElementById('homeCloseBtn').addEventListener('click', () => {
        document.body.removeChild(overlay);
    });
    
    overlay.addEventListener('click', (e) => {
        if(e.target === overlay) {
            document.body.removeChild(overlay);
        }
    });
}

// Edit Home Modal
function openEditHomeModal(home) {
    const overlay = document.createElement('div');
    overlay.className = 'modal-overlay';
    
    const modal = document.createElement('div');
    modal.className = 'modal-content';
    
    modal.innerHTML = `
        <div class="modal-header">
            <h3 style="margin:0;font-size:1.1rem;color:#2c3e50;display:flex;gap:8px;align-items:center;">
                <i class="fas fa-edit"></i> Edit Home
            </h3>
            <button id="editHomeCloseBtn" style="background:#e74c3c;color:#fff;border:none;border-radius:6px;padding:6px 10px;cursor:pointer;">Close</button>
        </div>
        <div style="padding:20px;">
            <form id="editHomeForm" style="display:grid;gap:15px;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                    <div>
                        <label style="display:block;margin-bottom:5px;font-weight:bold;">Home Name:</label>
                        <input type="text" name="homeName" value="${home.name}" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;">
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:5px;font-weight:bold;">Address:</label>
                        <input type="text" name="address" value="${home.address}" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;">
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:5px;font-weight:bold;">Total Rooms:</label>
                        <input type="number" name="totalRooms" value="${home.totalRooms}" min="1" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;">
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:5px;font-weight:bold;">Single Rooms:</label>
                        <input type="number" name="singleRooms" value="${home.singleRooms}" min="0" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;">
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:5px;font-weight:bold;">Double Rooms:</label>
                        <input type="number" name="doubleRooms" value="${home.doubleRooms}" min="0" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;">
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:5px;font-weight:bold;">Total Beds:</label>
                        <input type="number" name="beds" value="${home.beds}" min="1" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;">
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:5px;font-weight:bold;">Username:</label>
                        <input type="text" name="userName" value="${home.userName}" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;">
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:5px;font-weight:bold;">Password:</label>
                        <input type="password" name="userPassword" value="${home.userPassword}" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;">
                    </div>
                </div>
                <button type="submit" style="background:#f39c12;color:#fff;border:none;border-radius:6px;padding:12px 16px;cursor:pointer;font-size:16px;margin-top:10px;">
                    <i class="fas fa-save"></i> Update Home
                </button>
            </form>
        </div>`;
    
    overlay.appendChild(modal);
    document.body.appendChild(overlay);

    document.getElementById('editHomeCloseBtn').addEventListener('click', () => {
        document.body.removeChild(overlay);
    });
    
    overlay.addEventListener('click', (e) => {
        if(e.target === overlay) {
            document.body.removeChild(overlay);
        }
    });

    document.getElementById('editHomeForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        try {
            const fd = new FormData(this);
            fd.append('id', home.id);
            await makeApiCall('adash.php?action=update_home', { method: 'POST', body: fd });
            alert('Home updated successfully!');
            document.body.removeChild(overlay);
            await fetchHomesAndRender();
        } catch (err) {
            alert('Update failed: ' + err.message);
        }
    });
}

// Delete Home Function
async function deleteHome(homeId) {
    try {
        const fd = new FormData();
        fd.append('id', homeId);
        await makeApiCall('adash.php?action=delete_home', { method: 'POST', body: fd });
        alert('Home deleted successfully!');
        await fetchHomesAndRender();
    } catch (err) {
        alert('Delete failed: ' + err.message);
    }
}

// Update main table
function updateMainTable() {
    const tbody = document.getElementById('homesTableBody');
    
    if (allCareHomes.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" style="padding:20px;text-align:center;">
                    <i class="fas fa-info-circle"></i> No homes found. Click "Add Home" to create one.
                </td>
            </tr>`;
        return;
    }
    
    const homeRows = allCareHomes.map(home => `
        <tr>
            <td style="padding:10px;">${home.id}</td>
            <td style="padding:10px;">${home.name}</td>
            <td style="padding:10px;text-align:right;">$${Number(home.bank||0).toLocaleString(undefined,{minimumFractionDigits:2})}</td>
            <td style="padding:10px;text-align:right;">$${Number(home.cash||0).toLocaleString(undefined,{minimumFractionDigits:2})}</td>
            <td style="padding:10px;text-align:right;font-weight:600;">$${Number(home.balance||0).toLocaleString(undefined,{minimumFractionDigits:2})}</td>
            <td style="padding:10px;text-align:right;">${home.residents}</td>
            <td style="padding:10px;">${home.lastAction || ''}</td>
            <td style="padding:10px;text-align:center;">
                <button class="btnViewMore" data-home='${JSON.stringify(home)}' style="background:#3498db;color:#fff;border:none;border-radius:6px;padding:8px 12px;cursor:pointer;">
                    <i class="fas fa-eye"></i> View Details
                </button>
            </td>
        </tr>
    `).join('');
    
    tbody.innerHTML = homeRows;
}

// Add Home Modal
function openAddHomeModal() {
    const overlay = document.createElement('div');
    overlay.className = 'modal-overlay';
    
    const modal = document.createElement('div');
    modal.className = 'modal-content';
    
    modal.innerHTML = `
        <div class="modal-header">
            <h3 style="margin:0;font-size:1.1rem;color:#2c3e50;display:flex;gap:8px;align-items:center;">
                <i class="fas fa-plus"></i> Add New Home
            </h3>
            <button id="addHomeCloseBtn" style="background:#e74c3c;color:#fff;border:none;border-radius:6px;padding:6px 10px;cursor:pointer;">Close</button>
        </div>
        <div style="padding:20px;">
            <form id="addHomeForm" style="display:grid;gap:15px;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                    <div>
                        <label style="display:block;margin-bottom:5px;font-weight:bold;">Home Name:</label>
                        <input type="text" name="homeName" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;" placeholder="Enter home name">
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:5px;font-weight:bold;">Address:</label>
                        <input type="text" name="address" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;" placeholder="Enter full address">
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:5px;font-weight:bold;">Total Rooms:</label>
                        <input type="number" name="totalRooms" min="1" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;" placeholder="Total rooms">
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:5px;font-weight:bold;">Single Rooms:</label>
                        <input type="number" name="singleRooms" min="0" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;" placeholder="Single rooms">
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:5px;font-weight:bold;">Double Rooms:</label>
                        <input type="number" name="doubleRooms" min="0" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;" placeholder="Double rooms">
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:5px;font-weight:bold;">Total Beds:</label>
                        <input type="number" name="beds" min="1" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;" placeholder="Total beds">
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:5px;font-weight:bold;">Username:</label>
                        <input type="text" name="userName" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;" placeholder="Staff username">
                    </div>
                    <div>
                        <label style="display:block;margin-bottom:5px;font-weight:bold;">Password:</label>
                        <input type="password" name="userPassword" required style="width:100%;padding:8px;border:1px solid #ccc;border-radius:6px;" placeholder="Staff password">
                    </div>
                </div>
                <button type="submit" style="background:#3498db;color:#fff;border:none;border-radius:6px;padding:12px 16px;cursor:pointer;font-size:16px;margin-top:10px;">
                    <i class="fas fa-save"></i> Save Home
                </button>
            </form>
        </div>`;
    
    overlay.appendChild(modal);
    document.body.appendChild(overlay);

    document.getElementById('addHomeCloseBtn').addEventListener('click', () => {
        document.body.removeChild(overlay);
    });
    
    overlay.addEventListener('click', (e) => {
        if(e.target === overlay) {
            document.body.removeChild(overlay);
        }
    });

  document.getElementById('addHomeForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
    
    try {
        const fd = new FormData(this);
        const result = await makeApiCall('adash.php?action=insert_home', {
            method: 'POST',
            body: fd
        });
        
        if (result.success) {
            alert('Home added successfully!');
            document.body.removeChild(overlay);
            await fetchHomesAndRender();
        } else {
            alert('Error: ' + (result.error || 'Unknown error'));
        }
    } catch (err) {
        console.error('Full error:', err);
        alert('Error: ' + err.message);
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-save"></i> Save Home';
    }
});
}

// Initialize the page
document.addEventListener('DOMContentLoaded', () => {
    fetchHomesAndRender();
    
    document.getElementById('btnAddHome').addEventListener('click', openAddHomeModal);
    document.getElementById('btnViewHome').addEventListener('click', openAllHomesModal);
    document.getElementById('btnTechnicalContact').addEventListener('click', () => {
        window.open('https://api.whatsapp.com/send?phone=94769988123&text=Hello%20WEBbuilders.lk%20%F0%9F%91%8B%2C', '_blank');
    });
});
</script>
</body>
</html>