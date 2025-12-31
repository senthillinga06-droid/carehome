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

// Add-organization flow removed: creation handled elsewhere or not needed in this view.

// --- Handle update organization ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_org'])) {
    $id = isset($_POST['org_id']) ? intval($_POST['org_id']) : 0;
    $business_name = isset($_POST['business_name']) ? trim($_POST['business_name']) : '';
    $legal_name = isset($_POST['legal_name']) ? trim($_POST['legal_name']) : '';
    $crn = isset($_POST['crn']) ? trim($_POST['crn']) : '';
    $address1 = isset($_POST['address1']) ? trim($_POST['address1']) : '';
    $address2 = isset($_POST['address2']) ? trim($_POST['address2']) : '';
    $postcode = isset($_POST['postcode']) ? trim($_POST['postcode']) : '';
    $contact_name = isset($_POST['contact_name']) ? trim($_POST['contact_name']) : '';
    $contact_email = isset($_POST['contact_email']) ? trim($_POST['contact_email']) : '';
    $contact_phone = isset($_POST['contact_phone']) ? trim($_POST['contact_phone']) : '';

    if ($id > 0 && $business_name !== '') {
        $org_name = $business_name;
        $address = trim($address1 . ($address2 ? "\n" . $address2 : ''));
        $phone = $contact_phone;
        $email = $contact_email;
        $contact_person = $contact_name;
        $notes = trim(($legal_name ? "Legal name: {$legal_name}" : '') . ($crn ? " | CRN: {$crn}" : ''));

        $up = $conn->prepare("UPDATE carehome_organizations SET org_name=?, address=?, postcode=?, phone=?, email=?, contact_person=?, notes=? WHERE id = ?");
        if ($up) {
            $up->bind_param('sssssssi', $org_name, $address, $postcode, $phone, $email, $contact_person, $notes, $id);
            if ($up->execute()) {
                echo "<script>document.addEventListener('DOMContentLoaded', function(){ showToast('✅ Updated','Organization updated successfully.','success'); setTimeout(()=>location.href=location.pathname,800); });</script>";
            } else {
                $err = addslashes($up->error);
                echo "<script>document.addEventListener('DOMContentLoaded', function(){ showToast('❌ DB Error','{$err}','error'); });</script>";
            }
            $up->close();
        } else {
            $err = addslashes($conn->error);
            echo "<script>document.addEventListener('DOMContentLoaded', function(){ showToast('❌ DB Error','{$err}','error'); });</script>";
        }
    } else {
        echo "<script>document.addEventListener('DOMContentLoaded', function(){ showToast('❌ Validation','Invalid input','error'); });</script>";
    }
}

// --- Handle delete organization ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_org'])) {
    $id = isset($_POST['org_id']) ? intval($_POST['org_id']) : 0;
    if ($id > 0) {
        $del = $conn->prepare("DELETE FROM carehome_organizations WHERE id = ? LIMIT 1");
        if ($del) {
            $del->bind_param('i', $id);
            if ($del->execute()) {
                echo "<script>document.addEventListener('DOMContentLoaded', function(){ showToast('✅ Deleted','Organization removed.','success'); setTimeout(()=>location.href=location.pathname,700); });</script>";
            } else {
                $err = addslashes($del->error);
                echo "<script>document.addEventListener('DOMContentLoaded', function(){ showToast('❌ DB Error','{$err}','error'); });</script>";
            }
            $del->close();
        } else {
            $err = addslashes($conn->error);
            echo "<script>document.addEventListener('DOMContentLoaded', function(){ showToast('❌ DB Error','{$err}','error'); });</script>";
        }
    } else {
        echo "<script>document.addEventListener('DOMContentLoaded', function(){ showToast('❌ Error','Invalid id for delete','error'); });</script>";
    }
}

// Fetch existing organizations to display
$orgs = [];
$res = $conn->query("SELECT o.id, o.home_id, o.org_name, o.address, o.city, o.postcode, o.phone, o.email, o.contact_person, o.notes, o.is_active, o.created_at, h.name AS home_name FROM carehome_organizations o LEFT JOIN homes h ON o.home_id = h.id ORDER BY o.org_name ASC");
if ($res) {
  while ($r = $res->fetch_assoc()) $orgs[] = $r;
  $res->free();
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
/* ---------------------------
   KEEP TOPBAR / SIDEBAR STYLES
   (unchanged — you asked not to modify)
   --------------------------- */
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

 /* ---------------------------
    NEW / UPDATED STYLES (ONLY THESE were modified)
    - Buttons, table, cards, forms, modals, toasts, search
   --------------------------- */

:root{
  --primary: #3498db;
  --primary-600: #2980b9;
  --muted: #7f8c8d;
  --card-bg: #ffffff;
  --surface: #f8fafc;
  --success: #28a745;
  --danger: #e74c3c;
  --warning: #ffc107;
  --glass: rgba(255,255,255,0.6);
}

/* Utility button */
.btn{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:10px 14px;
    border-radius:8px;
    border: none;
    cursor:pointer;
    background:var(--primary);
    color: #fff;
    font-weight:600;
    transition:transform .12s ease, box-shadow .12s ease, opacity .12s;
    box-shadow: 0 6px 18px rgba(52,152,219,0.12);
    text-decoration:none;
}
.btn:hover{ transform:translateY(-3px); box-shadow:0 12px 30px rgba(52,152,219,0.12); }
.btn:active{ transform:translateY(-1px); }
.btn.secondary{ background:#6c757d; color:#fff; box-shadow:none; }
.btn.ghost{ background:transparent; color:var(--primary); border:1px solid rgba(52,152,219,0.12); box-shadow:none; }

.main-panel{
    background: linear-gradient(180deg, rgba(255,255,255,0.6), rgba(255,255,255,0.9));
    border-radius:12px;
    padding:20px;
    box-shadow: 0 8px 30px rgba(14,30,37,0.06);
}

/* header inside content */
.section-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    margin-bottom:16px;
}

/* Search bar */
.controls{
    display:flex;
    gap:12px;
    align-items:center;
    flex-wrap:wrap;
}
.input-search{
    display:flex;
    align-items:center;
    gap:8px;
    background:#fff;
    padding:8px 10px;
    border-radius:8px;
    border:1px solid #e6eef6;
    min-width:300px;
    box-shadow: 0 6px 18px rgba(16,24,40,0.03);
}
.input-search input{ border:0; outline:none; font-size:0.95rem; background:transparent; width:290px; }

/* Table */
.table-wrap{ overflow:auto; border-radius:10px; background:var(--card-bg); padding:10px; }
#orgTable{ width:100%; border-collapse:separate; border-spacing:0; min-width:720px; }
#orgTable thead th{
    text-align:left; padding:12px; font-weight:700; font-size:0.95rem;
    color:#2b3a42; background: linear-gradient(180deg,#fbfdff,#f4f8fb);
    border-bottom:1px solid #edf2f7;
}
#orgTable tbody td{ padding:12px; border-bottom:1px solid #f1f5f9; vertical-align:middle; color:#24333a; }
#orgTable tbody tr:hover{ background: linear-gradient(90deg, rgba(52,152,219,0.03), transparent); }

/* small status pill */
.pill { display:inline-block; padding:6px 10px; border-radius:999px; font-weight:700; font-size:0.85rem; }
.pill.active { background: rgba(40,167,69,0.12); color: var(--success); border: 1px solid rgba(40,167,69,0.12); }
.pill.inactive { background: rgba(224,62,62,0.06); color: var(--danger); border: 1px solid rgba(224,62,62,0.06); }

/* Form layout grid */
.form-grid{
    display:grid;
    grid-template-columns: repeat(2, 1fr);
    gap:14px;
}
.form-grid .full{ grid-column: 1 / -1; }
label { font-size:0.92rem; color:#27343b; }
.form-control{ width:95%; padding:10px 12px; border-radius:8px; border:1px solid #e6eef6; background:#F2F2F2; transition: box-shadow .12s, border-color .12s; }
.form-control:focus{ outline:none; border-color:var(--primary); box-shadow:0 8px 24px rgba(52,152,219,0.08); background:#fff; }

/* modal (improved) */
.modal{display:none;position:fixed;inset:0;background:rgba(2,6,23,0.5);justify-content:center;align-items:center;z-index:1500;padding:20px;}
.panel{background:#fff;padding:22px;border-radius:12px;width:100%;max-width:820px;box-shadow:0 18px 60px rgba(2,6,23,0.28);transform:translateY(8px);opacity:0;transition:all .18s ease}
.modal.show .panel{ transform:translateY(0); opacity:1;}
.panel h3{ margin:0 0 12px 0; font-size:1.2rem; color:#12202a; }
.row-right { display:flex; gap:10px; justify-content:flex-end; margin-top:12px; }

/* compact action icons inside table */
.table-actions button{ padding:8px 10px; border-radius:8px; font-size:0.9rem; }

/* empty state */
.empty{ padding:32px; text-align:center; color:var(--muted); font-weight:600; }

/* toast styles (refined) */
.toast{position:fixed;right:20px;top:20px;background:#fff;padding:14px 16px;border-radius:10px;box-shadow:0 12px 40px rgba(2,6,23,0.12);transform:translateX(120%);opacity:0;transition:all .3s ease;z-index:2000;max-width:340px}
.toast.show{transform:translateX(0);opacity:1}
.toast .title{ font-weight:800; margin-bottom:6px; font-size:14px; }
.toast.success{ border-left:4px solid var(--success) }
.toast.error{ border-left:4px solid var(--danger) }

/* small screens */
@media (max-width:880px){
    .form-grid{ grid-template-columns: 1fr; }
    #orgTable{ min-width:600px; }
    .input-search input{ width:120px; }
}
</style>
</head>
<body>

    <!-- Mobile Menu Toggle -->
    <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Open menu">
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
                    <a href="addOrg.php" class="staff-nav-link active">Organizations</a>
                    <a href="staffAdd.php" class="staff-nav-link">Add Employee</a>
                    <a href="leaveForm.php" class="staff-nav-link">Annual Leave</a>
                    <a href="viewEmp.php" class="staff-nav-link">Employees</a>
                    <a href="staffReport.php" class="staff-nav-link">Documents</a>
                </div>
                <div class="user-info">
                    <i class="fas fa-user-circle" style="font-size:24px"></i>
                    <span>Admin User</span>
                    <a href="../logout.php" class="logout-btn">Logout <i class="fas fa-sign-out-alt"></i></a>
                </div>
            </header>
            
            <!-- Organization list and modals -->
            <section class="main-panel" aria-labelledby="orgHeading">
                <div class="section-header">
                    <h2 id="orgHeading" style="margin:0">Organizations</h2>
                        <div class="controls">
                        <div class="input-search" role="search" aria-label="Search organizations">
                            <i class="fas fa-search" style="color:var(--muted)"></i>
                            <input id="orgSearch" type="search" placeholder="Search by name, phone or postcode">
                        </div>
                    </div>
                </div>

                <div class="table-wrap" role="region" aria-label="Organizations table">
                    <table id="orgTable" role="table" aria-describedby="orgHeading">
                        <thead>
                            <tr>
                                <th scope="col">Home</th>
                                <th scope="col">Business name</th>
                                <th scope="col">Legal name</th>
                                <th scope="col">CRN</th>
                                <th scope="col">Contact phone</th>
                                <th scope="col" style="text-align:center;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($orgs)): ?>
                            <tr><td class="empty" colspan="6">No organizations found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($orgs as $o): ?>
                                <tr data-org='<?php echo json_encode($o, JSON_HEX_APOS|JSON_HEX_QUOT); ?>'>
                                    <td><?= htmlspecialchars($o['home_name'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($o['org_name']) ?></td>
                                    <td><?php
                                        $ln = '';
                                        if (!empty($o['notes'])) {
                                            if (preg_match('/Legal name: ([^|]+)/', $o['notes'], $m)) $ln = trim($m[1]);
                                        }
                                        echo htmlspecialchars($ln);
                                    ?></td>
                                    <td><?php
                                        $crn = '';
                                        if (!empty($o['notes'])) {
                                            if (preg_match('/CRN: ([^|]+)/', $o['notes'], $m2)) $crn = trim($m2[1]);
                                        }
                                        echo htmlspecialchars($crn);
                                    ?></td>
                                    <td><?= htmlspecialchars($o['phone']) ?></td>
                                    <td style="text-align:center;">
                                        <div class="table-actions" style="display:flex;gap:6px;justify-content:center;">
                                            <button class="btn ghost viewOrgBtn" title="View" type="button"><i class="fas fa-eye"></i></button>
                                            <button class="btn secondary editOrgBtn" title="Edit" type="button"><i class="fas fa-edit"></i></button>
                                            <button class="btn" style="background:var(--danger);" title="Delete" type="button" class="delete"><i class="fas fa-trash-alt"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Add Organization flow removed -->

                <!-- View Organization Modal -->
                <div id="viewOrgModal" class="modal" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="viewOrgTitle">
                    <div class="panel" role="document" style="max-width:640px;">
                        <h3 id="viewOrgTitle">Organization Details</h3>
                        <div id="viewOrgContent" style="margin-top:8px;"></div>
                        <div class="row-right" style="margin-top:12px;"><button type="button" id="closeViewOrg" class="btn secondary">Close</button></div>
                    </div>
                </div>

                <!-- Edit Organization Modal -->
                <div id="editOrgModal" class="modal" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="editOrgTitle">
                    <div class="panel" role="document" style="max-width:700px;">
                        <h3 id="editOrgTitle">Edit Organization</h3>
                        <form method="post" id="editOrgForm" novalidate>
                            <input type="hidden" name="update_org" value="1">
                            <input type="hidden" name="org_id" id="edit_org_id" value="0">
                            <div class="form-grid">
                                <label class="full"><div><strong>Business name</strong></div><input type="text" name="business_name" id="edit_business_name" placeholder="Business name" required class="form-control"></label>
                                <label><div><strong>Legal name</strong></div><input type="text" name="legal_name" id="edit_legal_name" placeholder="Legal name" class="form-control"></label>
                                <label><div><strong>CRN</strong></div><input type="text" name="crn" id="edit_crn" placeholder="Company registration number" class="form-control"></label>
                                <label class="full"><div><strong>Address 1</strong></div><input type="text" name="address1" id="edit_address1" placeholder="Address line 1" class="form-control"></label>
                                <label class="full"><div><strong>Address 2</strong></div><input type="text" name="address2" id="edit_address2" placeholder="Address line 2" class="form-control"></label>
                                <label><div><strong>Postcode/Town</strong></div><input type="text" name="postcode" id="edit_postcode" placeholder="Postcode / Town" class="form-control"></label>
                                <label><div><strong>Contact name</strong></div><input type="text" name="contact_name" id="edit_contact_name" placeholder="Contact name" class="form-control"></label>
                                <label><div><strong>Contact email address</strong></div><input type="email" name="contact_email" id="edit_contact_email" placeholder="Email address" class="form-control"></label>
                                <label class="full"><div><strong>Contact phone number</strong></div><input type="tel" name="contact_phone" id="edit_contact_phone" placeholder="Phone number" class="form-control"></label>
                            </div>
                            <div class="row-right">
                                <button type="button" id="closeEditOrg" class="btn secondary">Cancel</button>
                                <button type="submit" class="btn"><i class="fas fa-save"></i> Save changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script>
        // Mobile menu toggle functionality
        document.getElementById('mobileMenuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        // small helper to toggle modal
        function openModal(el) {
            el.classList.add('show');
            el.style.display = 'flex';
            el.setAttribute('aria-hidden','false');
            // focus first input
            const first = el.querySelector('input, button, [tabindex]');
            if (first) setTimeout(()=>first.focus(),80);
        }
        function closeModal(el) {
            el.classList.remove('show');
            el.style.display = 'none';
            el.setAttribute('aria-hidden','true');
        }

        // Toast function (styled)
        function showToast(title, message, type = 'success') {
            const toast = document.createElement('div');
            toast.className = 'toast ' + type + ' show';
            toast.innerHTML = `<div class="title">${title}</div><div class="message" style="font-size:13px;color:#2b3a42;">${message}</div>`;
            document.body.appendChild(toast);
            setTimeout(()=>{ toast.classList.remove('show'); setTimeout(()=>toast.remove(),400); }, 3500);
        }

        // Elements
        const editOrgModal = document.getElementById('editOrgModal');
        const viewOrgModal = document.getElementById('viewOrgModal');

        // Modal handlers
        document.getElementById('closeViewOrg').addEventListener('click', function(){ closeModal(viewOrgModal); });

        // close modals with ESC
        document.addEventListener('keydown', function(e){
            if (e.key === 'Escape') {
                [editOrgModal, viewOrgModal].forEach(m => { if (m && m.classList.contains('show')) closeModal(m); });
            }
        });

        // (Add organization UI and client-side handler removed)

        // View buttons
        document.querySelectorAll('.viewOrgBtn').forEach(btn => {
            btn.addEventListener('click', function(e){
                const tr = e.target.closest('tr');
                const data = JSON.parse(tr.getAttribute('data-org'));
                const content = document.getElementById('viewOrgContent');
                // parse notes for Legal name and CRN
                let legal_name = '';
                let crn = '';
                if (data.notes) {
                    const m = data.notes.match(/Legal name:\s*([^|]+)/);
                    if (m) legal_name = m[1].trim();
                    const m2 = data.notes.match(/CRN:\s*([^|]+)/);
                    if (m2) crn = m2[1].trim();
                }
                let html = '<table style="width:100%;border-collapse:collapse;">';
                html += `<tr><td style="padding:8px;border:1px solid #eee;width:35%;font-weight:700;">Business name</td><td style="padding:8px;border:1px solid #eee;">${escapeHtml(data.org_name||'')}</td></tr>`;
                if (legal_name) html += `<tr><td style="padding:8px;border:1px solid #eee;font-weight:700;">Legal name</td><td style="padding:8px;border:1px solid #eee;">${escapeHtml(legal_name)}</td></tr>`;
                if (crn) html += `<tr><td style="padding:8px;border:1px solid #eee;font-weight:700;">CRN</td><td style="padding:8px;border:1px solid #eee;">${escapeHtml(crn)}</td></tr>`;
                html += `<tr><td style="padding:8px;border:1px solid #eee;font-weight:700;">Address</td><td style="padding:8px;border:1px solid #eee;">${escapeHtml(data.address||'')}</td></tr>`;
                html += `<tr><td style="padding:8px;border:1px solid #eee;font-weight:700;">Postcode</td><td style="padding:8px;border:1px solid #eee;">${escapeHtml(data.postcode||'')}</td></tr>`;
                html += `<tr><td style="padding:8px;border:1px solid #eee;font-weight:700;">Contact person</td><td style="padding:8px;border:1px solid #eee;">${escapeHtml(data.contact_person||'')}</td></tr>`;
                html += `<tr><td style="padding:8px;border:1px solid #eee;font-weight:700;">Phone</td><td style="padding:8px;border:1px solid #eee;">${escapeHtml(data.phone||'')}</td></tr>`;
                html += `<tr><td style="padding:8px;border:1px solid #eee;font-weight:700;">Email</td><td style="padding:8px;border:1px solid #eee;">${escapeHtml(data.email||'')}</td></tr>`;
                const otherNotes = data.notes ? data.notes.replace(/Legal name:\s*[^|]+\s*(\|\s*)?/,'').replace(/CRN:\s*[^|]+\s*(\|\s*)?/,'').trim() : '';
                if (otherNotes) html += `<tr><td style="padding:8px;border:1px solid #eee;font-weight:700;">Notes</td><td style="padding:8px;border:1px solid #eee;">${escapeHtml(otherNotes)}</td></tr>`;
                html += '</table>';
                content.innerHTML = html;
                openModal(viewOrgModal);
            });
        });

        // Edit buttons
        document.querySelectorAll('.editOrgBtn').forEach(btn => {
            btn.addEventListener('click', function(e){
                const tr = e.target.closest('tr');
                const data = JSON.parse(tr.getAttribute('data-org'));
                // parse notes for legal name and CRN
                let legal_name = '';
                let crn = '';
                if (data.notes) {
                    const m = data.notes.match(/Legal name: ([^|]+)/);
                    if (m) legal_name = m[1].trim();
                    const m2 = data.notes.match(/CRN: ([^|]+)/);
                    if (m2) crn = m2[1].trim();
                }
                const addrParts = (data.address||'').split('\n');
                document.getElementById('edit_org_id').value = data.id;
                document.getElementById('edit_business_name').value = data.org_name || '';
                document.getElementById('edit_legal_name').value = legal_name;
                document.getElementById('edit_crn').value = crn;
                document.getElementById('edit_address1').value = addrParts[0] || '';
                document.getElementById('edit_address2').value = addrParts[1] || '';
                document.getElementById('edit_postcode').value = data.postcode || '';
                document.getElementById('edit_contact_name').value = data.contact_person || '';
                document.getElementById('edit_contact_email').value = data.email || '';
                document.getElementById('edit_contact_phone').value = data.phone || '';
                openModal(editOrgModal);
            });
        });

        document.getElementById('closeEditOrg').addEventListener('click', function(){ closeModal(editOrgModal); });
        document.getElementById('editOrgForm').addEventListener('submit', function(e){
            // small validation
            const bn = this.querySelector('input[name="business_name"]');
            if (!bn.value.trim()) {
                e.preventDefault();
                showToast('❌ Validation','Business name is required','error');
                bn.focus();
                return false;
            }
            closeModal(editOrgModal);
        });

        // Confirm modal helper
        function showConfirmModal(title, message, onConfirm) {
            const modal = document.createElement('div');
            modal.className = 'modal show';
            modal.style.display = 'flex';
            const panel = document.createElement('div');
            panel.className = 'panel';
            panel.style.maxWidth = '420px';
            panel.innerHTML = `<h3>${escapeHtml(title)}</h3><p style="margin-top:8px;color:#555;">${escapeHtml(message)}</p>`;
            const btnRow = document.createElement('div');
            btnRow.style.display = 'flex'; btnRow.style.justifyContent = 'flex-end'; btnRow.style.gap = '8px'; btnRow.style.marginTop = '16px';
            const cancel = document.createElement('button'); cancel.className='btn secondary'; cancel.textContent='Cancel';
            const confirm = document.createElement('button'); confirm.className='btn'; confirm.style.background='var(--danger)'; confirm.textContent='Confirm';
            cancel.addEventListener('click', ()=>document.body.removeChild(modal));
            confirm.addEventListener('click', ()=>{ document.body.removeChild(modal); try{ onConfirm(); }catch(e){console.error(e);} });
            btnRow.appendChild(cancel); btnRow.appendChild(confirm); panel.appendChild(btnRow); modal.appendChild(panel); document.body.appendChild(modal);
            // focus confirm
            confirm.focus();
        }

        // Delete buttons
        document.querySelectorAll('.btn[title="Delete"], .deleteOrgBtn').forEach(btn => {
            btn.addEventListener('click', function(e){
                const tr = e.target.closest('tr');
                const data = JSON.parse(tr.getAttribute('data-org'));
                showConfirmModal('Delete Organization', `Are you sure you want to delete ${data.org_name}? This cannot be undone.`, function(){
                    // create and submit form
                    const form = document.createElement('form'); form.method='POST'; form.style.display='none';
                    form.innerHTML = `<input type="hidden" name="delete_org" value="1"><input type="hidden" name="org_id" value="${data.id}">`;
                    document.body.appendChild(form); form.submit();
                });
            });
        });

        // Simple client-side search/filter
        document.getElementById('orgSearch').addEventListener('input', function(){
            const q = this.value.trim().toLowerCase();
            const rows = document.querySelectorAll('#orgTable tbody tr');
            rows.forEach(row => {
                const data = row.getAttribute('data-org');
                if (!data) return;
                if (q === '') {
                    row.style.display = '';
                    return;
                }
                const obj = JSON.parse(data.toLowerCase ? data.toLowerCase() : data);
                // search in name, phone, postcode, notes
                const hay = ((obj.org_name||'') + ' ' + (obj.phone||'') + ' ' + (obj.postcode||'') + ' ' + (obj.notes||'')).toLowerCase();
                row.style.display = hay.indexOf(q) !== -1 ? '' : 'none';
            });
        });

        // small helper to escape HTML (for injecting text content)
        function escapeHtml(str){
            if (!str) return '';
            return String(str).replace(/[&<>"']/g, function(m){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]; });
        }
    </script>

</body>
</html>
