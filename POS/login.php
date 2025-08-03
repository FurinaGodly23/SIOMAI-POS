<?php
// Prevent browser caching - always get fresh content
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Start session and handle all PHP logic BEFORE any HTML output
session_start();

// Initialize variables
$error_message = '';
$success_message = '';

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    $success_message = 'Logged out successfully!';
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    // Demo accounts - in production, use database with hashed passwords
    $users = [
        'admin' => [
            'password' => 'admin123',
            'role' => 'admin',
            'name' => 'Admin User'
        ],
        'cashier' => [
            'password' => 'cashier123', 
            'role' => 'user',
            'name' => 'Cashier User'
        ],
        'manager' => [
            'password' => 'manager123',
            'role' => 'admin', 
            'name' => 'Manager User'
        ]
    ];
    
    if (isset($users[$username]) && $users[$username]['password'] === $password) {
        $_SESSION['user_id'] = $username;
        $_SESSION['user_role'] = $users[$username]['role'];
        $_SESSION['user_name'] = $users[$username]['name'];
        $_SESSION['login_time'] = date('Y-m-d H:i:s');
        
        // Redirect based on role
        if ($users[$username]['role'] === 'admin') {
            header('Location: track-records.php');
        } else {
            header('Location: pos.php');
        }
        exit;
    } else {
        $error_message = 'Invalid username or password!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ana Siomai FC - Login</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-pink: #e91e63;
            --primary-green: #4caf50;
            --secondary-pink: #f8bbd9;
            --light-pink: #fce4ec;
        }

        body {
            background: linear-gradient(135deg, var(--light-pink) 0%, #fff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(233, 30, 99, 0.3);
            border: 3px solid var(--secondary-pink);
            max-width: 400px;
            width: 100%;
            margin: 20px;
        }

        /* Tablet & Mobile Optimizations */
        @media (max-width: 768px) {
            body {
                padding: 20px;
            }
            
            .login-container {
                padding: 30px 25px;
                margin: 10px;
                max-width: calc(100% - 20px);
                border-radius: 15px;
            }
            
            .login-header h1 {
                font-size: 2rem;
            }
            
            .form-control {
                padding: 18px 15px;
                font-size: 1.1rem;
                margin-bottom: 25px;
                border-radius: 10px;
            }
            
            .btn-login {
                padding: 18px;
                font-size: 1.3rem;
                border-radius: 10px;
                margin-bottom: 20px;
            }
            
            .demo-accounts {
                padding: 25px 20px;
                border-radius: 10px;
                margin-top: 25px;
            }
            
            .demo-accounts h6 {
                font-size: 1.1rem;
                margin-bottom: 20px;
            }
            
            .account-btn {
                padding: 12px 20px;
                margin: 8px 5px;
                font-size: 1rem;
                border-radius: 8px;
                min-width: 80px;
            }
            
            .demo-accounts .mt-3 {
                margin-top: 20px !important;
            }
            
            .demo-accounts .small {
                font-size: 0.9rem;
                line-height: 1.4;
            }
        }
        
        /* Touch-friendly improvements */
        .btn-login:active {
            transform: scale(0.98);
        }
        
        .account-btn:active {
            transform: scale(0.95);
        }
        
        /* Prevent text selection */
        .btn-login, .account-btn {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            touch-action: manipulation;
        }
        
        /* Better touch targets */
        .btn-login, .account-btn, .form-control {
            min-height: 44px;
        }
        
        /* Tablet specific */
        @media (min-width: 768px) and (max-width: 1024px) {
            .login-container {
                max-width: 500px;
                padding: 50px 40px;
            }
            
            .form-control {
                padding: 16px;
                font-size: 1.1rem;
            }
            
            .btn-login {
                padding: 16px;
                font-size: 1.2rem;
            }
            
            .account-btn {
                padding: 10px 18px;
                margin: 6px 4px;
            }
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header h1 {
            color: var(--primary-pink);
            font-size: 2.5rem;
            font-weight: 800;
            text-shadow: 2px 2px 4px rgba(233, 30, 99, 0.2);
            margin-bottom: 10px;
        }

        .form-control {
            border: 2px solid var(--secondary-pink);
            border-radius: 15px;
            padding: 15px 20px;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-pink);
            box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.25);
        }

        .form-label {
            color: var(--primary-pink);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary-pink) 0%, #c2185b 100%);
            border: none;
            color: white;
            width: 100%;
            padding: 15px;
            border-radius: 15px;
            font-size: 1.2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(233, 30, 99, 0.4);
        }

        .demo-accounts {
            background: var(--light-pink);
            padding: 20px;
            border-radius: 15px;
            margin-top: 30px;
            border: 2px solid var(--secondary-pink);
        }

        .demo-accounts h6 {
            color: var(--primary-pink);
            font-weight: 700;
            margin-bottom: 15px;
        }

        .account-btn {
            background: white;
            border: 2px solid var(--primary-pink);
            color: var(--primary-pink);
            padding: 8px 15px;
            border-radius: 10px;
            margin: 3px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .account-btn:hover {
            background: var(--primary-pink);
            color: white;
            transform: translateY(-1px);
        }

        .alert {
            border-radius: 15px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #f1b0b7;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>🐰 ANA SIOMAI FC</h1>
            <p class="text-muted">POS System Login</p>
        </div>

        <?php if ($success_message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert alert-danger">
                <i class="fas fa-times-circle me-2"></i><?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-user me-2"></i>Username</label>
                <input type="text" class="form-control" name="username" required placeholder="Enter username">
            </div>
            
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-lock me-2"></i>Password</label>
                <input type="password" class="form-control" name="password" required placeholder="Enter password">
            </div>
            
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt me-2"></i>Login
            </button>
        </form>

        <div class="demo-accounts">
            <h6><i class="fas fa-users me-2"></i>Demo Accounts</h6>
            <p class="small text-muted mb-3">Click to auto-fill login credentials:</p>
            
            <div class="text-center">
                <button class="account-btn" onclick="fillLogin('admin', 'admin123')">
                    <i class="fas fa-crown me-1"></i>Admin
                </button>
                <button class="account-btn" onclick="fillLogin('manager', 'manager123')">
                    <i class="fas fa-user-tie me-1"></i>Manager  
                </button>
                <button class="account-btn" onclick="fillLogin('cashier', 'cashier123')">
                    <i class="fas fa-cash-register me-1"></i>Cashier
                </button>
            </div>
            
            <div class="mt-3 small">
                <strong>👑 Admin/Manager:</strong> Full access to POS + Analytics<br>
                <strong>👤 Cashier:</strong> POS system only
            </div>
        </div>

        <div class="text-center mt-3">
            <small class="text-muted">
                <i class="fas fa-shield-alt me-1"></i>Secure Login System
            </small>
        </div>
    </div>

    <script>
        function fillLogin(username, password) {
            document.querySelector('input[name="username"]').value = username;
            document.querySelector('input[name="password"]').value = password;
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>