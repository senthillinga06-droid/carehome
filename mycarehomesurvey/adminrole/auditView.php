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

// --- Handle AJAX requests ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    if ($_POST['action'] === 'get_available_months') {
        $homeId = !empty($_POST['home_id']) ? (int)$_POST['home_id'] : null;
        
        if (!$homeId) {
            echo json_encode(['success' => false, 'error' => 'Home ID is required']);
            exit();
        }
        
        try {
            $query = "SELECT DISTINCT audit_month FROM medication_audit WHERE home_id = ? ORDER BY audit_month DESC";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('i', $homeId);
            $stmt->execute();
            
            // Bind result variable
            $stmt->bind_result($audit_month);
            
            $months = [];
            while ($stmt->fetch()) {
                if (!empty($audit_month)) {
                    $months[] = $audit_month;
                }
            }
            
            echo json_encode(['success' => true, 'months' => $months]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        
        exit();
    }
    
    if ($_POST['action'] === 'get_audit_observations') {
        $homeId = !empty($_POST['home_id']) ? (int)$_POST['home_id'] : null;
        $auditMonth = !empty($_POST['audit_month']) ? $_POST['audit_month'] : null;
        
        if (!$homeId || !$auditMonth) {
            echo json_encode(['success' => false, 'error' => 'Home ID and audit month are required']);
            exit();
        }
        
        try {
            $query = "SELECT * FROM audit_observations WHERE home_id = ? AND audit_month = ? ORDER BY created_at DESC";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('is', $homeId, $auditMonth);
            $stmt->execute();
            
            $stmt->bind_result($id, $home_id, $audit_month, $date, $action_required, $staff_signature, $created_at);
            
            $observations = [];
            while ($stmt->fetch()) {
                $observations[] = [
                    'id' => $id,
                    'home_id' => $home_id,
                    'audit_month' => $audit_month,
                    'date' => $date,
                    'action_required' => $action_required,
                    'staff_signature' => $staff_signature,
                    'created_at' => $created_at
                ];
            }
            
            echo json_encode(['success' => true, 'observations' => $observations]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        
        exit();
    }
    
    if ($_POST['action'] === 'add_audit_observation') {
        $homeId = !empty($_POST['home_id']) ? (int)$_POST['home_id'] : null;
        $auditMonth = !empty($_POST['audit_month']) ? $_POST['audit_month'] : null;
        $date = !empty($_POST['date']) ? $_POST['date'] : null;
        $actionRequired = !empty($_POST['action_required']) ? $_POST['action_required'] : null;
        $staffSignature = !empty($_POST['staff_signature']) ? $_POST['staff_signature'] : null;
        
        if (!$homeId || !$auditMonth || !$date || !$actionRequired || !$staffSignature) {
            echo json_encode(['success' => false, 'error' => 'All fields are required']);
            exit();
        }
        
        try {
            // Create table if it doesn't exist
            $createTableQuery = "
                CREATE TABLE IF NOT EXISTS audit_observations (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    home_id INT NOT NULL,
                    audit_month VARCHAR(50) NOT NULL,
                    date DATE NOT NULL,
                    action_required TEXT NOT NULL,
                    staff_signature VARCHAR(100) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_home_month (home_id, audit_month)
                )
            ";
            $conn->query($createTableQuery);
            
            $query = "INSERT INTO audit_observations (home_id, audit_month, date, action_required, staff_signature) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('issss', $homeId, $auditMonth, $date, $actionRequired, $staffSignature);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Audit observation added successfully']);
            } else {
                echo json_encode(['success' => false, 'error' => 'Failed to add observation']);
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        
        exit();
    }
    
    if ($_POST['action'] === 'get_medication_audit_data') {
        $homeId = !empty($_POST['home_id']) ? (int)$_POST['home_id'] : null;
        $auditMonth = !empty($_POST['audit_month']) ? $_POST['audit_month'] : null;
        
        if (!$homeId || !$auditMonth) {
            echo json_encode(['success' => false, 'error' => 'Both home and audit month are required']);
            exit();
        }
        
        try {
            // Get audit data for the specified month and home
            $whereConditions = ['ma.audit_month = ?'];
            $params = [$auditMonth];
            $types = 's';
            
            if ($homeId) {
                $whereConditions[] = 'ma.home_id = ?';
                $params[] = $homeId;
                $types .= 'i';
            }
            
            $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);
            
            $query = "
                SELECT 
                    ma.*,
                    r.first_name,
                    r.last_name,
                    r.room_number,
                    h.name as home_name
                FROM medication_audit ma
                LEFT JOIN residents r ON ma.resident_id = r.id
                LEFT JOIN homes h ON ma.home_id = h.id
                $whereClause
                ORDER BY h.name ASC, r.first_name ASC, r.last_name ASC
            ";
            
            $stmt = $conn->prepare($query);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            
            // Bind result variables for all medication audit columns
            $stmt->bind_result(
                $id, $home_id, $resident_id, $audit_month, $audit_date, $auditor_id,
                $A1, $A2, $B1, $B2, $B3, $B4, $B5, $B6,
                $C1, $C2, $C3, $C4, $C5, $C6, $C7, $C8, $C9,
                $D1, $D2, $D3, $D4, $D5, $D6, $D7, $D8, $D9, $D10,
                $D11, $D12, $D13, $D14, $D15, $D16, $D17, $D18,
                $E1, $E2, $E3, $E4, $E5, $E6, $E7, $E8, $E9, $E10,
                $F1, $F2, $F3, $F4, $F5, $F6, $F7, $F8, $F9, $F10, $F11, $F12,
                $G1, $G2, $H1, $H2, $H3, $H4, $H5,
                $I1, $I2, $I3, $I4, $I5, $I6,
                $first_name, $last_name, $room_number, $home_name
            );
            
            $auditData = [];
            $residents = [];
            $homeIds = [];
            
            while ($stmt->fetch()) {
                // Create row array from bound variables
                $row = [
                    'id' => $id,
                    'home_id' => $home_id,
                    'resident_id' => $resident_id,
                    'audit_month' => $audit_month,
                    'audit_date' => $audit_date,
                    'auditor_id' => $auditor_id,
                    'A1' => $A1, 'A2' => $A2,
                    'B1' => $B1, 'B2' => $B2, 'B3' => $B3, 'B4' => $B4, 'B5' => $B5, 'B6' => $B6,
                    'C1' => $C1, 'C2' => $C2, 'C3' => $C3, 'C4' => $C4, 'C5' => $C5, 'C6' => $C6, 'C7' => $C7, 'C8' => $C8, 'C9' => $C9,
                    'D1' => $D1, 'D2' => $D2, 'D3' => $D3, 'D4' => $D4, 'D5' => $D5, 'D6' => $D6, 'D7' => $D7, 'D8' => $D8, 'D9' => $D9, 'D10' => $D10,
                    'D11' => $D11, 'D12' => $D12, 'D13' => $D13, 'D14' => $D14, 'D15' => $D15, 'D16' => $D16, 'D17' => $D17, 'D18' => $D18,
                    'E1' => $E1, 'E2' => $E2, 'E3' => $E3, 'E4' => $E4, 'E5' => $E5, 'E6' => $E6, 'E7' => $E7, 'E8' => $E8, 'E9' => $E9, 'E10' => $E10,
                    'F1' => $F1, 'F2' => $F2, 'F3' => $F3, 'F4' => $F4, 'F5' => $F5, 'F6' => $F6, 'F7' => $F7, 'F8' => $F8, 'F9' => $F9, 'F10' => $F10, 'F11' => $F11, 'F12' => $F12,
                    'G1' => $G1, 'G2' => $G2,
                    'H1' => $H1, 'H2' => $H2, 'H3' => $H3, 'H4' => $H4, 'H5' => $H5,
                    'I1' => $I1, 'I2' => $I2, 'I3' => $I3, 'I4' => $I4, 'I5' => $I5, 'I6' => $I6,
                    'first_name' => $first_name,
                    'last_name' => $last_name,
                    'room_number' => $room_number,
                    'home_name' => $home_name
                ];
                
                $auditData[] = $row;
                
                if ($row['resident_id']) {
                    $residentKey = $row['resident_id'];
                    if (!isset($residents[$residentKey])) {
                        $residents[$residentKey] = [
                            'id' => $row['resident_id'],
                            'first_name' => $row['first_name'],
                            'last_name' => $row['last_name'],
                            'room_number' => $row['room_number'],
                            'home_name' => $row['home_name']
                        ];
                    }
                }
                
                if (!in_array($row['home_id'], $homeIds)) {
                    $homeIds[] = $row['home_id'];
                }
            }
            
            // Convert residents associative array to indexed array
            $residentsArray = array_values($residents);
            
            // Create summary
            $summary = [
                'total_audits' => count($auditData),
                'homes_count' => count($homeIds),
                'residents_count' => count($residentsArray),
                'audit_month' => $auditMonth
            ];
            
            echo json_encode([
                'success' => true,
                'data' => $auditData,
                'residents' => $residentsArray,
                'summary' => $summary
            ]);
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
        }
        
        exit();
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

$medicationQuestions = [
    // Section A: Supply & Ordering
    'A1' => 'Is there at least 7 days medicine supply?',
    'A2' => 'Have any issues with ordering and supply of medicines been resolved with the GP or Pharmacy?',
    
    // Section B: Receiving Medicines & Medicines Reconciliation
    'B1' => 'Are medicines received in appropriate, pharmacy labelled containers with clear, unambiguous instructions (for example, there are no "as directed" dose instructions)?',
    'B2' => 'Is a patient information leaflet (PIL) available for each medicine in a format that the person can easily read (for example, large print/ in a language that the person can read)?',
    'B3' => 'If a stock of medicine is already available, when a new supply arrives, does the existing stock have the most up to date instructions for use, is it in date and is stock being rotated appropriately?',
    'B4' => 'Are remaining stocks of in-use medicines (especially PRNs) carried forward and recorded on the new MAR?',
    'B5' => 'Are medicines received for the new cycle reconciled with the prescription and the new MAR?',
    'B6' => 'Are new and old MARs compared to ensure all current medicines are listed on the MAR and any discontinued medicines have been removed?',
    
    // Section C: Storage of Medicines
    'C1' => 'Are medicines stored in a designated area which is safe, secure and accessible only to the person (for example, if the person self-administers) or authorised staff (as appropriate)?',
    'C2' => 'Are external and internal medicines stored separately?',
    'C3' => 'Where a person has more than one bottle/box of the same medicine, are the medicine label instructions the same on all the containers, is the stock in date and is stock being rotated appropriately?',
    'C4' => 'Are labels on liquids clean and easy to read (i.e. no spillage)?',
    'C5' => 'Are dates of opening clearly recorded on medicines that have "once opened" expiry dates (for example, eye/nose/ear drops, creams, some liquids)?',
    'C6' => 'Are expiry dates of medicines checked and recorded?',
    'C7' => 'Are appropriate quantities of medicines being stored (i.e. to avoid running out or overstocking of medicines)?',
    'C8' => 'Are medicines requiring refrigeration stored appropriately in a secure area?',
    'C9' => 'Are emergency medicines (for example, buccal midazolam for seizures or adrenaline auto-injector pens for a severe allergic reaction) easily accessible at all times (including when the person is away from the service)?',
    
    // Section D: Medicines Administration
    'D1' => 'Are staff signatures on MARs clear so that the staff member administering can be identified (including agency and bank staff)?',
    'D2' => 'Are medicines administered only from labelled containers supplied by the pharmacy?',
    'D3' => 'Are all directions clear and unambiguous?',
    'D4' => 'Has information about the name, strength and form of the medicine on the medicine label been correctly copied onto the MAR?',
    'D5' => 'Has the full dosage instruction appearing on the medicine label been correctly copied onto the MAR?',
    'D6' => 'Have any special instructions on the medicine label been correctly copied onto the MAR (for example, ‘Take with or after food’)?',
    'D7' => 'Are records of refusal/ non-administration made immediately along with an explanation (i.e. appropriate coding and description of the omitted dose(s))?',
    'D8' => 'Are refusals of medicines reported to the manager?',
    'D9' => 'Is there evidence that the reason for refusals have been explored, and that the person has been given information to help them to make a decision about taking their medicines?',
    'D10' => 'Are regular refusals of medicines raised with the GP?',
    'D11' => 'Is there evidence that gap monitoring and MAR audits are being carried out regularly?',
    'D12' => 'Does the number of/ amount of prescribed medicine (tablets/ liquids/ patches etc) remaining for a person tally with the MAR?',
    'D13' => 'Is additional information available to support administration of PRN or variable dose medicine?',
    'D14' => 'Are PRN Protocols in place for every PRN medicine?',
    'D15' => 'Are PRN medicines being given according to the protocol and care/support plan details?',
    'D16' => 'If a PRN medicine has been administered, are evaluations of the effectiveness of the PRN medicine to achieve the intended purpose being documented?',
    'D17' => 'Has the manager been informed if PRN medicines are being given regularly?',
    'D18' => 'If a separate administration record is used for the administration of certain medicines (for example, Topical MAR (TMAR) for creams, Warfarin Administration Record, PRN Record), is this signposted appropriately on the main MAR?',
    
    // Section E: Management of Controlled Drugs
    'E1' => 'Are CDs requiring safe storage stored in a locked cabinet which meets the requirements of the Misuse of Drugs (Safe Custody) regulations?',
    'E2' => 'Does the CD register contain a separate sheet for each CD for each person and is the index up to date?',
    'E3' => 'Does the register contain complete records of the receipt, administration and disposal of CDs?',
    'E4' => 'Are all entries complete, clear and legible?',
    'E5' => 'When CDs are administered and witnessed, are MARs being signed by two members of staff?',
    'E6' => 'Are records in the CD register signed by the same two members of staff who administered and witnessed the medicine being administered?',
    'E7' => 'Does the register contain running balances of CDs?',
    'E8' => 'Are the stock levels of all CDs correct?',
    'E9' => 'If the balance is incorrect in the CD register, has this been reported to and investigated by the Manager / designated person?',
    'E10' => 'Are alterations to CD entries annotated with footnotes (initialled and dated) rather than by crossing out the initial entry?',
    
    // Section F: Medicines Support
    'F1' => 'Does the instruction in the care/support plan accurately reflect the support needed and being provided (for example, prompt, administer, self-administration etc)?',
    'F2' => 'Does the care/support plan cater for person-centred considerations about a person\'s preference for when, where and how they want to take their medicines?',
    'F3' => 'Does the care/support plan provide evidence that matters relating to equality and diversity have been considered in regards to support with medicines (for example, support with hearing or sight loss, different languages, mental health considerations, religious and cultural considerations (for example, fasting))?',
    'F4' => 'Does the care/support plan clearly indicate how the person will provide consent to taking their medicines and how this will be obtained and recorded?',
    'F5' => 'Does the care/support plan contain information about any allergies a person may have, including the type and severity of the reaction?',
    'F6' => 'If the person has been prescribed medicines that are considered \'high-risk\' (for example, anticoagulants, lithium, valproate, clozapine), has this been identified and are appropriate safeguards in place to manage this risk?',
    'F7' => 'If the person is on any medicines which increase the risk of falls, is this risk being managed appropriately (for example, by carrying out a falls risk assessment)?',
    'F8' => 'If the person has been prescribed any antipsychotic/psychotropic/ sedating medicines, are these being used appropriately and not overused (for example, by following the principles of STOMP (stopping over medication of people with a learning disability, autism or both))?',
    'F9' => 'If the person needs any end of life/anticipatory medicines, are these available and being used?',
    'F10' => 'Are assessments and support needs reviewed and is this done with the involvement of the person (or their representative) to find out if the support being provided continues to suit the person?',
    'F11' => 'Are medicine reviews (a structured, critical examination of a person\'s medicines by a healthcare professional) carried out at least once a year (or more often based on the health and care needs of the person)?',
    'F12' => 'If medicine(s) are being administered covertly to a person, is the correct, documented authorisation (i.e., assessment of capacity, best interest meeting) in place in the person\'s care/support plan for each medicine being administered covertly?',
    
    // Section G: Disposal of Medicines
    'G1' => 'Are medicines awaiting disposal stored safely and securely (for example, in a tamper proof bin) and are they separated from medicines in-use?',
    'G2' => 'Are appropriate records (person\'s name, medicine, quantity, date of disposal) maintained of all medicines that are disposed of?',
    
    // Section H: Non-Prescribed Medicines & Homely Remedies
    'H1' => 'Has documented authorisation and advice been obtained from the person\'s GP/ nurse/ pharmacist prior to staff administering any non-prescribed medicines to a person?',
    'H2' => 'Is administration of non-prescribed medicines by staff recorded on a MAR?',
    'H3' => 'Are homely remedies administered only to people named in the homely remedy policy?',
    'H4' => 'Are their records of administration of homely remedies on both the homely remedy record and the person\'s MAR?',
    'H5' => 'Are homely remedies only being given for the length of time specified in the homely remedies policy (for example, up to 2 days) after which the GP is contacted?',
    
    // Section I: Dysphagia & Thickeners
    'I1' => 'If the person has any swallowing difficulties, has a Speech and Language Therapist (SALT) assessment been undertaken and are the results of the SALT assessment available?',
    'I2' => 'Is a care/support plan in place that has been developed/ made available as a result of the SALT assessment?',
    'I3' => 'Are thickeners stored correctly?',
    'I4' => 'Are thickeners administered correctly according to the SALT assessment and the detail in the care/support plan (for example, only using the scoop provided with the thickener)?',
    'I5' => 'Are thickeners recorded correctly?',
    'I6' => 'Are issues relating to a person\'s swallowing difficulties being addressed appropriately (for example, by seeking further assistance and support from the SALT or other healthcare professional)?'
];?>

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
        
        /* Medication Audit Data Display Styles */
        .audit-data-container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-top: 6px;
        }
        
        .medication-audit-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        
        .medication-audit-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 8px;
            text-align: center;
            font-weight: 600;
            border: 1px solid rgba(255,255,255,0.2);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .medication-audit-table th.question-header {
            text-align: left;
            min-width: 300px;
            max-width: 400px;
        }
        
        .medication-audit-table th.id-header {
            min-width: 60px;
            max-width: 80px;
        }
        
        .medication-audit-table td {
            padding: 10px 8px;
            border: 1px solid #e0e0e0;
            vertical-align: top;
        }
        
        .medication-audit-table td.question-cell {
            background: #f8f9fa;
            font-weight: 500;
            border-left: 4px solid #667eea;
        }
        
        .medication-audit-table td.id-cell {
            background: #f1f3f4;
            font-weight: 600;
            text-align: center;
            color: #495057;
        }
        
        .medication-audit-table td.answer-cell {
            text-align: center;
            background: white;
        }
        
        .medication-audit-table tr:hover td {
            background-color: #f0f4ff !important;
        }
        
        .section-header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%) !important;
            color: white !important;
            font-weight: 700 !important;
            font-size: 15px !important;
            text-align: center !important;
            padding: 15px 8px !important;
            border: 2px solid #2c3e50 !important;
        }
        
        .section-header:hover {
            background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%) !important;
        }
        
        /* View Audit Button */
        .view-audit-btn {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-left: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .view-audit-btn:hover {
            background: linear-gradient(135deg, #2980b9, #21618c);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.4);
        }

        .view-audit-btn:disabled {
            background: #95a5a6;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* Observation Button */
        .observation-btn {
            background: linear-gradient(135deg, #e67e22, #f39c12);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-left: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .observation-btn:hover {
            background: linear-gradient(135deg, #d35400, #e67e22);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(230, 126, 34, 0.4);
        }
        
        .observation-btn:disabled {
            background: #95a5a6;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        
        .modal-overlay.show {
            display: flex;
        }
        
        .modal-content {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 1000px;
            max-height: 90%;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            animation: modalSlideIn 0.3s ease;
        }
        
        @keyframes modalSlideIn {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }
        
        .modal-header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-title {
            font-size: 1.3rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .modal-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 5px;
            border-radius: 4px;
            transition: background 0.3s;
        }
        
        .modal-close:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .modal-body {
            padding: 25px;
            max-height: 60vh;
            overflow-y: auto;
        }
        
        /* Add Findings Button */
        .add-findings-btn {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .add-findings-btn:hover {
            background: linear-gradient(135deg, #219a52, #27ae60);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.4);
        }
        
        /* Findings Table */
        .findings-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .findings-table th,
        .findings-table td {
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            text-align: left;
        }
        
        .findings-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
        }
        
        .findings-table tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        .findings-table tr:hover {
            background: #f0f4ff;
        }
        
        /* Form Styles */
        .findings-form {
            display: none;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 2px solid #e9ecef;
        }
        
        .findings-form.show {
            display: block;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .form-group {
            flex: 1;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 2px rgba(102, 126, 234, 0.2);
        }
        
        .form-group textarea {
            min-height: 80px;
            resize: vertical;
        }
        
        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        .btn-save {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-save:hover {
            background: linear-gradient(135deg, #5a6fd8, #6c42a0);
            transform: translateY(-2px);
        }
        
        .btn-cancel {
            background: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-cancel:hover {
            background: #5a6268;
        }
        
        /* Toast Styles */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
            z-index: 1001;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
        }
        
        .toast.show {
            opacity: 1;
            transform: translateX(0);
        }
        
        .toast.error {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        }
        
        /* Full-screen Audit Data Modal */
        .audit-data-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 2000;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .audit-data-modal.show {
            display: block;
            opacity: 1;
        }
        
        .audit-data-modal-content {
            width: 100%;
            height: 100%;
            background: white;
            position: relative;
            overflow: hidden;
        }
        
        .audit-data-modal-header {
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            position: relative;
            z-index: 10;
        }
        
        .audit-data-modal-title {
            font-size: 1.4rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .audit-data-modal-close {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 6px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .audit-data-modal-close:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.5);
        }
        
        .audit-data-modal-body {
            height: calc(100% - 70px);
            overflow: auto;
            padding: 0;
            background: #f8f9fa;
        }
        
        /* Full-screen table styles */
        .fullscreen-audit-container {
            height: 100%;
            padding: 20px;
        }
        
        .fullscreen-table-scroll {
            height: calc(100% - 40px);
            overflow: auto;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            background: white;
        }
        
        .fullscreen-audit-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 100%;
        }
        
        .fullscreen-audit-table th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 10px;
            text-align: center;
            font-weight: 600;
            border: 1px solid rgba(255,255,255,0.2);
            position: sticky;
            top: 0;
            z-index: 10;
            white-space: nowrap;
        }
        
        .fullscreen-audit-table th.question-header {
            text-align: left;
            min-width: 350px;
            max-width: 400px;
        }
        
        .fullscreen-audit-table th.id-header {
            min-width: 60px;
            max-width: 80px;
        }
        
        .fullscreen-audit-table td {
            padding: 12px 10px;
            border: 1px solid #e0e0e0;
            vertical-align: top;
        }
        
        .fullscreen-audit-table td.question-cell {
            background: #f8f9fa;
            font-weight: 500;
            border-left: 4px solid #667eea;
        }
        
        .fullscreen-audit-table td.id-cell {
            background: #f1f3f4;
            font-weight: 600;
            text-align: center;
            color: #495057;
        }
        
        .fullscreen-audit-table td.answer-cell {
            text-align: center;
            background: white;
        }
        
        .fullscreen-audit-table tr:hover td {
            background-color: #f0f4ff !important;
        }
        
        .fullscreen-section-header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%) !important;
            color: white !important;
            font-weight: 700 !important;
            font-size: 16px !important;
            text-align: center !important;
            padding: 18px 10px !important;
            border: 2px solid #2c3e50 !important;
        }
        
        .fullscreen-resident-header {
            writing-mode: horizontal-tb;
            text-orientation: mixed;
            min-width: 120px;
            max-width: 150px;
            white-space: nowrap;
            text-align: center;
            padding: 15px 8px;
        }
        
        .answer-value {
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: 500;
            display: inline-block;
            min-width: 40px;
        }
        
        .answer-yes {
            background: #d4edda;
            color: #155724;
        }
        
        .answer-no {
            background: #f8d7da;
            color: #721c24;
        }
        
        .answer-na {
            background: #f0f0f0;
            color: #6c757d;
        }
        
        .answer-empty {
            background: #fff3cd;
            color: #856404;
        }
        
        .answer-compliance {
            background: #d1ecf1;
            color: #0c5460;
            border-left: 3px solid #17a2b8;
        }
        
        .answer-non-compliance {
            background: #f5c6cb;
            color: #721c24;
            border-left: 3px solid #dc3545;
        }
        
        .answer-not-applicable {
            background: #e2e3e5;
            color: #383d41;
            border-left: 3px solid #6c757d;
        }
        
        .resident-header {
            writing-mode: horizontal-tb;
            text-orientation: mixed;
            min-width: 120px;
            max-width: 150px;
            white-space: nowrap;
            text-align: center;
        }
        
        .table-scroll-container {
            overflow-x: auto;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .audit-summary {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 20px 25px;
            margin-bottom: 25px;
            border-radius: 12px;
            border-left: 5px solid #667eea;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1);
            border: 1px solid rgba(102, 126, 234, 0.2);
        }
        
        .summary-item {
            display: inline-flex;
            align-items: center;
            margin-right: 30px;
            margin-bottom: 8px;
            padding: 8px 15px;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 8px;
            color: #495057;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid rgba(102, 126, 234, 0.15);
            transition: all 0.3s ease;
        }
        
        .summary-item:hover {
            background: rgba(255, 255, 255, 0.9);
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.2);
        }
        
        .summary-item i {
            margin-right: 8px;
            color: #667eea;
            font-size: 16px;
        }
        
        .summary-value {
            font-weight: 700;
            color: #2c3e50;
            margin-left: 5px;
            font-size: 15px;
        }
        
        /* Responsive Design for Medication Audit */
        @media (max-width: 1024px) {
            .medication-audit-table {
                font-size: 12px;
            }
            
            .medication-audit-table th,
            .medication-audit-table td {
                padding: 8px 6px;
            }
            
            .resident-header {
                min-width: 100px;
                max-width: 120px;
            }
        }
        
        @media (max-width: 768px) {
            .medication-audit-table {
                font-size: 11px;
            }
            
            .medication-audit-table th,
            .medication-audit-table td {
                padding: 6px 4px;
            }
            
            .medication-audit-table th.question-header {
                min-width: 250px;
                max-width: 300px;
            }
            
            .resident-header {
                min-width: 90px;
                max-width: 100px;
                font-size: 11px;
            }
            
            .audit-summary {
                padding: 10px;
            }
            
            .summary-item {
                display: block;
                margin-bottom: 5px;
            }
            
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
            .table-scroll-container {
                max-height: 60vh;
            }
            
            .medication-audit-table {
                font-size: 10px;
            }
            
            .medication-audit-table th.question-header {
                min-width: 200px;
                max-width: 250px;
            }
            
            .resident-header {
                min-width: 80px;
                max-width: 90px;
            }
            
            .answer-value {
                padding: 2px 4px;
                font-size: 9px;
            }
            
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
</style>
</head>
<body>

<script>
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
    
    // Initialize resident selectors (except for medication audit)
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
        'no2-audit-home', 
        'no3-audit-home',
        'no4-audit-home',
        'no5-audit-home'
    ];
    
    const residentSelectors = [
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
            });
        }
    });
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

// Medication Audit Data Display Functionality
function initializeMedicationAudit() {
    console.log('Initializing Medication Audit Data Display');
    
    // Get elements specific to medication audit
    const homeSelect = document.getElementById('med-audit-home');
    const monthSelect = document.getElementById('med-audit-month');
    const dataContainer = document.getElementById('medication-audit-data');
    
    if (!homeSelect || !monthSelect || !dataContainer) {
        console.log('Medication audit elements not found');
        return;
    }
    
    // Function to load available months for selected home
    function loadAvailableMonths(homeId) {
        if (!homeId) {
            monthSelect.innerHTML = '<option value="">-- Select a Home First --</option>';
            monthSelect.disabled = true;
            return;
        }
        
        monthSelect.innerHTML = '<option value="">Loading months...</option>';
        monthSelect.disabled = true;
        
        const formData = new FormData();
        formData.append('action', 'get_available_months');
        formData.append('home_id', homeId);
        
        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                monthSelect.innerHTML = '<option value="">-- Select a Month --</option>';
                data.months.forEach(month => {
                    const option = document.createElement('option');
                    option.value = month;
                    option.textContent = month;
                    monthSelect.appendChild(option);
                });
                monthSelect.disabled = false;
                console.log('Months loaded successfully:', data.months);
            } else {
                monthSelect.innerHTML = '<option value="">Error loading months</option>';
                monthSelect.disabled = false;
                console.error('Error loading months:', data.error);
            }
        })
        .catch(error => {
            console.error('Error loading months:', error);
            monthSelect.innerHTML = '<option value="">Error loading months</option>';
            monthSelect.disabled = false;
        });
    }
    
    // Function to load medication audit data
    function loadMedicationAuditData() {
        const homeId = homeSelect.value;
        const month = monthSelect.value;
        
        if (!homeId || !month) {
            dataContainer.innerHTML = '<div class="loading-message" style="text-align: center; padding: 40px; color: #666;"><i class="fas fa-info-circle"></i> Please select both home and month to view audit data</div>';
            return;
        }
        
        // Show loading
        dataContainer.innerHTML = '<div class="loading-message" style="text-align: center; padding: 40px; color: #666;"><i class="fas fa-spinner fa-spin"></i> Loading medication audit data...</div>';
        
        // Prepare form data
        const formData = new FormData();
        formData.append('action', 'get_medication_audit_data');
        if (homeId) formData.append('home_id', homeId);
        if (month) formData.append('audit_month', month);
        
        // Fetch data
        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayMedicationAuditData(data.data, data.residents, data.summary);
            } else {
                dataContainer.innerHTML = '<div class="loading-message" style="text-align: center; padding: 40px; color: #dc3545;"><i class="fas fa-exclamation-triangle"></i> ' + (data.error || 'Error loading data') + '</div>';
            }
        })
        .catch(error => {
            console.error('Error loading medication audit data:', error);
            dataContainer.innerHTML = '<div class="loading-message" style="text-align: center; padding: 40px; color: #dc3545;"><i class="fas fa-exclamation-triangle"></i> Error loading data. Please try again.</div>';
        });
    }
    
    // Function to display medication audit data
    function displayMedicationAuditData(auditData, residents, summary) {
        if (!auditData || auditData.length === 0) {
            dataContainer.innerHTML = '<div class="loading-message" style="text-align: center; padding: 40px; color: #666;"><i class="fas fa-info-circle"></i> No medication audit data found for the selected criteria</div>';
            return;
        }
        
        // Show success message in original container
        dataContainer.innerHTML = '<div class="loading-message" style="text-align: center; padding: 40px; color: #27ae60;"><i class="fas fa-check-circle"></i> Data loaded successfully! Opening full-screen view...</div>';
        
        // Create table for full-screen modal
        let tableHtml = `
            <table class="fullscreen-audit-table">
                <thead>
                    <tr>
                        <th class="id-header">ID</th>
                        <th class="question-header">Question</th>
        `;
        
        // Add resident headers
        residents.forEach(resident => {
            tableHtml += `<th class="fullscreen-resident-header">${resident.first_name} ${resident.last_name}</th>`;
        });
        
        tableHtml += `
                    </tr>
                </thead>
                <tbody>
        `;
        
        // Define sections with their topics
        const sections = {
            'A': 'A. Supply & Ordering of Medicines',
            'B': 'B. Receiving Medicines & Medicines Reconciliation', 
            'C': 'C. Storage of Medicines',
            'D': 'D. Medicines Administration',
            'E': 'E. Management of Controlled Drugs',
            'F': 'F. Medicines Support',
            'G': 'G. Disposal of Medicines',
            'H': 'H. Non-Prescribed Medicines and Homely Remedies',
            'I': 'I. Dysphagia (Swallowing Difficulties) and Thickeners'
        };
        
        // Add question rows with section headers
        const questions = <?php echo json_encode($medicationQuestions); ?>;
        let currentSection = '';
        
        Object.keys(questions).forEach(questionId => {
            const sectionLetter = questionId.charAt(0);
            
            // Add section header if this is a new section
            if (sectionLetter !== currentSection) {
                currentSection = sectionLetter;
                tableHtml += `
                    <tr>
                        <td class="fullscreen-section-header" colspan="${2 + residents.length}">${sections[sectionLetter]}</td>
                    </tr>
                `;
            }
            
            tableHtml += `
                <tr>
                    <td class="id-cell">${questionId}</td>
                    <td class="question-cell">${questions[questionId]}</td>
            `;
            
            // Add answer cells for each resident
            residents.forEach(resident => {
                const audit = auditData.find(a => a.resident_id == resident.id);
                const answer = audit ? (audit[questionId] || '') : '';
                const answerClass = getAnswerClass(answer);
                const displayValue = getDisplayValue(answer);
                
                tableHtml += `<td class="answer-cell"><span class="answer-value ${answerClass}">${displayValue}</span></td>`;
            });
            
            tableHtml += `</tr>`;
        });
        
        tableHtml += `
                </tbody>
            </table>
        `;
        
        // Update modal title and content
        const homeSelect = document.getElementById('med-audit-home');
        const monthSelect = document.getElementById('med-audit-month');
        const homeName = homeSelect.options[homeSelect.selectedIndex].text;
        const monthName = monthSelect.value;
        
        document.getElementById('auditModalTitle').textContent = `Medication Audit - ${homeName} - ${monthName}`;
        document.getElementById('fullscreenAuditContent').innerHTML = tableHtml;
        
        // Show full-screen modal
        setTimeout(() => {
            openAuditDataModal();
        }, 500);
    }
    
    // Helper functions
    function getAnswerClass(answer) {
        if (!answer || answer === '') return 'answer-empty';
        const originalAnswer = answer.toString().trim();
        const lowerAnswer = originalAnswer.toLowerCase();
        
        // Handle compliance-specific values
        if (lowerAnswer === 'compliance') return 'answer-compliance';
        if (lowerAnswer === 'non compliance' || lowerAnswer === 'noncompliance' || lowerAnswer === 'non-compliance') return 'answer-non-compliance';
        if (originalAnswer === 'Not Applicable' || lowerAnswer === 'not applicable') return 'answer-not-applicable';
        
        // Handle standard yes/no values
        if (lowerAnswer === 'yes' || lowerAnswer === 'y' || lowerAnswer === '1') return 'answer-yes';
        if (lowerAnswer === 'no' || lowerAnswer === 'n' || lowerAnswer === '0') return 'answer-no';
        
        // Handle other N/A variations
        if (lowerAnswer === 'n/a' || lowerAnswer === 'na' || 
            lowerAnswer === 'not_applicable' || lowerAnswer === 'notapplicable' || 
            lowerAnswer === 'n.a.' || lowerAnswer === 'n.a') return 'answer-na';
            
        return 'answer-empty';
    }
    
    function getDisplayValue(answer) {
        if (!answer || answer === '') return '-';
        const originalAnswer = answer.toString().trim();
        const lowerAnswer = originalAnswer.toLowerCase();
        
        // Handle compliance-specific values
        if (lowerAnswer === 'compliance') return 'Compliance';
        if (lowerAnswer === 'non compliance') return 'Non Compliance';
        if (lowerAnswer === 'noncompliance') return 'Non Compliance';
        if (lowerAnswer === 'non-compliance') return 'Non Compliance';
        
        // Handle Not Applicable variations
        if (originalAnswer === 'Not Applicable') return 'Not Applicable';
        if (lowerAnswer === 'not applicable') return 'Not Applicable';
        
        // Handle standard yes/no values
        if (lowerAnswer === 'yes' || lowerAnswer === 'y' || lowerAnswer === '1') return 'Yes';
        if (lowerAnswer === 'no' || lowerAnswer === 'n' || lowerAnswer === '0') return 'No';
        
        // Handle other N/A variations
        if (lowerAnswer === 'n/a' || lowerAnswer === 'na' || 
            lowerAnswer === 'not_applicable' || lowerAnswer === 'notapplicable' || 
            lowerAnswer === 'n.a.' || lowerAnswer === 'n.a') return 'N/A';
            
        return originalAnswer.charAt(0).toUpperCase() + originalAnswer.slice(1).toLowerCase();
    }
    
    // Event listeners
    homeSelect.addEventListener('change', function() {
        const selectedHomeId = this.value;
        console.log('Home selected:', selectedHomeId);
        
        // Clear data display
        dataContainer.innerHTML = '<div class="loading-message" style="text-align: center; padding: 40px; color: #666;"><i class="fas fa-info-circle"></i> Please select both home and month to view audit data</div>';
        
        // Load available months for selected home
        loadAvailableMonths(selectedHomeId);
        
        // Update button states
        updateButtonStates();
    });
    
    monthSelect.addEventListener('change', function() {
        updateButtonStates();
        
        // Update the message to show that both selections are made
        const homeId = homeSelect.value;
        const month = monthSelect.value;
        
        if (homeId && month) {
            dataContainer.innerHTML = '<div class="loading-message" style="text-align: center; padding: 40px; color: #27ae60;"><i class="fas fa-check-circle"></i> Home and month selected. Click "View" to display audit data</div>';
        }
    });
    
    // Button click handlers
    document.getElementById('view-audit-btn').addEventListener('click', function() {
        loadMedicationAuditData();
    });
    
    document.getElementById('observation-btn').addEventListener('click', openObservationModal);
    
    function updateButtonStates() {
        const viewBtn = document.getElementById('view-audit-btn');
        const observationBtn = document.getElementById('observation-btn');
        const homeId = homeSelect.value;
        const month = monthSelect.value;
        
        if (homeId && month) {
            viewBtn.disabled = false;
            observationBtn.disabled = false;
        } else {
            viewBtn.disabled = true;
            observationBtn.disabled = true;
        }
    }
}

// Full-screen Audit Data Modal Functions
function openAuditDataModal() {
    const modal = document.getElementById('auditDataModal');
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeAuditDataModal() {
    const modal = document.getElementById('auditDataModal');
    modal.classList.remove('show');
    document.body.style.overflow = 'auto';
}

// Observation Modal Functions
function openObservationModal() {
    const homeSelect = document.getElementById('med-audit-home');
    const monthSelect = document.getElementById('med-audit-month');
    const homeId = homeSelect.value;
    const month = monthSelect.value;
    
    if (!homeId || !month) {
        showToast('Please select both home and month first', 'error');
        return;
    }
    
    document.getElementById('observationModal').classList.add('show');
    loadAuditObservations(homeId, month);
}

function closeObservationModal() {
    document.getElementById('observationModal').classList.remove('show');
    hideFindingsForm();
}

function showFindingsForm() {
    const form = document.getElementById('findingsForm');
    form.classList.add('show');
    
    // Set today's date as default
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('finding-date').value = today;
}

function hideFindingsForm() {
    const form = document.getElementById('findingsForm');
    form.classList.remove('show');
    document.getElementById('auditFindingsForm').reset();
}

function loadAuditObservations(homeId, month) {
    const formData = new FormData();
    formData.append('action', 'get_audit_observations');
    formData.append('home_id', homeId);
    formData.append('audit_month', month);
    
    fetch(window.location.href, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayObservations(data.observations);
        } else {
            console.error('Error loading observations:', data.error);
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function displayObservations(observations) {
    const tbody = document.getElementById('findingsTableBody');
    
    if (observations.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="4" style="text-align: center; color: #666; padding: 20px;">
                    No findings recorded for this home and month
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = observations.map(obs => `
        <tr>
            <td>${obs.date}</td>
            <td>${obs.action_required}</td>
            <td>${obs.staff_signature}</td>
            <td>${new Date(obs.created_at).toLocaleDateString()}</td>
        </tr>
    `).join('');
}

function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toastMessage');
    
    toastMessage.textContent = message;
    toast.className = `toast ${type}`;
    toast.classList.add('show');
    
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

// Form submission handler
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('auditFindingsForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const homeSelect = document.getElementById('med-audit-home');
        const monthSelect = document.getElementById('med-audit-month');
        const homeId = homeSelect.value;
        const month = monthSelect.value;
        
        const formData = new FormData(form);
        formData.append('action', 'add_audit_observation');
        formData.append('home_id', homeId);
        formData.append('audit_month', month);
        
        fetch(window.location.href, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast(data.message);
                hideFindingsForm();
                loadAuditObservations(homeId, month);
            } else {
                showToast(data.error, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred while saving', 'error');
        });
    });
    
    // Close modal when clicking overlay
    document.getElementById('observationModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeObservationModal();
        }
    });
    
    // Close audit data modal when clicking overlay or pressing Escape
    document.getElementById('auditDataModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeAuditDataModal();
        }
    });
    
    // Close audit data modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const auditModal = document.getElementById('auditDataModal');
            const observationModal = document.getElementById('observationModal');
            
            if (auditModal.classList.contains('show')) {
                closeAuditDataModal();
            } else if (observationModal.classList.contains('show')) {
                closeObservationModal();
            }
        }
    });
});

// Removed old showMedStep function - replaced with data display functionality

// Initialize medication audit functionality when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Initialize medication audit when the medication tab is clicked
    const medicationTab = document.querySelector('[data-target="medication-audit"]');
    if (medicationTab) {
        medicationTab.addEventListener('click', function() {
            setTimeout(initializeMedicationAudit, 200); // Small delay to ensure tab content is visible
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
                    <a href="audit.php" class="staff-nav-link">Add Audit Log</a>
                    <a href="auditView.php" class="staff-nav-link active">View Audit Log</a>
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
                        <select id="med-audit-home" name="home_id">
                            <option value="">-- Select a Home --</option>
                            <?php foreach ($homes as $home): ?>
                                <option value="<?= $home['id'] ?>"><?= htmlspecialchars($home['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="month-selector">
                        <label for="med-audit-month">Select Month:</label>
                        <select id="med-audit-month" name="audit_month" disabled>
                            <option value="">-- Select a Home First --</option>
                        </select>
                    </div>
                    <button class="view-audit-btn" id="view-audit-btn" disabled>
                        <i class="fas fa-search"></i>
                        View
                    </button>
                    <button class="observation-btn" id="observation-btn" disabled>
                        <i class="fas fa-eye"></i>
                        Observation
                    </button>
                </div>
                <div class="sub-content-body">
                    <!-- Medication Audit Data Display -->
                    <div id="medication-audit-data" class="audit-data-container">
                        <div class="loading-message" style="text-align: center; padding: 40px; color: #666;">
                            <i class="fas fa-info-circle"></i> Please select a home and month to view medication audit data
                        </div>
                    </div>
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
    
    <!-- Full-screen Audit Data Modal -->
    <div class="audit-data-modal" id="auditDataModal">
        <div class="audit-data-modal-content">
            <div class="audit-data-modal-header">
                <div class="audit-data-modal-title">
                    <i class="fas fa-pills"></i>
                    <span id="auditModalTitle">Medication Audit Data</span>
                </div>
                <button class="audit-data-modal-close" onclick="closeAuditDataModal()">
                    <i class="fas fa-times"></i>
                    Close
                </button>
            </div>
            <div class="audit-data-modal-body">
                <div class="fullscreen-audit-container">
                    <div class="fullscreen-table-scroll" id="fullscreenAuditContent">
                        <!-- Audit data will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Observation Modal -->
    <div class="modal-overlay" id="observationModal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">
                    <i class="fas fa-eye"></i>
                    Audit Observations
                </div>
                <button class="modal-close" onclick="closeObservationModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <button class="add-findings-btn" onclick="showFindingsForm()">
                    <i class="fas fa-plus"></i>
                    Add Findings from Audit
                </button>
                
                <!-- Add Findings Form -->
                <div class="findings-form" id="findingsForm">
                    <form id="auditFindingsForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="finding-date">Date:</label>
                                <input type="date" id="finding-date" name="date" required>
                            </div>
                            <div class="form-group">
                                <label for="staff-signature">Staff Signature:</label>
                                <input type="text" id="staff-signature" name="staff_signature" placeholder="Enter staff name" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="action-required">Action Required:</label>
                            <textarea id="action-required" name="action_required" placeholder="Describe the action required..." required></textarea>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="btn-cancel" onclick="hideFindingsForm()">Cancel</button>
                            <button type="submit" class="btn-save">Save Finding</button>
                        </div>
                    </form>
                </div>
                
                <!-- Findings Table -->
                <div id="findingsTableContainer">
                    <table class="findings-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Action Required</th>
                                <th>Staff Signature</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody id="findingsTableBody">
                            <tr>
                                <td colspan="4" style="text-align: center; color: #666; padding: 20px;">
                                    No findings recorded for this home and month
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Toast Notification -->
    <div class="toast" id="toast">
        <i class="fas fa-check-circle"></i>
        <span id="toastMessage">Success!</span>
    </div>
    
</body>
</html>
<?php $conn->close(); ?>
