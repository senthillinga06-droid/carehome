<?php
session_start();

// Database configuration
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'carehome_management';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Database connection
try {
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8", $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Handle care home selection
if (isset($_POST['carehome_select']) && !empty($_POST['carehome_select'])) {
    $_SESSION['selected_home_id'] = (int)$_POST['carehome_select'];
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Get selected care home ID from session
$selectedHomeId = $_SESSION['selected_home_id'] ?? null;

// Fetch all care homes for dropdown
$careHomes = [];
try {
    $stmt = $pdo->query("SELECT id, name FROM homes");
    $careHomes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error fetching care homes: " . $e->getMessage();
}

// Get residents for selected care home
$residents = [];
if ($selectedHomeId) {
    try {
        $stmt = $pdo->prepare("SELECT id, first_name, last_name, room_number FROM residents WHERE home_id = ? ORDER BY first_name, last_name");
        $stmt->execute([$selectedHomeId]);
        $residents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = "Error fetching residents: " . $e->getMessage();
    }
}

// Handle report generation
$reportData = [];
$reportType = $_GET['report_type'] ?? '';
$timePeriod = $_GET['time_period'] ?? '';
$residentId = $_GET['resident_id'] ?? '';
$year = $_GET['year'] ?? date('Y');
$month = $_GET['month'] ?? date('m');
$week = $_GET['week'] ?? date('W');
$download = isset($_GET['download']) ? (int)$_GET['download'] : 0;
$format = $_GET['format'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($reportType)) {
    try {
        switch($reportType) {
            case 'yearly':
                $reportData = generateYearlyReport($pdo, $selectedHomeId, $residentId, $year);
                break;
            case 'monthly':
                $reportData = generateMonthlyReport($pdo, $selectedHomeId, $residentId, $year, $month);
                break;
            case 'weekly':
                $reportData = generateWeeklyReport($pdo, $selectedHomeId, $residentId, $year, $week);
                break;
            case 'resident':
                $reportData = generateResidentReport($pdo, $selectedHomeId, $residentId);
                break;
            case 'carehome':
                $reportData = generateCarehomeReport($pdo, $selectedHomeId);
                break;
            case 'all_homes':
                $reportData = generateAllHomesReport($pdo);
                break;
        }

        // Handle downloads
        if ($download === 1 && !empty($format)) {
            if ($format === 'csv') {
                header('Content-Type: text/csv; charset=utf-8');
                $filename = 'report_' . $reportType . '_' . date('Ymd_His') . '.csv';
                header('Content-Disposition: attachment; filename=' . $filename);
                $out = fopen('php://output', 'w');
                exportReportCsv($out, $reportData);
                fclose($out);
                exit();
            }
            // Other formats can be added here (e.g., excel)
        }
    } catch (Exception $e) {
        $error = "Error generating report: " . $e->getMessage();
    }
}

// Report generation functions
function generateYearlyReport($pdo, $homeId, $residentId, $year) {
    $report = [
        'type' => 'yearly',
        'year' => $year,
        'months' => [],
        'totals' => [
            'income' => 0,
            'expense' => 0,
            'drop' => 0,
            'net' => 0
        ]
    ];
    
    for ($month = 1; $month <= 12; $month++) {
        $monthData = getMonthlyData($pdo, $homeId, $residentId, $year, $month);
        $report['months'][$month] = $monthData;
        
        $report['totals']['income'] += $monthData['income'];
        $report['totals']['expense'] += $monthData['expense'];
        $report['totals']['drop'] += $monthData['drop'];
        $report['totals']['net'] += $monthData['net'];
    }
    
    return $report;
}

function generateMonthlyReport($pdo, $homeId, $residentId, $year, $month) {
    $report = [
        'type' => 'monthly',
        'year' => $year,
        'month' => $month,
        'weeks' => [],
        'totals' => getMonthlyData($pdo, $homeId, $residentId, $year, $month)
    ];
    
    // Get weekly breakdown
    $weeks = getWeeksInMonth($year, $month);
    foreach ($weeks as $week) {
        $weekData = getWeeklyData($pdo, $homeId, $residentId, $year, $week);
        $report['weeks'][$week] = $weekData;
    }
    
    return $report;
}

function generateWeeklyReport($pdo, $homeId, $residentId, $year, $week) {
    $report = [
        'type' => 'weekly',
        'year' => $year,
        'week' => $week,
        'days' => [],
        'totals' => getWeeklyData($pdo, $homeId, $residentId, $year, $week)
    ];
    
    // Get daily breakdown
    $dates = getDatesFromWeek($year, $week);
    foreach ($dates as $date) {
        $dayData = getDailyData($pdo, $homeId, $residentId, $date);
        $report['days'][$date] = $dayData;
    }
    
    return $report;
}

function generateResidentReport($pdo, $homeId, $residentId) {
    if (!$residentId) {
        throw new Exception("Resident ID is required for resident report");
    }
    
    $report = [
        'type' => 'resident',
        'resident' => getResidentDetails($pdo, $residentId),
        'transactions' => getResidentTransactions($pdo, $residentId),
        'totals' => getResidentTotals($pdo, $residentId)
    ];
    
    return $report;
}

function generateCarehomeReport($pdo, $homeId) {
    if (!$homeId) {
        throw new Exception("Care Home ID is required for carehome report");
    }
    
    $report = [
        'type' => 'carehome',
        'carehome' => getCarehomeDetails($pdo, $homeId),
        'residents' => getCarehomeResidentsSummary($pdo, $homeId),
        'totals' => getCarehomeTotals($pdo, $homeId)
    ];
    
    return $report;
}

function generateAllHomesReport($pdo) {
    $report = [
        'type' => 'all_homes',
        'carehomes' => [],
        'totals' => [
            'income' => 0,
            'expense' => 0,
            'drop' => 0,
            'net' => 0,
            'residents' => 0
        ]
    ];
    
    $stmt = $pdo->query("SELECT id, name FROM homes");
    $carehomes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($carehomes as $carehome) {
        $homeData = getCarehomeTotals($pdo, $carehome['id']);
        $residentsCount = getResidentsCount($pdo, $carehome['id']);
        
        $report['carehomes'][$carehome['id']] = [
            'name' => $carehome['name'],
            'totals' => $homeData,
            'residents_count' => $residentsCount
        ];
        
        $report['totals']['income'] += $homeData['income'];
        $report['totals']['expense'] += $homeData['expense'];
        $report['totals']['drop'] += $homeData['drop'];
        $report['totals']['net'] += $homeData['net'];
        $report['totals']['residents'] += $residentsCount;
    }
    
    return $report;
}

// Helper functions
function getMonthlyData($pdo, $homeId, $residentId, $year, $month) {
    $query = "SELECT 
                COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) as income,
                COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as expense,
                COALESCE(SUM(CASE WHEN type = 'drop' THEN amount ELSE 0 END), 0) as drop_amount
              FROM transactions 
              WHERE YEAR(created_at) = ? AND MONTH(created_at) = ?";
    
    $params = [$year, $month];
    
    if ($homeId) {
        $query .= " AND home_id = ?";
        $params[] = $homeId;
    }
    
    if ($residentId) {
        $query .= " AND resident_id = ?";
        $params[] = $residentId;
    }
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $net = $data['income'] - $data['expense'] - $data['drop_amount'];
    
    return [
        'income' => (float)$data['income'],
        'expense' => (float)$data['expense'],
        'drop' => (float)$data['drop_amount'],
        'net' => $net
    ];
}

function getWeeklyData($pdo, $homeId, $residentId, $year, $week) {
    $query = "SELECT 
                COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) as income,
                COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as expense,
                COALESCE(SUM(CASE WHEN type = 'drop' THEN amount ELSE 0 END), 0) as drop_amount
              FROM transactions 
              WHERE YEAR(created_at) = ? AND WEEK(created_at, 1) = ?";
    
    $params = [$year, $week];
    
    if ($homeId) {
        $query .= " AND home_id = ?";
        $params[] = $homeId;
    }
    
    if ($residentId) {
        $query .= " AND resident_id = ?";
        $params[] = $residentId;
    }
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $net = $data['income'] - $data['expense'] - $data['drop_amount'];
    
    return [
        'income' => (float)$data['income'],
        'expense' => (float)$data['expense'],
        'drop' => (float)$data['drop_amount'],
        'net' => $net
    ];
}

function getDailyData($pdo, $homeId, $residentId, $date) {
    $query = "SELECT 
                COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) as income,
                COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as expense,
                COALESCE(SUM(CASE WHEN type = 'drop' THEN amount ELSE 0 END), 0) as drop_amount
              FROM transactions 
              WHERE DATE(created_at) = ?";
    
    $params = [$date];
    
    if ($homeId) {
        $query .= " AND home_id = ?";
        $params[] = $homeId;
    }
    
    if ($residentId) {
        $query .= " AND resident_id = ?";
        $params[] = $residentId;
    }
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $net = $data['income'] - $data['expense'] - $data['drop_amount'];
    
    return [
        'income' => (float)$data['income'],
        'expense' => (float)$data['expense'],
        'drop' => (float)$data['drop_amount'],
        'net' => $net
    ];
}

function getResidentDetails($pdo, $residentId) {
    $stmt = $pdo->prepare("SELECT * FROM residents WHERE id = ?");
    $stmt->execute([$residentId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getResidentTransactions($pdo, $residentId) {
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE resident_id = ? ORDER BY created_at DESC");
    $stmt->execute([$residentId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getResidentTotals($pdo, $residentId) {
    $stmt = $pdo->prepare("SELECT 
                COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) as income,
                COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as expense,
                COALESCE(SUM(CASE WHEN type = 'drop' THEN amount ELSE 0 END), 0) as drop_amount
              FROM transactions 
              WHERE resident_id = ?");
    
    $stmt->execute([$residentId]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $net = $data['income'] - $data['expense'] - $data['drop_amount'];
    
    return [
        'income' => (float)$data['income'],
        'expense' => (float)$data['expense'],
        'drop' => (float)$data['drop_amount'],
        'net' => $net
    ];
}

function getCarehomeDetails($pdo, $homeId) {
    $stmt = $pdo->prepare("SELECT * FROM homes WHERE id = ?");
    $stmt->execute([$homeId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getCarehomeResidentsSummary($pdo, $homeId) {
    $stmt = $pdo->prepare("SELECT 
                r.id,
                r.first_name,
                r.last_name,
                r.room_number,
                COALESCE(SUM(CASE WHEN t.type = 'income' THEN t.amount ELSE 0 END), 0) as income,
                COALESCE(SUM(CASE WHEN t.type = 'expense' THEN t.amount ELSE 0 END), 0) as expense,
                COALESCE(SUM(CASE WHEN t.type = 'drop' THEN t.amount ELSE 0 END), 0) as drop_amount
              FROM residents r
              LEFT JOIN transactions t ON r.id = t.resident_id
              WHERE r.home_id = ?
              GROUP BY r.id, r.first_name, r.last_name, r.room_number");
    
    $stmt->execute([$homeId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getCarehomeTotals($pdo, $homeId) {
    $stmt = $pdo->prepare("SELECT 
                COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) as income,
                COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as expense,
                COALESCE(SUM(CASE WHEN type = 'drop' THEN amount ELSE 0 END), 0) as drop_amount
              FROM transactions 
              WHERE home_id = ?");
    
    $stmt->execute([$homeId]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $net = $data['income'] - $data['expense'] - $data['drop_amount'];
    
    return [
        'income' => (float)$data['income'],
        'expense' => (float)$data['expense'],
        'drop' => (float)$data['drop_amount'],
        'net' => $net
    ];
}

function getResidentsCount($pdo, $homeId) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM residents WHERE home_id = ?");
    $stmt->execute([$homeId]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
    return $data['count'];
}

// CSV export
function exportReportCsv($out, $report) {
    switch ($report['type']) {
        case 'yearly':
            fputcsv($out, ['Month', 'Income', 'Expenses', 'Drops', 'Net']);
            foreach ($report['months'] as $month => $data) {
                $monthName = date('F', mktime(0, 0, 0, $month, 1));
                fputcsv($out, [$monthName, $data['income'], $data['expense'], $data['drop'], $data['net']]);
            }
            fputcsv($out, ['Total', $report['totals']['income'], $report['totals']['expense'], $report['totals']['drop'], $report['totals']['net']]);
            break;
        case 'monthly':
            fputcsv($out, ['Week', 'Income', 'Expenses', 'Drops', 'Net']);
            foreach ($report['weeks'] as $week => $data) {
                fputcsv($out, [$week, $data['income'], $data['expense'], $data['drop'], $data['net']]);
            }
            fputcsv($out, ['Total', $report['totals']['income'], $report['totals']['expense'], $report['totals']['drop'], $report['totals']['net']]);
            break;
        case 'weekly':
            fputcsv($out, ['Date', 'Income', 'Expenses', 'Drops', 'Net']);
            foreach ($report['days'] as $date => $data) {
                fputcsv($out, [$date, $data['income'], $data['expense'], $data['drop'], $data['net']]);
            }
            fputcsv($out, ['Total', $report['totals']['income'], $report['totals']['expense'], $report['totals']['drop'], $report['totals']['net']]);
            break;
        case 'resident':
            fputcsv($out, ['Resident', $report['resident']['first_name'] . ' ' . $report['resident']['last_name']]);
            fputcsv($out, []);
            fputcsv($out, ['Date', 'Type', 'Description', 'Payment', 'Amount', 'Reference']);
            foreach ($report['transactions'] as $tx) {
                fputcsv($out, [$tx['created_at'], $tx['type'], $tx['description'], $tx['payment_method'], $tx['amount'], $tx['reference_no']]);
            }
            fputcsv($out, []);
            fputcsv($out, ['Totals', 'Income', $report['totals']['income'], 'Expense', $report['totals']['expense'], 'Drops', $report['totals']['drop'], 'Net', $report['totals']['net']]);
            break;
        case 'carehome':
            fputcsv($out, ['Resident', 'Room', 'Income', 'Expenses', 'Drops', 'Net']);
            foreach ($report['residents'] as $r) {
                $net = $r['income'] - $r['expense'] - $r['drop_amount'];
                fputcsv($out, [$r['first_name'] . ' ' . $r['last_name'], $r['room_number'], $r['income'], $r['expense'], $r['drop_amount'], $net]);
            }
            fputcsv($out, []);
            fputcsv($out, ['Totals', $report['totals']['income'], $report['totals']['expense'], $report['totals']['drop'], $report['totals']['net']]);
            break;
        case 'all_homes':
            fputcsv($out, ['Care Home', 'Residents', 'Income', 'Expenses', 'Drops', 'Net']);
            foreach ($report['carehomes'] as $home) {
                fputcsv($out, [$home['name'], $home['residents_count'], $home['totals']['income'], $home['totals']['expense'], $home['totals']['drop'], $home['totals']['net']]);
            }
            fputcsv($out, []);
            fputcsv($out, ['Grand Total', $report['totals']['residents'], $report['totals']['income'], $report['totals']['expense'], $report['totals']['drop'], $report['totals']['net']]);
            break;
    }
}

function getWeeksInMonth($year, $month) {
    $date = new DateTime("$year-$month-01");
    $weeks = [];
    
    while ($date->format('m') == $month) {
        $week = $date->format('W');
        if (!in_array($week, $weeks)) {
            $weeks[] = $week;
        }
        $date->modify('+1 day');
    }
    
    return $weeks;
}

function getDatesFromWeek($year, $week) {
    $dates = [];
    $date = new DateTime();
    $date->setISODate($year, $week);
    
    for ($i = 0; $i < 7; $i++) {
        $dates[] = $date->format('Y-m-d');
        $date->modify('+1 day');
    }
    
    return $dates;
}

// Get current year, month, and week for default values
$currentYear = date('Y');
$currentMonth = date('m');
$currentWeek = date('W');
$years = range($currentYear - 5, $currentYear);
$months = [
    1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
    5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
    9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - CareHome Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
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
            justify-content: center;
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

        /* Report Summary Cards */
        .report-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .summary-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.5rem;
            background: rgba(52, 152, 219, 0.2);
            color: #3498db;
        }

        .summary-content h3 {
            font-size: 1rem;
            color: #7f8c8d;
            margin-bottom: 5px;
        }

        .summary-number {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: #2c3e50;
        }

        .summary-card small {
            color: #95a5a6;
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
            min-width: 200px;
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

        /* Report controls */
        .report-controls {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .control-group {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 200px;
        }

        .control-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2c3e50;
        }

        .control-group select {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border 0.3s;
        }

        .control-group select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }

        /* Report preview */
        .report-preview {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            background: #f8f9fa;
        }

        .report-preview h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .preview-content {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .report-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .stat-item {
            background: white;
            padding: 15px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .stat-item i {
            color: #3498db;
            font-size: 1.2rem;
        }

        .resident-list-preview, .chart-preview, .operational-metrics {
            background: white;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .resident-list-preview h4, .chart-preview h4, .operational-metrics h4 {
            color: #2c3e50;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .resident-item {
            display: flex;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .resident-item:last-child {
            border-bottom: none;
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
            margin-right: 15px;
        }

        .resident-details {
            flex: 1;
        }

        .resident-details h5 {
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .resident-details p {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .resident-status {
            margin-left: 15px;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-badge.active {
            background: rgba(46, 204, 113, 0.2);
            color: #2ecc71;
        }

        .chart-container {
            height: 200px;
            margin: 20px 0;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .metric-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }

        .metric-item i {
            font-size: 1.5rem;
            color: #3498db;
        }

        .metric-item h5 {
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .metric-item p {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        /* Report actions */
        .report-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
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

        .btn-info {
            background: #9b59b6;
            color: white;
        }

        .btn-info:hover {
            background: #8e44ad;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .modal-header h3 {
            color: #2c3e50;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #7f8c8d;
        }

        .modal-body {
            margin-bottom: 20px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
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
            
            .report-controls {
                flex-direction: column;
            }
            
            .control-group {
                min-width: 100%;
            }
        }

        @media (max-width: 768px) {
            .report-summary {
                grid-template-columns: 1fr;
            }
            
            .sub-content-nav {
                flex-direction: column;
            }
            
            .sub-nav-btn {
                min-width: 100%;
            }
            
            .report-stats, .metrics-grid {
                grid-template-columns: 1fr;
            }
            
            .report-actions {
                flex-direction: column;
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
            
            .resident-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .resident-status {
                margin-left: 0;
            }
        }
    </style>
   <style>
        /* Add your existing CSS styles here */
        /* ... (keep all your existing CSS styles) ... */
        
        /* Additional styles for report display */
        .report-results {
            margin-top: 20px;
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .report-table th,
        .report-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        .report-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .financial-positive {
            color: #2ecc71;
            font-weight: 600;
        }
        
        .financial-negative {
            color: #e74c3c;
            font-weight: 600;
        }
        
        .report-section {
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        
        .report-section h4 {
            color: #2c3e50;
            margin-bottom: 15px;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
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
                    <a href="adash.php">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="menu-item">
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
                <li class="menu-item active">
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
                <h1><i class="fas fa-chart-bar"></i> Reports & Analytics</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin User</span>
                    <a href="../logout.php"><button type="submit" class="logout-btn">Logout <i class="fas fa-sign-out-alt"></i></button></a>
                </div>
            </header>

            <!-- Care Home Selector -->
            <div class="content-area" style="padding-top:0;">
                <div class="carehome-selector" style="background:#fff;border-radius:10px;box-shadow:0 2px 10px rgba(0,0,0,0.08);padding:16px 18px;margin:20px;margin-bottom:20px;">
                    <form method="post" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                        <label style="display:flex;align-items:center;gap:8px;font-weight:600;color:#2c3e50;">
                            <i class="fas fa-home"></i> Select Care Home:
                        </label>
                        <select name="carehome_select" id="carehomeSelector" style="padding:8px 12px;border:1px solid #ddd;border-radius:6px;min-width:200px;font-size:14px;" onchange="this.form.submit()">
                            <option value="">Choose a care home...</option>
                            <?php foreach ($careHomes as $home): ?>
                                <option value="<?php echo $home['id']; ?>" <?php echo $selectedHomeId == $home['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($home['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="button" id="btnRefreshData" class="btn" style="background:#27ae60;color:#fff;padding:8px 12px;border:none;border-radius:6px;cursor:pointer;display:flex;align-items:center;gap:6px;">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                    </form>
                </div>
            </div>

            <div class="content-area">
                <div class="page-header">
                    <h2>Comprehensive Reporting System</h2>
                    <p>Generate detailed reports and analytics for residents and carehome operations</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="message error">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <!-- Report Summary Cards -->
                <div class="report-summary">
                    <div class="summary-card">
                        <div class="summary-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="summary-content">
                            <h3>Total Care Homes</h3>
                            <p class="summary-number"><?php echo count($careHomes); ?></p>
                            <small>In System</small>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-icon">
                            <i class="fas fa-user-friends"></i>
                        </div>
                        <div class="summary-content">
                            <h3>Total Residents</h3>
                            <p class="summary-number">
                                <?php
                                $totalResidents = 0;
                                foreach ($careHomes as $home) {
                                    $totalResidents += getResidentsCount($pdo, $home['id']);
                                }
                                echo $totalResidents;
                                ?>
                            </p>
                            <small>Across All Homes</small>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="summary-content">
                            <h3>Reports Generated</h3>
                            <p class="summary-number">24</p>
                            <small>This Month</small>
                        </div>
                    </div>
                </div>

                <!-- Sub-content Navigation -->
                <div class="sub-content-nav">
                    <button class="sub-nav-btn active" data-target="time-reports">
                        <i class="fas fa-calendar"></i>
                        Time Period Reports
                    </button>
                    <button class="sub-nav-btn" data-target="category-reports">
                        <i class="fas fa-chart-pie"></i>
                        Category Reports
                    </button>
                </div>

                <!-- Time Period Reports -->
                <div id="time-reports" class="sub-content active">
                    <div class="sub-content-header">
                        <i class="fas fa-calendar"></i>
                        Time Period Reports
                    </div>
                    <div class="sub-content-body">
                        <div class="report-controls">
                            <div class="control-group">
                                <label for="timeReportType">
                                    <i class="fas fa-filter"></i>
                                    Report Type
                                </label>
                                <select id="timeReportType" name="report_type">
                                    <option value="yearly">Yearly Report</option>
                                    <option value="monthly">Monthly Report</option>
                                    <option value="weekly">Weekly Report</option>
                                </select>
                            </div>
                            <div class="control-group">
                                <label for="reportYear">
                                    <i class="fas fa-calendar"></i>
                                    Year
                                </label>
                                <select id="reportYear" name="year">
                                    <?php foreach ($years as $y): ?>
                                        <option value="<?php echo $y; ?>" <?php echo $y == $currentYear ? 'selected' : ''; ?>>
                                            <?php echo $y; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="control-group" id="monthGroup" style="display:none;">
                                <label for="reportMonth">
                                    <i class="fas fa-calendar-alt"></i>
                                    Month
                                </label>
                                <select id="reportMonth" name="month">
                                    <?php foreach ($months as $key => $month): ?>
                                        <option value="<?php echo $key; ?>" <?php echo $key == $currentMonth ? 'selected' : ''; ?>>
                                            <?php echo $month; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="control-group" id="weekGroup" style="display:none;">
                                <label for="reportWeek">
                                    <i class="fas fa-calendar-week"></i>
                                    Week
                                </label>
                                <select id="reportWeek" name="week">
                                    <?php for ($w = 1; $w <= 52; $w++): ?>
                                        <option value="<?php echo $w; ?>" <?php echo $w == $currentWeek ? 'selected' : ''; ?>>
                                            Week <?php echo $w; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="control-group">
                                <label for="timeResident">
                                    <i class="fas fa-user"></i>
                                    Resident (Optional)
                                </label>
                                <select id="timeResident" name="resident_id">
                                    <option value="">All Residents</option>
                                    <?php foreach ($residents as $resident): ?>
                                        <option value="<?php echo $resident['id']; ?>">
                                            <?php echo htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name'] . ' (Room ' . $resident['room_number'] . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="report-actions">
                            <select id="timeFormat" style="padding:8px 12px;border:1px solid #ddd;border-radius:6px;min-width:120px;">
                                <option value="csv">CSV</option>
                            </select>
                            <button class="btn btn-primary" onclick="generateTimeReport(true)">
                                <i class="fas fa-download"></i>
                                Generate Report
                            </button>
                            <button class="btn btn-secondary" onclick="previewTimeReport()">
                                <i class="fas fa-eye"></i>
                                Preview Report
                            </button>
                        </div>

                        <?php if (!empty($reportData) && in_array($reportType, ['yearly', 'monthly', 'weekly'])): ?>
                            <div class="report-results">
                                <h3>Report Results</h3>
                                <?php displayTimeReport($reportData); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Category Reports -->
                <div id="category-reports" class="sub-content">
                    <div class="sub-content-header">
                        <i class="fas fa-chart-pie"></i>
                        Category Reports
                    </div>
                    <div class="sub-content-body">
                        <div class="report-controls">
                            <div class="control-group">
                                <label for="categoryReportType">
                                    <i class="fas fa-filter"></i>
                                    Report Type
                                </label>
                                <select id="categoryReportType" name="report_type">
                                    <option value="resident">Resident-wise Report</option>
                                    <option value="carehome">Care Home Report</option>
                                    <option value="all_homes">All Care Homes Report</option>
                                </select>
                            </div>
                            <div class="control-group" id="categoryResidentGroup">
                                <label for="categoryResident">
                                    <i class="fas fa-user"></i>
                                    Select Resident
                                </label>
                                <select id="categoryResident" name="resident_id">
                                    <option value="">Choose Resident</option>
                                    <?php foreach ($residents as $resident): ?>
                                        <option value="<?php echo $resident['id']; ?>">
                                            <?php echo htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name'] . ' (Room ' . $resident['room_number'] . ')'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="report-actions">
                            <select id="categoryFormat" style="padding:8px 12px;border:1px solid #ddd;border-radius:6px;min-width:120px;">
                                <option value="csv">CSV</option>
                                <option value="pdf">PDF</option>
                                <option value="doc">DOC (Print Ready)</option>
                            </select>
                            <button class="btn btn-primary" onclick="generateCategoryReport(true)">
                                <i class="fas fa-download"></i>
                                Generate Report
                            </button>
                            <button class="btn btn-secondary" onclick="previewCategoryReport()">
                                <i class="fas fa-eye"></i>
                                Preview Report
                            </button>
                        </div>

                        <?php if (!empty($reportData) && in_array($reportType, ['resident', 'carehome', 'all_homes'])): ?>
                            <div class="report-results">
                                <h3>Report Results</h3>
                                <?php displayCategoryReport($reportData); ?>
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
        const timeReportType = document.getElementById('timeReportType');
        const monthGroup = document.getElementById('monthGroup');
        const weekGroup = document.getElementById('weekGroup');
        const categoryReportType = document.getElementById('categoryReportType');
        const categoryResidentGroup = document.getElementById('categoryResidentGroup');

        // Switch between sub-content sections
        subNavButtons.forEach(button => {
            button.addEventListener('click', () => {
                const targetId = button.getAttribute('data-target');
                
                subNavButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                
                subContents.forEach(content => {
                    content.classList.remove('active');
                    if (content.id === targetId) {
                        content.classList.add('active');
                    }
                });
            });
        });

        // Toggle month/week selectors based on report type
        timeReportType.addEventListener('change', function() {
            monthGroup.style.display = this.value === 'monthly' ? 'block' : 'none';
            weekGroup.style.display = this.value === 'weekly' ? 'block' : 'none';
        });

        // Toggle resident selector for category reports
        categoryReportType.addEventListener('change', function() {
            categoryResidentGroup.style.display = this.value === 'resident' ? 'block' : 'none';
        });

        // Initialize on load
        timeReportType.dispatchEvent(new Event('change'));
        categoryReportType.dispatchEvent(new Event('change'));

        // Report generation functions
        function generateTimeReport(download = false) {
            const reportType = document.getElementById('timeReportType').value;
            const year = document.getElementById('reportYear').value;
            const month = document.getElementById('reportMonth').value;
            const week = document.getElementById('reportWeek').value;
            const residentId = document.getElementById('timeResident').value;
            const format = document.getElementById('timeFormat').value;
            
            let url = `reports.php?report_type=${reportType}&year=${year}`;
            
            if (reportType === 'monthly') {
                url += `&month=${month}`;
            } else if (reportType === 'weekly') {
                url += `&week=${week}`;
            }
            
            if (residentId) {
                url += `&resident_id=${residentId}`;
            }
            if (download) {
                if (format === 'pdf') {
                    if (reportType === 'resident') { generateResidentPdf(); return; }
                    if (reportType === 'carehome') { generateCarehomePdf(); return; }
                }
                if (format === 'doc') {
                    if (reportType === 'resident') { generateResidentDoc(); return; }
                    if (reportType === 'carehome') { generateCarehomeDoc(); return; }
                }
                url += `&download=1&format=${format}`;
            }
            
            window.location.href = url;
        }

        function generateCategoryReport(download = false) {
            const reportType = document.getElementById('categoryReportType').value;
            const residentId = document.getElementById('categoryResident').value;
            const format = document.getElementById('categoryFormat').value;
            
            let url = `reports.php?report_type=${reportType}`;
            
            if (reportType === 'resident' && residentId) {
                url += `&resident_id=${residentId}`;
            }
            if (download) {
                url += `&download=1&format=${format}`;
            }
            
            window.location.href = url;
        }

        function previewTimeReport() {
            alert('Preview functionality would open a detailed preview window');
        }

        function previewCategoryReport() {
            alert('Preview functionality would open a detailed preview window');
        }

        // Generate Resident PDF (client-side) with header/footer
        function generateResidentPdf() {
            const residentSelect = document.getElementById('categoryResident');
            const residentId = residentSelect.value;
            if (!residentId) {
                alert('Please select a resident');
                return;
            }
            const selectedOption = residentSelect.options[residentSelect.selectedIndex].text;
            const carehomeName = document.querySelector('#carehomeSelector option:checked')?.text || '';

            const container = document.createElement('div');
            container.style.padding = '20px';
            container.innerHTML = `
                <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #ddd;padding-bottom:8px;margin-bottom:12px;">
                    <h1 style="font-size:20px;margin:0;">Resident Details</h1>
                    <span style="font-size:12px;color:#666;">CareHome Reports</span>
                </div>
                <h2 style="margin:0 0 10px 0;">Resident Details</h2>
                <p><strong>Name/Room:</strong> ${selectedOption}</p>
                <p><strong>Care Home:</strong> ${carehomeName}</p>
                <p><strong>Generated At:</strong> ${new Date().toLocaleString()}</p>
                <div style="border-top:1px solid #ddd;margin-top:12px;padding-top:6px;font-size:10px;color:#777;">Generated by CareHome System</div>
            `;

            const opt = {
                margin:       10,
                filename:     `resident_${residentId}_details.pdf`,
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2 },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };

            html2pdf().from(container).set(opt).save();
        }

        // Generate Carehome PDF with heading and residents table
        function generateCarehomePdf() {
            const carehomeName = document.querySelector('#carehomeSelector option:checked')?.text || '';
            const tableHtml = document.querySelector('#category-reports .report-results')?.innerHTML || '<p>No data to export. Please Preview first.</p>';
            const container = document.createElement('div');
            container.style.padding = '20px';
            container.innerHTML = `
                <div style=\"display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #ddd;padding-bottom:8px;margin-bottom:12px;\">\n
                    <h1 style=\"font-size:20px;margin:0;\">Care Home Report</h1>\n
                    <span style=\"font-size:12px;color:#666;\">CareHome Reports</span>\n
                </div>\n
                <h2 style=\"margin:0 0 10px 0;\">${carehomeName}</h2>\n
                ${tableHtml}\n
                <div style=\"border-top:1px solid #ddd;margin-top:12px;padding-top:6px;font-size:10px;color:#777;\">Generated at ${new Date().toLocaleString()}</div>
            `;
            const opt = { margin:10, filename:`carehome_report_${Date.now()}.pdf`, image:{type:'jpeg',quality:0.98}, html2canvas:{scale:2}, jsPDF:{unit:'mm',format:'a4',orientation:'portrait'} };
            html2pdf().from(container).set(opt).save();
        }

        // Generate simple DOC (Word-compatible) from HTML
        function downloadDocFromHtml(filename, htmlContent) {
            const header = '<html xmlns:o=\"urn:schemas-microsoft-com:office:office\" xmlns:w=\"urn:schemas-microsoft-com:office:word\" xmlns=\"http://www.w3.org/TR/REC-html40\"><head><meta charset=\"utf-8\"></head><body>';
            const footer = '</body></html>';
            const sourceHTML = header + htmlContent + footer;
            const blob = new Blob([sourceHTML], { type: 'application/msword' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = filename.endsWith('.doc') ? filename : filename + '.doc';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        }

        function generateResidentDoc() {
            const residentSelect = document.getElementById('categoryResident');
            const residentId = residentSelect.value;
            if (!residentId) { alert('Please select a resident'); return; }
            const selectedOption = residentSelect.options[residentSelect.selectedIndex].text;
            const carehomeName = document.querySelector('#carehomeSelector option:checked')?.text || '';
            const html = `
                <div style=\"border-bottom:1px solid #ddd;padding-bottom:8px;margin-bottom:12px;\"><h1 style=\"margin:0;\">Resident Details</h1></div>
                <p><strong>Name/Room:</strong> ${selectedOption}</p>
                <p><strong>Care Home:</strong> ${carehomeName}</p>
                <p><strong>Generated At:</strong> ${new Date().toLocaleString()}</p>
            `;
            downloadDocFromHtml(`resident_${residentId}_details.doc`, html);
        }

        function generateCarehomeDoc() {
            const carehomeName = document.querySelector('#carehomeSelector option:checked')?.text || '';
            const tableHtml = document.querySelector('#category-reports .report-results')?.innerHTML || '<p>No data to export. Please Preview first.</p>';
            const html = `
                <div style=\"border-bottom:1px solid #ddd;padding-bottom:8px;margin-bottom:12px;\"><h1 style=\"margin:0;\">Care Home Report</h1></div>
                <h2>${carehomeName}</h2>
                ${tableHtml}
                <div style=\"border-top:1px solid #ddd;margin-top:12px;padding-top:6px;font-size:10px;color:#777;\">Generated at ${new Date().toLocaleString()}</div>
            `;
            downloadDocFromHtml(`carehome_report_${Date.now()}.doc`, html);
        }

        // Refresh button
        document.getElementById('btnRefreshData').addEventListener('click', function() {
            location.reload();
        });
    </script>
</body>
</html>

<?php
// Report display functions
function displayTimeReport($reportData) {
    switch ($reportData['type']) {
        case 'yearly':
            displayYearlyReport($reportData);
            break;
        case 'monthly':
            displayMonthlyReport($reportData);
            break;
        case 'weekly':
            displayWeeklyReport($reportData);
            break;
    }
}

function displayCategoryReport($reportData) {
    switch ($reportData['type']) {
        case 'resident':
            displayResidentReport($reportData);
            break;
        case 'carehome':
            displayCarehomeReport($reportData);
            break;
        case 'all_homes':
            displayAllHomesReport($reportData);
            break;
    }
}

function displayYearlyReport($report) {
    echo '<div class="report-section">';
    echo '<h4>Yearly Financial Summary - ' . $report['year'] . '</h4>';
    
    echo '<table class="report-table">';
    echo '<thead><tr>
            <th>Month</th>
            <th>Income</th>
            <th>Expenses</th>
            <th>Drops</th>
            <th>Net Balance</th>
          </tr></thead>';
    echo '<tbody>';
    
    foreach ($report['months'] as $month => $data) {
        $monthName = date('F', mktime(0, 0, 0, $month, 1));
        $netClass = $data['net'] >= 0 ? 'financial-positive' : 'financial-negative';
        
        echo '<tr>
                <td>' . $monthName . '</td>
                <td>$' . number_format($data['income'], 2) . '</td>
                <td>$' . number_format($data['expense'], 2) . '</td>
                <td>$' . number_format($data['drop'], 2) . '</td>
                <td class="' . $netClass . '">$' . number_format($data['net'], 2) . '</td>
              </tr>';
    }
    
    $totalNetClass = $report['totals']['net'] >= 0 ? 'financial-positive' : 'financial-negative';
    echo '<tr style="background:#f8f9fa; font-weight:bold;">
            <td>Total</td>
            <td>$' . number_format($report['totals']['income'], 2) . '</td>
            <td>$' . number_format($report['totals']['expense'], 2) . '</td>
            <td>$' . number_format($report['totals']['drop'], 2) . '</td>
            <td class="' . $totalNetClass . '">$' . number_format($report['totals']['net'], 2) . '</td>
          </tr>';
    
    echo '</tbody></table>';
    echo '</div>';
}

function displayMonthlyReport($report) {
    echo '<div class="report-section">';
    echo '<h4>Monthly Financial Summary - ' . date('F Y', mktime(0, 0, 0, $report['month'], 1, $report['year'])) . '</h4>';
    
    echo '<table class="report-table">';
    echo '<thead><tr>
            <th>Week</th>
            <th>Income</th>
            <th>Expenses</th>
            <th>Drops</th>
            <th>Net Balance</th>
          </tr></thead>';
    echo '<tbody>';
    
    foreach ($report['weeks'] as $week => $data) {
        $netClass = $data['net'] >= 0 ? 'financial-positive' : 'financial-negative';
        
        echo '<tr>
                <td>Week ' . $week . '</td>
                <td>$' . number_format($data['income'], 2) . '</td>
                <td>$' . number_format($data['expense'], 2) . '</td>
                <td>$' . number_format($data['drop'], 2) . '</td>
                <td class="' . $netClass . '">$' . number_format($data['net'], 2) . '</td>
              </tr>';
    }
    
    $totalNetClass = $report['totals']['net'] >= 0 ? 'financial-positive' : 'financial-negative';
    echo '<tr style="background:#f8f9fa; font-weight:bold;">
            <td>Total</td>
            <td>$' . number_format($report['totals']['income'], 2) . '</td>
            <td>$' . number_format($report['totals']['expense'], 2) . '</td>
            <td>$' . number_format($report['totals']['drop'], 2) . '</td>
            <td class="' . $totalNetClass . '">$' . number_format($report['totals']['net'], 2) . '</td>
          </tr>';
    
    echo '</tbody></table>';
    echo '</div>';
}

function displayWeeklyReport($report) {
    echo '<div class="report-section">';
    echo '<h4>Weekly Financial Summary - Week ' . $report['week'] . ' of ' . $report['year'] . '</h4>';
    
    echo '<table class="report-table">';
    echo '<thead><tr>
            <th>Date</th>
            <th>Income</th>
            <th>Expenses</th>
            <th>Drops</th>
            <th>Net Balance</th>
          </tr></thead>';
    echo '<tbody>';
    
    foreach ($report['days'] as $date => $data) {
        $netClass = $data['net'] >= 0 ? 'financial-positive' : 'financial-negative';
        
        echo '<tr>
                <td>' . date('M j, Y', strtotime($date)) . '</td>
                <td>$' . number_format($data['income'], 2) . '</td>
                <td>$' . number_format($data['expense'], 2) . '</td>
                <td>$' . number_format($data['drop'], 2) . '</td>
                <td class="' . $netClass . '">$' . number_format($data['net'], 2) . '</td>
              </tr>';
    }
    
    $totalNetClass = $report['totals']['net'] >= 0 ? 'financial-positive' : 'financial-negative';
    echo '<tr style="background:#f8f9fa; font-weight:bold;">
            <td>Total</td>
            <td>$' . number_format($report['totals']['income'], 2) . '</td>
            <td>$' . number_format($report['totals']['expense'], 2) . '</td>
            <td>$' . number_format($report['totals']['drop'], 2) . '</td>
            <td class="' . $totalNetClass . '">$' . number_format($report['totals']['net'], 2) . '</td>
          </tr>';
    
    echo '</tbody></table>';
    echo '</div>';
}

function displayResidentReport($report) {
    $resident = $report['resident'];
    
    echo '<div class="report-section">';
    echo '<h4>Resident Financial Report - ' . htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']) . '</h4>';
    
    echo '<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px;">';
    echo '<div style="background:#e8f4fd; padding:15px; border-radius:5px;">
            <h5>Resident Details</h5>
            <p><strong>Room:</strong> ' . htmlspecialchars($resident['room_number']) . '</p>
            <p><strong>Admission Date:</strong> ' . htmlspecialchars($resident['admission_date']) . '</p>
            <p><strong>NHS Number:</strong> ' . htmlspecialchars($resident['nhs_number']) . '</p>
          </div>';
    echo '</div>';
    
    echo '<table class="report-table">';
    echo '<thead><tr>
            <th>Transaction Date</th>
            <th>Type</th>
            <th>Description</th>
            <th>Payment Method</th>
            <th>Amount</th>
            <th>Reference</th>
          </tr></thead>';
    echo '<tbody>';
    
    foreach ($report['transactions'] as $transaction) {
        $amountClass = $transaction['type'] === 'income' ? 'financial-positive' : 'financial-negative';
        $amountPrefix = $transaction['type'] === 'income' ? '+' : '-';
        
        echo '<tr>
                <td>' . date('M j, Y H:i', strtotime($transaction['created_at'])) . '</td>
                <td>' . ucfirst($transaction['type']) . '</td>
                <td>' . htmlspecialchars($transaction['description']) . '</td>
                <td>' . ucfirst($transaction['payment_method']) . '</td>
                <td class="' . $amountClass . '">' . $amountPrefix . '$' . number_format($transaction['amount'], 2) . '</td>
                <td>' . htmlspecialchars($transaction['reference_no']) . '</td>
              </tr>';
    }
    
    echo '</tbody></table>';
    
    $netClass = $report['totals']['net'] >= 0 ? 'financial-positive' : 'financial-negative';
    echo '<div style="background:#f8f9fa; padding:15px; border-radius:5px; margin-top:20px;">
            <h5>Financial Summary</h5>
            <p><strong>Total Income:</strong> $' . number_format($report['totals']['income'], 2) . '</p>
            <p><strong>Total Expenses:</strong> $' . number_format($report['totals']['expense'], 2) . '</p>
            <p><strong>Total Drops:</strong> $' . number_format($report['totals']['drop'], 2) . '</p>
            <p><strong>Net Balance:</strong> <span class="' . $netClass . '">$' . number_format($report['totals']['net'], 2) . '</span></p>
          </div>';
    
    echo '</div>';
}

function displayCarehomeReport($report) {
    $carehome = $report['carehome'];
    
    echo '<div class="report-section">';
    echo '<h4>Care Home Report - ' . htmlspecialchars($carehome['name']) . '</h4>';
    
    echo '<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 20px;">';
    echo '<div style="background:#e8f4fd; padding:15px; border-radius:5px;">
            <h5>Care Home Details</h5>
            <p><strong>Address:</strong> ' . htmlspecialchars($carehome['address']) . '</p>
            <p><strong>Total Rooms:</strong> ' . $carehome['total_rooms'] . '</p>
            <p><strong>Current Residents:</strong> ' . $carehome['residents'] . '</p>
          </div>';
    echo '</div>';
    
    echo '<h5>Residents Financial Summary</h5>';
    echo '<table class="report-table">';
    echo '<thead><tr>
            <th>Resident</th>
            <th>Room</th>
            <th>Income</th>
            <th>Expenses</th>
            <th>Drops</th>
            <th>Net Balance</th>
          </tr></thead>';
    echo '<tbody>';
    
    foreach ($report['residents'] as $resident) {
        $net = $resident['income'] - $resident['expense'] - $resident['drop_amount'];
        $netClass = $net >= 0 ? 'financial-positive' : 'financial-negative';
        
        echo '<tr>
                <td>' . htmlspecialchars($resident['first_name'] . ' ' . $resident['last_name']) . '</td>
                <td>' . htmlspecialchars($resident['room_number']) . '</td>
                <td>$' . number_format($resident['income'], 2) . '</td>
                <td>$' . number_format($resident['expense'], 2) . '</td>
                <td>$' . number_format($resident['drop_amount'], 2) . '</td>
                <td class="' . $netClass . '">$' . number_format($net, 2) . '</td>
              </tr>';
    }
    
    $totalNetClass = $report['totals']['net'] >= 0 ? 'financial-positive' : 'financial-negative';
    echo '<tr style="background:#f8f9fa; font-weight:bold;">
            <td colspan="2">Total</td>
            <td>$' . number_format($report['totals']['income'], 2) . '</td>
            <td>$' . number_format($report['totals']['expense'], 2) . '</td>
            <td>$' . number_format($report['totals']['drop'], 2) . '</td>
            <td class="' . $totalNetClass . '">$' . number_format($report['totals']['net'], 2) . '</td>
          </tr>';
    
    echo '</tbody></table>';
    echo '</div>';
}

function displayAllHomesReport($report) {
    echo '<div class="report-section">';
    echo '<h4>All Care Homes Combined Report</h4>';
    
    echo '<table class="report-table">';
    echo '<thead><tr>
            <th>Care Home</th>
            <th>Residents</th>
            <th>Income</th>
            <th>Expenses</th>
            <th>Drops</th>
            <th>Net Balance</th>
          </tr></thead>';
    echo '<tbody>';
    
    foreach ($report['carehomes'] as $homeId => $homeData) {
        $netClass = $homeData['totals']['net'] >= 0 ? 'financial-positive' : 'financial-negative';
        
        echo '<tr>
                <td>' . htmlspecialchars($homeData['name']) . '</td>
                <td>' . $homeData['residents_count'] . '</td>
                <td>$' . number_format($homeData['totals']['income'], 2) . '</td>
                <td>$' . number_format($homeData['totals']['expense'], 2) . '</td>
                <td>$' . number_format($homeData['totals']['drop'], 2) . '</td>
                <td class="' . $netClass . '">$' . number_format($homeData['totals']['net'], 2) . '</td>
              </tr>';
    }
    
    $totalNetClass = $report['totals']['net'] >= 0 ? 'financial-positive' : 'financial-negative';
    echo '<tr style="background:#f8f9fa; font-weight:bold;">
            <td>Grand Total</td>
            <td>' . $report['totals']['residents'] . '</td>
            <td>$' . number_format($report['totals']['income'], 2) . '</td>
            <td>$' . number_format($report['totals']['expense'], 2) . '</td>
            <td>$' . number_format($report['totals']['drop'], 2) . '</td>
            <td class="' . $totalNetClass . '">$' . number_format($report['totals']['net'], 2) . '</td>
          </tr>';
    
    echo '</tbody></table>';
    echo '</div>';
}
?>