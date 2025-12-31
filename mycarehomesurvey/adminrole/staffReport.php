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
// Ensure upload directory exists
$uploadDir = __DIR__ . '/uploads/staff_docs';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

// Ensure table exists for storing documents
$conn->query("CREATE TABLE IF NOT EXISTS staff_documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    filename VARCHAR(255) NOT NULL,
    uploaded_by INT DEFAULT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Handle add document POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['action']) && $_POST['action'] === 'add_document')) {
    $docName = trim($_POST['document_name'] ?? '');
    if (empty($docName) || !isset($_FILES['document_file'])) {
        $_SESSION['flash_error'] = 'Please provide a document name and file.';
        header('Location: staffReport.php');
        exit();
    }

    $file = $_FILES['document_file'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['flash_error'] = 'File upload error.';
        header('Location: staffReport.php');
        exit();
    }

    // Sanitize filename and move
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $safeName = preg_replace('/[^A-Za-z0-9_\\-\\.]/', '_', pathinfo($file['name'], PATHINFO_FILENAME));
    $newFilename = time() . '_' . $safeName . ($ext ? '.' . $ext : '');
    $destination = $uploadDir . '/' . $newFilename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        $_SESSION['flash_error'] = 'Failed to save uploaded file.';
        header('Location: staffReport.php');
        exit();
    }

    // Insert record
    $uploaded_by = $_SESSION['user_id'] ?? null;
    $ins = $conn->prepare('INSERT INTO staff_documents (name, filename, uploaded_by) VALUES (?, ?, ?)');
    $ins->bind_param('ssi', $docName, $newFilename, $uploaded_by);
    $ins->execute();
    $ins->close();

    $_SESSION['flash_success'] = 'Document uploaded successfully! Your file is now available in the documents table.';
    header('Location: staffReport.php');
    exit();
}

// Handle delete document POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['action']) && $_POST['action'] === 'delete_document')) {
    $docId = intval($_POST['doc_id'] ?? 0);
    if ($docId > 0) {
        $stmt = $conn->prepare('SELECT filename FROM staff_documents WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $docId);
        $stmt->execute();
        $stmt->bind_result($filename);
        if ($stmt->fetch()) {
            $stmt->close();
            $filePath = $uploadDir . '/' . $filename;
            if (is_file($filePath)) @unlink($filePath);
            $del = $conn->prepare('DELETE FROM staff_documents WHERE id = ?');
            $del->bind_param('i', $docId);
            $del->execute();
            $del->close();
            $_SESSION['flash_success'] = 'Document deleted successfully! The file has been permanently removed from the server.';
        } else {
            $stmt->close();
            $_SESSION['flash_error'] = 'Document not found.';
        }
    }
    header('Location: staffReport.php');
    exit();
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

        /* Toast Notifications */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
        }
        
        .toast {
            min-width: 300px;
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        
        .toast-success {
            background: linear-gradient(135deg, #2ecc71, #27ae60);
            color: white;
        }
        
        .toast-error {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
        }
        
        .toast-header {
            background: rgba(255,255,255,0.1);
            border-bottom: 1px solid rgba(255,255,255,0.2);
            color: white;
        }
        
        .toast .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
        
        /* Custom Confirmation Modal */
        .confirm-modal .modal-content {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        .confirm-modal .modal-header {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            border-radius: 15px 15px 0 0;
            border-bottom: none;
        }
        
        .confirm-modal .modal-body {
            padding: 30px;
            text-align: center;
        }
        
        .confirm-modal .warning-icon {
            font-size: 4rem;
            color: #f39c12;
            margin-bottom: 20px;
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
                    <a href="viewEmp.php" class="staff-nav-link">Employees</a>
                    <a href="staffReport.php" class="staff-nav-link active">Documents</a>
                </div>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin User</span>
                    <a href="../logout.php" class="logout-btn">Logout <i class="fas fa-sign-out-alt"></i></a>
                </div>
            </header>

            <?php
            // Fetch existing documents
            $documents = [];
            $res = $conn->query("SELECT id, name, filename, uploaded_by, uploaded_at FROM staff_documents ORDER BY uploaded_at DESC");
            if ($res) {
                while ($row = $res->fetch_assoc()) $documents[] = $row;
                $res->free();
            }
            ?>

            <div style="margin-top:18px; display:flex; justify-content:space-between; align-items:center; gap:12px;">
                <div style="font-weight:600; font-size:1.05rem;">Uploaded Documents</div>
                <div>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addDocModal">
                        <i class="fas fa-plus"></i> Add Document
                    </button>
                </div>
            </div>

            <!-- Toast Container -->
            <div class="toast-container">
                <?php if (!empty($_SESSION['flash_success'])): ?>
                    <div class="toast toast-success show" role="alert" data-auto-hide="true">
                        <div class="toast-header">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong class="me-auto">Success</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
                        </div>
                        <div class="toast-body">
                            <?php echo htmlspecialchars($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (!empty($_SESSION['flash_error'])): ?>
                    <div class="toast toast-error show" role="alert" data-auto-hide="true">
                        <div class="toast-header">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong class="me-auto">Error</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
                        </div>
                        <div class="toast-body">
                            <?php echo htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Documents table -->
            <div style="margin-top:16px; overflow:auto;">
                <table style="width:100%;border-collapse:collapse;background:white;border-radius:8px;overflow:hidden;">
                    <thead style="background:#f1f3f5;color:#333;text-align:left;">
                        <tr>
                            <th style="padding:12px;border-bottom:1px solid #eee;">#</th>
                            <th style="padding:12px;border-bottom:1px solid #eee;">Description</th>
                            <th style="padding:12px;border-bottom:1px solid #eee;">Uploaded At</th>
                            <th style="padding:12px;border-bottom:1px solid #eee;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($documents)): ?>
                            <tr><td colspan="4" style="padding:18px;text-align:center;color:#666;">No documents uploaded yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($documents as $idx => $doc): ?>
                                <tr>
                                    <td style="padding:12px;border-top:1px solid #f6f6f6;vertical-align:middle;"><?php echo $idx+1; ?></td>
                                    <td style="padding:12px;border-top:1px solid #f6f6f6;vertical-align:middle;"><?php echo htmlspecialchars($doc['name']); ?></td>
                                    <td style="padding:12px;border-top:1px solid #f6f6f6;vertical-align:middle;"><?php echo htmlspecialchars($doc['uploaded_at']); ?></td>
                                    <td style="padding:12px;border-top:1px solid #f6f6f6;vertical-align:middle;">
                                        <div style="display:flex;gap:8px;">
                                            <a href="uploads/staff_docs/<?php echo rawurlencode($doc['filename']); ?>" target="_blank" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i> View</a>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(<?php echo (int)$doc['id']; ?>, '<?php echo addslashes(htmlspecialchars($doc['name'])); ?>')"><i class="fas fa-trash"></i> Delete</button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Add Document Modal -->
            <div class="modal fade" id="addDocModal" tabindex="-1" aria-labelledby="addDocModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addDocModalLabel"><i class="fas fa-plus"></i> Add Document</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form method="post" enctype="multipart/form-data">
                            <div class="modal-body">
                                <input type="hidden" name="action" value="add_document">
                                <div class="mb-3">
                                    <label for="document_name" class="form-label">Document Name/Description</label>
                                    <input type="text" class="form-control" id="document_name" name="document_name" placeholder="Enter document description" required>
                                </div>
                                <div class="mb-3">
                                    <label for="document_file" class="form-label">Select File</label>
                                    <input type="file" class="form-control" id="document_file" name="document_file" required>
                                    <div class="form-text">Accepted formats: PDF, DOC, DOCX, JPG, PNG (Max 10MB)</div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success"><i class="fas fa-upload"></i> Upload Document</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div class="modal fade confirm-modal" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteConfirmModalLabel"><i class="fas fa-exclamation-triangle"></i> Confirm Deletion</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="warning-icon">
                                <i class="fas fa-trash-alt"></i>
                            </div>
                            <h4>Are you sure?</h4>
                            <p>You are about to delete the document:</p>
                            <div class="alert alert-warning">
                                <strong id="documentName"></strong>
                            </div>
                            <p class="text-muted">This action cannot be undone. The file will be permanently removed from the server.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times"></i> Cancel</button>
                            <form method="post" style="display:inline;" id="deleteForm">
                                <input type="hidden" name="action" value="delete_document">
                                <input type="hidden" name="doc_id" id="deleteDocId">
                                <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Yes, Delete It</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </main>
</div>
</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Auto-hide toasts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const toasts = document.querySelectorAll('.toast[data-auto-hide="true"]');
    toasts.forEach(function(toast) {
        setTimeout(function() {
            const bsToast = new bootstrap.Toast(toast);
            bsToast.hide();
        }, 5000);
    });
});

// Confirmation modal for delete
function confirmDelete(docId, docName) {
    document.getElementById('deleteDocId').value = docId;
    document.getElementById('documentName').textContent = docName;
    const modal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
    modal.show();
}

// Success toast after form submission
function showSuccessToast(message) {
    const toastHtml = `
        <div class="toast toast-success show" role="alert">
            <div class="toast-header">
                <i class="fas fa-check-circle me-2"></i>
                <strong class="me-auto">Success</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">${message}</div>
        </div>
    `;
    
    const container = document.querySelector('.toast-container');
    container.insertAdjacentHTML('beforeend', toastHtml);
    
    const newToast = container.lastElementChild;
    setTimeout(function() {
        const bsToast = new bootstrap.Toast(newToast);
        bsToast.hide();
    }, 5000);
}
</script>
</html>
<?php $conn->close(); ?>
