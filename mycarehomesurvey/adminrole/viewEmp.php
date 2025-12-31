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

// AJAX: return pending documents for notification
if (isset($_GET['action']) && $_GET['action'] === 'get_pending_documents') {
    $out = ['success' => false, 'pending' => []];
    $c = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($c->connect_error) {
        $out['error'] = 'DB connect error';
        header('Content-Type: application/json'); echo json_encode($out); exit;
    }
    
    // Query for staff with pending documents (have = 1 AND value is empty/null)
    $sql = "SELECT DISTINCT s.id, s.first_name, s.middle_name, s.surname 
            FROM staff_details s 
            WHERE s.id IN (
                SELECT staff_id FROM staff_stage5_items WHERE have = 1 AND (value IS NULL OR value = '' OR TRIM(value) = '')
                UNION
                SELECT staff_id FROM staff_stage6_items WHERE have = 1 AND (value IS NULL OR value = '' OR TRIM(value) = '')
            )
            ORDER BY s.first_name, s.surname";
    
    $pending = [];
    $res = $c->query($sql);
    if ($res) {
        while ($r = $res->fetch_assoc()) {
            $pending[] = $r;
        }
        $res->free();
    }
    $c->close();
    
    $out['success'] = true;
    $out['pending'] = $pending;
    header('Content-Type: application/json'); echo json_encode($out); exit;
}

// AJAX: handle document update for existing staff
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_document' && isset($_POST['staff_id']) && isset($_POST['item_key']) && isset($_POST['stage'])) {
    try {
        $staffId = intval($_POST['staff_id']);
        $itemKey = trim($_POST['item_key']);
        $stage = trim($_POST['stage']);
        $have = isset($_POST['have']) && $_POST['have'] ? 1 : 0;
        $type = trim($_POST['type'] ?? 'text');
        $textValue = trim($_POST['text_value'] ?? '');
        
        $response = ['success' => false];
        
        // Validate required fields
        if (empty($itemKey)) {
            $response['error'] = 'Document type is required';
            header('Content-Type: application/json'); echo json_encode($response); exit;
        }
        
        // Handle file upload if type is file
        $value = $textValue;
        if ($type === 'file' && isset($_FILES['document_file']) && $_FILES['document_file']['error'] === UPLOAD_ERR_OK) {
            $uploadsBase = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'staff_files' . DIRECTORY_SEPARATOR . $staffId;
            if (!is_dir($uploadsBase)) @mkdir($uploadsBase, 0755, true);
            
            $orig = basename($_FILES['document_file']['name']);
            $safe = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/', '_', $orig);
            $dest = $uploadsBase . DIRECTORY_SEPARATOR . $safe;
            
            if (move_uploaded_file($_FILES['document_file']['tmp_name'], $dest)) {
                $value = 'uploads/staff_files/' . $staffId . '/' . $safe;
            } else {
                $response['error'] = 'File upload failed';
                header('Content-Type: application/json'); echo json_encode($response); exit;
            }
        }
        
        // Determine table name - handle both formats
        $tableName = (stripos($stage, '5') !== false) ? 'staff_stage5_items' : 'staff_stage6_items';
        
        // Check if record exists
        $checkStmt = $conn->prepare("SELECT id FROM `$tableName` WHERE staff_id = ? AND item_key = ?");
        if (!$checkStmt) {
            $response['error'] = 'Database prepare error: ' . $conn->error;
            header('Content-Type: application/json'); echo json_encode($response); exit;
        }
        
        $checkStmt->bind_param('is', $staffId, $itemKey);
        $checkStmt->execute();
        $checkStmt->bind_result($existingId);
        $recordExists = $checkStmt->fetch();
        $checkStmt->free_result(); // Free the result set to avoid "Commands out of sync" error
        
        if ($recordExists) {
            // Update existing record
            $updateStmt = $conn->prepare("UPDATE `$tableName` SET have = ?, type = ?, value = ? WHERE staff_id = ? AND item_key = ?");
            if (!$updateStmt) {
                $response['error'] = 'Database prepare error: ' . $conn->error;
                header('Content-Type: application/json'); echo json_encode($response); exit;
            }
            $updateStmt->bind_param('issis', $have, $type, $value, $staffId, $itemKey);
            $response['success'] = $updateStmt->execute();
            if (!$response['success']) $response['error'] = $updateStmt->error;
            $updateStmt->close();
        } else {
            // Insert new record
            $insertStmt = $conn->prepare("INSERT INTO `$tableName` (staff_id, item_key, have, type, value) VALUES (?,?,?,?,?)");
            if (!$insertStmt) {
                $response['error'] = 'Database prepare error: ' . $conn->error;
                header('Content-Type: application/json'); echo json_encode($response); exit;
            }
            $insertStmt->bind_param('isiss', $staffId, $itemKey, $have, $type, $value);
            $response['success'] = $insertStmt->execute();
            if (!$response['success']) $response['error'] = $insertStmt->error;
            $insertStmt->close();
        }
        
        $checkStmt->close();
        
    } catch (Exception $e) {
        $response = ['success' => false, 'error' => 'Server error: ' . $e->getMessage()];
    }
    
    header('Content-Type: application/json'); 
    echo json_encode($response); 
    exit;
}

// AJAX: return pending documents details for specific staff
if (isset($_GET['action']) && $_GET['action'] === 'get_pending_details' && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $out = ['success' => false, 'id' => $id, 'pending_items' => []];
    $c = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($c->connect_error) {
        $out['error'] = 'DB connect error';
        header('Content-Type: application/json'); echo json_encode($out); exit;
    }
    
    // Get pending items from both stage5 and stage6
    $pending = [];
    
    // Stage 5 pending items
    $sql5 = "SELECT item_key, type FROM staff_stage5_items WHERE staff_id = $id AND have = 1 AND (value IS NULL OR value = '' OR TRIM(value) = '') ORDER BY item_key";
    $res5 = $c->query($sql5);
    if ($res5) {
        while ($r = $res5->fetch_assoc()) {
            $pending[] = array_merge($r, ['stage' => 'Stage 5']);
        }
        $res5->free();
    }
    
    // Stage 6 pending items
    $sql6 = "SELECT item_key, type FROM staff_stage6_items WHERE staff_id = $id AND have = 1 AND (value IS NULL OR value = '' OR TRIM(value) = '') ORDER BY item_key";
    $res6 = $c->query($sql6);
    if ($res6) {
        while ($r = $res6->fetch_assoc()) {
            $pending[] = array_merge($r, ['stage' => 'Stage 6']);
        }
        $res6->free();
    }
    
    $c->close();
    $out['success'] = true;
    $out['pending_items'] = $pending;
    header('Content-Type: application/json'); echo json_encode($out); exit;
}

// AJAX: return full staff details when requested
if (isset($_GET['action']) && $_GET['action'] === 'get_full' && isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
    $out = ['success' => false, 'id' => $id];
    $c = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    if ($c->connect_error) {
        $out['error'] = 'DB connect error';
        header('Content-Type: application/json'); echo json_encode($out); exit;
    }
    // helper to safe fetch one
    $getRow = function($sql) use ($c) {
        $res = $c->query($sql);
        if ($res) { $r = $res->fetch_assoc(); $res->free(); return $r; }
        return null;
    };
    $getAll = function($sql) use ($c) {
        $arr = [];
        $res = $c->query($sql);
        if ($res) { while ($r = $res->fetch_assoc()) $arr[] = $r; $res->free(); }
        return $arr;
    };

    // staff basic
    $out['staff'] = $getRow("SELECT * FROM staff_details WHERE id = " . $id . " LIMIT 1");
    // optional stages
    $out['stage2'] = $getRow("SELECT * FROM staff_stage2 WHERE staff_id = " . $id . " LIMIT 1");
    $out['stage3'] = $getRow("SELECT * FROM staff_stage3 WHERE staff_id = " . $id . " LIMIT 1");
    $out['stage4'] = $getRow("SELECT * FROM staff_stage4 WHERE staff_id = " . $id . " LIMIT 1");
    $out['stage5_summary'] = $getRow("SELECT * FROM staff_stage5 WHERE staff_id = " . $id . " ORDER BY id DESC LIMIT 1");
    $out['stage5_items'] = $getAll("SELECT * FROM staff_stage5_items WHERE staff_id = " . $id . " ORDER BY id ASC");
    $out['stage6_items'] = $getAll("SELECT * FROM staff_stage6_items WHERE staff_id = " . $id . " ORDER BY id ASC");

    $c->close();
    $out['success'] = true;
    header('Content-Type: application/json'); echo json_encode($out); exit;
}

// Handle delete requests (POST) - delete staff record, cascade DB rows and remove uploaded files
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['id'])) {
    $delId = intval($_POST['id']);
    $response = ['success' => false, 'id' => $delId];
    // verify exists
    $check = $conn->query("SELECT id FROM staff_details WHERE id = " . $delId . " LIMIT 1");
    if (!$check || $check->num_rows === 0) {
        $response['error'] = 'Not found';
        header('Content-Type: application/json'); echo json_encode($response); exit;
    }

    // remove uploads folder for this staff (if exists)
    $uploadsDir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'staff_files' . DIRECTORY_SEPARATOR . $delId;
    if (is_dir($uploadsDir)) {
        // recursive delete
        $it = new RecursiveDirectoryIterator($uploadsDir, RecursiveDirectoryIterator::SKIP_DOTS);
        $files = new RecursiveIteratorIterator($it, RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($files as $file) {
            if ($file->isDir()) rmdir($file->getRealPath()); else @unlink($file->getRealPath());
        }
        @rmdir($uploadsDir);
    }

    // delete staff (cascade foreign keys will remove related rows)
    $delStmt = $conn->prepare('DELETE FROM staff_details WHERE id = ?');
    if ($delStmt) {
        $delStmt->bind_param('i', $delId);
        if ($delStmt->execute()) {
            $response['success'] = true;
        } else {
            $response['error'] = 'DB delete failed: ' . $delStmt->error;
        }
        $delStmt->close();
    } else {
        $response['error'] = 'Prepare failed: ' . $conn->error;
    }
    header('Content-Type: application/json'); echo json_encode($response); exit;
}

$conn->close();

// File proxy to serve uploaded files inline (prevents download prompts when server forces attachment)
if (isset($_GET['action']) && $_GET['action'] === 'file_proxy' && isset($_GET['f'])) {
    $rel = $_GET['f'];
    // basic sanitization: remove any traversal and null bytes
    $rel = str_replace(["\0", "..", "\\"], ['', '', '/'], $rel);
    $rel = ltrim($rel, '/\\');
    $allowedPrefix = 'uploads/staff_files/';
    if (strpos($rel, $allowedPrefix) !== 0) {
        header($_SERVER['SERVER_PROTOCOL'] . ' 403 Forbidden');
        echo 'Forbidden';
        exit;
    }
    $full = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rel);
    if (!file_exists($full) || !is_file($full)) {
        header($_SERVER['SERVER_PROTOCOL'] . ' 404 Not Found');
        echo 'Not found';
        exit;
    }
    // Determine mime type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $full) ?: 'application/octet-stream';
    finfo_close($finfo);
    // Serve inline
    header('Content-Type: ' . $mime);
    header('Content-Disposition: inline; filename="' . basename($full) . '"');
    header('Content-Length: ' . filesize($full));
    // Some servers buffer; disable output buffering
    while (ob_get_level()) ob_end_clean();
    readfile($full);
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Staff Leave Summary</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        /* View Modal Styles */
        #viewModal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(139, 69, 19, 0.4), rgba(75, 0, 130, 0.6));
            z-index: 1000;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
        }
        
        #viewModal.show {
            display: flex;
            animation: modalFadeIn 0.3s ease-out;
        }
        
        .modal-dialog {
            background: linear-gradient(145deg, #ffffff, #f8f9ff);
            max-width: 800px;
            width: 95%;
            max-height: 90vh;
            border-radius: 16px;
            box-shadow: 0 25px 80px rgba(139, 69, 19, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.2);
            position: relative;
            animation: modalSlideIn 0.3s ease-out;
            overflow: hidden;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        
        .modal-header {
            padding: 24px 28px;
            border-bottom: 1px solid rgba(139, 69, 19, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #8b4513, #a0522d);
            color: white;
        }
        
        .modal-header h3 {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 700;
            color: #ffffff;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }
        
        #viewClose {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            font-size: 20px;
            color: #ffffff;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
        }
        
        #viewClose:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.05);
        }
        
        #viewContent {
            padding: 28px;
            max-height: calc(90vh - 120px);
            overflow-y: auto;
            background: linear-gradient(145deg, #fefefe, #f5f7ff);
        }
        
        #viewContent h4 {
            margin: 0 0 20px 0;
            color: #8b4513;
            font-size: 1.2rem;
            font-weight: 700;
            padding-bottom: 12px;
            border-bottom: 3px solid #20b2aa;
            position: relative;
        }
        
        #viewContent h4::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 60px;
            height: 3px;
            background: #ff6b6b;
            border-radius: 2px;
        }
        
        #viewContent .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        
        #viewContent .info-item {
            background: linear-gradient(135deg, #e8f4fd, #f0f8ff);
            padding: 16px 20px;
            border-radius: 12px;
            border-left: 5px solid #20b2aa;
            box-shadow: 0 4px 15px rgba(32, 178, 170, 0.1);
            transition: transform 0.2s ease;
        }
        
        #viewContent .info-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(32, 178, 170, 0.15);
        }
        
        #viewContent .info-item label {
            display: block;
            font-weight: 700;
            color: #8b4513;
            font-size: 0.9rem;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        #viewContent .info-item span {
            color: #1f2937;
            font-size: 0.95rem;
        }
        
        #viewContent table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        #viewContent table th {
            background: #f3f4f6;
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
        }
        
        #viewContent table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: top;
        }
        
        #viewContent table tr:hover {
            background: #f9fafb;
        }
        
        /* Action Buttons */
        .btn-view, .btn-delete, .btn-edit, .file-view-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.875rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .btn-view {
            background: linear-gradient(135deg, #20b2aa, #48d1cc);
            color: #fff;
        }
        
        .btn-view:hover {
            background: linear-gradient(135deg, #1a9a93, #20b2aa);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(32, 178, 170, 0.3);
        }
        
        .btn-edit {
            background: linear-gradient(135deg, #ff6b6b, #ff8e8e);
            color: #fff;
        }
        
        .btn-edit:hover {
            background: linear-gradient(135deg, #ff5252, #ff6b6b);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.3);
        }
        
        .btn-delete {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: #fff;
        }
        
        .btn-delete:hover {
            background: linear-gradient(135deg, #c0392b, #a93226);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.3);
        }
        
        .file-view-btn {
            background: linear-gradient(135deg, #8b4513, #a0522d);
            color: #fff;
            padding: 8px 14px;
        }
        
        .file-view-btn:hover {
            background: linear-gradient(135deg, #a0522d, #cd853f);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 69, 19, 0.3);
        }
        
        /* File Preview Modal */
        #filePreview {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            align-items: center;
            justify-content: center;
            padding: 20px;
            border-radius: 12px;
        }
        
        #filePreview.show {
            display: flex;
        }
        
        .file-preview-dialog {
            background: #fff;
            max-width: 900px;
            width: 95%;
            max-height: 85vh;
            border-radius: 12px;
            padding: 20px;
            position: relative;
            overflow: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }
        
        .file-preview-dialog iframe,
        .file-preview-dialog img {
            width: 100%;
            height: 70vh;
            border: 0;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        #filePreviewClose {
            position: absolute;
            top: 30px;
            right: 35px;
            background: rgba(0, 0, 0, 0.7);
            color: #fff;
            border: none;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        
        #filePreviewClose:hover {
            background: rgba(0, 0, 0, 0.9);
        }
        
        /* Modal Animations */
        @keyframes modalFadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .modal-dialog {
                width: 98%;
                margin: 10px;
            }
            
            .modal-header,
            #viewContent {
                padding: 16px;
            }
            
            #viewContent .info-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            
            .file-preview-dialog {
                padding: 15px;
            }
            
            .file-preview-dialog iframe,
            .file-preview-dialog img {
                height: 50vh;
            }
        }
        
        /* Notification styles */
        .notification-link {
            position: relative;
        }
        
        .notification-badge {
            position: absolute;
            top: -2px;
            right: -6px;
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        
        .pending-staff-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            border: 1px solid #e9ecef;
            border-radius: 6px;
            margin-bottom: 8px;
            background: #f8f9fa;
        }
        
        .pending-staff-name {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .btn-view-pending {
            background: #3498db;
            color: white;
            border: 1px solid #2980b9;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .btn-view-pending:hover {
            background: #2980b9;
            transform: translateY(-1px);
        }
        
        .pending-item {
            padding: 10px;
            border-left: 4px solid #f39c12;
            background: #fef9e7;
            margin-bottom: 8px;
            border-radius: 4px;
        }
        
        .pending-item-key {
            font-weight: 600;
            color: #d35400;
        }
        
        .pending-item-stage {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
</style>
</head>
<body>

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
                <li class="menu-item active"><a href="staffAdd.php"><i class="fas fa-bell"></i> Staff</a></li>
                <li class="menu-item"><a href="auditView.php"><i class="fas fa-bell"></i> Audit</a></li>
            </ul>
        </nav>

        <main class="main-content">
            <header class="main-header">
                <h1>Staff Management</h1>
                <div class="staff-nav">
                    <a href="addOrg.php" class="staff-nav-link">Organizations</a>
                    <a href="staffAdd.php" class="staff-nav-link">Add Employee</a>
                    <a href="leaveForm.php" class="staff-nav-link">Annual Leave</a>
                    <a href="viewEmp.php" class="staff-nav-link active">Employees</a>
                    <a href="staffReport.php" class="staff-nav-link">Documents</a>
                </div>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin User</span>
                    <a href="../logout.php" class="logout-btn">Logout <i class="fas fa-sign-out-alt"></i></a>
                </div>
            </header>
            <!-- Employee table -->
            <?php
            // Re-open DB connection to fetch staff list
            $conn2 = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
            $staffRows = [];
            if (!$conn2->connect_error) {
                $res = $conn2->query("SELECT * FROM staff_details ORDER BY id DESC LIMIT 500");
                if ($res) {
                    while ($r = $res->fetch_assoc()) $staffRows[] = $r;
                    $res->free();
                }
                $conn2->close();
            }
            ?>

            <section style="margin-top:18px;">
                <div style="background:white;padding:18px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.06)">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin:0 0 12px 0;">
                        <h2 style="margin:0;font-size:1.1rem;color:#212529;">
                            Employees
                        </h2>
                        <button id="headerNotificationBtn" style="background:#f1f1f1;border:none;padding:8px 12px;border-radius:16px;cursor:pointer;font-size:2rem; margin-right: 50px;position:relative;">
                            🔔
                            <span id="headerNotificationBadge" class="notification-badge" style="display:none;position:absolute;top:-2px;right:8px;background:#e74c3c;color:white;border-radius:50%;width:18px;height:18px;font-size:10px;display:flex;align-items:center;justify-content:center;font-weight:600;">0</span>
                        </button>
                    </div>

                    <div style="overflow:auto">
                    <table style="width:100%;border-collapse:collapse">
                        <thead>
                            <tr style="text-align:left;border-bottom:1px solid #e9ecef">
                                <th style="padding:10px">First name</th>
                                <th style="padding:10px">Middle name</th>
                                <th style="padding:10px">Surname</th>
                                <th style="padding:10px">Position</th>
                                <th style="padding:10px">Phone</th>
                                <th style="padding:10px">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($staffRows)): ?>
                            <tr><td colspan="6" style="padding:12px">No employees found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($staffRows as $row): 
                                // derive position if available
                                $position = isset($row['position']) && $row['position'] ? $row['position'] : (isset($row['previous_surname']) ? $row['previous_surname'] : '—');
                                $mobile = isset($row['mobile']) ? $row['mobile'] : (isset($row['phone']) ? $row['phone'] : '—');
                                $b64 = base64_encode(json_encode($row));
                            ?>
                            <tr>
                                <td style="padding:10px;vertical-align:top"><?php echo htmlspecialchars($row['first_name'] ?? '', ENT_QUOTES); ?></td>
                                <td style="padding:10px;vertical-align:top"><?php echo htmlspecialchars($row['middle_name'] ?? '', ENT_QUOTES); ?></td>
                                <td style="padding:10px;vertical-align:top"><?php echo htmlspecialchars($row['surname'] ?? '', ENT_QUOTES); ?></td>
                                <td style="padding:10px;vertical-align:top"><?php echo htmlspecialchars($position, ENT_QUOTES); ?></td>
                                <td style="padding:10px;vertical-align:top"><?php echo htmlspecialchars($mobile, ENT_QUOTES); ?></td>
                                <td style="padding:10px;vertical-align:top">
                                        <button class="btn-view" data-record="<?php echo $b64; ?>" style="margin-right:6px;padding:6px 10px;border-radius:6px;border:1px solid #3498db;background:#3498db;color:#fff;cursor:pointer">View</button>
                                        <button class="btn-delete" data-id="<?php echo intval($row['id']); ?>" style="padding:6px 10px;border-radius:6px;border:1px solid #e74c3c;background:#e74c3c;color:#fff;cursor:pointer">Delete</button>
                                    </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </section>

            <!-- View modal -->
            <div id="viewModal">
                <div class="modal-dialog">
                    <div class="modal-header">
                        <h3>Employee Details</h3>
                        <button id="viewClose">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div id="viewContent">
                        <!-- details inserted by JS -->
                    </div>
                    <!-- File preview overlay (nested modal inside details modal) -->
                    <div id="filePreview">
                        <div class="file-preview-dialog">
                            <div style="display:flex;justify-content:space-between;align-items:center;padding:16px 20px;border-bottom:1px solid #e5e7eb;background:linear-gradient(135deg, #8b4513, #a0522d);">
                                <h4 style="margin:0;color:#fff;font-size:1.1rem;font-weight:600;">File Preview</h4>
                                <button id="filePreviewClose" style="background:rgba(255,255,255,0.2);border:none;color:#fff;width:32px;height:32px;border-radius:6px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.2s ease;">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <div id="filePreviewContent" style="padding:20px;max-height:70vh;overflow:auto;text-align:center"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Documents Notification Modal -->
            <div id="notificationModal" style="display:none;position:fixed;left:0;top:0;right:0;bottom:0;background:rgba(0,0,0,0.45);align-items:center;justify-content:center;z-index:99999">
                <div class="modal-dialog" style="background:#fff;max-width:600px;width:95%;margin:auto;border-radius:10px;padding:0;box-shadow:0 10px 30px rgba(0,0,0,0.2);position:relative">
                    <div class="modal-header" style="background:linear-gradient(135deg, #e74c3c, #c0392b);color:#fff;padding:18px 20px;border-radius:10px 10px 0 0">
                        <h3 style="margin:0;font-size:1.2rem;font-weight:600">Pending Documents</h3>
                        <button id="notificationClose" style="background:rgba(255,255,255,0.2);border:none;color:#fff;width:32px;height:32px;border-radius:6px;cursor:pointer;display:flex;align-items:center;justify-content:center">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div id="notificationContent" style="padding:20px;max-height:60vh;overflow:auto">
                        <!-- pending documents list inserted by JS -->
                    </div>
                </div>
            </div>

            <!-- Pending Details Modal -->
            <div id="pendingDetailsModal" style="display:none;position:fixed;left:0;top:0;right:0;bottom:0;background:rgba(0,0,0,0.45);align-items:center;justify-content:center;z-index:100000">
                <div class="modal-dialog" style="background:#fff;max-width:700px;width:95%;margin:auto;border-radius:10px;padding:0;box-shadow:0 10px 30px rgba(0,0,0,0.2);position:relative">
                    <div class="modal-header" style="background:linear-gradient(135deg, #f39c12, #e67e22);color:#fff;padding:18px 20px;border-radius:10px 10px 0 0">
                        <h3 id="pendingDetailsTitle" style="margin:0;font-size:1.2rem;font-weight:600">Pending Document Details</h3>
                        <button id="pendingDetailsClose" style="background:rgba(255,255,255,0.2);border:none;color:#fff;width:32px;height:32px;border-radius:6px;cursor:pointer;display:flex;align-items:center;justify-content:center">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div id="pendingDetailsContent" style="padding:20px;max-height:60vh;overflow:auto">
                        <!-- pending details inserted by JS -->
                    </div>
                </div>
            </div>

            <!-- Add/Update Document Modal -->
            <div id="addDocumentModal" style="display:none;position:fixed;left:0;top:0;right:0;bottom:0;background:rgba(0,0,0,0.45);align-items:center;justify-content:center;z-index:100001">
                <div class="modal-dialog" style="background:#fff;max-width:600px;width:95%;margin:auto;border-radius:10px;padding:0;box-shadow:0 10px 30px rgba(0,0,0,0.2);position:relative">
                    <div class="modal-header" style="background:linear-gradient(135deg, #28a745, #20c997);color:#fff;padding:18px 20px;border-radius:10px 10px 0 0">
                        <h3 id="addDocumentTitle" style="margin:0;font-size:1.2rem;font-weight:600">Add Document</h3>
                        <button id="addDocumentClose" style="background:rgba(255,255,255,0.2);border:none;color:#fff;width:32px;height:32px;border-radius:6px;cursor:pointer;display:flex;align-items:center;justify-content:center">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div id="addDocumentContent" style="padding:20px">
                        <form id="documentForm" enctype="multipart/form-data">
                            <input type="hidden" id="formStaffId" name="staff_id">
                            <input type="hidden" id="formStage" name="stage">
                            <input type="hidden" name="action" value="update_document">
                            
                            <div style="margin-bottom:15px">
                                <label style="display:block;margin-bottom:5px;font-weight:600;color:#333">Document Type:</label>
                                <select id="formItemKey" name="item_key" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px" required>
                                    <!-- Options populated by JS based on stage -->
                                </select>
                            </div>
                            
                            <div style="margin-bottom:15px">
                                <label style="display:block;margin-bottom:5px;font-weight:600;color:#333">
                                    <input type="checkbox" id="formHave" name="have" style="margin-right:8px"> Document Available
                                </label>
                            </div>
                            
                            <div style="margin-bottom:15px">
                                <label style="display:block;margin-bottom:5px;font-weight:600;color:#333">Type:</label>
                                <div style="display:flex;gap:10px">
                                    <label style="display:flex;align-items:center;cursor:pointer">
                                        <input type="radio" name="type" value="text" checked style="margin-right:5px"> Text
                                    </label>
                                    <label style="display:flex;align-items:center;cursor:pointer">
                                        <input type="radio" name="type" value="file" style="margin-right:5px"> File
                                    </label>
                                </div>
                            </div>
                            
                            <div id="textInput" style="margin-bottom:15px">
                                <label style="display:block;margin-bottom:5px;font-weight:600;color:#333">Notes/Comments:</label>
                                <textarea name="text_value" rows="3" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px;resize:vertical" placeholder="Enter notes or comments..."></textarea>
                            </div>
                            
                            <div id="fileInput" style="margin-bottom:15px;display:none">
                                <label style="display:block;margin-bottom:5px;font-weight:600;color:#333">Upload File:</label>
                                <input type="file" name="document_file" style="width:100%;padding:8px;border:1px solid #ddd;border-radius:4px">
                            </div>
                            
                            <div style="display:flex;gap:10px;justify-content:flex-end">
                                <button type="button" id="cancelDocumentBtn" style="padding:8px 16px;border:1px solid #6c757d;background:#6c757d;color:white;border-radius:4px;cursor:pointer">Cancel</button>
                                <button type="submit" style="padding:8px 16px;border:1px solid #28a745;background:#28a745;color:white;border-radius:4px;cursor:pointer">Save Document</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <script>
            // Handle potential JavaScript errors from external scripts
            window.addEventListener('error', function(e) {
                if (e.filename && e.filename.includes('share-modal.js')) {
                    console.warn('External share-modal.js error suppressed:', e.message);
                    e.preventDefault();
                    return true;
                }
            });
            
            (function(){
                function decodeRecord(b64){
                    try{
                        const txt = atob(b64);
                        return JSON.parse(txt);
                    }catch(e){ console.error('decodeRecord',e); return null; }
                }
                
                // Load pending documents count on page load
                function loadPendingCount() {
                    fetch(window.location.pathname + '?action=get_pending_documents')
                    .then(r => r.json())
                    .then(j => {
                        if (j && j.success && j.pending) {
                            const count = j.pending.length;
                            // Update sidebar notification badge
                            const badge = document.getElementById('notificationBadge');
                            // Update header notification badge
                            const headerBadge = document.getElementById('headerNotificationBadge');
                            
                            if (count > 0) {
                                if (badge) {
                                    badge.textContent = count;
                                    badge.style.display = 'flex';
                                }
                                if (headerBadge) {
                                    headerBadge.textContent = count;
                                    headerBadge.style.display = 'flex';
                                }
                            } else {
                                if (badge) badge.style.display = 'none';
                                if (headerBadge) headerBadge.style.display = 'none';
                            }
                        }
                    })
                    .catch(err => console.error('Failed to load pending count:', err));
                }
                
                // Load pending documents list
                function loadPendingDocuments() {
                    fetch(window.location.pathname + '?action=get_pending_documents')
                    .then(r => r.json())
                    .then(j => {
                        if (!j || !j.success) {
                            document.getElementById('notificationContent').innerHTML = '<div style="color:#c0392b">Failed to load pending documents.</div>';
                            return;
                        }
                        
                        const pending = j.pending || [];
                        let html = '';
                        
                        if (pending.length === 0) {
                            html = '<div style="text-align:center;color:#7f8c8d;padding:20px"><i class="fas fa-check-circle" style="font-size:3rem;margin-bottom:10px"></i><br>No pending documents found!</div>';
                        } else {
                            pending.forEach(staff => {
                                const fullName = [staff.first_name, staff.middle_name, staff.surname].filter(n => n).join(' ');
                                html += `<div class="pending-staff-item">
                                    <div class="pending-staff-name">${fullName}</div>
                                    <button class="btn-view-pending" data-staff-id="${staff.id}" data-staff-name="${fullName}">View Details</button>
                                </div>`;
                            });
                        }
                        
                        document.getElementById('notificationContent').innerHTML = html;
                        document.getElementById('notificationModal').style.display = 'flex';
                    })
                    .catch(err => {
                        document.getElementById('notificationContent').innerHTML = '<div style="color:#c0392b">Error loading pending documents.</div>';
                        document.getElementById('notificationModal').style.display = 'flex';
                        console.error(err);
                    });
                }
                
                // Load pending details for specific staff
                function showPendingDetails(staffId, staffName) {
                    loadPendingDetails(staffId, staffName);
                }
                
                // Make loadPendingDetails globally accessible
                window.loadPendingDetails = function(staffId, staffName) {
                    fetch(window.location.pathname + '?action=get_pending_details&id=' + encodeURIComponent(staffId))
                    .then(r => r.json())
                    .then(j => {
                        if (!j || !j.success) {
                            document.getElementById('pendingDetailsContent').innerHTML = '<div style="color:#c0392b">Failed to load pending details.</div>';
                            return;
                        }
                        
                        const items = j.pending_items || [];
                        document.getElementById('pendingDetailsTitle').textContent = `Pending Documents - ${staffName}`;
                        
                        let html = '';
                        if (items.length === 0) {
                            html = '<div style="text-align:center;color:#7f8c8d;padding:20px">No pending items found for this staff member.</div>';
                        } else {
                            // Group items by stage
                            const groupedByStage = {};
                            items.forEach(item => {
                                const stage = item.stage || 'Unknown Stage';
                                if (!groupedByStage[stage]) {
                                    groupedByStage[stage] = [];
                                }
                                groupedByStage[stage].push(item);
                            });
                            
                            // Display each stage with its items
                            Object.keys(groupedByStage).sort().forEach(stage => {
                                html += `<div style="margin-bottom:20px;">
                                    <div style="display:flex;justify-content:space-between;align-items:center;margin:0 0 12px 0;padding:8px 12px;background:linear-gradient(135deg, #f8f9fa, #e9ecef);border-left:4px solid #20b2aa;border-radius:6px;">
                                        <h4 style="margin:0;color:#8b4513;font-size:1.1rem;font-weight:700;">${stage}</h4>
                                        <button class="btn-add-document" data-stage="${stage}" data-staff-id="${staffId}" data-staff-name="${staffName}" style="background:#28a745;color:white;border:none;padding:6px 12px;border-radius:4px;cursor:pointer;font-size:0.85rem;font-weight:500;">Add Document</button>
                                    </div>`;
                                
                                groupedByStage[stage].forEach(item => {
                                    html += `<div class="pending-item" style="margin-left:16px;">
                                        <div class="pending-item-key">${item.item_key || 'Unknown Item'}</div>
                                        <div style="color:#7f8c8d;font-size:0.9rem;margin-top:2px">${item.type || 'file'}</div>
                                        <div style="margin-top:4px;color:#e67e22;font-size:0.9rem">Status: Missing ${item.type === 'file' ? 'file upload' : 'information'}</div>
                                    </div>`;
                                });
                                
                                html += `</div>`;
                            });
                        }
                        
                        document.getElementById('pendingDetailsContent').innerHTML = html;
                        document.getElementById('pendingDetailsModal').style.display = 'flex';
                    })
                    .catch(err => {
                        document.getElementById('pendingDetailsContent').innerHTML = '<div style="color:#c0392b">Error loading pending details.</div>';
                        document.getElementById('pendingDetailsModal').style.display = 'flex';
                        console.error(err);
                    });
                }
                
                // Update notification count (alias for loadPendingCount) - make globally accessible
                window.updateNotificationCount = function() {
                    loadPendingCount();
                }
                
                // Initialize pending count on page load
                loadPendingCount();
                document.addEventListener('click', function(e){
                    // Notification link handler (sidebar)
                    if (e.target.closest('#notificationLink')) {
                        e.preventDefault();
                        loadPendingDocuments();
                        return;
                    }
                    
                    // Header notification button handler
                    if (e.target.closest('#headerNotificationBtn')) {
                        e.preventDefault();
                        loadPendingDocuments();
                        return;
                    }
                    
                    // View pending details button handler
                    const viewPendingBtn = e.target.closest('.btn-view-pending');
                    if (viewPendingBtn) {
                        e.preventDefault();
                        const staffId = viewPendingBtn.getAttribute('data-staff-id');
                        const staffName = viewPendingBtn.getAttribute('data-staff-name');
                        if (staffId && staffName) {
                            loadPendingDetails(staffId, staffName);
                        }
                        return;
                    }
                    // delete button handler
                    const delBtn = e.target.closest('.btn-delete');
                    if (delBtn) {
                        try { e.preventDefault(); e.stopPropagation(); } catch(ex) {}
                        const id = delBtn.getAttribute('data-id');
                        if (!id) return;
                        if (!confirm('Delete this staff record and all associated data/files?')) return;
                        fetch(window.location.pathname, { method: 'POST', headers: {'Content-Type':'application/x-www-form-urlencoded'}, body: 'action=delete&id=' + encodeURIComponent(id) })
                        .then(r => r.json())
                        .then(j => {
                            if (j && j.success) {
                                const tr = delBtn.closest('tr'); if (tr) tr.remove();
                                alert('Record deleted');
                            } else {
                                alert('Delete failed: ' + (j.error || 'unknown'));
                            }
                        }).catch(err => { alert('Delete error'); console.error(err); });
                        return;
                    }
                    const v = e.target.closest('.btn-view');
                    // support clicks on .file-view-btn or any element with data-url (anchors)
                    const fbtn = e.target.closest('.file-view-btn') || e.target.closest('[data-url]');
                    // file preview / open
                    if (fbtn) {
                        // prevent default navigation (in case it's an <a>) and stop propagation
                        try { e.preventDefault(); } catch(ex) {}
                        try { e.stopPropagation(); } catch(ex) {}
                        // determine URL: prefer data-url attribute or href if present
                        let url = fbtn.getAttribute('data-url') || fbtn.getAttribute('href') || fbtn.href || '';
                        if (!url) return;
                        const ext = (url.split('.').pop() || '').toLowerCase();
                        const proxy = window.location.pathname + '?action=file_proxy&f=' + encodeURIComponent(url);
                        // image extensions
                        const imgExt = ['jpg','jpeg','png','gif','webp','bmp'];
                        // show file preview inside nested filePreview overlay
                        const preview = document.getElementById('filePreview');
                        const previewContent = document.getElementById('filePreviewContent');
                        if (ext === 'pdf') {
                            previewContent.innerHTML = '<div style="text-align:center;padding:6px"><iframe src="'+proxy+'" style="width:100%;height:70vh;border:0;border-radius:6px"></iframe><div style="margin-top:8px;font-size:0.9rem;color:#666">If the PDF does not display, <a href="'+proxy+'" target="_blank">open in new tab</a>.</div></div>';
                            preview.style.display = 'flex';
                            return;
                        } else if (imgExt.indexOf(ext) !== -1) {
                            previewContent.innerHTML = '<div style="text-align:center;padding:12px"><img src="'+proxy+'" style="max-width:100%;max-height:70vh;border-radius:6px;border:1px solid #eee"/></div>';
                            preview.style.display = 'flex';
                            return;
                        } else {
                            // unknown type - open proxy in new tab
                            window.open(proxy, '_blank');
                            return;
                        }
                    }
                        if (v){
                            const b64 = v.getAttribute('data-record');
                            const rec = decodeRecord(b64);
                            const container = document.getElementById('viewContent');
                            if (!rec){ container.innerHTML = '<div style="color:#c0392b">Failed to decode record.</div>'; document.getElementById('viewModal').style.display='flex'; return; }
                            const id = rec.id;
                            // fetch full details via AJAX
                            fetch(window.location.pathname + '?action=get_full&id=' + encodeURIComponent(id))
                            .then(r => r.json())
                            .then(j => {
                                if (!j || !j.success) {
                                    container.innerHTML = '<div style="color:#c0392b">Failed to load details.</div>';
                                    document.getElementById('viewModal').style.display='flex';
                                    return;
                                }
                                const s = j.staff || {};
                                let html = '<h4>Basic details</h4><table style="width:100%;border-collapse:collapse">';
                                const rows = [
                                    ['ID', s.id ?? ''],
                                    ['Title', s.title ?? ''],
                                    ['First name', s.first_name ?? ''],
                                    ['Middle name', s.middle_name ?? ''],
                                    ['Surname', s.surname ?? ''],
                                    ['Previous surname', s.previous_surname ?? ''],
                                    ['DOB', s.dob ?? ''],
                                    ['Postcode', s.residential_postcode ?? ''],
                                    ['Email', s.email ?? ''],
                                    ['Mobile', s.mobile ?? '']
                                ];
                                rows.forEach(rw => { html += '<tr><td style="padding:8px;width:34%;font-weight:600;border-top:1px solid #f1f1f1">'+rw[0]+'</td><td style="padding:8px;border-top:1px solid #f1f1f1">'+(rw[1]||'—')+'</td></tr>'; });
                                html += '</table>';

                                // stage 2-4
                                const st2 = j.stage2 || null;
                                if (st2) {
                                    html += '<h4 style="margin-top:12px">Stage 2</h4><table style="width:100%;border-collapse:collapse">';
                                    for (const k in st2) { if (k==='id' || k==='staff_id' || k==='created_at') continue; html += '<tr><td style="padding:8px;width:34%;font-weight:600;border-top:1px solid #f1f1f1">'+k+'</td><td style="padding:8px;border-top:1px solid #f1f1f1">'+(st2[k]||'—')+'</td></tr>'; }
                                    html += '</table>';
                                }
                                const st3 = j.stage3 || null;
                                if (st3) {
                                    html += '<h4 style="margin-top:12px">Stage 3</h4><table style="width:100%;border-collapse:collapse">';
                                    for (const k in st3) { if (k==='id' || k==='staff_id' || k==='created_at') continue; html += '<tr><td style="padding:8px;width:34%;font-weight:600;border-top:1px solid #f1f1f1">'+k+'</td><td style="padding:8px;border-top:1px solid #f1f1f1">'+(st3[k]||'—')+'</td></tr>'; }
                                    html += '</table>';
                                }
                                const st4 = j.stage4 || null;
                                if (st4) {
                                    html += '<h4 style="margin-top:12px">Stage 4</h4><table style="width:100%;border-collapse:collapse">';
                                    for (const k in st4) { if (k==='id' || k==='staff_id' || k==='created_at') continue; html += '<tr><td style="padding:8px;width:34%;font-weight:600;border-top:1px solid #f1f1f1">'+k+'</td><td style="padding:8px;border-top:1px solid #f1f1f1">'+(st4[k]||'—')+'</td></tr>'; }
                                    html += '</table>';
                                }

                                // stage5 summary
                                const s5 = j.stage5_summary || null;
                                if (s5) {
                                    html += '<h4 style="margin-top:12px">Stage 5 - Summary</h4><table style="width:100%;border-collapse:collapse">';
                                    const s5rows = [
                                        ['Employee Initials', s5.employee_initials ?? ''],
                                        ['Job Role', s5.job_role ?? ''],
                                        ['Start Date', s5.start_date ?? ''],
                                        ['Staff Name', s5.staff_name ?? ''],
                                        ['Staff Designation', s5.designation ?? ''],
                                        ['Staff Signature', s5.signature ?? ''],
                                        ['Staff Signature Date', s5.signature_date ?? ''],
                                        ['Approver Name', s5.approver_name ?? ''],
                                        ['Approver Designation', s5.approver_designation ?? ''],
                                        ['Approver Signature', s5.approver_signature ?? ''],
                                        ['Approver Date', s5.approver_date ?? '']
                                    ];
                                    s5rows.forEach(rw => { html += '<tr><td style="padding:8px;width:34%;font-weight:600;border-top:1px solid #f1f1f1">'+rw[0]+'</td><td style="padding:8px;border-top:1px solid #f1f1f1">'+(rw[1]||'—')+'</td></tr>'; });
                                    html += '</table>';
                                }

                                // stage5 items
                                const s5items = j.stage5_items || [];
                                if (s5items.length) {
                                    html += '<h4 style="margin-top:12px">Stage 5 - Items</h4><table style="width:100%;border-collapse:collapse">';
                                    html += '<thead><tr><th style="text-align:left;padding:8px">Key</th><th style="text-align:left;padding:8px">Have</th><th style="text-align:left;padding:8px">Type</th><th style="text-align:left;padding:8px">Value</th></tr></thead>';
                                    s5items.forEach(it => {
                                        let val = it.value || '';
                                        let extra = '';
                                        // determine have display
                                        const haveDisplay = (it.have === 0 || it.have === '0' || it.have === false || it.have === 'false' || it.have === null || it.have === undefined || it.have === '') ? 'No' : 'Yes';
                                        // only show items where have is Yes
                                        if (haveDisplay === 'No') return;
                                                        if (it.type === 'file' && val) {
                                                            // provide view button
                                                            const url = val;
                                                            const isSupervision = (it.item_key || '') === 'supervision_forms';
                                                            // when supervision_forms open in new tab instead of modal
                                                            extra = ' <button class="file-view-btn" data-url="'+url+'"'+(isSupervision? ' data-newtab="1"' : '')+' style="margin-left:8px;padding:4px 8px;border-radius:4px;border:1px solid #3498db;background:#3498db;color:#fff;cursor:pointer">View</button>';
                                                            val = extra;
                                        } else {
                                            val = val ? ('<div style="max-width:520px;white-space:pre-wrap;">'+(val)+'</div>') : '—';
                                        }
                                        html += '<tr><td style="padding:8px;border-top:1px solid #f1f1f1">'+(it.item_key||'')+'</td><td style="padding:8px;border-top:1px solid #f1f1f1">'+haveDisplay+'</td><td style="padding:8px;border-top:1px solid #f1f1f1">'+(it.type||'')+'</td><td style="padding:8px;border-top:1px solid #f1f1f1">'+val+'</td></tr>';
                                    });
                                    html += '</table>';
                                }

                                // stage6 items
                                const s6items = j.stage6_items || [];
                                if (s6items.length) {
                                    html += '<h4 style="margin-top:12px">Stage 6 - Items</h4><table style="width:100%;border-collapse:collapse">';
                                    html += '<thead><tr><th style="text-align:left;padding:8px">Key</th><th style="text-align:left;padding:8px">Have</th><th style="text-align:left;padding:8px">Type</th><th style="text-align:left;padding:8px">Value</th></tr></thead>';
                                    s6items.forEach(it => {
                                        let val = it.value || '';
                                        const haveDisplay2 = (it.have === 0 || it.have === '0' || it.have === false || it.have === 'false' || it.have === null || it.have === undefined || it.have === '') ? 'No' : 'Yes';
                                        // only show when Have is Yes
                                        if (haveDisplay2 === 'No') return;
                                        if (it.type === 'file' && val) {
                                            const url = val;
                                            const isSupervision = (it.item_key || '') === 'supervision_forms';
                                            val = '<button class="file-view-btn" data-url="'+url+'"'+(isSupervision? ' data-newtab="1"' : '')+' style="margin-left:8px;padding:4px 8px;border-radius:4px;border:1px solid #3498db;background:#3498db;color:#fff;cursor:pointer">View</button>';
                                        } else {
                                            val = val ? ('<div style="max-width:520px;white-space:pre-wrap;">'+(val)+'</div>') : '—';
                                        }
                                        html += '<tr><td style="padding:8px;border-top:1px solid #f1f1f1">'+(it.item_key||'')+'</td><td style="padding:8px;border-top:1px solid #f1f1f1">'+haveDisplay2+'</td><td style="padding:8px;border-top:1px solid #f1f1f1">'+(it.type||'')+'</td><td style="padding:8px;border-top:1px solid #f1f1f1">'+val+'</td></tr>';
                                    });
                                    html += '</table>';
                                }

                                container.innerHTML = html;
                                document.getElementById('viewModal').style.display='flex';
                            })
                            .catch(err => { container.innerHTML = '<div style="color:#c0392b">Error loading details.</div>'; document.getElementById('viewModal').style.display='flex'; console.error(err); });
                            return;
                        }
                    // close
                    // close file preview only - check for closest button or clicking on overlay
                    const filePreviewCloseBtn = e.target.closest('#filePreviewClose');
                    if (filePreviewCloseBtn || e.target.id === 'filePreview'){
                        const pv = document.getElementById('filePreview');
                        if (pv) pv.style.display = 'none';
                        return;
                    }
                    // close outer modal - check for closest button or clicking on modal overlay
                    const viewCloseBtn = e.target.closest('#viewClose');
                    if (viewCloseBtn || e.target.id === 'viewModal'){
                        document.getElementById('viewModal').style.display='none';
                    }
                    
                    // close notification modal
                    const notificationCloseBtn = e.target.closest('#notificationClose');
                    if (notificationCloseBtn || e.target.id === 'notificationModal'){
                        document.getElementById('notificationModal').style.display='none';
                    }
                    
                    // close pending details modal
                    const pendingDetailsCloseBtn = e.target.closest('#pendingDetailsClose');
                    if (pendingDetailsCloseBtn || e.target.id === 'pendingDetailsModal'){
                        document.getElementById('pendingDetailsModal').style.display='none';
                    }

                    // close add document modal
                    const addDocumentCloseBtn = e.target.closest('#addDocumentClose');
                    if (addDocumentCloseBtn || e.target.id === 'addDocumentModal'){
                        document.getElementById('addDocumentModal').style.display='none';
                    }
                });
            })();

            // Add Document Modal functionality
            window.openAddDocumentModal = function(staffId, stage, staffName) {
                console.log('Opening modal for:', staffId, stage, staffName); // Debug log
                
                const modal = document.getElementById('addDocumentModal');
                const title = document.getElementById('addDocumentTitle');
                const form = document.getElementById('documentForm');
                
                // Reset form first
                form.reset();
                
                title.textContent = `Add Document for ${staffName}`;
                document.getElementById('formStaffId').value = staffId;
                document.getElementById('formStage').value = stage;
                
                // Populate document type options based on stage and pending items
                const itemKeySelect = document.getElementById('formItemKey');
                itemKeySelect.innerHTML = '<option value="">Loading...</option>';
                
                console.log('Stage received:', stage); // Debug log
                
                // Fetch pending details to filter options
                fetch(window.location.pathname + '?action=get_pending_details&id=' + encodeURIComponent(staffId))
                .then(r => r.json())
                .then(j => {
                    if (!j || !j.success) {
                        console.error('Failed to load pending details');
                        itemKeySelect.innerHTML = '<option value="">Error loading options</option>';
                        return;
                    }
                    
                    const pendingItems = j.pending_items || [];
                    
                    // Filter pending items for the current stage
                    // Note: stage parameter comes as 'Stage 5' or 'Stage 6' from the button data-stage attribute
                    const stagePendingItems = pendingItems.filter(item => item.stage === stage);
                    
                    console.log('Pending items for', stage, ':', stagePendingItems);
                    
                    // Clear the select and add only pending options
                    itemKeySelect.innerHTML = '';
                    
                    if (stagePendingItems.length === 0) {
                        itemKeySelect.innerHTML = '<option value="">No pending documents for this stage</option>';
                        return;
                    }
                    
                    // Define all possible options with their display names
                    const allOptions = {
                        // Stage 5 options
                        'application_form': 'Application Form',
                        'interview_evidence': 'Interview Evidence', 
                        'person_spec': 'Person Specification',
                        'offer_letter': 'Offer Letter',
                        'contract': 'Contract',
                        'cos': 'COS',
                        'visa_expiry': 'Visa Expiry',
                        'job_description': 'Job Description',
                        'reference_1': 'Reference 1',
                        'reference_2': 'Reference 2',
                        'dbs_details': 'DBS Details',
                        'photo_id': 'Photo ID',
                        'bank_details': 'Bank Details',
                        'employee_shared_code': 'Employee Shared Code',
                        'right_to_work': 'Right to Work Documents',
                        'auto_enrolment': 'Auto Enrolment',
                        'proof_of_address': 'Proof of Address',
                        'english_proficiency': 'English Proficiency',
                        'driving_licence': 'Driving Licence',
                        'fit_to_work': 'Fit to Work',
                        'new_start_form': 'New Start Form',
                        'national_insurance': 'National Insurance Number',
                        'induction_training': 'Induction Training Form',
                        'confidentiality': 'Staff Confidentiality Agreement',
                        'wtd_opt_out': 'WTD Opt Out Form',
                        'competency_signoff': 'Competency Sign Off',
                        'employee_handbook': 'Employee Handbook',
                        
                        // Stage 6 options
                        'supervision_forms': 'Supervision Forms',
                        'appraisal_form': 'Appraisal Form',
                        'spot_check_forms': 'Spot Check Forms',
                        'training_certificates': 'Training Certificates',
                        'p60': 'P60',
                        'p45': 'P45',
                        'audit': 'Audit'
                    };
                    
                    // Add options only for pending items
                    stagePendingItems.forEach(item => {
                        const itemKey = item.item_key;
                        const displayName = allOptions[itemKey] || itemKey.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                        
                        const opt = document.createElement('option');
                        opt.value = itemKey;
                        opt.textContent = displayName;
                        itemKeySelect.appendChild(opt);
                    });
                    
                    console.log('Options added:', itemKeySelect.children.length);
                })
                .catch(err => {
                    console.error('Error loading pending details:', err);
                    itemKeySelect.innerHTML = '<option value="">Error loading options</option>';
                });
                
                // Set form values again after populating options
                document.getElementById('formStaffId').value = staffId;
                document.getElementById('formStage').value = stage;
                
                // Show text input by default, hide file input
                toggleInputType('text');
                
                modal.style.display = 'flex';
            };

            // Event delegation for Add Document buttons (dynamically created)
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('btn-add-document')) {
                    const staffId = e.target.getAttribute('data-staff-id');
                    const stage = e.target.getAttribute('data-stage');
                    const staffName = e.target.getAttribute('data-staff-name');
                    openAddDocumentModal(staffId, stage, staffName);
                }
            });

            // Cancel button for add document modal
            const cancelBtn = document.getElementById('cancelDocumentBtn');
            if (cancelBtn) {
                cancelBtn.addEventListener('click', function() {
                    document.getElementById('addDocumentModal').style.display = 'none';
                });
            }

            // Toggle input type between text and file
            function toggleInputType(type) {
                const textInput = document.getElementById('textInput');
                const fileInput = document.getElementById('fileInput');
                
                if (type === 'text') {
                    textInput.style.display = 'block';
                    fileInput.style.display = 'none';
                    if (fileInput.querySelector('input[type="file"]')) {
                        fileInput.querySelector('input[type="file"]').required = false;
                    }
                    if (textInput.querySelector('textarea')) {
                        textInput.querySelector('textarea').required = false;
                    }
                } else {
                    textInput.style.display = 'none';
                    fileInput.style.display = 'block';
                    if (textInput.querySelector('textarea')) {
                        textInput.querySelector('textarea').required = false;
                    }
                    if (fileInput.querySelector('input[type="file"]')) {
                        fileInput.querySelector('input[type="file"]').required = true;
                    }
                }
            }

            // Type radio button event listeners
            document.querySelectorAll('input[name="type"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    toggleInputType(this.value);
                });
            });

            // Form submission handler
            const documentForm = document.getElementById('documentForm');
            if (documentForm) {
                documentForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                const submitBtn = this.querySelector('button[type="submit"]');
                
                // Show loading state
                submitBtn.textContent = 'Saving...';
                submitBtn.disabled = true;
                
                fetch('viewEmp.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.text();
                })
                .then(text => {
                    console.log('Raw response:', text); // Debug log
                    try {
                        const data = JSON.parse(text);
                        if (data.success) {
                            alert('Document updated successfully!');
                            document.getElementById('addDocumentModal').style.display = 'none';
                            
                            // Refresh pending details if modal is open
                            const pendingModal = document.getElementById('pendingDetailsModal');
                            if (pendingModal.style.display !== 'none') {
                                const staffId = document.getElementById('formStaffId').value;
                                const staffName = document.getElementById('addDocumentTitle').textContent.replace('Add Document for ', '');
                                loadPendingDetails(staffId, staffName);
                            }
                            
                            // Update notification count
                            updateNotificationCount();
                        } else {
                            alert('Error: ' + (data.error || data.message || 'Failed to update document'));
                        }
                    } catch (parseError) {
                        console.error('JSON parse error:', parseError);
                        console.error('Response text:', text);
                        alert('Server returned invalid response. Check console for details.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while updating the document: ' + error.message);
                })
                .finally(() => {
                    // Reset loading state
                    submitBtn.textContent = 'Save Document';
                    submitBtn.disabled = false;
                });
                });
            }
            
            // Initialize everything when DOM is ready
            document.addEventListener('DOMContentLoaded', function() {
                // Check if required elements exist
                const requiredElements = [
                    'addDocumentModal', 'documentForm', 'formItemKey', 
                    'cancelDocumentBtn', 'notificationModal', 'pendingDetailsModal'
                ];
                
                const missingElements = requiredElements.filter(id => !document.getElementById(id));
                if (missingElements.length > 0) {
                    console.warn('Missing DOM elements:', missingElements);
                }
                
                // Load notification count
                loadPendingCount();
            });
            
            </script>

  </main>
</div>
</body>
</html>
