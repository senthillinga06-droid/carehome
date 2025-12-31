<?php
session_start();

// Include database configuration
require_once 'config.php';

// Initialize connection and error
$error = '';
try {
    $conn = get_db_connection();
    if (!$conn) {
        throw new Exception("Failed to connect to the database. Please check your database configuration.");
    }
} catch (Exception $e) {
    $error = $e->getMessage();
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'], $_POST['role'])) {
    
    // Validate input
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = $_POST['role'];
    
    // Basic validation
    if (empty($username) || empty($password) || empty($role)) {
        $error = "All fields are required!";
    } elseif (!$conn) {
        $error = "Database connection failed. Please try again later.";
    } else {
        // Prepare query based on role
        if ($role === 'admin') {
            $sql = "SELECT id, username, password FROM admins WHERE username = ?";
        } else {
            $sql = "SELECT id, name, user_name, user_password FROM homes WHERE user_name = ?";
        }
        
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();
            
            if ($user) {
                $isValid = false;
                
                // Check plain text password based on role
                if ($role === 'admin') {
                    // For admin - plain text comparison
                    if ($password === $user['password']) {
                        $isValid = true;
                    }
                } else {
                    // For staff - plain text comparison
                    if ($password === $user['user_password']) {
                        $isValid = true;
                    }
                }
                
                if ($isValid) {
                    // Set session variables
                    $_SESSION['logged_in'] = true;
                    $_SESSION['role'] = $role;
                    $_SESSION['username'] = $role === 'admin' ? $user['username'] : $user['user_name'];
                    $_SESSION['login_time'] = time();
                    
                    // Set role-specific session variables
                    if ($role === 'staff') {
                        $_SESSION['carehome_id'] = $user['id'];
                        $_SESSION['carehome_name'] = $user['name'];
                        header("Location: carehome.role/sdash.php");
                        exit();
                    } else {
                        // Debug information for admin redirect
                        error_log("Admin login successful. Redirecting to adminrole/adash.php");
                        if (!file_exists(__DIR__ . '/adminrole/adash.php')) {
                            error_log("Error: adash.php file not found");
                            $error = "Configuration error: Dashboard file not found";
                        } else {
                            header("Location: adminrole/adash.php");
                            exit();
                        }
                    }
                } else {
                    $error = "Invalid password!";
                }
            } else {
                $error = "User not found!";
            }
        } else {
            $error = "Database error. Please try again.";
        }
    }
    
    // Close connection
    if ($conn) {
        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CareHome Management - Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
            margin: 20px;
        }

        .login-header {
            background: linear-gradient(135deg, #2c3e50, #3498db);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .login-header h1 {
            font-size: 1.8rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .login-header p {
            opacity: 0.9;
            font-size: 0.9rem;
        }

        .login-form {
            padding: 40px 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .input-group {
            position: relative;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #7f8c8d;
            font-size: 1.1rem;
        }

        .form-group input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 2px solid #ecf0f1;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-group input:focus {
            outline: none;
            border-color: #3498db;
            background: white;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .role-selection {
            margin-bottom: 25px;
        }

        .role-selection label {
            display: block;
            margin-bottom: 10px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .role-options {
            display: flex;
            gap: 10px;
        }

        .role-option {
            flex: 1;
            position: relative;
        }

        .role-option input[type="radio"] {
            display: none;
        }

        .role-option label {
            display: block;
            padding: 15px;
            border: 2px solid #ecf0f1;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8f9fa;
            margin: 0;
        }

        .role-option input[type="radio"]:checked + label {
            border-color: #3498db;
            background: #3498db;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }

        .role-option label i {
            display: block;
            font-size: 1.5rem;
            margin-bottom: 5px;
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(52, 152, 219, 0.3);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .forgot-password {
            text-align: center;
            margin-top: 20px;
        }

        .forgot-password a {
            color: #3498db;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .forgot-password a:hover {
            color: #2980b9;
        }

        .demo-credentials {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            border-left: 4px solid #3498db;
        }

        .demo-credentials h4 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .demo-credentials .credential-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.85rem;
        }

        .demo-credentials .credential-item strong {
            color: #2c3e50;
        }

        .demo-credentials .credential-item span {
            color: #7f8c8d;
            font-family: monospace;
        }

        .error-message {
            background: #e74c3c;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 0.9rem;
        }

        .success-message {
            background: #27ae60;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 0.9rem;
            display: none;
        }

        @media (max-width: 480px) {
            .login-container {
                margin: 10px;
                border-radius: 15px;
            }
            
            .login-form {
                padding: 30px 20px;
            }
            
            .role-options {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1><i class="fas fa-home"></i> CareHome Management</h1>
            <p>Sign in to access your dashboard</p>
        </div>

        <div class="login-form">
            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" id="username" name="username" required placeholder="Enter your username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" required placeholder="Enter your password">
                    </div>
                </div>

                <div class="role-selection">
                    <label>Select Role</label>
                    <div class="role-options">
                        <div class="role-option">
                            <input type="radio" id="admin" name="role" value="admin" required <?php echo (isset($_POST['role']) && $_POST['role'] === 'admin') ? 'checked' : ''; ?>>
                            <label for="admin">
                                <i class="fas fa-user-shield"></i>
                                Admin
                            </label>
                        </div>
                        <div class="role-option">
                            <input type="radio" id="staff" name="role" value="staff" required <?php echo (isset($_POST['role']) && $_POST['role'] === 'staff') ? 'checked' : ''; ?>>
                            <label for="staff">
                                <i class="fas fa-user"></i>
                                Staff
                            </label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i>
                    Sign In
                </button>
            </form>

            <div class="forgot-password">
                <a href="#" onclick="alert('Contact administrator for password reset')">Forgot Password?</a>
            </div>

           
            </div>
        </div>
    </div>

    <script>
        // Simple client-side validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value.trim();
            const role = document.querySelector('input[name="role"]:checked');
            
            if (!username || !password || !role) {
                e.preventDefault();
                alert('Please fill in all fields');
            }
        });

        // Show error message if exists
        <?php if (!empty($error)): ?>
            setTimeout(() => {
                document.querySelector('.error-message').style.display = 'none';
            }, 5000);
        <?php endif; ?>
    </script>
</body>
</html>