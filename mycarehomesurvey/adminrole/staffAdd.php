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

// Keep DB connection open for potential POST handlers below
// $conn->close();

// --- Handle final multi-stage submission (AJAX or regular POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['final_submit'])) {
    // Create tables if missing
    $conn->query("CREATE TABLE IF NOT EXISTS staff_details (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(20),
        first_name VARCHAR(255),
        middle_name VARCHAR(255),
        surname VARCHAR(255),
        previous_surname VARCHAR(255),
        dob DATE,
        residential_postcode VARCHAR(100),
        email VARCHAR(255),
        mobile VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Note: per-stage tables (staff_stage2..staff_stage6_items) are created later when inserting

    // Collect stage1 fields
    $title = trim($_POST['title'] ?? '');
    $firstName = trim($_POST['firstName'] ?? '');
    $middleName = trim($_POST['middleName'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $previousSurname = trim($_POST['previousSurname'] ?? '');
    $dob = !empty($_POST['dob']) ? $_POST['dob'] : null;
    $residentialPostcode = trim($_POST['residentialPostcode'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');

    // Insert into staff_details with resilience: if columns are missing, try to add them
    $errors = [];

    // Helper: ensure expected columns exist on staff_details table
    $expectedCols = [
        'title' => "VARCHAR(20)",
        'first_name' => "VARCHAR(255)",
        'middle_name' => "VARCHAR(255)",
        'surname' => "VARCHAR(255)",
        'previous_surname' => "VARCHAR(255)",
        'dob' => "DATE",
        'residential_postcode' => "VARCHAR(100)",
        'email' => "VARCHAR(255)",
        'mobile' => "VARCHAR(50)"
    ];

    $existingCols = [];
    $colRes = $conn->query("SHOW COLUMNS FROM staff_details");
    if ($colRes) {
        while ($r = $colRes->fetch_assoc()) $existingCols[] = $r['Field'];
        $colRes->free();
    }

    // If table exists but is missing expected columns, try to ALTER and add them
    if (!empty($existingCols)) {
        foreach ($expectedCols as $c => $type) {
            if (!in_array($c, $existingCols)) {
                $alterSql = "ALTER TABLE staff_details ADD COLUMN `$c` $type NULL";
                if (!$conn->query($alterSql)) {
                    $errors[] = "Failed to add column $c: " . $conn->error;
                } else {
                    // record that we added it
                    $existingCols[] = $c;
                }
            }
        }
    }

    // Now attempt the insert (try at most twice)
    $insertSqlCols = '(title, first_name, middle_name, surname, previous_surname, dob, residential_postcode, email, mobile)';
    $insertSql = "INSERT INTO staff_details $insertSqlCols VALUES (?,?,?,?,?,?,?,?,?)";
    $attempt = 0;
    $maxAttempts = 2;
    $ok = false;
    $staffId = 0;
    while ($attempt < $maxAttempts) {
        $attempt++;
        $stmt = $conn->prepare($insertSql);
        if ($stmt) {
            $stmt->bind_param('sssssssss', $title, $firstName, $middleName, $surname, $previousSurname, $dob, $residentialPostcode, $email, $mobile);
            if ($stmt->execute()) {
                $ok = true;
                $staffId = $conn->insert_id;
                $stmt->close();
                break;
            } else {
                $errors[] = 'Insert staff_details failed: ' . $stmt->error;
                $stmt->close();
                // If error mentions unknown column, try to ensure columns again
                if ($attempt < $maxAttempts && stripos($stmt->error ?? '', 'unknown column') !== false) {
                    // attempt to add missing columns
                    foreach ($expectedCols as $c => $type) {
                        if (!in_array($c, $existingCols)) {
                            $conn->query("ALTER TABLE staff_details ADD COLUMN `$c` $type NULL");
                            $existingCols[] = $c;
                        }
                    }
                    continue;
                }
            }
        } else {
            $errors[] = 'Prepare failed for staff_details: ' . $conn->error;
            // If prepare failed because columns missing, try to add expected columns and retry
            if ($attempt < $maxAttempts) {
                foreach ($expectedCols as $c => $type) {
                    if (!in_array($c, $existingCols)) {
                        $conn->query("ALTER TABLE staff_details ADD COLUMN `$c` $type NULL");
                        $existingCols[] = $c;
                    }
                }
                continue;
            }
            break;
        }
    }

    // Prepare stage2/3/4 objects from POST
    $stage2 = [
        'employmentStart' => $_POST['employmentStart'] ?? '',
        'gender' => $_POST['gender'] ?? '',
        'paySchedule' => $_POST['paySchedule'] ?? '',
        'payAmount' => $_POST['payAmount'] ?? '',
        'payPeriod' => $_POST['payPeriod'] ?? '',
        'standardHours' => $_POST['standardHours'] ?? '',
        'payCategory' => $_POST['payCategory'] ?? ''
    ];

    $stage3 = [
        'accountName' => $_POST['accountName'] ?? '',
        'sortCode' => $_POST['sortCode'] ?? '',
        'accountNumber' => $_POST['accountNumber'] ?? '',
        'rollNumber' => $_POST['rollNumber'] ?? ''
    ];

    $stage4 = [
        'employeeStatement' => $_POST['employeeStatement'] ?? '',
        'taxCode' => $_POST['taxCode'] ?? '',
        'nin' => $_POST['nin'] ?? '',
        'niCategory' => $_POST['niCategory'] ?? ''
    ];

    // Stage 5 header/footer and stage 5/6 items: expect JSON blobs describing each checklist row; files are uploaded with keys file__<key>
    // Capture the visible stage 5 header fields (Employee Initials, Job Role, Start Date)
    $employeeInitials = trim($_POST['employeeInitials'] ?? '');
    $jobRole = trim($_POST['jobRole'] ?? '');
    $startDate = !empty($_POST['startDate']) ? $_POST['startDate'] : null;

    // Capture footer signature/confirmation fields
    $staffName = trim($_POST['staffName'] ?? '');
    $staffDesignation = trim($_POST['staffDesignation'] ?? '');
    $staffSignature = trim($_POST['staffSignature'] ?? '');
    $staffDate = !empty($_POST['staffDate']) ? $_POST['staffDate'] : null;
    $managerName = trim($_POST['managerName'] ?? '');
    $managerDesignation = trim($_POST['managerDesignation'] ?? '');
    $managerSignature = trim($_POST['managerSignature'] ?? '');
    $managerDate = !empty($_POST['managerDate']) ? $_POST['managerDate'] : null;

    $stage5_raw = isset($_POST['stage5']) ? json_decode($_POST['stage5'], true) : [];
    $stage6_raw = isset($_POST['stage6']) ? json_decode($_POST['stage6'], true) : [];

    // Function to process a stage array and move uploaded files where needed
    $uploadsBase = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'staff_files';
    if (!is_dir($uploadsBase)) @mkdir($uploadsBase, 0755, true);

    $processStage = function(array $raw) use (&$conn, $uploadsBase) {
        $out = [];
        foreach ($raw as $key => $info) {
            $have = !empty($info['have']) ? 1 : 0;
            $type = ($info['type'] ?? 'text');
            $text = isset($info['text']) ? trim($info['text']) : '';
            $value = null;
            // If type is file, expect $_FILES key file__{key}
            $fileKey = 'file__' . $key;
            if ($type === 'file' && isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === UPLOAD_ERR_OK) {
                $orig = basename($_FILES[$fileKey]['name']);
                $tmp = $_FILES[$fileKey]['tmp_name'];
                // create a temp location; actual staff_id will be prefixed later by caller
                $destDir = $uploadsBase . DIRECTORY_SEPARATOR . 'tmp_uploads';
                if (!is_dir($destDir)) @mkdir($destDir, 0755, true);
                $safe = time() . '_' . preg_replace('/[^A-Za-z0-9_.-]/', '_', $orig);
                $dest = $destDir . DIRECTORY_SEPARATOR . $safe;
                if (move_uploaded_file($tmp, $dest)) {
                    $value = $dest; // actual final move will be done by caller to staff-specific folder
                } else {
                    $value = null;
                }
            } else {
                // store text only
                $value = $text;
            }
            $out[$key] = ['have' => $have, 'type' => $type, 'value' => $value];
        }
        return $out;
    };

    $stage5_processed = $processStage(is_array($stage5_raw) ? $stage5_raw : []);
    $stage6_processed = $processStage(is_array($stage6_raw) ? $stage6_raw : []);

    // Move any tmp uploads into staff folder and replace paths with web-relative paths
    $finalizeUploads = function(&$processed, $staffId) use ($uploadsBase) {
        $staffDir = $uploadsBase . DIRECTORY_SEPARATOR . $staffId;
        if (!is_dir($staffDir)) @mkdir($staffDir, 0755, true);
        foreach ($processed as $k => &$info) {
            if ($info['type'] === 'file' && !empty($info['value']) && file_exists($info['value'])) {
                $src = $info['value'];
                $filename = basename($src);
                $dest = $staffDir . DIRECTORY_SEPARATOR . $filename;
                @rename($src, $dest);
                // store relative path for DB (unix-style)
                $info['value'] = 'uploads/staff_files/' . $staffId . '/' . $filename;
            }
        }
    };

    if ($staffId > 0) {
        // finalize file moves
        $finalizeUploads($stage5_processed, $staffId);
        $finalizeUploads($stage6_processed, $staffId);

        // Create separate tables for each stage if missing
        $conn->query("CREATE TABLE IF NOT EXISTS staff_stage2 (
            id INT AUTO_INCREMENT PRIMARY KEY,
            staff_id INT NOT NULL,
            employment_start VARCHAR(50),
            gender VARCHAR(20),
            pay_schedule VARCHAR(50),
            pay_amount VARCHAR(50),
            pay_period VARCHAR(50),
            standard_hours VARCHAR(50),
            pay_category VARCHAR(50),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (staff_id) REFERENCES staff_details(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $conn->query("CREATE TABLE IF NOT EXISTS staff_stage3 (
            id INT AUTO_INCREMENT PRIMARY KEY,
            staff_id INT NOT NULL,
            account_name VARCHAR(255),
            sort_code VARCHAR(50),
            account_number VARCHAR(100),
            roll_number VARCHAR(100),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (staff_id) REFERENCES staff_details(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $conn->query("CREATE TABLE IF NOT EXISTS staff_stage4 (
            id INT AUTO_INCREMENT PRIMARY KEY,
            staff_id INT NOT NULL,
            employee_statement VARCHAR(50),
            tax_code VARCHAR(50),
            nin VARCHAR(50),
            ni_category VARCHAR(10),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (staff_id) REFERENCES staff_details(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Table for stage5 summary fields (employee initials, roles, signatures, manager confirmation)
        $conn->query("CREATE TABLE IF NOT EXISTS staff_stage5 (
            id INT AUTO_INCREMENT PRIMARY KEY,
            staff_id INT NOT NULL,
            employee_initials VARCHAR(50),
            job_role VARCHAR(255),
            start_date DATE,
            staff_name VARCHAR(255),
            designation VARCHAR(255),
            signature VARCHAR(255),
            signature_date DATE,
            approver_name VARCHAR(255),
            approver_designation VARCHAR(255),
            approver_signature VARCHAR(255),
            approver_date DATE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (staff_id) REFERENCES staff_details(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $conn->query("CREATE TABLE IF NOT EXISTS staff_stage5_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            staff_id INT NOT NULL,
            item_key VARCHAR(255),
            have TINYINT(1) DEFAULT 0,
            type VARCHAR(10) DEFAULT 'text',
            value TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (staff_id) REFERENCES staff_details(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $conn->query("CREATE TABLE IF NOT EXISTS staff_stage6_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            staff_id INT NOT NULL,
            item_key VARCHAR(255),
            have TINYINT(1) DEFAULT 0,
            type VARCHAR(10) DEFAULT 'text',
            value TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (staff_id) REFERENCES staff_details(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Create staff_leave_summary table for holiday management
        $conn->query("CREATE TABLE IF NOT EXISTS staff_leave_summary (
            id INT AUTO_INCREMENT PRIMARY KEY,
            staff_id INT NOT NULL,
            first_name VARCHAR(255),
            sur_name VARCHAR(255),
            last_name VARCHAR(255),
            joining_date DATE,
            working_hours DECIMAL(5,2),
            total_holidays DECIMAL(6,2),
            is_active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (staff_id) REFERENCES staff_details(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $ok2 = true;

        // Insert stage2
        $stmt2 = $conn->prepare("INSERT INTO staff_stage2 (staff_id, employment_start, gender, pay_schedule, pay_amount, pay_period, standard_hours, pay_category) VALUES (?,?,?,?,?,?,?,?)");
        if ($stmt2) {
            $stmt2->bind_param('isssssss', $staffId, $stage2['employmentStart'], $stage2['gender'], $stage2['paySchedule'], $stage2['payAmount'], $stage2['payPeriod'], $stage2['standardHours'], $stage2['payCategory']);
            if (!$stmt2->execute()) { $ok2 = false; $errors[] = 'Insert staff_stage2 failed: ' . $stmt2->error; }
            $stmt2->close();
        } else { $ok2 = false; $errors[] = 'Prepare failed for staff_stage2: ' . $conn->error; }

        // Insert stage3
        $stmt3 = $conn->prepare("INSERT INTO staff_stage3 (staff_id, account_name, sort_code, account_number, roll_number) VALUES (?,?,?,?,?)");
        if ($stmt3) {
            $stmt3->bind_param('issss', $staffId, $stage3['accountName'], $stage3['sortCode'], $stage3['accountNumber'], $stage3['rollNumber']);
            if (!$stmt3->execute()) { $ok2 = false; $errors[] = 'Insert staff_stage3 failed: ' . $stmt3->error; }
            $stmt3->close();
        } else { $ok2 = false; $errors[] = 'Prepare failed for staff_stage3: ' . $conn->error; }

        // Insert stage4
        $stmt4 = $conn->prepare("INSERT INTO staff_stage4 (staff_id, employee_statement, tax_code, nin, ni_category) VALUES (?,?,?,?,?)");
        if ($stmt4) {
            $stmt4->bind_param('issss', $staffId, $stage4['employeeStatement'], $stage4['taxCode'], $stage4['nin'], $stage4['niCategory']);
            if (!$stmt4->execute()) { $ok2 = false; $errors[] = 'Insert staff_stage4 failed: ' . $stmt4->error; }
            $stmt4->close();
        } else { $ok2 = false; $errors[] = 'Prepare failed for staff_stage4: ' . $conn->error; }

        // Insert stage5 items
        // Insert stage5 summary row (header/footer signature fields)
        $stmt5_summary = $conn->prepare("INSERT INTO staff_stage5 (staff_id, employee_initials, job_role, start_date, staff_name, designation, signature, signature_date, approver_name, approver_designation, approver_signature, approver_date) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
        if ($stmt5_summary) {
            // normalize empty dates to NULL
            $sDate = !empty($startDate) ? $startDate : null;
            $stDate = !empty($staffDate) ? $staffDate : null;
            $mDate = !empty($managerDate) ? $managerDate : null;
            $stmt5_summary->bind_param('isssssssssss', $staffId, $employeeInitials, $jobRole, $sDate, $staffName, $staffDesignation, $staffSignature, $stDate, $managerName, $managerDesignation, $managerSignature, $mDate);
            if (!$stmt5_summary->execute()) { $ok2 = false; $errors[] = 'Insert staff_stage5 failed: ' . $stmt5_summary->error; }
            $stmt5_summary->close();
        } else { $ok2 = false; $errors[] = 'Prepare failed for staff_stage5: ' . $conn->error; }

        $stmt5 = $conn->prepare("INSERT INTO staff_stage5_items (staff_id, item_key, have, type, value) VALUES (?,?,?,?,?)");
        if ($stmt5) {
            foreach ($stage5_processed as $key => $info) {
                $have = !empty($info['have']) ? 1 : 0;
                $type = $info['type'] ?? 'text';
                $val = isset($info['value']) ? $info['value'] : null;
                $stmt5->bind_param('isiss', $staffId, $key, $have, $type, $val);
                if (!$stmt5->execute()) { $ok2 = false; $errors[] = "Insert staff_stage5_items failed for $key: " . $stmt5->error; }
            }
            $stmt5->close();
        } else { $ok2 = false; $errors[] = 'Prepare failed for staff_stage5_items: ' . $conn->error; }

        // Insert stage6 items
        $stmt6 = $conn->prepare("INSERT INTO staff_stage6_items (staff_id, item_key, have, type, value) VALUES (?,?,?,?,?)");
        if ($stmt6) {
            foreach ($stage6_processed as $key => $info) {
                $have = !empty($info['have']) ? 1 : 0;
                $type = $info['type'] ?? 'text';
                $val = isset($info['value']) ? $info['value'] : null;
                $stmt6->bind_param('isiss', $staffId, $key, $have, $type, $val);
                if (!$stmt6->execute()) { $ok2 = false; $errors[] = "Insert staff_stage6_items failed for $key: " . $stmt6->error; }
            }
            $stmt6->close();
        } else { $ok2 = false; $errors[] = 'Prepare failed for staff_stage6_items: ' . $conn->error; }

        // Insert into staff_leave_summary for holiday management
        if ($ok2) {
            // Calculate holiday information based on employment start date and standard hours
            $employmentStart = $stage2['employmentStart'];
            $standardHours = floatval($stage2['standardHours']);
            
            if (!empty($employmentStart) && $standardHours > 0) {
                try {
                    // Calculate fiscal year based holidays (matching JavaScript exactly)
                    $join = new DateTime($employmentStart);
                    $month = (int)$join->format('m');
                    $year = (int)$join->format('Y');
                    
                    // Calculate fiscal year end exactly like JavaScript
                    if ($month >= 4) {
                        $fyEnd = new DateTime(($year + 1) . '-03-31');
                    } else {
                        $fyEnd = new DateTime($year . '-03-31');
                    }
                    
                    // Calculate days remaining exactly like JavaScript
                    $timeDiff = $fyEnd->getTimestamp() - $join->getTimestamp();
                    $daysRemaining = max(1, floor($timeDiff / (24 * 60 * 60)) + 1);
                    if ($daysRemaining > 365) $daysRemaining = 365;
                    
                    // Special case: if joining on April 1st (start of fiscal year), give full year entitlement
                    if ($join->format('m-d') === '04-01') {
                        $daysRemaining = 365;
                    }
                    
                    // Calculate using exact same formula and rounding as frontend
                    $calculation = $standardHours * 5.6 * ($daysRemaining / 365);
                    $totalHolidays = round($calculation * 100) / 100;
                    
                    // Debug output - remove after fixing
                    error_log("PHP Debug: Start={$employmentStart}, Hours={$standardHours}, Days={$daysRemaining}, Calc={$calculation}, Final={$totalHolidays}");

                    // Check if staff already exists in leave summary (to prevent duplicates)
                    $checkStmt = $conn->prepare("SELECT COUNT(*) FROM staff_leave_summary WHERE staff_id = ?");
                    if ($checkStmt) {
                        $checkStmt->bind_param('i', $staffId);
                        $checkStmt->execute();
                        $checkStmt->bind_result($existsCount);
                        $checkStmt->fetch();
                        $checkStmt->close();

                        // Only insert if not already exists
                        if ($existsCount == 0) {
                            $stmtLeave = $conn->prepare("INSERT INTO staff_leave_summary 
                                (staff_id, first_name, sur_name, last_name, joining_date, working_hours, total_holidays) 
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
                            if ($stmtLeave) {
                                // Use middleName as last_name as specified in requirements  
                                $stmtLeave->bind_param('issssdd', $staffId, $firstName, $surname, $middleName, $employmentStart, $standardHours, $totalHolidays);
                                if (!$stmtLeave->execute()) {
                                    $ok2 = false;
                                    $errors[] = 'Insert staff_leave_summary failed: ' . $stmtLeave->error;
                                }
                                $stmtLeave->close();
                            } else {
                                $ok2 = false;
                                $errors[] = 'Prepare failed for staff_leave_summary: ' . $conn->error;
                            }
                        }
                    } else {
                        $ok2 = false;
                        $errors[] = 'Prepare failed for staff_leave_summary check: ' . $conn->error;
                    }
                } catch (Exception $e) {
                    $ok2 = false;
                    $errors[] = 'Holiday calculation failed: ' . $e->getMessage();
                }
            }
        }

    } else {
        $ok2 = false;
    }

    // Respond for AJAX (JSON) or regular POST
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) || isset($_POST['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode(['success' => ($ok && $ok2), 'staff_id' => $staffId, 'errors' => $errors]);
        exit;
    } else {
        // fallback: show a toast via inline script and continue rendering the page
        if ($ok && $ok2) {
            echo "<script>document.addEventListener('DOMContentLoaded', function(){ alert('Staff saved successfully (ID: ' + " . intval($staffId) . " + ')'); });</script>";
        } else {
            $errMsg = implode(' | ', $errors);
            echo "<script>document.addEventListener('DOMContentLoaded', function(){ alert('Failed to save staff: " . addslashes($errMsg) . "'); });</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Staff File Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Modern CSS Reset and Variables */
        :root {
            --primary: #3a86ff;
            --primary-light: #e6f0ff;
            --primary-dark: #2a5fc1;
            --secondary: #8338ec;
            --accent: #ff006e;
            --success: #06d6a0;
            --warning: #ffd166;
            --danger: #ef476f;
            --gray-50: #f8f9fa;
            --gray-100: #e9ecef;
            --gray-200: #dee2e6;
            --gray-300: #ced4da;
            --gray-400: #adb5bd;
            --gray-500: #6c757d;
            --gray-600: #495057;
            --gray-700: #343a40;
            --gray-800: #212529;
            --gray-900: #121416;
            --border-radius: 8px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.08);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1), 0 1px 3px rgba(0,0,0,0.08);
            --shadow-lg: 0 10px 15px rgba(0,0,0,0.1), 0 4px 6px rgba(0,0,0,0.05);
            --transition: all 0.3s ease;
            --font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-family);
            line-height: 1.6;
            color: var(--gray-800);
            background: #f4f6f9;
            margin: 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header Styles */
        .form-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border-radius: var(--border-radius);
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }

        .form-header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transform: translate(40%, -40%);
        }

        .form-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            transform: translate(-30%, 30%);
        }

        .top-title {
            font-size: 2.5rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 25px;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 1;
        }

        .meta-panel {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius);
            padding: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            z-index: 1;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .meta-label {
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255, 255, 255, 0.9);
        }

        .meta-input input {
            width: 100%;
            padding: 12px 15px;
            border: none;
            border-radius: var(--border-radius);
            background: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .meta-input input:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.5);
        }

        /* Wizard layout styles */
        .wizard {
            display: flex;
            flex-direction: column;
            gap: 18px;
            align-items: stretch;
            margin-top: 18px;
        }

        .wizard-sidebar {
            width: 100%;
            margin-bottom: 20px;
        }

        .steps { 
            list-style: none; 
            padding: 0; 
            margin: 0; 
            display: flex; 
            gap: 28px; 
            justify-content: center; 
            flex-wrap: wrap;
        }
        
        .step { 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            gap: 6px; 
            padding: 8px 6px; 
            color: #8b95a3; 
            cursor: pointer; 
            transition: var(--transition);
            position: relative;
        }
        
        .step::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            background: var(--primary);
            transition: var(--transition);
            border-radius: 2px;
        }
        
        .step:hover {
            color: var(--primary);
        }
        
        .step:hover::after {
            width: 30px;
        }
        
        .step.active { 
            color: var(--primary-dark); 
        }
        
        .step.active::after {
            width: 30px;
        }
        
        .step .step-number {
            width: 36px; 
            height: 36px; 
            border-radius: 50%; 
            display: inline-flex; 
            align-items: center; 
            justify-content: center; 
            border: 1px solid #e6eef6; 
            background: #fff; 
            color: #6c757d; 
            font-weight: 700;
            transition: var(--transition);
        }
        
        .step.active .step-number { 
            background: var(--primary); 
            color: #fff; 
            border-color: transparent; 
            box-shadow: var(--shadow-sm);
        }
        
        .step .step-label { 
            font-size: 0.85rem; 
            margin-top: 2px; 
            font-weight: 600;
            text-align: center;
        }

        .wizard-main { 
            flex: 1; 
        }
        
        .step-panel { 
            display: none; 
            background: #fff; 
            border-radius: var(--border-radius); 
            padding: 30px; 
            box-shadow: var(--shadow-md);
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .step-panel.active { 
            display: block; 
        }

        .panel-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
            gap: 20px; 
            margin-top: 20px; 
        }
        
        .panel-grid label { 
            display: block; 
            font-weight: 600; 
            color: var(--gray-700);
            margin-bottom: 8px;
        }
        
        .panel-grid input, 
        .panel-grid select { 
            width: 100%; 
            padding: 12px 15px; 
            border-radius: var(--border-radius); 
            border: 1px solid var(--gray-300);
            font-family: var(--font-family);
            font-size: 1rem;
            transition: var(--transition);
        }
        
        .panel-grid input:focus,
        .panel-grid select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(58, 134, 255, 0.2);
        }

        /* Dashboard sidebar & header styles identical to adash.php */
        .dashboard-container { 
            display: flex; 
            min-height: 100vh; 
        }
        
       .sidebar{width:240px;background:linear-gradient(to bottom,#2c3e50,#3498db);color:#fff;box-shadow:2px 0 10px rgba(0,0,0,0.1);transition:all 0.3s ease;z-index:100;}
        
        .sidebar-header{padding:20px;font-size:1.2rem;background:rgba(0,0,0,0.2);border-bottom:1px solid rgba(255,255,255,0.1);position:relative;}
.sidebar-header h2{margin:0;display:flex;align-items:center;gap:10px;font-weight:600;}
        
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
        
        .main-content { 
            flex: 1; 
            padding: 20px; 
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
            padding: 8px 15px;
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

        .panel-actions { 
            display: flex; 
            justify-content: space-between; 
            gap: 12px; 
            margin-top: 30px; 
        }
        
        .panel-actions .btn { 
            padding: 12px 24px; 
            border-radius: var(--border-radius); 
            border: 1px solid var(--gray-300); 
            background: #fff; 
            cursor: pointer; 
            font-family: var(--font-family);
            font-size: 1rem;
            font-weight: 600;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .panel-actions .btn:hover {
            background: var(--gray-50);
        }
        
        .panel-actions .btn.primary { 
            background: var(--primary); 
            color: #fff; 
            border-color: transparent; 
        }
        
        .panel-actions .btn.primary:hover {
            background: var(--primary-dark);
        }
        
        .panel-actions .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .panel-actions .btn:disabled:hover {
            background: #fff;
        }

        /* Step panel specific styles */
        .step-panel h2 {
            color: var(--gray-800);
            margin-bottom: 10px;
            font-size: 1.8rem;
        }
        
        .step-panel h3 {
            color: var(--gray-700);
            margin: 25px 0 15px;
            font-size: 1.3rem;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--gray-200);
        }
        
        .step-panel .muted {
            color: var(--gray-500);
            margin-bottom: 20px;
        }
        
        .step-panel .form-section {
            background: var(--gray-50);
            padding: 20px;
            border-radius: var(--border-radius);
            margin-bottom: 20px;
        }

        /* Table Styles */
        .checklist {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            margin-bottom: 30px;
        }

        .checklist thead th {
            background: var(--gray-800);
            color: white;
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
        }

        .checklist tbody tr {
            border-bottom: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .checklist tbody tr:hover {
            background-color: var(--gray-50);
        }

        .checklist tbody tr td {
            padding: 15px;
            vertical-align: middle;
        }

        .checklist tbody tr td:first-child {
            font-weight: 600;
            color: var(--gray-700);
            width: 50%;
        }

        .checkbox-col {
            width: 70px;
            text-align: center;
        }

        .checkbox {
            width: 20px;
            height: 20px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .notes-col {
            width: 40%;
        }

        /* Notes Controls */
        .notes-wrapper {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .notes-placeholder {
            min-height: 20px;
            padding: 5px;
            color: var(--gray-500);
            font-style: italic;
        }

        .notes-controls {
            display: none;
            flex-direction: column;
            gap: 10px;
        }

        .toggle-group {
            display: flex;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            width: 100%;
        }

        .toggle-btn {
            flex: 1;
            background: white;
            border: none;
            padding: 12px 15px;
            font-size: 0.9rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: var(--transition);
            font-weight: 500;
            color: var(--gray-700);
        }

        .toggle-btn:first-child {
            border-right: 1px solid var(--gray-200);
        }

        .toggle-btn:hover {
            background: var(--gray-100);
        }

        .toggle-btn.active {
            background: var(--primary);
            color: white;
        }

        .toggle-btn svg {
            width: 18px;
            height: 18px;
        }

        .input-text, .input-file {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--gray-300);
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .input-text:focus, .input-file:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .file-chooser {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            background: white;
            border-radius: var(--border-radius);
            padding: 12px 15px;
            border: 1px solid var(--gray-300);
            box-shadow: var(--shadow-sm);
        }

        .file-chooser .choose-btn {
            background: var(--gray-100);
            border: none;
            padding: 8px 15px;
            border-radius: var(--border-radius);
            font-weight: 600;
            color: var(--gray-700);
            cursor: pointer;
            transition: var(--transition);
        }

        .file-chooser .choose-btn:hover {
            background: var(--gray-200);
        }

        .file-chooser .file-name {
            color: var(--gray-600);
            font-size: 0.9rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            flex: 1;
        }

        .notes-filename {
            font-size: 0.85rem;
            color: var(--gray-500);
            margin-top: 5px;
        }

        /* Section Header */
        .section-header td {
            background: var(--gray-800);
            color: white;
            font-weight: 700;
            padding: 15px;
            font-size: 1.1rem;
            position: relative;
        }

        .section-header button {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--accent);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: var(--border-radius);
            font-size: 0.8rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .section-header button:hover {
            background: #e11573;
        }

        /* Footer Styles - Fixed positioning */
        .footer-hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow-lg);
            margin-top: 30px;
            width: 100%;
            clear: both;
        }

        .footer-inner {
            background: white;
            border-radius: var(--border-radius);
            padding: 25px;
            box-shadow: var(--shadow-sm);
        }

        .staff-row, .manager-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .footer-inner label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--gray-700);
        }

        .footer-inner input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--gray-300);
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .footer-inner input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .manager-title {
            background: linear-gradient(90deg, var(--secondary) 0%, #8a2be2 100%);
            color: white;
            padding: 18px 25px;
            margin: 25px 0;
            border-radius: var(--border-radius);
            text-align: center;
            font-weight: 700;
            font-size: 1.2rem;
            letter-spacing: 0.5px;
            box-shadow: var(--shadow-md);
        }

        /* Progress bar */
        .progress-container {
            width: 100%;
            height: 8px;
            background: var(--gray-200);
            border-radius: 4px;
            margin: 20px 0;
            overflow: hidden;
        }
        
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 4px;
            transition: width 0.5s ease;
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
            .meta-grid {
                grid-template-columns: 1fr;
            }
            
            .staff-row, .manager-row {
                grid-template-columns: 1fr;
            }
            
            .top-title {
                font-size: 1.8rem;
            }
            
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
            
            .checklist thead {
                display: none;
            }
            
            .checklist tbody tr {
                display: block;
                margin-bottom: 20px;
                border: 1px solid var(--gray-300);
                border-radius: var(--border-radius);
                padding: 15px;
            }
            
            .checklist tbody tr td {
                display: block;
                padding: 10px 0;
                border: none;
            }
            
            .checklist tbody tr td:first-child {
                font-size: 1.1rem;
                margin-bottom: 10px;
                padding-bottom: 10px;
                border-bottom: 1px solid var(--gray-200);
            }
            
            .checkbox-col {
                text-align: left;
                width: auto;
            }
            
            .steps {
                gap: 15px;
            }
            
            .step .step-label {
                font-size: 0.75rem;
            }
            
            .panel-grid {
                grid-template-columns: 1fr;
            }
            
            .step-panel {
                padding: 20px;
            }
            
            .main-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
        
        @media (max-width: 480px) {
            .steps {
                gap: 10px;
            }
            
            .step .step-label {
                display: none;
            }
            
            .panel-actions {
                flex-direction: column;
            }
            
            .panel-actions .btn {
                width: 100%;
                justify-content: center;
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
        /* Toast + spinner styles for submit feedback */
        .toast {
            position: fixed;
            right: 20px;
            bottom: 20px;
            background: #2ecc71;
            color: #fff;
            padding: 12px 16px;
            border-radius: 8px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.12);
            opacity: 0;
            transform: translateY(12px);
            transition: all 0.32s ease;
            z-index: 99999;
            font-weight: 600;
        }
        .toast.show { opacity: 1; transform: translateY(0); }
        .toast.error { background: #e74c3c; }
        .spinner {
            display: inline-block;
            width: 16px; height: 16px;
            border: 2px solid rgba(255,255,255,0.4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 8px;
            vertical-align: middle;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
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
                    <a href="staffAdd.php" class="staff-nav-link active">Add Employee</a>
                    <a href="leaveForm.php" class="staff-nav-link">Annual Leave</a>
                    <a href="viewEmp.php" class="staff-nav-link">Employees</a>
                    <a href="staffReport.php" class="staff-nav-link">Documents</a>
                </div>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin User</span>
                    <a href="../logout.php" class="logout-btn">Logout <i class="fas fa-sign-out-alt"></i></a>
                </div>
            </header>
            
            <div class="container">
        <!-- Progress bar -->
        <div class="progress-container">
            <div class="progress-bar" id="progressBar" style="width: 16.66%;"></div>
        </div>
        
        <!-- Step indicator -->
        <div class="wizard-sidebar">
            <ul class="steps">
                <li class="step active" data-step="1"><span class="step-number">1</span><span class="step-label">Basic details</span></li>
                <li class="step" data-step="2"><span class="step-number">2</span><span class="step-label">Employment details</span></li>
                <li class="step" data-step="3"><span class="step-number">3</span><span class="step-label">Banking details</span></li>
                <li class="step" data-step="4"><span class="step-number">4</span><span class="step-label">Tax &amp; NI</span></li>
                <li class="step" data-step="5"><span class="step-number">5</span><span class="step-label">Checklist</span></li>
                <li class="step" data-step="6"><span class="step-number">6</span><span class="step-label">Ongoing</span></li>
            </ul>
        </div>

        <div class="wizard">
            <div class="wizard-main">
                <!-- Step 1: Basic Details -->
                <div class="step-panel active" data-step="1">
                    <h2>Add a new employee</h2>
                    <p class="muted">Please enter the employee's details below.</p>

                    <div class="form-section">
                        <h3>Personal information</h3>
                        <div class="panel-grid">
                            <label>Title
                                <select id="title" aria-label="Title">
                                    <option value="">Select title</option>
                                    <option>Mr</option>
                                    <option>Mrs</option>
                                    <option>Miss</option>
                                    <option>Ms</option>
                                    <option>Dr</option>
                                </select>
                            </label>

                            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:12px; grid-column:1 / -1">
                                <label>First name<input type="text" id="firstName" placeholder="First name" /></label>
                                <label>Middle name<input type="text" id="middleName" placeholder="Middle name" /></label>
                                <label>Surname<input type="text" id="surname" placeholder="Surname" /></label>
                            </div>

                            <label style="grid-column:1 / -1">Previous surname<input type="text" id="previousSurname" placeholder="Previous surname (if any)" /></label>

                            <label style="grid-column:1 / -1">Date of birth
                                <input type="date" id="dob" style="width:100%;" />
                            </label>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Contact information</h3>
                        <div class="panel-grid">
                            <label style="grid-column:1 / -1">Residential postcode / town
                                <input 
                                    type="text"
                                    id="residentialPostcode"
                                    aria-label="Residential postcode"
                                    placeholder="Enter postcode"
                                >
                            </label>

                            

                            <label>Email address<input type="email" id="email" placeholder="email@example.com" /></label>
                            <label>Mobile phone<input type="tel" id="mobile" placeholder="Mobile phone" /></label>
                        </div>
                    </div>

                    <div class="panel-actions">
                        <button type="button" class="btn prev" disabled>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                            </svg>
                            Back
                        </button>
                        <button type="button" id="nextStep1" class="btn primary next" disabled>
                            Next
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                            </svg>
                        </button>
                    </div>
                </div>

            <!-- Step 2: Employment Details -->
            <div class="step-panel" data-step="2">
              <h2>Employment details</h2>
              <div class="panel-grid">
            
                <!-- Two-column layout: Start Date & Gender -->
                <div style="grid-column: 1 / -1; display: grid; grid-template-columns: 1fr 1fr; gap: 16px; width: 100%;">
                  <label style="display: flex; flex-direction: column; width: 100%;">
                    Start date
                    <input type="date" id="employmentStart" style="width: 100%;" />
                  </label>
            
                  <label style="display: flex; flex-direction: column; width: 100%;">
                    Gender
                    <select id="gender" style="width: 100%;">
                      <option value="">Select a gender</option>
                      <option>Male</option>
                      <option>Female</option>
                      <option>Other</option>
                    </select>
                  </label>
                </div>
            
                <!-- Pay Schedule + Primary Pay Category in same row -->
                <div style="grid-column: 1 / -1; display: grid; grid-template-columns: 1fr 1fr; gap: 16px; width: 100%; margin-top: 10px;">
                  <label style="display: flex; flex-direction: column;">
                    Pay Schedule
                    <select id="paySchedule" name="paySchedule"
                      style="margin-top: 6px; padding: 8px 10px; border: 1px solid #ccc; border-radius: 6px; width: 100%;">
                      <option value="">Select</option>
                      <option value="weekly">Weekly</option>
                      <option value="fortnightly">Fortnightly</option>
                      <option value="monthly">Monthly</option>
                    </select>
                  </label>
            
                  <label style="display: flex; flex-direction: column;">
                    Primary Pay Category
                    <select id="payCategory"
                      style="margin-top: 6px; padding: 8px 10px; border: 1px solid #ccc; border-radius: 6px; width: 100%;">
                      <option value="">Select a pay category</option>
                      <option value="salary">Salary</option>
                      <option value="hourly">Hourly</option>
                    </select>
                  </label>
                </div>
            
                <!-- Pay Rate Section -->
                <label style="grid-column: 1 / -1; display: block; width: 100%; margin-top: 10px;">
                  Pay rate
                  <div style="display: flex; align-items: center; gap: 8px; margin-top: 8px; flex-wrap: wrap;">
            
                    <!-- £ symbol -->
                    <div style="display: inline-flex; align-items: center; justify-content: center; padding: 8px 10px; border: 1px solid #e6eef6; border-radius: 6px; background: #fff; margin-right: 2px;">£</div>
            
                    <!-- Pay amount -->
                    <input type="number" step="0.01" min="0" id="payAmount" placeholder="0.00"
                      style="flex: 0 0 180px; padding: 8px 10px; border-radius: 6px; border: 1px solid #e6eef6; margin-right: 20px;" />
            
                    <!-- Pay period -->
                    <select id="payPeriod"
                      style="flex: 0 0 180px; padding: 8px 10px; border-radius: 6px; border: 1px solid #e6eef6; margin-right: 25px;">
                      <option value="per_annum">per annum</option>
                      <option value="per_month">per month</option>
                      <option value="per_week">per week</option>
                    </select>
            
                    <!-- Hours text -->
                    <div style="display: flex; align-items: center; gap: 6px; color: #666; flex-wrap: wrap;">
                      based on a standard
                      <input type="number" id="standardHours"
                        style="width: 70px; padding: 6px 8px; border-radius: 6px; border: 1px solid #e6eef6;" />
                      hour week
                    </div>
                  </div>
            
                  <div style="font-size: 0.85rem; color: #777; margin-top: 8px;">
                    This is the employee's usual base rate of pay, excluding loading, or penalties
                  </div>
                </label>

                <!-- Holiday Calculation Section -->
                <div style="grid-column: 1 / -1; background: #f8f9fa; border: 1px solid #e6eef6; border-radius: 8px; padding: 20px; margin-top: 20px;">
                  <h4 style="margin: 0 0 16px 0; color: #333; font-size: 1.1rem; font-weight: 600;">Holiday Entitlement</h4>
                  
                  <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div style="background: white; padding: 16px; border-radius: 6px; border: 1px solid #e6eef6;">
                      <label style="display: block; font-weight: 500; color: #555; margin-bottom: 8px;">Total Holidays (hours)</label>
                      <div id="totalHolidays" style="font-size: 1.5rem; font-weight: 700; color: #28a745; padding: 8px; background: #f8fff9; border-radius: 4px; text-align: center; border: 1px solid #d4edda;">
                        0.00
                      </div>
                    </div>
                    
                    <div style="background: white; padding: 16px; border-radius: 6px; border: 1px solid #e6eef6;">
                      <label style="display: block; font-weight: 500; color: #555; margin-bottom: 8px;">Days remaining in fiscal year</label>
                      <div id="daysRemaining" style="font-size: 1.5rem; font-weight: 700; color: #007bff; padding: 8px; background: #f0f8ff; border-radius: 4px; text-align: center; border: 1px solid #b8daff;">
                        --
                      </div>
                    </div>
                  </div>
                  
                  <div style="margin-top: 12px; padding: 12px; background: #fff3cd; border: 1px solid #ffeaa7; border-radius: 6px;">
                    <small style="color: #856404; font-size: 0.9rem;">
                      <strong>Calculation:</strong> Holiday entitlement is calculated as working hours × 5.6 × (days remaining in fiscal year / 365). 
                      Fiscal year runs from April 1st to March 31st.
                    </small>
                  </div>
                </div>
            
                <!-- Navigation Buttons -->
                <div class="panel-actions"
                     style="
                       grid-column: 1 / -1;
                       display: flex;
                       justify-content: space-between;
                       align-items: center;
                       margin-top: 20px;
                       width: 100%;
                     ">
                  
                  <button type="button" class="btn prev"
                          style="display: flex; align-items: center; gap: 6px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                      <path fill-rule="evenodd"
                        d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z" />
                    </svg>
                    Back
                  </button>
                
                  <button type="button" class="btn primary next"
                          style="display: flex; align-items: center; gap: 6px;">
                    Next
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                      <path fill-rule="evenodd"
                        d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z" />
                    </svg>
                  </button>
                
                </div>

              </div>
            </div>

                <!-- Step 3: Banking Details -->
                <div class="step-panel" data-step="3">
                    <h2>Bank details</h2>

                    <div style="background:#fff; border:1px solid #e6e9ec; border-radius:6px; padding:12px; box-shadow:0 1px 2px rgba(0,0,0,0.03);">
                        <table style="width:100%; border-collapse:collapse;">
                            <thead>
                                <tr>
                                    <th style="text-align:left; padding:10px; border-bottom:1px solid #eef2f5; width:40%;">Account Name</th>
                                    <th style="text-align:left; padding:10px; border-bottom:1px solid #eef2f5; padding-left: 47px; width:40%;">Sort Code - Account Number</th>
                                    <th style="text-align:left; padding:10px; border-bottom:1px solid #eef2f5; width:20%;">Role Number</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="padding:10px; vertical-align:middle;">
                                        <input type="text" id="accountName" placeholder="Account name" style="width:100%; padding:8px 10px; border:1px solid #e6eef6; border-radius:6px;" />
                                    </td>
                                    <td style="padding:10px; vertical-align:middle;">
                                        <div style="display:flex; gap:8px; align-items:center;">
                                            <input type="text" id="sortCode" placeholder="00-00-00" style="width:120px; padding:8px 10px; border:1px solid #e6eef6; border-radius:6px; text-align:center;" />
                                            <input type="text" id="accountNumber" placeholder="Account number" style="flex:1; padding:8px 10px; border:1px solid #e6eef6; border-radius:6px;" />
                                        </div>
                                    </td>
                                    <td style="padding:10px; vertical-align:middle;">
                                        <input type="text" id="rollNumber" placeholder="Roll number" style="width:100%; padding:8px 10px; border:1px solid #e6eef6; border-radius:6px;" />
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="panel-actions" style="margin-top:16px;">
                        <button type="button" class="btn prev">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                            </svg>
                            Back
                        </button>
                        <button type="button" class="btn primary next">
                            Next
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Step 4: Tax & NI -->
                <div class="step-panel" data-step="4">
                    <h2>National Insurance details</h2>
                    <div class="panel-grid">
                        <label style="grid-column:1 / 2">Employee statement
                            <select id="employeeStatement">
                                <option value="">Select an option</option>
                                <option value="A">Only job (started on or before 6th April)</option>
                                <option value="B">Only job (started after 6th April)</option>
                                <option value="C">More than one income</option>
                            </select>
                        </label>

                        
                        <label style="grid-column:1 / 2">Tax code
                            <input type="text" id="taxCode" placeholder="1257L" style="width:120px;" />
                        </label>

                        <label style="grid-column:1 / 2">National Insurance Number
                            <input type="text" id="nin" placeholder="e.g. AB123456C" />
                        </label>

                        <label style="grid-column:1 / -1">National Insurance category
                            <select id="niCategory">
                                <option value="A">Category A – Standard rate (Most employees)</option>
                                <option value="B">Category B – Reduced rate (Females only – married/widows)</option>
                                <option value="C">Category C – Pensioners (Employees over state pension age)</option>
                                <option value="H">Category H – Apprenticeships for U25</option>
                                <option value="J">Category J – Deferred rate (Employee has another job)</option>
                                <option value="M">Category M – Standard rate for U21</option>
                                <option value="V">Category V – Veteran</option>
                                <option value="X">Category X – No NI (U16 or exempt)</option>
                                <option value="Z">Category Z – Deferred rate for U21 (Employee has another job)</option>
                            </select>
                        </label>

                    </div>

                    <div class="panel-actions">
                        <button type="button" class="btn prev">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                            </svg>
                            Back
                        </button>
                        <button type="button" class="btn primary next">
                            Next
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Step 5: Checklist -->
                <div class="step-panel" data-step="5">
                    <header class="form-header">
                        <div class="top-title">STAFF FILE DETAILS</div>
                        <div class="meta-panel">
                            <div class="meta-grid">
                                <div>
                                    <div class="meta-label">Employee Initials</div>
                                    <div class="meta-input"><input type="text" id="employeeInitials" /></div>
                                </div>
                                <div>
                                    <div class="meta-label">Job Role</div>
                                    <div class="meta-input"><input type="text" id="jobRole" /></div>
                                </div>
                                <div>
                                    <div class="meta-label">Start Date</div>
                                    <div class="meta-input"><input type="date" id="startDate" /></div>
                                </div>
                            </div>
                        </div>
                    </header>
                    
                    <form id="staffForm">
                        <table class="checklist" id="checklistTable">
                            <thead>
                                <tr>
                                    <th>ESSENTIAL DOCUMENTATION</th>
                                    <th class="checkbox-col">Have</th>
                                    <th class="notes-col">NOTES</th>
                                </tr>
                            </thead>
                            <tbody>
                    <!-- All 20+ documentation items -->
                    <tr data-key="application_form">
                        <td>Application Form / CV (With all gaps in employment explored)</td>
                        <td class="checkbox-col"><input type="checkbox" name="application_form" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="interview_evidence">
                        <td>Interview Evidence (with scores)</td>
                        <td class="checkbox-col"><input type="checkbox" name="interview_evidence" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="person_spec">
                        <td>Person Specification</td>
                        <td class="checkbox-col"><input type="checkbox" name="person_spec" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="offer_letter">
                        <td>Offer Letter / Acceptance</td>
                        <td class="checkbox-col"><input type="checkbox" name="offer_letter" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="contract">
                        <td>Contract</td>
                        <td class="checkbox-col"><input type="checkbox" name="contract" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="cos">
                        <td>COS – If Applicable</td>
                        <td class="checkbox-col"><input type="checkbox" name="cos" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="visa_expiry">
                        <td>Visa Expiry</td>
                        <td class="checkbox-col"><input type="checkbox" name="visa_expiry" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="job_description">
                        <td>Job Description</td>
                        <td class="checkbox-col"><input type="checkbox" name="job_description" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="reference_1">
                        <td>Reference 1 (H&SC where possible)</td>
                        <td class="checkbox-col"><input type="checkbox" name="reference_1" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="reference_2">
                        <td>Reference 2</td>
                        <td class="checkbox-col"><input type="checkbox" name="reference_2" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="dbs_details">
                        <td>DBS Details Checked and Logged</td>
                        <td class="checkbox-col"><input type="checkbox" name="dbs_details" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="photo_id">
                        <td>Photo ID</td>
                        <td class="checkbox-col"><input type="checkbox" name="photo_id" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="bank_details">
                        <td>Bank Details</td>
                        <td class="checkbox-col"><input type="checkbox" name="bank_details" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="employee_shared_code">
                        <td>Employee Shared Code</td>
                        <td class="checkbox-col"><input type="checkbox" name="employee_shared_code" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="right_to_work">
                        <td>Right to Work Documents</td>
                        <td class="checkbox-col"><input type="checkbox" name="right_to_work" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="auto_enrolment">
                        <td>Auto Enrolment</td>
                        <td class="checkbox-col"><input type="checkbox" name="auto_enrolment" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="proof_of_address">
                        <td>Proof of Address</td>
                        <td class="checkbox-col"><input type="checkbox" name="proof_of_address" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="english_proficiency">
                        <td>English proficiency</td>
                        <td class="checkbox-col"><input type="checkbox" name="english_proficiency" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="driving_licence">
                        <td>Driving Licence, Car Insurance, MOT and Tax where required</td>
                        <td class="checkbox-col"><input type="checkbox" name="driving_licence" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="fit_to_work">
                        <td>Fit to Work/Health Declaration (and any Risk assessments)</td>
                        <td class="checkbox-col"><input type="checkbox" name="fit_to_work" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <!-- OTHER section header -->
                    <tr class="section-header">
                        <td colspan="3">OTHER</td>
                    </tr>

                    <!-- Other section rows -->
                    <tr data-key="new_start_form">
                        <td>New Start form / P45</td>
                        <td class="checkbox-col"><input type="checkbox" name="new_start_form" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="national_insurance">
                        <td>National Insurance Number</td>
                        <td class="checkbox-col"><input type="checkbox" name="national_insurance" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="induction_training">
                        <td>Induction Training Form</td>
                        <td class="checkbox-col"><input type="checkbox" name="induction_training" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="confidentiality">
                        <td>Staff Confidentiality Agreement</td>
                        <td class="checkbox-col"><input type="checkbox" name="confidentiality" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="wtd_opt_out">
                        <td>WTD Opt Out form</td>
                        <td class="checkbox-col"><input type="checkbox" name="wtd_opt_out" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="competency_signoff">
                        <td>Competency Sign off / Certificate</td>
                        <td class="checkbox-col"><input type="checkbox" name="competency_signoff" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>


                    <tr data-key="employee_handbook">
                        <td>Employee Handbook</td>
                        <td class="checkbox-col"><input type="checkbox" name="employee_handbook" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>



                </tbody>
                        </table>
                    </form>
                    
                    <div class="panel-actions">
                        <button type="button" class="btn prev">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                            </svg>
                            Back
                        </button>
                        <button type="button" class="btn primary next">
                            Next
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
                <!-- Step 6: Ongoing -->
                <div class="step-panel" data-step="6">
                    <form id="ongoingForm">
                        <table class="checklist" id="ongoingChecklist">
                            <thead>
                                <tr>
                                    <th>ONGOING / OTHER DOCUMENTATION</th>
                                    <th class="checkbox-col">Have</th>
                                    <th class="notes-col">NOTES</th>
                                </tr>
                            </thead>
                            <tbody>
                    <!-- Moved items from previous 'Other' section plus new items -->
                    <tr data-key="supervision_forms">
                        <td>Supervision Forms</td>
                        <td class="checkbox-col"><input type="checkbox" name="supervision_forms_ongoing" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="appraisal_form">
                        <td>Appraisal Form</td>
                        <td class="checkbox-col"><input type="checkbox" name="appraisal_form_ongoing" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="spot_check_forms">
                        <td>Spot Check Forms</td>
                        <td class="checkbox-col"><input type="checkbox" name="spot_check_forms_ongoing" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="training_certificates">
                        <td>Training Certificates</td>
                        <td class="checkbox-col"><input type="checkbox" name="training_certificates_ongoing" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="p60">
                        <td>P60</td>
                        <td class="checkbox-col"><input type="checkbox" name="p60" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="p45">
                        <td>P45</td>
                        <td class="checkbox-col"><input type="checkbox" name="p45" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                    <tr data-key="audit">
                        <td>Audit</td>
                        <td class="checkbox-col"><input type="checkbox" name="audit" class="checkbox" /></td>
                        <td class="notes-col">
                            <div class="notes-wrapper">
                                <div class="notes-placeholder"></div>
                                <div class="notes-controls">
                                    <div class="toggle-group">
                                        <button type="button" class="toggle-btn active">Text</button>
                                        <button type="button" class="toggle-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8 8m4-4l4 4"/>
                                            </svg>
                                            <span>File</span>
                                        </button>
                                    </div>
                                    <input type="text" class="input-text" placeholder="Enter notes..." />
                                    <input type="file" class="input-file" style="display: none;" />
                                    <div class="file-chooser" style="display: none;">
                                        <button type="button" class="choose-btn">Choose File</button>
                                        <div class="file-name">No file chosen</div>
                                    </div>
                                    <div class="notes-filename"></div>
                                </div>
                            </div>
                        </td>
                    </tr>

                                </tbody>
                        </table>
                    </form>

                    <div class="panel-actions">
                        <button type="button" class="btn prev">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/>
                            </svg>
                            Back
                        </button>
                        <button type="button" class="btn primary" id="submitForm">
                            Submit
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z"/>
                            </svg>
                        </button>
                    </div>
                </div>

            <!-- Footer: staff signature and manager confirmation -->
            <div class="footer-hero" id="formFooter" style="display: none;">
                <div class="footer-inner">
                    <div class="staff-row">
                        <div>
                            <label>Staff Name:<input type="text" id="staffName" /></label>
                        </div>
                        <div>
                            <label>Designation:<input type="text" id="staffDesignation" /></label>
                        </div>
                    </div>
                    <div class="staff-row">
                        <div>
                            <label>Signature:<input type="text" id="staffSignature" /></label>
                        </div>
                        <div>
                            <label>Date:<input type="date" id="staffDate" /></label>
                        </div>
                    </div>

                    <div class="manager-title">MANAGER CONFIRMATION</div>
                    <div class="manager-row">
                        <div>
                            <label>Name:<input type="text" id="managerName" /></label>
                        </div>
                        <div>
                            <label>Designation:<input type="text" id="managerDesignation" /></label>
                        </div>
                    </div>
                    <div class="manager-row">
                        <div>
                            <label>Signature:<input type="text" id="managerSignature" /></label>
                        </div>
                        <div>
                            <label>Date:<input type="date" id="managerDate" /></label>
                        </div>
                    </div>
                </div>
            </div>
            </div> <!-- close container -->
        </main>
    </div> <!-- close dashboard-container -->

    <script>
        // Mobile menu setup identical to adash.php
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

        document.addEventListener('DOMContentLoaded', function() {
            setupMobileMenu();
            const form = document.getElementById('staffForm');
            const progressBar = document.getElementById('progressBar');

            // Wizard step logic
            const steps = Array.from(document.querySelectorAll('.step'));
            const panels = Array.from(document.querySelectorAll('.step-panel'));
            let currentStep = 1;
            // Remember original position of step-5 actions so we can move/restore them
            let step5ActionsOriginalParent = null;
            let step5ActionsOriginalNext = null;
            let step5ActionsNode = document.querySelector('.step-panel[data-step="5"] .panel-actions');
            if (step5ActionsNode) {
                step5ActionsOriginalParent = step5ActionsNode.parentNode;
                step5ActionsOriginalNext = step5ActionsNode.nextSibling;
            }

            function showStep(n) {
                if (n < 1) n = 1;
                if (n > panels.length) n = panels.length;
                currentStep = n;
                
                // Update panels
                panels.forEach(p => p.classList.toggle('active', Number(p.dataset.step) === n));
                
                // Update steps
                steps.forEach(s => s.classList.toggle('active', Number(s.dataset.step) === n));
                
                // Update progress bar
                progressBar.style.width = `${(n / panels.length) * 100}%`;
                
                // Update button states
                updateButtonStates();

                // Show footer only on the last step
                try {
                    const footerEl = document.getElementById('formFooter');
                    if (footerEl) {
                        // show footer only for Step 5
                        footerEl.style.display = (currentStep === 5) ? 'block' : 'none';
                    }
                } catch (err) {
                    // no-op if footer not present
                }

                // Move Step-5 action bar after the footer when on the final step; restore otherwise
                try {
                    const actions = document.querySelector('.step-panel[data-step="5"] .panel-actions');
                    const footerEl = document.getElementById('formFooter');
                    if (actions) {
                        if (!step5ActionsOriginalParent) {
                            step5ActionsOriginalParent = actions.parentNode;
                            step5ActionsOriginalNext = actions.nextSibling;
                        }

                        if (currentStep === 5) {
                            // move the actions after the footer
                            if (footerEl && footerEl.parentNode) {
                                // avoid re-inserting if already after footer
                                if (actions.parentNode !== footerEl.parentNode || actions.previousSibling !== footerEl) {
                                    footerEl.parentNode.insertBefore(actions, footerEl.nextSibling);
                                }
                            } else {
                                if (actions.parentNode !== document.body) document.body.appendChild(actions);
                            }
                        } else {
                            // restore to original place
                            if (actions.parentNode !== step5ActionsOriginalParent) {
                                if (step5ActionsOriginalNext) step5ActionsOriginalParent.insertBefore(actions, step5ActionsOriginalNext);
                                else step5ActionsOriginalParent.appendChild(actions);
                            }
                        }
                    }
                } catch (err) {
                    // ignore
                }
            }

            function updateButtonStates() {
                // Hide all nav buttons by default to avoid duplicates
                document.querySelectorAll('.prev, .next').forEach(btn => {
                    btn.style.display = 'none';
                });

                // Enable/disable prev buttons based on step
                document.querySelectorAll('.prev').forEach(btn => {
                    btn.disabled = currentStep === 1;
                });

                // Show only the actions inside the currently active panel (prevents duplicate UI)
                const activeActions = document.querySelector('.step-panel.active .panel-actions');
                if (activeActions) {
                    const p = activeActions.querySelector('.prev');
                    const n = activeActions.querySelector('.next');
                    if (p) p.style.display = 'inline-flex';
                    if (n) n.style.display = 'inline-flex';
                } else {
                    // fallback: show the first prev/next if present
                    const firstPrev = document.querySelector('.prev');
                    const firstNext = document.querySelector('.next');
                    if (firstPrev) firstPrev.style.display = 'inline-flex';
                    if (firstNext) firstNext.style.display = 'inline-flex';
                }

                // Handle submit visibility on the final stage (6)
                const submitEl = document.querySelector('#submitForm');
                if (submitEl) {
                    if (currentStep === 6) {
                        // hide any visible next buttons and show submit
                        document.querySelectorAll('.next').forEach(btn => btn.style.display = 'none');
                        submitEl.style.display = 'inline-flex';
                    } else {
                        submitEl.style.display = 'none';
                    }
                }
            }

            // Handle clicks on steps
            steps.forEach(s => s.addEventListener('click', () => showStep(Number(s.dataset.step))));

            // Wire next/prev buttons
            document.addEventListener('click', function(e) {
                if (e.target.matches('.next') || e.target.closest('.next')) {
                    // If on step 1, validate required fields before proceeding
                    if (currentStep === 1) {
                        if (!isStep1Valid()) {
                            showToast('Please complete First name, Date of birth, Email and Mobile phone before continuing', 'error');
                            return;
                        }
                    }
                    showStep(currentStep + 1);
                }
                if (e.target.matches('.prev') || e.target.closest('.prev')) {
                    showStep(currentStep - 1);
                }
            });

            // Validation for Step 1: ensure first name, dob, email and mobile are present (and email looks valid)
            function isStep1Valid() {
                try {
                    const fn = (document.getElementById('firstName') || {}).value || '';
                    const dob = (document.getElementById('dob') || {}).value || '';
                    const email = (document.getElementById('email') || {}).value || '';
                    const mobile = (document.getElementById('mobile') || {}).value || '';
                    const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    return fn.trim() !== '' && dob.trim() !== '' && emailRe.test(email.trim()) && mobile.trim() !== '';
                } catch (e) { return false; }
            }

            function updateNextForStep1() {
                const btn = document.getElementById('nextStep1');
                if (!btn) return;
                if (isStep1Valid()) {
                    btn.disabled = false;
                    btn.classList.remove('disabled');
                } else {
                    btn.disabled = true;
                    btn.classList.add('disabled');
                }
            }

            // Wire input events on step 1 to enable/disable Next
            ['firstName','dob','email','mobile'].forEach(id => {
                const el = document.getElementById(id);
                if (el) {
                    el.addEventListener('input', updateNextForStep1);
                    el.addEventListener('change', updateNextForStep1);
                }
            });

            // Initialize next button state on load
            setTimeout(updateNextForStep1, 50);

            // Holiday calculation functions
            function calculateHolidays() {
                const startDateEl = document.getElementById('employmentStart');
                const standardHoursEl = document.getElementById('standardHours');
                const totalHolidaysEl = document.getElementById('totalHolidays');
                const daysRemainingEl = document.getElementById('daysRemaining');

                if (!startDateEl || !standardHoursEl || !totalHolidaysEl || !daysRemainingEl) return;

                const startDate = startDateEl.value;
                const standardHours = parseFloat(standardHoursEl.value) || 0;

                if (!startDate || standardHours <= 0) {
                    totalHolidaysEl.textContent = '0.00';
                    daysRemainingEl.textContent = '--';
                    return;
                }

                try {
                    // Parse start date
                    const join = new Date(startDate);
                    const month = join.getMonth() + 1; // getMonth() returns 0-11
                    const year = join.getFullYear();
                    
                    // Calculate fiscal year end (March 31st of next year if joining after March, otherwise same year)
                    const fiscalYearEnd = month >= 4 
                        ? new Date(year + 1, 2, 31) // March 31st of next year (month 2 = March, 0-indexed)
                        : new Date(year, 2, 31);    // March 31st of same year
                    
                    // Calculate days remaining in fiscal year (match PHP DateTime->diff exactly)
                    const timeDiff = fiscalYearEnd.getTime() - join.getTime();
                    let daysRemaining = Math.max(1, Math.floor(timeDiff / (1000 * 60 * 60 * 24)) + 1);
                    
                    // Cap at 365 days maximum
                    if (daysRemaining > 365) daysRemaining = 365;
                    
                    // Special case: if joining on April 1st (start of fiscal year), give full year entitlement
                    if (month === 4 && join.getDate() === 1) {
                        daysRemaining = 365;
                    }
                    
                    // Calculate total holidays: working_hours * 5.6 * (days_remaining / 365)
                    const calculation = standardHours * 5.6 * (daysRemaining / 365);
                    const totalHolidays = Math.round(calculation * 100) / 100;
                    
                    // Debug output - remove after fixing
                    console.log(`JS Debug: Start=${startDate}, Hours=${standardHours}, Days=${daysRemaining}, Calc=${calculation}, Final=${totalHolidays}`);
                    
                    // Update display
                    totalHolidaysEl.textContent = totalHolidays.toFixed(2);
                    daysRemainingEl.textContent = daysRemaining.toString();
                    
                } catch (error) {
                    console.error('Error calculating holidays:', error);
                    totalHolidaysEl.textContent = '0.00';
                    daysRemainingEl.textContent = '--';
                }
            }

            // Add event listeners for holiday calculation
            const employmentStartEl = document.getElementById('employmentStart');
            const standardHoursEl = document.getElementById('standardHours');
            
            if (employmentStartEl) {
                employmentStartEl.addEventListener('change', calculateHolidays);
                employmentStartEl.addEventListener('input', calculateHolidays);
            }
            
            if (standardHoursEl) {
                standardHoursEl.addEventListener('change', calculateHolidays);
                standardHoursEl.addEventListener('input', calculateHolidays);
            }

            // Small toast helper to show submit feedback
            function showToast(message, type = 'success') {
                try {
                    const t = document.createElement('div');
                    t.className = 'toast' + (type === 'error' ? ' error' : '');
                    if (type === 'success') {
                        t.innerHTML = '<span class="spinner"></span>' + message;
                    } else {
                        t.textContent = message;
                    }
                    document.body.appendChild(t);
                    // trigger animate
                    setTimeout(() => t.classList.add('show'), 10);
                    // remove after 4s
                    setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 350); }, 4000);
                } catch (e) {
                    // fallback
                    alert(message);
                }
            }

            // Handle form submission: collect all stages, files and send to server
            document.getElementById('submitForm').addEventListener('click', function() {
                const submitBtn = document.getElementById('submitForm');
                const originalBtnHTML = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner"></span> Submitting';

                // collect stage1 fields
                const fd = new FormData();
                fd.append('final_submit', '1');
                fd.append('ajax', '1');

                // Stage 1
                ['title','firstName','middleName','surname','previousSurname','dob','residentialPostcode','email','mobile'].forEach(id => {
                    const el = document.getElementById(id);
                    fd.append(id, el ? el.value : '');
                });

                // Stage 2
                ['employmentStart','gender','paySchedule','payAmount','payPeriod','standardHours','payCategory'].forEach(id => {
                    const el = document.getElementById(id);
                    fd.append(id, el ? el.value : '');
                });

                // Stage 3
                ['accountName','sortCode','accountNumber','rollNumber'].forEach(id => {
                    const el = document.getElementById(id);
                    fd.append(id, el ? el.value : '');
                });

                // Stage 4
                ['employeeStatement','taxCode','nin','niCategory'].forEach(id => {
                    const el = document.getElementById(id);
                    fd.append(id, el ? el.value : '');
                });

                // Stage 5 checklist
                const stage5 = {};
                const staffFormEl = document.getElementById('staffForm');
                if (staffFormEl) {
                    staffFormEl.querySelectorAll('[data-key]').forEach(row => {
                        const key = row.dataset.key;
                        const cb = row.querySelector('input[type="checkbox"]');
                        const have = cb && cb.checked ? 1 : 0;
                        const activeToggle = row.querySelector('.toggle-btn.active');
                        const typeStr = activeToggle ? activeToggle.textContent.trim().toLowerCase() : 'text';
                        const type = typeStr.includes('file') ? 'file' : 'text';
                        const textEl = row.querySelector('.input-text');
                        const fileEl = row.querySelector('.input-file');
                        const textVal = textEl ? textEl.value : '';
                        stage5[key] = { have: have, type: type, text: textVal };
                        if (type === 'file' && fileEl && fileEl.files && fileEl.files[0]) {
                            fd.append('file__' + key, fileEl.files[0]);
                        }
                    });
                }
                // Include the stage 5 header fields (Employee Initials / Job Role / Start Date)
                ['employeeInitials','jobRole','startDate'].forEach(id => {
                    const el = document.getElementById(id);
                    fd.append(id, el ? el.value : '');
                });

                // Include footer signature & confirmation fields (staff and manager)
                ['staffName','staffDesignation','staffSignature','staffDate','managerName','managerDesignation','managerSignature','managerDate'].forEach(id => {
                    const el = document.getElementById(id);
                    fd.append(id, el ? el.value : '');
                });

                fd.append('stage5', JSON.stringify(stage5));

                // Stage 6 checklist
                const stage6 = {};
                const ongoingFormEl = document.getElementById('ongoingForm');
                if (ongoingFormEl) {
                    ongoingFormEl.querySelectorAll('[data-key]').forEach(row => {
                        const key = row.dataset.key;
                        const cb = row.querySelector('input[type="checkbox"]');
                        const have = cb && cb.checked ? 1 : 0;
                        const activeToggle = row.querySelector('.toggle-btn.active');
                        const typeStr = activeToggle ? activeToggle.textContent.trim().toLowerCase() : 'text';
                        const type = typeStr.includes('file') ? 'file' : 'text';
                        const textEl = row.querySelector('.input-text');
                        const fileEl = row.querySelector('.input-file');
                        const textVal = textEl ? textEl.value : '';
                        stage6[key] = { have: have, type: type, text: textVal };
                        if (type === 'file' && fileEl && fileEl.files && fileEl.files[0]) {
                            fd.append('file__' + key, fileEl.files[0]);
                        }
                    });
                }
                fd.append('stage6', JSON.stringify(stage6));

                // Submit via fetch — robustly handle JSON or non-JSON responses
                fetch(window.location.pathname, { method: 'POST', body: fd })
                .then(async r => {
                    const txt = await r.text();
                    // Try to parse JSON; if it fails, show the raw text for debugging
                    try {
                        const j = JSON.parse(txt);
                        if (j && j.success) {
                            showToast('Staff saved successfully (ID: ' + j.staff_id + ')', 'success');
                            // allow toast to show briefly before reload
                            setTimeout(() => { window.location.reload(); }, 900);
                        } else {
                            const errMsg = (j && j.errors && j.errors.length) ? j.errors.join('\n') : 'Failed to save staff.';
                            showToast(errMsg, 'error');
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnHTML;
                        }
                    } catch (parseErr) {
                        console.error('Failed to parse response as JSON', parseErr);
                        console.error('Server response:', txt);
                        // Show a helpful error and restore button so developer can inspect server output
                        const short = txt ? (txt.length > 800 ? txt.slice(0,800) + '...' : txt) : 'Empty response from server';
                        showToast('Unexpected server response — check console (first 800 chars):\n' + short, 'error');
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = originalBtnHTML;
                    }
                })
                .catch(err => {
                    console.error(err);
                    showToast('Network error while saving.', 'error');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnHTML;
                });
            });

            // Notes controls functionality
            function setupNotesControls() {
                // Handle both step 5 and step 6 forms
                const allForms = [document.getElementById('staffForm'), document.getElementById('ongoingForm')];
                allForms.forEach(currentForm => {
                    if (!currentForm) return;
                    currentForm.querySelectorAll('[data-key]').forEach(row => {
                    const cb = row.querySelector('input[type=checkbox]');
                    const wrapper = row.querySelector('.notes-wrapper');
                    const placeholder = row.querySelector('.notes-placeholder');
                    const controls = row.querySelector('.notes-controls');
                    const toggleBtns = row.querySelectorAll('.toggle-btn');
                    const textInput = row.querySelector('.input-text');
                    const fileInput = row.querySelector('.input-file');
                    const fileChooser = row.querySelector('.file-chooser');
                    const fileName = row.querySelector('.file-name');
                    const notesFilename = row.querySelector('.notes-filename');

                    // Set initial state based on checkbox
                    function updateNotesVisibility() {
                        const isChecked = cb.checked;
                        
                        if (isChecked) {
                            placeholder.style.display = 'none';
                            controls.style.display = 'flex';
                        } else {
                            controls.style.display = 'none';
                            placeholder.style.display = 'block';
                            placeholder.textContent = '';
                        }
                    }

                    // Toggle between text and file input
                    function toggleInput(button, type) {
                        toggleBtns.forEach(btn => btn.classList.remove('active'));
                        button.classList.add('active');
                        
                        if (type === 'text') {
                            textInput.style.display = 'block';
                            fileChooser.style.display = 'none';
                            notesFilename.style.display = 'none';
                        } else {
                            textInput.style.display = 'none';
                            fileChooser.style.display = 'flex';
                            notesFilename.style.display = 'block';
                        }
                    }

                    // Initialize toggle buttons
                    toggleBtns.forEach(btn => {
                        btn.addEventListener('click', function() {
                            const type = this.textContent.trim().toLowerCase();
                            toggleInput(this, type);
                        });
                    });

                    // Handle file selection
                    if (fileInput) {
                        fileInput.addEventListener('change', function() {
                            const name = this.files && this.files[0] ? this.files[0].name : 'No file chosen';
                            fileName.textContent = name;
                            notesFilename.textContent = name;
                        });
                    }

                    // Trigger file input when choose button is clicked
                    if (fileChooser) {
                        const chooseBtn = fileChooser.querySelector('.choose-btn');
                        chooseBtn.addEventListener('click', function() {
                            fileInput.click();
                        });
                    }

                    // Update visibility when checkbox changes
                    cb.addEventListener('change', updateNotesVisibility);
                    
                    // Set initial state
                    updateNotesVisibility();
                    });
                });
            }

            // Initialize notes controls
            setupNotesControls();
            
            // Start on step 1
            showStep(1);
        });
    </script>
</body>
</html>