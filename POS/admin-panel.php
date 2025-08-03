<?php 
require_once 'auth.php';
Auth::requireAdmin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ana Siomai FC - Admin Panel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body { 
            background: linear-gradient(135deg, #fce4ec 0%, #fff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .admin-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 2px solid #f8bbd9;
        }
        .header {
            background: linear-gradient(135deg, #e91e63 0%, #ad1457 100%);
            color: white;
            padding: 30px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1>⚙️ ADMIN PANEL - ANA SIOMAI FC</h1>
                    <p class="mb-0">System Management & User Control</p>
                </div>
                <div class="col-md-4 text-end">
                    <?php echo Auth::getNavigation(); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">
            <div class="col-md-6">
                <div class="admin-card">
                    <h4><i class="fas fa-users me-2 text-primary"></i>User Management</h4>
                    <p>Current logged in user: <strong><?php echo Auth::getUserName(); ?></strong></p>
                    <p>Role: <strong class="text-success"><?php echo ucfirst(Auth::getUserRole()); ?></strong></p>
                    <p>Login Time: <small class="text-muted"><?php echo Auth::getLoginTime(); ?></small></p>
                    
                    <hr>
                    
                    <h6>Available Demo Accounts:</h6>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-crown text-warning me-2"></i><strong>admin</strong> - Full system access</li>
                        <li><i class="fas fa-user-tie text-info me-2"></i><strong>manager</strong> - Admin privileges</li>
                        <li><i class="fas fa-cash-register text-success me-2"></i><strong>cashier</strong> - POS system only</li>
                    </ul>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="admin-card">
                    <h4><i class="fas fa-shield-alt me-2 text-success"></i>Access Control</h4>
                    
                    <div class="alert alert-success">
                        <h6>✅ Admin Features Available:</h6>
                        <ul class="mb-0">
                            <li>📊 Analytics Dashboard</li>
                            <li>💾 Sales Records & History</li>
                            <li>⚙️ Tax Management</li>
                            <li>📤 Data Export</li>
                            <li>🧪 System Testing</li>
                        </ul>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6>🔒 User Restrictions:</h6>
                        <ul class="mb-0">
                            <li>Only POS system access</li>
                            <li>Cannot view sales records</li>
                            <li>Cannot modify tax settings</li>
                            <li>Cannot export data</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-12">
                <div class="admin-card">
                    <h4><i class="fas fa-tachometer-alt me-2 text-warning"></i>Quick Actions</h4>
                    <div class="row">
                        <div class="col-md-3">
                            <a href="track-records.php" class="btn btn-primary w-100 mb-2">
                                <i class="fas fa-chart-bar me-2"></i>Analytics
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="pos.php" class="btn btn-success w-100 mb-2">
                                <i class="fas fa-cash-register me-2"></i>POS System
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="test-system.php" class="btn btn-warning w-100 mb-2">
                                <i class="fas fa-flask me-2"></i>Test System
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="login.php?logout=1" class="btn btn-danger w-100 mb-2">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Session Info -->
        <div class="admin-card">
            <h4><i class="fas fa-info-circle me-2 text-info"></i>Session Information</h4>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>User ID:</strong> <?php echo Auth::getUserId(); ?></p>
                    <p><strong>Role:</strong> <?php echo Auth::getUserRole(); ?></p>
                    <p><strong>Admin Access:</strong> <?php echo Auth::isAdmin() ? 'Yes' : 'No'; ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Login Time:</strong> <?php echo Auth::getLoginTime(); ?></p>
                    <p><strong>Session Active:</strong> <?php echo Auth::isLoggedIn() ? 'Yes' : 'No'; ?></p>
                    <p><strong>Current Page:</strong> Admin Panel</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>