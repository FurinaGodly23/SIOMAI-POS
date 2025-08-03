<?php
// Prevent browser caching - always get fresh content
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

session_start();
// If user is logged in, redirect based on role
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'admin') {
        header('Location: track-records.php');
    } else {
        header('Location: pos.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ana Siomai FC - Professional POS System</title>
    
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
        }

        .hero {
            background: linear-gradient(135deg, var(--primary-pink) 0%, #ad1457 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
        }

        .hero h1 {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 2px solid var(--secondary-pink);
            text-align: center;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(233, 30, 99, 0.2);
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--primary-green);
            margin-bottom: 20px;
        }

        .btn-main {
            background: linear-gradient(135deg, var(--primary-pink) 0%, #ad1457 100%);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 15px 40px;
            font-size: 1.2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin: 10px;
        }

        .btn-main:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(233, 30, 99, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, var(--primary-green) 0%, #388e3c 100%);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 15px 40px;
            font-size: 1.2rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin: 10px;
        }

        .btn-secondary:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(76, 175, 80, 0.4);
        }

        .stats-section {
            background: white;
            border-radius: 15px;
            padding: 40px;
            margin: 40px 0;
            border: 2px solid var(--secondary-pink);
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: var(--primary-pink);
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .feature-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero">
        <div class="container">
            <h1>🐰 ANA SIOMAI FC</h1>
            <p class="lead mb-4">Complete Professional POS System with Advanced Tracking</p>
            <div>
                <a href="login.php" class="btn-main">
                    <i class="fas fa-sign-in-alt me-2"></i>Login to Start
                </a>
                <a href="test-system.php" class="btn-secondary">
                    <i class="fas fa-flask me-2"></i>Test System
                </a>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <!-- Status Check -->
        <div class="stats-section text-center">
            <h2 class="mb-4">🎉 System Status</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="stat-number">✅</div>
                    <h5>POS Ready</h5>
                    <p class="text-muted">Complete menu with real prices</p>
                </div>
                <div class="col-md-4">
                    <div class="stat-number">💾</div>
                    <h5>Database Active</h5>
                    <p class="text-muted">All transactions recorded</p>
                </div>
                <div class="col-md-4">
                    <div class="stat-number">📊</div>
                    <h5>Analytics Ready</h5>
                    <p class="text-muted">Tax tracking & reporting</p>
                </div>
            </div>
        </div>

        <!-- Features -->
        <div class="row">
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-cash-register"></i>
                    </div>
                    <h4>Professional POS</h4>
                    <p>Complete point of sale system with your Ana Siomai FC menu, real prices, and touch-friendly interface.</p>
                    <a href="login.php" class="btn btn-outline-primary">Login to Access</a>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <h4>Smart Tax Management</h4>
                    <p>Automatic tax calculation, customizable tax rates, and detailed tax reporting for your business needs.</p>
                    <a href="login.php" class="btn btn-outline-success">Admin Login Required</a>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h4>Complete Analytics</h4>
                    <p>Track every transaction, daily summaries, monthly reports, and export data for accounting purposes.</p>
                    <a href="login.php" class="btn btn-outline-info">Admin Access Only</a>
                </div>
            </div>
        </div>

        <!-- What's Included -->
        <div class="stats-section">
            <h2 class="text-center mb-4">📋 What's Included</h2>
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-check-circle text-success me-2"></i>Complete Menu System</h5>
                    <ul class="list-unstyled ms-4">
                        <li>• Beef Siomai - ₱48.00</li>
                        <li>• Pork Siomai - ₱45.00</li>
                        <li>• Chicken Siomai - ₱42.00</li>
                        <li>• Japanese Siomai - ₱55.00</li>
                        <li>• Jumbo Siopao Asado - ₱40.00</li>
                        <li>• Buy 1 Take 1 Siopao - ₱55.00</li>
                        <li>• Gyoza White - ₱40.00</li>
                        <li>• Sharksfin Dumpling - ₱44.00</li>
                        <li>• Black Gulaman - ₱15.00</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5><i class="fas fa-cog text-primary me-2"></i>Advanced Features</h5>
                    <ul class="list-unstyled ms-4">
                        <li>• Real-time transaction recording</li>
                        <li>• Automatic tax calculation</li>
                        <li>• Professional receipt printing</li>
                        <li>• Daily & monthly reports</li>
                        <li>• CSV export for accounting</li>
                        <li>• Touch-friendly interface</li>
                        <li>• Responsive design</li>
                        <li>• Complete sales tracking</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Quick Start -->
        <div class="text-center">
            <h2>🚀 Quick Start Guide</h2>
            <p class="lead">Get started in 3 simple steps:</p>
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <h3 class="text-primary">1️⃣</h3>
                        <h5>Open POS System</h5>
                        <p>Click "Start POS System" to begin taking orders</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <h3 class="text-success">2️⃣</h3>
                        <h5>Process Orders</h5>
                        <p>Add items to cart and process payments</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <h3 class="text-info">3️⃣</h3>
                        <h5>Track Everything</h5>
                        <p>View analytics and export reports</p>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <a href="login.php" class="btn-main">
                    <i class="fas fa-play me-2"></i>Login to Start
                </a>
                <div class="mt-3">
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Quick Login Demo Accounts:</h6>
                        <p class="mb-2"><strong>👑 Admin:</strong> admin / admin123 (Full Access)</p>
                        <p class="mb-0"><strong>👤 Cashier:</strong> cashier / cashier123 (POS Only)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>