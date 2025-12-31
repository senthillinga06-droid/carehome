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



// --- Get current fiscal year ---
$currentDate = new DateTime();
$currentMonth = (int)$currentDate->format('m');
$currentYear = (int)$currentDate->format('Y');
$fiscalYear = ($currentMonth >= 4) ? $currentYear : $currentYear - 1;
$fiscalYearEnd = ($fiscalYear + 1) . '-03-31';

// Ensure staff_leave_summary has an is_active column (default 1)
$colCheck = $conn->query("SHOW COLUMNS FROM staff_leave_summary LIKE 'is_active'");
if ($colCheck && $colCheck->num_rows === 0) {
  // Try to add the column; ignore errors
  $conn->query("ALTER TABLE staff_leave_summary ADD COLUMN is_active TINYINT(1) DEFAULT 1");
}

// --- Handle backup to archive ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['backup_year'])) {
  // NOTE: The archive table schema should be created manually (do not run CREATE TABLE from PHP if you prefer).
  // Use the following SQL to create/alter the archive table (run this in your DB admin):
  /*
  CREATE TABLE staff_leave_archive (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id INT,
    first_name VARCHAR(255),
    sur_name VARCHAR(255),
    last_name VARCHAR(255),
    working_hours DECIMAL(6,2),
    total_holidays DECIMAL(6,2),
    fiscal_year INT,
    archived_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    april DECIMAL(6,2) DEFAULT 0,
    may DECIMAL(6,2) DEFAULT 0,
    june DECIMAL(6,2) DEFAULT 0,
    july DECIMAL(6,2) DEFAULT 0,
    august DECIMAL(6,2) DEFAULT 0,
    september DECIMAL(6,2) DEFAULT 0,
    october DECIMAL(6,2) DEFAULT 0,
    november DECIMAL(6,2) DEFAULT 0,
    december DECIMAL(6,2) DEFAULT 0,
    january DECIMAL(6,2) DEFAULT 0,
    february DECIMAL(6,2) DEFAULT 0,
    march DECIMAL(6,2) DEFAULT 0
  );
  */

  // Insert summarized data into archive table. This expects the above schema to exist.
  $insertSql = "INSERT INTO staff_leave_archive (staff_id, first_name, sur_name, last_name, working_hours, total_holidays, fiscal_year, archived_at, april, may, june, july, august, september, october, november, december, january, february, march)\n".
    "SELECT s.staff_id, s.first_name, s.sur_name, s.last_name, s.working_hours, s.total_holidays, $fiscalYear, NOW(),\n".
    "IFNULL((SELECT SUM(leave_hours) FROM staff_leave_applications WHERE fiscal_year = $fiscalYear AND staff_id = s.staff_id AND leave_month = 'apr-".$fiscalYear."'),0) AS april,\n".
    "IFNULL((SELECT SUM(leave_hours) FROM staff_leave_applications WHERE fiscal_year = $fiscalYear AND staff_id = s.staff_id AND leave_month = 'may-".$fiscalYear."'),0) AS may,\n".
    "IFNULL((SELECT SUM(leave_hours) FROM staff_leave_applications WHERE fiscal_year = $fiscalYear AND staff_id = s.staff_id AND leave_month = 'jun-".$fiscalYear."'),0) AS june,\n".
    "IFNULL((SELECT SUM(leave_hours) FROM staff_leave_applications WHERE fiscal_year = $fiscalYear AND staff_id = s.staff_id AND leave_month = 'jul-".$fiscalYear."'),0) AS july,\n".
    "IFNULL((SELECT SUM(leave_hours) FROM staff_leave_applications WHERE fiscal_year = $fiscalYear AND staff_id = s.staff_id AND leave_month = 'aug-".$fiscalYear."'),0) AS august,\n".
    "IFNULL((SELECT SUM(leave_hours) FROM staff_leave_applications WHERE fiscal_year = $fiscalYear AND staff_id = s.staff_id AND leave_month = 'sep-".$fiscalYear."'),0) AS september,\n".
    "IFNULL((SELECT SUM(leave_hours) FROM staff_leave_applications WHERE fiscal_year = $fiscalYear AND staff_id = s.staff_id AND leave_month = 'oct-".$fiscalYear."'),0) AS october,\n".
    "IFNULL((SELECT SUM(leave_hours) FROM staff_leave_applications WHERE fiscal_year = $fiscalYear AND staff_id = s.staff_id AND leave_month = 'nov-".$fiscalYear."'),0) AS november,\n".
    "IFNULL((SELECT SUM(leave_hours) FROM staff_leave_applications WHERE fiscal_year = $fiscalYear AND staff_id = s.staff_id AND leave_month = 'dec-".$fiscalYear."'),0) AS december,\n".
    "IFNULL((SELECT SUM(leave_hours) FROM staff_leave_applications WHERE fiscal_year = $fiscalYear AND staff_id = s.staff_id AND leave_month = 'jan-".($fiscalYear+1)."'),0) AS january,\n".
    "IFNULL((SELECT SUM(leave_hours) FROM staff_leave_applications WHERE fiscal_year = $fiscalYear AND staff_id = s.staff_id AND leave_month = 'feb-".($fiscalYear+1)."'),0) AS february,\n".
    "IFNULL((SELECT SUM(leave_hours) FROM staff_leave_applications WHERE fiscal_year = $fiscalYear AND staff_id = s.staff_id AND leave_month = 'mar-".($fiscalYear+1)."'),0) AS march\n".
    "FROM staff_leave_summary s";

  $conn->query($insertSql);

  // Update total_holidays for existing staff based on working_hours (do NOT clear staff_leave_summary)
  $conn->query("UPDATE staff_leave_summary SET total_holidays = ROUND(working_hours * 5.6, 2)");

  // Remove live-year leave applications for the fiscal year (we keep staff summary rows intact)
  $conn->query("DELETE FROM staff_leave_applications WHERE fiscal_year = $fiscalYear");

  // Remove any staff rows that have been deactivated so they won't appear in the new year
  $conn->query("DELETE FROM staff_leave_summary WHERE is_active = 0");

  echo "<script>document.addEventListener('DOMContentLoaded', () => showToast('✅ Backup Complete', 'Year $fiscalYear data has been backed up and new fiscal year started!', 'success'));</script>";
}

// --- Handle deactivate/reactivate staff (AJAX) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deactivate_staff'])) {
  $staff_id = intval($_POST['staff_id']);
  $set_active = isset($_POST['set_active']) ? intval($_POST['set_active']) : 0;
  // ensure column exists (defensive)
  $colCheck = $conn->query("SHOW COLUMNS FROM staff_leave_summary LIKE 'is_active'");
  if ($colCheck && $colCheck->num_rows === 0) {
    $conn->query("ALTER TABLE staff_leave_summary ADD COLUMN is_active TINYINT(1) DEFAULT 1");
  }

  $stmt = $conn->prepare("UPDATE staff_leave_summary SET is_active = ? WHERE staff_id = ?");
  $stmt->bind_param('ii', $set_active, $staff_id);
  $ok = false;
  if ($stmt->execute()) $ok = true;
  $stmt->close();

  header('Content-Type: application/json');
  echo json_encode(['success' => $ok, 'staff_id' => $staff_id, 'is_active' => $set_active]);
  exit;
}

// --- Handle leave application ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_leave'])) {
  $staff_id = intval($_POST['staff_id']);
  $leave_month = trim($_POST['leave_month']);
  $leave_hours = floatval($_POST['leave_hours']);
  $reason = trim($_POST['reason'] ?? '');
  
  $conn->query("CREATE TABLE IF NOT EXISTS staff_leave_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id INT,
    leave_month VARCHAR(20),
    leave_hours DECIMAL(6,2),
    reason TEXT,
    fiscal_year INT,
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  )");
  
  $stmt = $conn->prepare("INSERT INTO staff_leave_applications (staff_id, leave_month, leave_hours, reason, fiscal_year) VALUES (?,?,?,?,?)");
  $stmt->bind_param("isdsi", $staff_id, $leave_month, $leave_hours, $reason, $fiscalYear);
  
  if ($stmt->execute()) {
    echo "<script>document.addEventListener('DOMContentLoaded', () => showToast('✅ Leave Application Submitted', 'Your leave request has been submitted successfully!', 'success'));</script>";
  } else {
    echo "<script>document.addEventListener('DOMContentLoaded', () => showToast('❌ Error', 'Failed to submit leave application. Please try again.', 'error'));</script>";
  }
  $stmt->close();
}

// --- Update existing leave application (AJAX) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_leave'])) {
  $id = intval($_POST['leave_id']);
  $leave_month = trim($_POST['leave_month']);
  $leave_hours = floatval($_POST['leave_hours']);
  $reason = trim($_POST['reason'] ?? '');

  $stmt = $conn->prepare("UPDATE staff_leave_applications SET leave_month = ?, leave_hours = ?, reason = ? WHERE id = ?");
  if ($stmt) {
    $stmt->bind_param('sdsi', $leave_month, $leave_hours, $reason, $id);
    $ok = $stmt->execute();
    $stmt->close();
  } else {
    $ok = false;
  }

  header('Content-Type: application/json');
  echo json_encode(['success' => $ok, 'id' => $id]);
  exit;
}

  // --- Delete a leave application (AJAX) ---
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_leave'])) {
    $id = intval($_POST['leave_id']);
    $ok = false;
    if ($id > 0) {
      $stmt = $conn->prepare("DELETE FROM staff_leave_applications WHERE id = ?");
      if ($stmt) {
        $stmt->bind_param('i', $id);
        $ok = $stmt->execute();
        $stmt->close();
      }
    }
    header('Content-Type: application/json');
    echo json_encode(['success' => $ok, 'id' => $id]);
    exit;
  }




// --- Handle AJAX requests ---
if (isset($_GET['action']) && $_GET['action'] === 'get_leaves') {
  $staff_id = isset($_GET['staff_id']) ? intval($_GET['staff_id']) : 0;
  $whereClause = $staff_id > 0 ? "AND sla.staff_id = $staff_id" : "";
  
  $result = $conn->query("
    SELECT sla.*, sls.first_name, sls.sur_name 
    FROM staff_leave_applications sla 
    JOIN staff_leave_summary sls ON sla.staff_id = sls.staff_id 
    WHERE sla.fiscal_year = $fiscalYear $whereClause
    ORDER BY sla.applied_at DESC
  ");
  $leaves = [];
  if ($result) {
    while ($row = $result->fetch_assoc()) $leaves[] = $row;
  }
  header('Content-Type: application/json');
  echo json_encode($leaves);
  exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'get_archive') {
  // Ensure archive table exists
  $conn->query("CREATE TABLE IF NOT EXISTS staff_leave_archive (
    id INT AUTO_INCREMENT PRIMARY KEY,
    staff_id INT,
    first_name VARCHAR(255),
    sur_name VARCHAR(255),
    last_name VARCHAR(255),
    working_hours DECIMAL(5,2),
    total_holidays DECIMAL(6,2),
    fiscal_year INT,
    archived_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  )");
  
  $result = $conn->query("SELECT * FROM staff_leave_archive ORDER BY fiscal_year DESC, first_name ASC");
  $archive = [];
  if ($result) {
    while ($row = $result->fetch_assoc()) $archive[] = $row;
  }
  header('Content-Type: application/json');
  echo json_encode($archive);
  exit;
}

// Return a single archived record by id (used by archive View button)
// NOTE: avoid using $stmt->get_result() because some PHP builds (without mysqlnd)
// don't provide it and that causes a fatal error (500). Use a safe integer
// cast and a direct query instead.
if (isset($_GET['action']) && $_GET['action'] === 'get_archive_detail') {
  $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
  $detail = [];
  if ($id > 0) {
    // Safe because $id is integer-casted above
    $res = $conn->query("SELECT * FROM staff_leave_archive WHERE id = " . $id . " LIMIT 1");
    if ($res) {
      $detail = $res->fetch_assoc() ?: [];
      $res->free();
    }
  }
  header('Content-Type: application/json');
  echo json_encode($detail);
  exit;
}

// --- Fetch leave applications grouped by staff and month ---
$leaveApplications = [];
$appRes = $conn->query("
  SELECT staff_id, leave_month, SUM(leave_hours) as total_hours
  FROM staff_leave_applications 
  WHERE fiscal_year = $fiscalYear
  GROUP BY staff_id, leave_month
");
while ($appRes && $row = $appRes->fetch_assoc()) {
  $leaveApplications[$row['staff_id']][$row['leave_month']] = $row['total_hours'];
}

// --- Fetch staff leave summary data ---
$leaveData = [];
$leaveRes = $conn->query("
  SELECT id, staff_id, first_name, sur_name, last_name, working_hours, total_holidays, IFNULL(is_active,1) AS is_active
  FROM staff_leave_summary
  ORDER BY first_name
");
while ($leaveRes && $row = $leaveRes->fetch_assoc()) $leaveData[] = $row;

// --- Export handler (CSV) ---
if (isset($_GET['action']) && $_GET['action'] === 'export') {
  // prepare filename and headers
  $filename = "Annual_Leave_Summary_FY_{$fiscalYear}-" . ($fiscalYear+1) . ".csv";
  header('Content-Type: text/csv; charset=UTF-8');
  header('Content-Disposition: attachment; filename="' . $filename . '"');

  $out = fopen('php://output', 'wb');
  // UTF-8 BOM for Excel compatibility
  fwrite($out, "\xEF\xBB\xBF");

  // Title row
  fputcsv($out, ["Annual Leave Summary Report (FY {$fiscalYear}-" . ($fiscalYear+1) . ")"]);
  fputcsv($out, []);

  // Header row
  $headers = ['First Name', 'Surname', 'Working Hours', 'Total Holiday'];
  $monthLabels = [
    "APR {$fiscalYear}", "MAY {$fiscalYear}", "JUN {$fiscalYear}", "JUL {$fiscalYear}", "AUG {$fiscalYear}", "SEP {$fiscalYear}", "OCT {$fiscalYear}", "NOV {$fiscalYear}", "DEC {$fiscalYear}", "JAN " . ($fiscalYear+1), "FEB " . ($fiscalYear+1), "MAR " . ($fiscalYear+1)
  ];
  $headers = array_merge($headers, $monthLabels, ["Balance Available up to {$fiscalYearEnd}"]);
  fputcsv($out, $headers);

  // months keys matching storage
  $months = ['apr-'.$fiscalYear, 'may-'.$fiscalYear, 'jun-'.$fiscalYear, 'jul-'.$fiscalYear, 'aug-'.$fiscalYear, 'sep-'.$fiscalYear, 'oct-'.$fiscalYear, 'nov-'.$fiscalYear, 'dec-'.$fiscalYear, 'jan-'.($fiscalYear+1), 'feb-'.($fiscalYear+1), 'mar-'.($fiscalYear+1)];

  foreach ($leaveData as $staff) {
    $row = [];
    $row[] = $staff['first_name'];
    $row[] = $staff['sur_name'];
    $row[] = $staff['working_hours'];
    $row[] = number_format($staff['total_holidays'], 2, '.', '');
    $totalUsed = 0;
    foreach ($months as $m) {
      $hours = isset($leaveApplications[$staff['staff_id']][$m]) ? $leaveApplications[$staff['staff_id']][$m] : 0;
      $row[] = number_format($hours, 1, '.', '');
      $totalUsed += floatval($hours);
    }
    $balance = number_format($staff['total_holidays'] - $totalUsed, 2, '.', '');
    $row[] = $balance;
    fputcsv($out, $row);
  }

  fclose($out);
  exit;
}

// --- Export archived year (CSV) ---
if (isset($_GET['action']) && $_GET['action'] === 'export_archive' && isset($_GET['year'])) {
  $year = intval($_GET['year']);
  $filename = "Archived_Leave_{$year}_to_" . ($year+1) . ".csv";
  header('Content-Type: text/csv; charset=UTF-8');
  header('Content-Disposition: attachment; filename="' . $filename . '"');

  $out = fopen('php://output', 'wb');
  fwrite($out, "\xEF\xBB\xBF");

  // Title
  fputcsv($out, ["Archived Leave Data Fiscal Year {$year}-" . ($year+1)]);
  fputcsv($out, []);

  $headers = ['First Name', 'Surname', 'Working Hours', 'Total Holidays'];
  $monthLabels = [
    "APR {$year}", "MAY {$year}", "JUN {$year}", "JUL {$year}", "AUG {$year}", "SEP {$year}", "OCT {$year}", "NOV {$year}", "DEC {$year}", "JAN " . ($year+1), "FEB " . ($year+1), "MAR " . ($year+1)
  ];
  $headers = array_merge($headers, $monthLabels, ['Archived At', "Balance Available up to {$year}-" . ($year+1)]);
  fputcsv($out, $headers);

  $res = $conn->query("SELECT * FROM staff_leave_archive WHERE fiscal_year = " . $year . " ORDER BY first_name ASC");
  if ($res) {
    while ($rec = $res->fetch_assoc()) {
      $row = [];
      $row[] = $rec['first_name'] ?? '';
      $row[] = $rec['sur_name'] ?? '';
      $row[] = $rec['working_hours'] ?? '';
      $row[] = isset($rec['total_holidays']) ? number_format($rec['total_holidays'],2,'.','') : '';
      $months = ['april','may','june','july','august','september','october','november','december','january','february','march'];
      $used = 0;
      foreach ($months as $m) {
        $val = isset($rec[$m]) ? $rec[$m] : 0;
        $row[] = number_format($val, 1, '.', '');
        $used += floatval($val);
      }
      $row[] = $rec['archived_at'] ?? '';
      $balance = isset($rec['total_holidays']) ? number_format($rec['total_holidays'] - $used, 2, '.', '') : '';
      $row[] = $balance;
      fputcsv($out, $row);
    }
    $res->free();
  }

  fclose($out);
  exit;
}

$conn->close();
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
        
.btn{background:#3498db;border:none;padding:8px 12px;border-radius:5px;color:white;cursor:pointer;}
.btn:hover{background:#2980b9;}
.modal{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);justify-content:center;align-items:center;}
.panel{background:#fff;padding:20px;border-radius:8px;width:400px;}
.form-control{width:100%;padding:8px;margin-top:4px;border:1px solid #ccc;border-radius:5px;}
.row-right{text-align:right;margin-top:15px;}
.notice{background:#ecf9ec;border:1px solid #a8e6a8;color:#2e7d32;padding:10px;margin-bottom:10px;border-radius:5px;}
.small-note{font-size:0.9em;color:#555;margin-top:4px;}
.toast{position:fixed;top:20px;right:20px;background:#fff;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.15);padding:16px 20px;z-index:1000;transform:translateX(100%);opacity:0;transition:all 0.3s ease;max-width:350px;}
.toast.show{transform:translateX(0);opacity:1;}
.toast.success{border-left:4px solid #28a745;}
.toast.error{border-left:4px solid #dc3545;}
.toast.warning{border-left:4px solid #ffc107;}
.confirm-modal{position:fixed;inset:0;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;z-index:1001;}
.confirm-panel{background:#fff;border-radius:10px;padding:25px;max-width:400px;width:90%;box-shadow:0 10px 30px rgba(0,0,0,0.2);}
.confirm-title{font-size:18px;font-weight:600;color:#2c3e50;margin-bottom:15px;}
.confirm-message{color:#7f8c8d;margin-bottom:20px;line-height:1.5;}
.confirm-buttons{display:flex;gap:10px;justify-content:flex-end;}
        /* Dashboard sidebar & header styles identical to staffAdd.php */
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
        
        /* Staff Dropdown Styles */
        .submenu {
            display: none;
            list-style: none;
            padding-left: 0;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            border-left: 3px solid #3498db;
            margin: 5px 15px;
            border-radius: 0 8px 8px 0;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .submenu li a {
            color: #ecf0f1;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            font-size: 14px;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            position: relative;
        }
        
        .submenu li a:hover {
            background: rgba(52, 152, 219, 0.2);
            color: #3498db;
            border-left-color: #3498db;
            padding-left: 25px;
        }
        
        .submenu li a::before {
            content: "•";
            margin-right: 8px;
            color: #3498db;
            font-weight: bold;
        }
        
        .has-submenu:hover .submenu {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        .has-submenu > a {
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .has-submenu > a::after {
            content: "";
            border: solid #ecf0f1;
            border-width: 0 2px 2px 0;
            display: inline-block;
            padding: 3px;
            transform: rotate(45deg);
            transition: transform 0.3s ease;
            margin-left: 10px;
        }
        
        .has-submenu:hover > a::after {
            transform: rotate(-135deg);
        }
        
        .has-submenu:hover > a {
            background: rgba(52, 152, 219, 0.1);
            color: #3498db;
        }
        
        .has-submenu.active > a {
            background: rgba(52, 152, 219, 0.2);
            color: #3498db;
            border-left: 3px solid #3498db;
        }
        
        .submenu li.active a {
            background: rgba(52, 152, 219, 0.3);
            color: #ffffff;
            border-left-color: #ffffff;
            font-weight: 600;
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
                    <a href="leaveForm.php" class="staff-nav-link active">Annual Leave</a>
                    <a href="viewEmp.php" class="staff-nav-link">Employees</a>
                    <a href="staffReport.php" class="staff-nav-link">Documents</a>
                </div>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin User</span>
                    <a href="../logout.php" class="logout-btn">Logout <i class="fas fa-sign-out-alt"></i></a>
                </div>
            </header>



    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;gap:10px;">
      <div style="flex:1;max-width:300px;">
        <input type="text" id="searchInput" placeholder="Search by first name, surname, or last name..." style="width:100%;padding:8px 12px;border:1px solid #ccc;border-radius:5px;font-size:14px;">
      </div>
      <div style="display:flex;gap:10px;">
        <button class="btn" style="background:#17a2b8;" id="toggleViewBtn">Show Balance View</button>
        <button class="btn" style="background:#6c757d;" id="viewArchiveBtn">View Archive</button>
        <button class="btn" style="background:#28a745;" id="exportBtn">Export</button>
        <button type="button" class="btn" style="background:#f39c12;" id="backupYearBtn">Backup Year</button>
      </div>
    </div>

    <!-- Leave Table -->
    <div style="margin-top:20px;">
      <div style="background:#fff;border-radius:8px;box-shadow:0 0 20px rgba(0,0,0,0.1);overflow:hidden;">
        <div style="background:linear-gradient(135deg,#2c3e50,#4a6491);color:white;padding:25px 30px;text-align:center;">
          <div style="font-size:28px;font-weight:700;letter-spacing:1px;margin-bottom:5px;">ORCHID WOODLAND HEALTH CARE LTD</div>
          <div style="font-size:20px;font-weight:500;opacity:0.9;">Annual Leave Summary Report (FY <?= $fiscalYear ?>-<?= $fiscalYear + 1 ?>)</div>
        </div>
        
        <div style="overflow-x:auto;padding:0;">
          <table style="width:100%;border-collapse:collapse;min-width:1300px;">
            <thead style="background-color:#f8f9fa;">
              <tr style="background-color:#e9ecef;border-bottom:2px solid #dee2e6;">
                <th style="padding:18px 12px;text-align:center;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;font-size:16px;" rowspan="2">#</th>
                <th style="padding:18px 12px;text-align:left;padding-left:15px;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;font-size:16px;" rowspan="2">First Name</th>
                <th style="padding:18px 12px;text-align:left;padding-left:15px;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;font-size:16px;" rowspan="2">Surname</th>
                <th style="padding:18px 12px;text-align:center;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;font-size:16px;" rowspan="2">Working Hours</th>
                <th style="padding:18px 12px;text-align:center;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;font-size:16px;" rowspan="2">Total Holiday</th>
                <th style="padding:18px 12px;text-align:center;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;font-size:16px;" colspan="12">Holiday Taken by Month</th>
                <th style="height:120px;white-space:nowrap;vertical-align:bottom;padding:16px 12px;text-align:center;font-weight:700;color:#212529;background-color:#ffc107;border-right:1px solid #dee2e6;position:relative;" rowspan="2"><div style="transform:translateX(-50%) translateY(-50%) rotate(-90deg);transform-origin:center;position:absolute;left:50%;top:50%;width:100px;text-align:center;font-size:13px;font-weight:600;">Balance Available<br>up to <?= $fiscalYearEnd ?></div></th>
                <th style="padding:18px 12px;text-align:center;font-weight:700;color:white;background-color:#17a2b8;font-size:16px;" rowspan="2">Apply Leave</th>
              </tr>
              <tr>
                <th style="height:120px;white-space:nowrap;vertical-align:bottom;padding:16px 12px;text-align:center;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;position:relative;"><div style="transform:translateX(-50%) translateY(-50%) rotate(-90deg);transform-origin:center;position:absolute;left:50%;top:50%;width:100px;text-align:center;font-size:13px;font-weight:600;">APR <?= $fiscalYear ?></div></th>
                <th style="height:120px;white-space:nowrap;vertical-align:bottom;padding:16px 12px;text-align:center;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;position:relative;"><div style="transform:translateX(-50%) translateY(-50%) rotate(-90deg);transform-origin:center;position:absolute;left:50%;top:50%;width:100px;text-align:center;font-size:13px;font-weight:600;">MAY <?= $fiscalYear ?></div></th>
                <th style="height:120px;white-space:nowrap;vertical-align:bottom;padding:16px 12px;text-align:center;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;position:relative;"><div style="transform:translateX(-50%) translateY(-50%) rotate(-90deg);transform-origin:center;position:absolute;left:50%;top:50%;width:100px;text-align:center;font-size:13px;font-weight:600;">JUN <?= $fiscalYear ?></div></th>
                <th style="height:120px;white-space:nowrap;vertical-align:bottom;padding:16px 12px;text-align:center;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;position:relative;"><div style="transform:translateX(-50%) translateY(-50%) rotate(-90deg);transform-origin:center;position:absolute;left:50%;top:50%;width:100px;text-align:center;font-size:13px;font-weight:600;">JUL <?= $fiscalYear ?></div></th>
                <th style="height:120px;white-space:nowrap;vertical-align:bottom;padding:16px 12px;text-align:center;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;position:relative;"><div style="transform:translateX(-50%) translateY(-50%) rotate(-90deg);transform-origin:center;position:absolute;left:50%;top:50%;width:100px;text-align:center;font-size:13px;font-weight:600;">AUG <?= $fiscalYear ?></div></th>
                <th style="height:120px;white-space:nowrap;vertical-align:bottom;padding:16px 12px;text-align:center;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;position:relative;"><div style="transform:translateX(-50%) translateY(-50%) rotate(-90deg);transform-origin:center;position:absolute;left:50%;top:50%;width:100px;text-align:center;font-size:13px;font-weight:600;">SEP <?= $fiscalYear ?></div></th>
                <th style="height:120px;white-space:nowrap;vertical-align:bottom;padding:16px 12px;text-align:center;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;position:relative;"><div style="transform:translateX(-50%) translateY(-50%) rotate(-90deg);transform-origin:center;position:absolute;left:50%;top:50%;width:100px;text-align:center;font-size:13px;font-weight:600;">OCT <?= $fiscalYear ?></div></th>
                <th style="height:120px;white-space:nowrap;vertical-align:bottom;padding:16px 12px;text-align:center;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;position:relative;"><div style="transform:translateX(-50%) translateY(-50%) rotate(-90deg);transform-origin:center;position:absolute;left:50%;top:50%;width:100px;text-align:center;font-size:13px;font-weight:600;">NOV <?= $fiscalYear ?></div></th>
                <th style="height:120px;white-space:nowrap;vertical-align:bottom;padding:16px 12px;text-align:center;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;position:relative;"><div style="transform:translateX(-50%) translateY(-50%) rotate(-90deg);transform-origin:center;position:absolute;left:50%;top:50%;width:100px;text-align:center;font-size:13px;font-weight:600;">DEC <?= $fiscalYear ?></div></th>
                <th style="height:120px;white-space:nowrap;vertical-align:bottom;padding:16px 12px;text-align:center;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;position:relative;"><div style="transform:translateX(-50%) translateY(-50%) rotate(-90deg);transform-origin:center;position:absolute;left:50%;top:50%;width:100px;text-align:center;font-size:13px;font-weight:600;">JAN <?= $fiscalYear + 1 ?></div></th>
                <th style="height:120px;white-space:nowrap;vertical-align:bottom;padding:16px 12px;text-align:center;font-weight:600;color:#2c3e50;border-right:1px solid #dee2e6;position:relative;"><div style="transform:translateX(-50%) translateY(-50%) rotate(-90deg);transform-origin:center;position:absolute;left:50%;top:50%;width:100px;text-align:center;font-size:13px;font-weight:600;">FEB <?= $fiscalYear + 1 ?></div></th>
                <th style="height:120px;white-space:nowrap;vertical-align:bottom;padding:16px 12px;text-align:center;font-weight:600;color:#2c3e50;position:relative;"><div style="transform:translateX(-50%) translateY(-50%) rotate(-90deg);transform-origin:center;position:absolute;left:50%;top:50%;width:100px;text-align:center;font-size:13px;font-weight:600;">MAR <?= $fiscalYear + 1 ?></div></th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($leaveData)): ?>
                <tr>
                  <td colspan="19" style="padding:20px;text-align:center;color:#7f8c8d;">
                    <i class="fas fa-info-circle"></i> No staff records found.
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($leaveData as $index => $staff): ?>
                  <tr class="staff-row" data-name="<?= strtolower(htmlspecialchars($staff['first_name'] . ' ' . $staff['sur_name'] . ' ' . ($staff['last_name'] ?? ''))) ?>" style="border-bottom:1px solid #dee2e6;">
                    <td style="padding:14px 12px;text-align:center;border-right:1px solid #dee2e6;"><?= $index + 1 ?></td>
                    <td style="padding:14px 12px;text-align:left;padding-left:15px;border-right:1px solid #dee2e6;"><?= htmlspecialchars($staff['first_name']) ?></td>
                    <td style="padding:14px 12px;text-align:left;padding-left:15px;border-right:1px solid #dee2e6;"><?= htmlspecialchars($staff['sur_name']) ?></td>
                    <td style="padding:14px 12px;text-align:center;border-right:1px solid #dee2e6;"><?= htmlspecialchars($staff['working_hours']) ?></td>
                    <td style="padding:14px 12px;text-align:center;border-right:1px solid #dee2e6;"><?= number_format($staff['total_holidays'], 2) ?></td>
                    <?php 
                    $months = ['apr-'.$fiscalYear, 'may-'.$fiscalYear, 'jun-'.$fiscalYear, 'jul-'.$fiscalYear, 'aug-'.$fiscalYear, 'sep-'.$fiscalYear, 'oct-'.$fiscalYear, 'nov-'.$fiscalYear, 'dec-'.$fiscalYear, 'jan-'.($fiscalYear+1), 'feb-'.($fiscalYear+1), 'mar-'.($fiscalYear+1)];
                    $totalUsed = 0;
                    $runningBalance = $staff['total_holidays']; // Start with total holidays
                    foreach ($months as $month): 
                      $hours = isset($leaveApplications[$staff['staff_id']][$month]) ? $leaveApplications[$staff['staff_id']][$month] : 0;
                      $totalUsed += $hours;
                      $runningBalance -= $hours; // Calculate running balance
                    ?>
                    <td class="month-cell" style="padding:14px 12px;text-align:center;border-right:1px solid #dee2e6;" 
                        data-taken="<?= number_format($hours, 1) ?>" 
                        data-balance="<?= number_format($runningBalance, 1) ?>">
                        <span class="taken-view"><?= number_format($hours, 1) ?></span>
                        <span class="balance-view" style="display:none;"><?= number_format($runningBalance, 1) ?></span>
                    </td>
                    <?php endforeach; ?>
                    <td style="padding:14px 12px;text-align:center;background-color:#fff3cd;font-weight:700;color:#856404;border-right:1px solid #dee2e6;"><?= number_format($staff['total_holidays'] - $totalUsed, 2) ?></td>
                    <?php $active = isset($staff['is_active']) ? intval($staff['is_active']) : 1; ?>
                    <td style="padding:14px 12px;text-align:center;">
                      <button style="background-color:#17a2b8;color:white;border:none;padding:6px 12px;border-radius:4px;cursor:pointer;font-weight:600;margin-right:5px;" onclick="openLeaveModal('<?= htmlspecialchars($staff['first_name']) ?>', '<?= htmlspecialchars($staff['sur_name']) ?>', <?= number_format($staff['total_holidays'] - $totalUsed, 2) ?>, <?= $staff['staff_id'] ?>)">Apply</button>
                      <button style="background-color:#28a745;color:white;border:none;padding:6px 12px;border-radius:4px;cursor:pointer;font-weight:600;margin-right:5px;" onclick="viewStaffLeaves(<?= $staff['staff_id'] ?>, '<?= htmlspecialchars($staff['first_name']) ?> <?= htmlspecialchars($staff['sur_name']) ?>')">View</button>
                      <button style="background-color:<?= $active ? '#dc3545' : '#6c757d' ?>;color:white;border:none;padding:6px 12px;border-radius:4px;cursor:pointer;font-weight:600;" data-staff-id="<?= $staff['staff_id'] ?>" onclick="toggleActive(<?= $staff['staff_id'] ?>, this)"><?= $active ? 'Deactivate' : 'Reactivate' ?></button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
        
        <div style="padding:20px;text-align:center;color:#6c757d;font-size:14px;border-top:1px solid #dee2e6;background-color:#f8f9fa;">
          <p>Report generated on: <?= date('jS F Y') ?> | For internal use only</p>
        </div>
      </div>
    </div>

    <!-- Leave Modal -->
    <div id="leaveModal" class="modal">
      <div class="panel">
        <h3>Apply for Leave</h3>
        <div style="background-color:#f8f9fa;padding:15px;border-radius:4px;margin-bottom:20px;">
          <p><strong>Employee:</strong> <span id="modalEmployeeName"></span></p>
          <p><strong>Available Balance:</strong> <span id="modalBalance"></span> hours</p>
        </div>
        <form id="leaveForm">
          <label>Select Month</label>
          <select class="form-control" id="leaveMonth" required>
            <option value="">-- Select Month --</option>
            <option value="apr-<?= $fiscalYear ?>">April <?= $fiscalYear ?></option>
            <option value="may-<?= $fiscalYear ?>">May <?= $fiscalYear ?></option>
            <option value="jun-<?= $fiscalYear ?>">June <?= $fiscalYear ?></option>
            <option value="jul-<?= $fiscalYear ?>">July <?= $fiscalYear ?></option>
            <option value="aug-<?= $fiscalYear ?>">August <?= $fiscalYear ?></option>
            <option value="sep-<?= $fiscalYear ?>">September <?= $fiscalYear ?></option>
            <option value="oct-<?= $fiscalYear ?>">October <?= $fiscalYear ?></option>
            <option value="nov-<?= $fiscalYear ?>">November <?= $fiscalYear ?></option>
            <option value="dec-<?= $fiscalYear ?>">December <?= $fiscalYear ?></option>
            <option value="jan-<?= $fiscalYear + 1 ?>">January <?= $fiscalYear + 1 ?></option>
            <option value="feb-<?= $fiscalYear + 1 ?>">February <?= $fiscalYear + 1 ?></option>
            <option value="mar-<?= $fiscalYear + 1 ?>">March <?= $fiscalYear + 1 ?></option>
          </select>
          
          <label>Leave Hours</label>
          <input type="number" class="form-control" id="leaveHours" min="1" max="224" step="0.5" placeholder="Enter hours" required>
          
          <label>Reason for Leave</label>
          <textarea class="form-control" id="leaveReason" rows="3" placeholder="Enter reason for leave..." required></textarea>
          
          <div class="row-right">
            <button type="button" id="closeLeaveModal" class="btn" style="background:#999;">Cancel</button>
            <button type="submit" class="btn">Submit Leave Request</button>
          </div>
        </form>
      </div>
    </div>



    <!-- View Leaves Modal -->
    <div id="viewLeavesModal" class="modal">
      <div class="panel" style="width:900px;">
        <h3>All Leave Applications</h3>
        <div id="leavesContent" style="max-height:500px;overflow-y:auto;">
          <!-- Leave applications will be loaded here -->
        </div>
        <div class="row-right" style="margin-top:20px;">
          <button type="button" id="closeLeavesModal" class="btn" style="background:#999;">Close</button>
        </div>
      </div>
    </div>

    <!-- Edit Leave Modal -->
    <div id="editLeaveModal" class="modal">
      <div class="panel" style="width:520px;">
        <h3>Edit Leave Application</h3>
        <form id="editLeaveForm">
          <input type="hidden" id="editLeaveId" name="leave_id">
          <label>Select Month</label>
          <select id="editLeaveMonth" name="leave_month" class="form-control" required>
            <option value="">-- Select Month --</option>
            <option value="apr-<?= $fiscalYear ?>">April <?= $fiscalYear ?></option>
            <option value="may-<?= $fiscalYear ?>">May <?= $fiscalYear ?></option>
            <option value="jun-<?= $fiscalYear ?>">June <?= $fiscalYear ?></option>
            <option value="jul-<?= $fiscalYear ?>">July <?= $fiscalYear ?></option>
            <option value="aug-<?= $fiscalYear ?>">August <?= $fiscalYear ?></option>
            <option value="sep-<?= $fiscalYear ?>">September <?= $fiscalYear ?></option>
            <option value="oct-<?= $fiscalYear ?>">October <?= $fiscalYear ?></option>
            <option value="nov-<?= $fiscalYear ?>">November <?= $fiscalYear ?></option>
            <option value="dec-<?= $fiscalYear ?>">December <?= $fiscalYear ?></option>
            <option value="jan-<?= $fiscalYear + 1 ?>">January <?= $fiscalYear + 1 ?></option>
            <option value="feb-<?= $fiscalYear + 1 ?>">February <?= $fiscalYear + 1 ?></option>
            <option value="mar-<?= $fiscalYear + 1 ?>">March <?= $fiscalYear + 1 ?></option>
          </select>

          <label>Leave Hours</label>
          <input type="number" id="editLeaveHours" name="leave_hours" class="form-control" min="0" step="0.5" required>

          <label>Reason</label>
          <textarea id="editLeaveReason" name="reason" class="form-control" rows="3" required></textarea>

          <div class="row-right" style="margin-top:12px;">
            <button type="button" id="closeEditLeave" class="btn" style="background:#999;">Cancel</button>
            <button type="submit" class="btn">Save Changes</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Archive Modal -->
    <div id="archiveModal" class="modal">
      <div class="panel" style="width:800px;">
        <h3>Archived Leave Data</h3>
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
          <label style="font-weight:600;">Select Fiscal Year:</label>
          <select id="archiveYearSelect" class="form-control" style="max-width:220px;"></select>
        </div>
        <div id="archiveContent" style="max-height:500px;overflow-y:auto;">
          <!-- Archive data will be loaded here -->
        </div>
        <div class="row-right" style="margin-top:20px;">
          <button type="button" id="closeArchiveModal" class="btn" style="background:#999;">Close</button>
        </div>
      </div>
    </div>

      <!-- Archive Detail Modal -->
      <div id="archiveDetailModal" class="modal">
        <div class="panel" style="width:520px;">
          <h3>Archived Record Details</h3>
          <div id="archiveDetailContent" style="max-height:400px;overflow-y:auto;">
            <!-- details inserted here -->
          </div>
          <div class="row-right" style="margin-top:12px;">
            <button type="button" id="closeArchiveDetail" class="btn" style="background:#999;">Close</button>
          </div>
        </div>
      </div>
  </main>
</div>

<script>

// View Leaves Modal functionality
const viewLeavesModal = document.getElementById('viewLeavesModal');
const closeLeavesBtn = document.getElementById('closeLeavesModal');

function viewStaffLeaves(staffId, staffName) {
  // track current viewed staff for refresh after edits
  currentViewedStaffId = staffId;
  currentViewedStaffName = staffName;
  viewLeavesModal.style.display = 'flex';
  document.querySelector('#viewLeavesModal h3').textContent = `Leave History - ${staffName}`;
  
  fetch(window.location.href + `?action=get_leaves&staff_id=${staffId}`)
    .then(response => response.json())
    .then(data => {
      let html = '';
      if (data.length === 0) {
        html = '<p style="text-align:center;color:#7f8c8d;">No leave applications found for this staff member.</p>';
      } else {
    html = '<table style="width:100%;border-collapse:collapse;"><thead><tr><th style="padding:10px;border:1px solid #dee2e6;background:#f8f9fa;">Month</th><th style="padding:10px;border:1px solid #dee2e6;background:#f8f9fa;">Hours</th><th style="padding:10px;border:1px solid #dee2e6;background:#f8f9fa;">Reason</th><th style="padding:10px;border:1px solid #dee2e6;background:#f8f9fa;">Applied Date</th><th style="padding:10px;border:1px solid #dee2e6;background:#f8f9fa;">Actions</th></tr></thead><tbody>';
            data.forEach(record => {
          const monthNames = {
            'apr': 'April', 'may': 'May', 'jun': 'June', 'jul': 'July',
            'aug': 'August', 'sep': 'September', 'oct': 'October', 'nov': 'November',
            'dec': 'December', 'jan': 'January', 'feb': 'February', 'mar': 'March'
          };
          const monthKey = record.leave_month.split('-')[0];
          const year = record.leave_month.split('-')[1];
          const monthDisplay = monthNames[monthKey] + ' ' + year;
          // Use encodeURIComponent to safely pass reason into the onclick attribute without breaking the HTML/JS
          html += `<tr><td style="padding:10px;border:1px solid #dee2e6;text-align:center;">${monthDisplay}</td><td style="padding:10px;border:1px solid #dee2e6;text-align:center;">${record.leave_hours}</td><td style="padding:10px;border:1px solid #dee2e6;">${record.reason}</td><td style="padding:10px;border:1px solid #dee2e6;text-align:center;">${new Date(record.applied_at).toLocaleDateString()}</td><td style="padding:10px;border:1px solid #dee2e6;text-align:center;"><button class="btn" style="background:#ffc107;margin-right:6px;" onclick="openEditLeaveModal(${staffId}, ${record.id}, '${record.leave_month}', ${record.leave_hours}, '${encodeURIComponent(record.reason)}')">Edit</button><button class="btn" style="background:#e74c3c;margin-left:6px;" onclick="deleteLeave(${record.id}, ${staffId})">Delete</button></td></tr>`;
        });
        html += '</tbody></table>';
      }
          document.getElementById('leavesContent').innerHTML = html;
    })
    .catch(error => {
      console.error('Leaves loading error:', error);
      document.getElementById('leavesContent').innerHTML = '<p style="color:#e74c3c;text-align:center;padding:20px;">Error loading leave data. Please try again.</p>';
    });
}

closeLeavesBtn.onclick = () => viewLeavesModal.style.display = 'none';

// Edit Leave modal handlers
const editLeaveModal = document.getElementById('editLeaveModal');
const closeEditLeaveBtn = document.getElementById('closeEditLeave');
let currentViewedStaffId = null;
let currentViewedStaffName = '';

function openEditLeaveModal(staffId, leaveId, leaveMonth, leaveHours, leaveReason) {
  currentViewedStaffId = staffId;
  document.getElementById('editLeaveId').value = leaveId;
  document.getElementById('editLeaveMonth').value = leaveMonth;
  document.getElementById('editLeaveHours').value = leaveHours;
  try {
    // reason is passed URL-encoded to avoid breaking the inline onclick attribute
    document.getElementById('editLeaveReason').value = typeof leaveReason === 'string' ? decodeURIComponent(leaveReason) : (leaveReason || '');
  } catch (err) {
    document.getElementById('editLeaveReason').value = leaveReason || '';
  }
  editLeaveModal.style.display = 'flex';
}

closeEditLeaveBtn.onclick = () => editLeaveModal.style.display = 'none';

// Handle edit form submit via AJAX
document.getElementById('editLeaveForm').addEventListener('submit', function(e) {
  e.preventDefault();
  const id = document.getElementById('editLeaveId').value;
  const month = document.getElementById('editLeaveMonth').value;
  const hours = document.getElementById('editLeaveHours').value;
  const reason = document.getElementById('editLeaveReason').value;

  const fd = new FormData();
  fd.append('update_leave', '1');
  fd.append('leave_id', id);
  fd.append('leave_month', month);
  fd.append('leave_hours', hours);
  fd.append('reason', reason);

  fetch(window.location.pathname, { method: 'POST', body: fd })
    .then(r => r.json())
    .then(j => {
      if (j && j.success) {
        showToast('✅ Saved', 'Leave record updated.', 'success');
        editLeaveModal.style.display = 'none';
        // refresh the view modal contents
        if (currentViewedStaffId) viewStaffLeaves(currentViewedStaffId, currentViewedStaffName || '');
      } else {
        showToast('❌ Error', 'Failed to update record.', 'error');
      }
    }).catch(err => {
      console.error(err);
      showToast('❌ Error', 'Network error while updating.', 'error');
    });
});

  // Delete a leave record (asks for confirmation then calls server)
  function deleteLeave(leaveId, staffId) {
    showConfirmModal(
      'Confirm Delete',
      'Are you sure you want to permanently delete this leave record? This action cannot be undone.',
      () => {
        const fd = new FormData();
        fd.append('delete_leave', '1');
        fd.append('leave_id', leaveId);

        fetch(window.location.pathname, { method: 'POST', body: fd })
          .then(r => r.json())
          .then(j => {
            if (j && j.success) {
              showToast('✅ Deleted', 'Leave record deleted.', 'success');
              // refresh the view modal contents
              if (currentViewedStaffId) viewStaffLeaves(currentViewedStaffId, currentViewedStaffName || '');
            } else {
              showToast('❌ Error', 'Failed to delete leave record.', 'error');
            }
          }).catch(err => {
            console.error(err);
            showToast('❌ Error', 'Network error while deleting.', 'error');
          });
      }
    );
  }

// Archive Modal functionality
const archiveModal = document.getElementById('archiveModal');
const viewArchiveBtn = document.getElementById('viewArchiveBtn');
const closeArchiveBtn = document.getElementById('closeArchiveModal');

viewArchiveBtn.onclick = (e) => {
  e.stopPropagation();
  archiveModal.style.display = 'flex';
  fetch(window.location.href + '?action=get_archive')
    .then(response => {
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      return response.text();
    })
    .then(text => {
      try {
        const data = JSON.parse(text);
        const archiveSelect = document.getElementById('archiveYearSelect');
        const content = document.getElementById('archiveContent');

        // Group data by fiscal_year
        const groupedData = {};
        data.forEach(record => {
          if (!groupedData[record.fiscal_year]) groupedData[record.fiscal_year] = [];
          groupedData[record.fiscal_year].push(record);
        });

        const years = Object.keys(groupedData).map(y => parseInt(y)).sort((a,b) => b - a);

        // Clear previous options
        archiveSelect.innerHTML = '';

        if (years.length === 0) {
          archiveSelect.style.display = 'none';
          content.innerHTML = '<p style="text-align:center;color:#7f8c8d;">No archived data found.</p>';
          return;
        }

        archiveSelect.style.display = '';

        // Populate select with fiscal years
        years.forEach(year => {
          const opt = document.createElement('option');
          opt.value = year;
          opt.textContent = `Fiscal Year ${year}-${year + 1}`;
          archiveSelect.appendChild(opt);
        });

        // Helper to render table for a year
        function renderYear(year) {
          const list = groupedData[year] || [];
          if (list.length === 0) {
            content.innerHTML = '<p style="text-align:center;color:#7f8c8d;">No records for the selected year.</p>';
            return;
          }
          let html = ``;
          html += '<table style="width:100%;border-collapse:collapse;margin-bottom:20px;">';
          html += '<thead><tr><th style="padding:8px;border:1px solid #dee2e6;background:#f8f9fa;">Name</th><th style="padding:8px;border:1px solid #dee2e6;background:#f8f9fa;">Working Hours</th><th style="padding:8px;border:1px solid #dee2e6;background:#f8f9fa;">Total Holidays</th><th style="padding:8px;border:1px solid #dee2e6;background:#f8f9fa;">Remaining Hours</th><th style="padding:8px;border:1px solid #dee2e6;background:#f8f9fa;">Archived Date</th><th style="padding:8px;border:1px solid #dee2e6;background:#f8f9fa;">Action</th></tr></thead><tbody>';
          list.forEach(record => {
            // compute used hours from monthly columns if present
            const monthKeys = ['april','may','june','july','august','september','october','november','december','january','february','march'];
            let used = 0;
            monthKeys.forEach(m => { if (record[m] !== undefined && record[m] !== null && record[m] !== '') used += parseFloat(record[m]) || 0; });
            const total = parseFloat(record.total_holidays) || 0;
            const remaining = total - used;
            html += `<tr data-archive-id="${record.id}"><td style="padding:8px;border:1px solid #dee2e6;">${record.first_name} ${record.sur_name}</td><td style="padding:8px;border:1px solid #dee2e6;text-align:center;">${record.working_hours}</td><td style="padding:8px;border:1px solid #dee2e6;text-align:center;">${parseFloat(total).toFixed(2)}</td><td style="padding:8px;border:1px solid #dee2e6;text-align:center;font-weight:700;">${remaining.toFixed(2)}</td><td style="padding:8px;border:1px solid #dee2e6;text-align:center;">${record.archived_at}</td><td style="padding:8px;border:1px solid #dee2e6;text-align:center;"><button class="btn view-archive-btn" data-id="${record.id}" style="background:#17a2b8;">View</button></td></tr>`;
          });
          html += '</tbody></table>';
          // Add export button for this fiscal year
          html = `<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                    <h4 style="margin:0;color:#2c3e50;">Fiscal Year ${year}-${year + 1}</h4>
                    <div><button id="exportArchiveYearBtn" class="btn" style="background:#28a745;color:#fff;">Export</button></div>
                  </div>` + html;
          content.innerHTML = html;
          // attach export handler
          const expBtn = document.getElementById('exportArchiveYearBtn');
          if (expBtn) expBtn.addEventListener('click', () => { window.location.href = window.location.pathname + `?action=export_archive&year=${year}`; });
        }

        // Render most recent year by default
        renderYear(years[0]);

        // Change handler
        archiveSelect.onchange = () => renderYear(parseInt(archiveSelect.value));
      } catch (parseError) {
        console.error('JSON parse error:', parseError);
        console.log('Response text:', text);
        document.getElementById('archiveContent').innerHTML = '<p style="color:#e74c3c;text-align:center;padding:20px;">Error loading archive data. Please try again.</p>';
      }
    })
    .catch(error => {
      console.error('Archive loading error:', error);
      document.getElementById('archiveContent').innerHTML = '<p style="color:#e74c3c;text-align:center;padding:20px;">Error loading archive data. Please try again.</p>';
    });
    // Delegate view button clicks in archiveContent
    document.getElementById('archiveContent').addEventListener('click', function(e){
      const btn = e.target.closest('.view-archive-btn');
      if (!btn) return;
      const id = btn.dataset.id;
      if (!id) return;
      fetch(window.location.href + `?action=get_archive_detail&id=${id}`)
        .then(r => r.json())
        .then(rec => {
          if (!rec || !rec.id) {
            showToast('Error', 'Archived record not found.', 'error');
            return;
          }
          // build detail html
          const content = document.getElementById('archiveDetailContent');
          let html = `<div style="margin-bottom:8px;"><strong>${rec.first_name} ${rec.sur_name} ${rec.last_name}</strong> — Fiscal Year ${rec.fiscal_year}-${parseInt(rec.fiscal_year)+1}</div>`;
          html += '<table style="width:100%;border-collapse:collapse;"><thead><tr><th style="padding:8px;border:1px solid #dee2e6;background:#f8f9fa;">Month</th><th style="padding:8px;border:1px solid #dee2e6;background:#f8f9fa;">Hours</th></tr></thead><tbody>';
          const months = ['april','may','june','july','august','september','october','november','december','january','february','march'];
          months.forEach(m => {
            const display = m.charAt(0).toUpperCase() + m.slice(1);
            const val = rec[m] !== undefined ? rec[m] : 0;
            html += `<tr><td style="padding:8px;border:1px solid #dee2e6;">${display}</td><td style="padding:8px;border:1px solid #dee2e6;text-align:center;">${parseFloat(val).toFixed(1)}</td></tr>`;
          });
          html += '</tbody></table>';
          // compute totals for used and remaining
          const monthKeys = ['april','may','june','july','august','september','october','november','december','january','february','march'];
          let usedSum = 0;
          monthKeys.forEach(m => { if (rec[m] !== undefined && rec[m] !== null && rec[m] !== '') usedSum += parseFloat(rec[m]) || 0; });
          const totalHols = parseFloat(rec.total_holidays) || 0;
          const remainingH = totalHols - usedSum;
          html += `<div style="margin-top:10px;padding:10px;background:#f8f9fa;border-radius:6px;display:flex;justify-content:space-between;gap:12px;"><div><strong>Total Used:</strong> ${usedSum.toFixed(2)} hours</div><div><strong>Remaining:</strong> ${remainingH.toFixed(2)} hours</div></div>`;
          content.innerHTML = html;
          document.getElementById('archiveDetailModal').style.display = 'flex';
        })
        .catch(err => { console.error(err); showToast('Error','Failed to load archived details','error'); });
    });

    document.getElementById('closeArchiveDetail').onclick = () => document.getElementById('archiveDetailModal').style.display = 'none';
};

closeArchiveBtn.onclick = () => archiveModal.style.display = 'none';

// Leave Modal functionality
const leaveModal = document.getElementById('leaveModal');
const closeLeaveBtn = document.getElementById('closeLeaveModal');
const leaveForm = document.getElementById('leaveForm');

function openLeaveModal(firstName, lastName, balance, staffId) {
  const nameElement = document.getElementById('modalEmployeeName');
  nameElement.textContent = firstName + ' ' + lastName;
  nameElement.dataset.staffId = staffId;
  document.getElementById('modalBalance').textContent = balance;
  leaveModal.style.display = 'flex';
}

function closeLeaveModal() {
  leaveModal.style.display = 'none';
  leaveForm.reset();
  document.getElementById('leaveReason').value = '';
}

closeLeaveBtn.onclick = closeLeaveModal;

// Search functionality
document.getElementById('searchInput').addEventListener('input', function() {
  const searchTerm = this.value.toLowerCase();
  const rows = document.querySelectorAll('.staff-row');
  
  rows.forEach(row => {
    const name = row.getAttribute('data-name');
    if (name.includes(searchTerm)) {
      row.style.display = '';
    } else {
      row.style.display = 'none';
    }
  });
});

// Mobile menu setup identical to staffAdd.php
function setupMobileMenu() {
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const sidebar = document.getElementById('sidebar');
    
    if (mobileMenuToggle && sidebar) {
        mobileMenuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 992 && 
                !sidebar.contains(e.target) && 
                e.target !== mobileMenuToggle && 
                !mobileMenuToggle.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        });
    }
}

// Initialize mobile menu
setupMobileMenu();

leaveForm.addEventListener('submit', function(e) {
  e.preventDefault();
  const staffId = document.getElementById('modalEmployeeName').dataset.staffId;
  const month = document.getElementById('leaveMonth').value;
  const hours = document.getElementById('leaveHours').value;
  const reason = document.getElementById('leaveReason').value;
  
  // Create hidden form to submit to PHP
  const form = document.createElement('form');
  form.method = 'POST';
  form.innerHTML = `
    <input type="hidden" name="apply_leave" value="1">
    <input type="hidden" name="staff_id" value="${staffId}">
    <input type="hidden" name="leave_month" value="${month}">
    <input type="hidden" name="leave_hours" value="${hours}">
    <input type="hidden" name="reason" value="${reason}">
  `;
  document.body.appendChild(form);
  form.submit();
});

// Toggle View functionality
let isBalanceView = false;
document.getElementById('toggleViewBtn').onclick = () => {
  const toggleBtn = document.getElementById('toggleViewBtn');
  const monthCells = document.querySelectorAll('.month-cell');
  
  if (isBalanceView) {
    // Switch to taken hours view
    monthCells.forEach(cell => {
      cell.querySelector('.taken-view').style.display = '';
      cell.querySelector('.balance-view').style.display = 'none';
    });
    toggleBtn.textContent = 'Show Balance View';
    toggleBtn.style.background = '#17a2b8';
    isBalanceView = false;
  } else {
    // Switch to balance view
    monthCells.forEach(cell => {
      cell.querySelector('.taken-view').style.display = 'none';
      cell.querySelector('.balance-view').style.display = '';
    });
    toggleBtn.textContent = 'Show Taken Hours';
    toggleBtn.style.background = '#28a745';
    isBalanceView = true;
  }
};

// Backup Year functionality
document.getElementById('backupYearBtn').onclick = () => {
  showConfirmModal(
    'Backup Current Year Data',
    'This will archive all current fiscal year data and start a new fiscal year. This action cannot be undone. Are you sure you want to continue?',
    () => {
      const form = document.createElement('form');
      form.method = 'POST';
      form.innerHTML = '<input type="hidden" name="backup_year" value="1">';
      document.body.appendChild(form);
      form.submit();
    }
  );
};

// Export button
document.getElementById('exportBtn').addEventListener('click', () => {
  // navigate to export action which returns CSV
  window.location.href = window.location.pathname + '?action=export';
});

// Toast notification function
function showToast(title, message, type = 'success') {
  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.innerHTML = `<div style="font-weight:600;margin-bottom:5px;">${title}</div><div style="font-size:14px;">${message}</div>`;
  document.body.appendChild(toast);
  
  setTimeout(() => toast.classList.add('show'), 100);
  setTimeout(() => {
    toast.classList.remove('show');
    setTimeout(() => document.body.removeChild(toast), 300);
  }, 4000);
}

// Toggle active/deactivated state for a staff member via AJAX
function toggleActive(staffId, btn) {
  const currentLabel = btn.textContent.trim();
  const wantActive = currentLabel.toLowerCase() === 'reactivate' ? 1 : 0; // if current says Reactivate, we want to set active=1
  const fd = new FormData();
  fd.append('deactivate_staff', '1');
  fd.append('staff_id', staffId);
  fd.append('set_active', wantActive);

  fetch(window.location.pathname, { method: 'POST', body: fd })
    .then(r => r.json())
    .then(j => {
      if (j && j.success) {
        // update UI
        const tr = btn.closest('tr');
        if (wantActive === 0) {
          // just deactivated
          btn.textContent = 'Reactivate';
          btn.style.backgroundColor = '#6c757d';
          if (tr) tr.style.opacity = '0.6';
        } else {
          btn.textContent = 'Deactivate';
          btn.style.backgroundColor = '#dc3545';
          if (tr) tr.style.opacity = '1';
        }
        showToast('✅ Updated', 'Staff activation status updated.', 'success');
      } else {
        showToast('❌ Error', 'Could not update activation status.', 'error');
      }
    }).catch(err => {
      console.error(err);
      showToast('❌ Error', 'Network or server error.', 'error');
    });
}

// Confirmation modal function
// Confirmation modal function (creates modal and attaches listeners)
function showConfirmModal(title, message, onConfirm) {
  const modal = document.createElement('div');
  modal.className = 'confirm-modal';

  const panel = document.createElement('div');
  panel.className = 'confirm-panel';

  const titleEl = document.createElement('div');
  titleEl.className = 'confirm-title';
  titleEl.textContent = title;

  const msgEl = document.createElement('div');
  msgEl.className = 'confirm-message';
  msgEl.textContent = message;

  const buttons = document.createElement('div');
  buttons.className = 'confirm-buttons';

  const cancelBtn = document.createElement('button');
  cancelBtn.className = 'btn';
  cancelBtn.style.background = '#6c757d';
  cancelBtn.textContent = 'Cancel';
  cancelBtn.addEventListener('click', () => document.body.removeChild(modal));

  const confirmBtn = document.createElement('button');
  confirmBtn.className = 'btn';
  confirmBtn.style.background = '#f39c12';
  confirmBtn.textContent = 'Confirm';
  confirmBtn.addEventListener('click', () => {
    // remove modal first, then call onConfirm
    if (document.body.contains(modal)) document.body.removeChild(modal);
    try { if (typeof onConfirm === 'function') onConfirm(); } catch (err) { console.error('Confirm action error:', err); }
  });

  buttons.appendChild(cancelBtn);
  buttons.appendChild(confirmBtn);

  panel.appendChild(titleEl);
  panel.appendChild(msgEl);
  panel.appendChild(buttons);
  modal.appendChild(panel);

  document.body.appendChild(modal);
}

window.onclick = e => { 
  if (e.target === leaveModal) closeLeaveModal();
  if (e.target === viewLeavesModal) viewLeavesModal.style.display = 'none';
  if (e.target === archiveModal) archiveModal.style.display = 'none';
};


</script>
</body>
</html>