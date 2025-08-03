<?php
// Prevent browser caching - always get fresh content
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

require_once 'auth.php';
Auth::requireAdmin(); // Only admins can access this page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ana Siomai FC - Track Records & Analytics</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="mobile-optimize.css?v=<?php echo time(); ?>" rel="stylesheet">
    
    <!-- Viewport meta tag for proper mobile rendering -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    
    <!-- Prevent browser caching -->
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    
    <style>
        :root {
            --primary-pink: #e91e63;
            --primary-green: #4caf50;
            --secondary-pink: #f8bbd9;
            --light-pink: #fce4ec;
            --dark-text: #2c3e50;
        }

        body {
            background: linear-gradient(135deg, var(--light-pink) 0%, #fff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        .header {
            background: linear-gradient(135deg, var(--primary-pink) 0%, #ad1457 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 4px 20px rgba(233, 30, 99, 0.3);
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            border: 2px solid var(--secondary-pink);
            margin-bottom: 20px;
        }

        .card-header {
            background: var(--primary-green);
            color: white;
            border-radius: 13px 13px 0 0 !important;
            font-weight: 700;
            text-align: center;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            border: 2px solid var(--secondary-pink);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(233, 30, 99, 0.2);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-pink);
            margin-bottom: 10px;
        }

        .stat-label {
            color: var(--dark-text);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-pink) 0%, #ad1457 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(233, 30, 99, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--primary-green) 0%, #388e3c 100%);
            border: none;
            border-radius: 25px;
            padding: 12px 30px;
            font-weight: 600;
        }

        .form-control {
            border: 2px solid var(--secondary-pink);
            border-radius: 10px;
            padding: 12px 15px;
        }

        .form-control:focus {
            border-color: var(--primary-pink);
            box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.25);
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead th {
            background: var(--primary-green);
            color: white;
            border: none;
            font-weight: 600;
        }

        .nav-pills .nav-link {
            border-radius: 25px;
            margin: 0 5px;
            font-weight: 600;
            border: 2px solid var(--secondary-pink);
            color: var(--primary-pink);
        }

        .nav-pills .nav-link.active {
            background: var(--primary-pink);
            border-color: var(--primary-pink);
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        .chart-container {
            position: relative;
            height: 300px;
            background: white;
            border-radius: 15px;
            padding: 20px;
            border: 2px solid var(--secondary-pink);
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            text-align: center;
            border: 1px solid #ddd;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .stat-card .stat-number {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 5px;
        }
        
        .stat-card .stat-label {
            font-size: 0.9rem;
            color: #666;
            text-transform: uppercase;
            font-weight: 600;
        }

        /* Tablet & Mobile Optimizations */
        @media (max-width: 1200px) {
            .container {
                padding: 10px;
            }
            
            .stat-card {
                padding: 20px;
                margin-bottom: 15px;
            }
            
            .card {
                border-radius: 12px;
            }
        }

        @media (max-width: 992px) {
            .header h1 {
                font-size: 1.8rem;
            }
            
            .nav-pills {
                flex-direction: column;
            }
            
            .nav-pills .nav-link {
                margin: 5px 0;
                width: 100%;
                text-align: center;
                padding: 15px;
                font-size: 1.1rem;
            }
            
            .btn {
                padding: 12px 20px;
                font-size: 1rem;
                margin: 5px 2px;
            }
            
            .table-responsive {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 768px) {
            .header {
                padding: 15px 0;
            }
            
            .header h1 {
                font-size: 1.5rem;
            }
            
            .stat-card {
                padding: 15px;
                margin-bottom: 10px;
            }
            
            .stat-number {
                font-size: 1.5rem;
            }
            
            .stat-label {
                font-size: 0.8rem;
            }
            
            .card {
                margin-bottom: 15px;
                padding: 10px;
            }
            
            .card-header {
                padding: 15px;
                font-size: 1rem;
            }
            
            .card-body {
                padding: 15px;
            }
            
            .form-control {
                padding: 15px;
                font-size: 1rem;
            }
            
            .btn {
                padding: 15px 20px;
                font-size: 1.1rem;
                margin: 8px 2px;
                border-radius: 10px;
            }
            
            .table {
                font-size: 0.8rem;
            }
            
            .table th, .table td {
                padding: 8px 6px;
            }
            
            /* Make buttons full width on mobile */
            .d-grid.gap-2.d-md-flex.justify-content-md-start {
                display: flex !important;
                flex-direction: column;
                gap: 10px;
            }
            
            .d-grid.gap-2.d-md-flex.justify-content-md-start .btn {
                width: 100%;
            }
            
            /* Navigation improvements */
            .btn-group {
                display: flex;
                flex-direction: column;
                width: 100%;
            }
            
            .btn-group .btn {
                margin: 2px 0;
                border-radius: 8px !important;
            }
            
            /* Modal improvements for mobile */
            .modal-dialog {
                margin: 10px;
                max-width: calc(100% - 20px);
            }
            
            .modal-content {
                border-radius: 15px;
            }
            
            .modal-header {
                padding: 20px 15px 15px;
            }
            
            .modal-body {
                padding: 15px;
            }
            
            .modal-footer {
                padding: 15px;
                flex-direction: column;
            }
            
            .modal-footer .btn {
                width: 100%;
                margin: 5px 0;
            }
        }

        /* Touch-friendly improvements */
        .btn:active {
            transform: scale(0.98);
        }
        
        .nav-link:active {
            transform: scale(0.98);
        }

        /* Prevent text selection on touch */
        .btn, .nav-link, .card-header {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            touch-action: manipulation;
        }

        /* Better touch targets */
        .btn, .nav-link, .form-control {
            min-height: 44px;
        }

        /* Tablet landscape specific */
        @media (min-width: 768px) and (max-width: 1024px) and (orientation: landscape) {
            .nav-pills {
                justify-content: center;
            }
            
            .nav-pills .nav-link {
                margin: 0 5px;
                min-width: 120px;
            }
            
            .stat-card {
                padding: 18px;
            }
            
            .btn {
                padding: 12px 18px;
            }
        }

        /* Tablet portrait specific */
        @media (min-width: 768px) and (max-width: 1024px) and (orientation: portrait) {
            .container {
                padding: 15px;
            }
            
            .stat-card {
                padding: 20px;
            }
            
            .card {
                margin-bottom: 20px;
            }
            
            .btn {
                padding: 14px 20px;
                font-size: 1rem;
            }
            
            .table {
                font-size: 0.9rem;
            }
        }

        /* Landscape orientation adjustments */
        @media (orientation: landscape) and (max-height: 500px) {
            .header {
                padding: 10px 0;
            }
            
            .header h1 {
                font-size: 1.3rem;
            }
            
            .container {
                padding: 5px;
            }
            
            .card {
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1>📊 ANA SIOMAI FC - ADMIN DASHBOARD</h1>
                    <p class="mb-0 h5">Complete Sales Analytics & Tax Management</p>
                </div>
                <div class="col-md-4 text-end">
                    <?php echo Auth::getNavigation(); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <!-- Navigation Tabs -->
        <ul class="nav nav-pills justify-content-center mb-4" id="mainTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="dashboard-tab" data-bs-toggle="pill" data-bs-target="#dashboard" type="button" role="tab">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="transactions-tab" data-bs-toggle="pill" data-bs-target="#transactions" type="button" role="tab">
                    <i class="fas fa-receipt me-2"></i>Transactions
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tax-tab" data-bs-toggle="pill" data-bs-target="#tax-management" type="button" role="tab">
                    <i class="fas fa-percentage me-2"></i>Tax Settings
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="export-tab" data-bs-toggle="pill" data-bs-target="#export" type="button" role="tab">
                    <i class="fas fa-download me-2"></i>Export Data
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="mainTabsContent">
            <!-- Dashboard Tab -->
            <div class="tab-pane fade show active" id="dashboard" role="tabpanel">
                <!-- Today's Stats -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-number" id="todayTransactions">0</div>
                            <div class="stat-label">Today's Orders</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-number" id="todayGrossSales">₱0</div>
                            <div class="stat-label">Gross Sales</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-number" id="todayTaxCollected">₱0</div>
                            <div class="stat-label">Tax Collected</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-number" id="todayNetSales">₱0</div>
                            <div class="stat-label">Net Sales</div>
                        </div>
                    </div>
                </div>

                <!-- Monthly Stats -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">📅 This Month's Performance</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center">
                                <h4 class="text-primary" id="monthlyTransactions">0</h4>
                                <small class="text-muted">Total Transactions</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <h4 class="text-success" id="monthlyGrossSales">₱0</h4>
                                <small class="text-muted">Gross Sales</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <h4 class="text-warning" id="monthlyTaxCollected">₱0</h4>
                                <small class="text-muted">Tax Collected</small>
                            </div>
                            <div class="col-md-3 text-center">
                                <h4 class="text-info" id="monthlyNetSales">₱0</h4>
                                <small class="text-muted">Net Sales</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Transactions -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">🧾 Recent Transactions</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="recentTransactionsTable">
                                <thead>
                                    <tr>
                                        <th>Receipt #</th>
                                        <th>Date & Time</th>
                                        <th>Subtotal</th>
                                        <th>Tax</th>
                                        <th>Total</th>
                                        <th>Payment</th>
                                    </tr>
                                </thead>
                                <tbody id="recentTransactionsBody">
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            <div class="spinner-border text-primary me-2" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            Loading transactions...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transactions Tab -->
            <div class="tab-pane fade" id="transactions" role="tabpanel">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">🔍 Transaction Search & Filter</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Start Date</label>
                                <input type="date" class="form-control" id="startDate" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">End Date</label>
                                <input type="date" class="form-control" id="endDate" value="">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-grid">
                                    <button class="btn btn-primary" onclick="searchTransactions()">
                                        <i class="fas fa-search me-2"></i>Search
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-hover" id="allTransactionsTable">
                                <thead>
                                    <tr>
                                        <th>Receipt #</th>
                                        <th>Date & Time</th>
                                        <th>Subtotal</th>
                                        <th>Tax Rate</th>
                                        <th>Tax Amount</th>
                                        <th>Total</th>
                                        <th>Payment Method</th>
                                        <th>Cashier</th>
                                    </tr>
                                </thead>
                                <tbody id="allTransactionsBody">
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            <i class="fas fa-search text-muted me-2"></i>
                                            Use the search filters above to find transactions...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tax Management Tab -->
            <div class="tab-pane fade" id="tax-management" role="tabpanel">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">⚙️ Current Tax Settings</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Tax Name</label>
                                    <input type="text" class="form-control" id="taxName" value="VAT (12%)" placeholder="e.g., VAT, Sales Tax">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tax Rate (%)</label>
                                    <input type="number" class="form-control" id="taxRate" value="12.00" step="0.01" min="0" max="100">
                                </div>
                                <button class="btn btn-success" onclick="updateTaxSettings()">
                                    <i class="fas fa-save me-2"></i>Update Tax Settings
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">📋 Tax Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <h6><i class="fas fa-info-circle me-2"></i>How Tax Calculation Works</h6>
                                    <ul class="mb-0">
                                        <li><strong>Subtotal:</strong> Sum of all items before tax</li>
                                        <li><strong>Tax Amount:</strong> Subtotal × Tax Rate</li>
                                        <li><strong>Total Amount:</strong> Subtotal + Tax Amount</li>
                                        <li><strong>Net Sales:</strong> Revenue after tax deduction</li>
                                    </ul>
                                </div>
                                
                                <div class="alert alert-warning">
                                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Example Calculation</h6>
                                    <p class="mb-1">Order Total: ₱100.00</p>
                                    <p class="mb-1">Tax (12%): ₱12.00</p>
                                    <p class="mb-0"><strong>Customer Pays: ₱112.00</strong></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Export Tab -->
            <div class="tab-pane fade" id="export" role="tabpanel">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">📤 Export Sales Data</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Export Start Date</label>
                                    <input type="date" class="form-control" id="exportStartDate" value="" onchange="previewExportData()">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Export End Date</label>
                                    <input type="date" class="form-control" id="exportEndDate" value="" onchange="previewExportData()">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Preview Data</label>
                                    <button type="button" class="btn btn-outline-primary w-100" onclick="previewExportData()">
                                        <i class="fas fa-eye me-2"></i>Preview Export
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Export Preview Section -->
                        <div id="exportPreview" class="row mb-4" style="display: none;">
                            <div class="col-12">
                                <div class="card bg-light">
                                    <div class="card-header">
                                        <h6 class="mb-0"><i class="fas fa-preview me-2"></i>Export Preview - What Will Be Exported/Archived</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-md-3">
                                                <div class="stat-card bg-white">
                                                    <div class="stat-number text-primary" id="previewTransactions">0</div>
                                                    <div class="stat-label">Transactions</div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="stat-card bg-white">
                                                    <div class="stat-number text-success" id="previewGrossSales">₱0</div>
                                                    <div class="stat-label">Gross Sales</div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="stat-card bg-white">
                                                    <div class="stat-number text-warning" id="previewTaxAmount">₱0</div>
                                                    <div class="stat-label">Tax Collected</div>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="stat-card bg-white">
                                                    <div class="stat-number text-info" id="previewNetSales">₱0</div>
                                                    <div class="stat-label">Net Sales</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="alert alert-info mt-3 mb-0">
                                            <small><i class="fas fa-info-circle me-2"></i><span id="previewDateRange">Select dates above to preview export data</span></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-start">
                            <button class="btn btn-success" onclick="exportToCSV(false)">
                                <i class="fas fa-download me-2"></i>Export Only
                            </button>
                            <button class="btn btn-warning" onclick="exportToCSV(true)">
                                <i class="fas fa-archive me-2"></i>Export & Archive
                            </button>
                            <button class="btn btn-info" onclick="viewArchivedTransactions()">
                                <i class="fas fa-history me-2"></i>View Archive
                            </button>
                        </div>
                        
                        <div class="alert alert-info mt-3">
                            <h6><i class="fas fa-info-circle me-2"></i>Export Options</h6>
                            <ul class="mb-0">
                                <li><strong>📤 Export Only:</strong> Downloads CSV without removing data from database</li>
                                <li><strong>📦 Export & Archive:</strong> Downloads CSV and moves old transactions to archive (cleans active database)</li>
                                <li><strong>📚 View Archive:</strong> See all previously archived transactions</li>
                            </ul>
                        </div>
                        
                        <div class="alert alert-warning mt-2">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>Archive Warning</h6>
                            <p class="mb-0"><strong>Export & Archive</strong> will permanently move transactions from your active database to archive storage. This helps keep your active database fast, but archived transactions won't appear in daily reports. You can restore them if needed.</p>
                        </div>

                        <!-- SIMPLE ARCHIVE BUTTONS - ALWAYS VISIBLE -->
                        <div class="mt-4 p-4 bg-light rounded">
                            <h5 class="text-center mb-3">🗄️ ARCHIVE CENTER</h5>
                            <div class="row text-center">
                                <div class="col-md-4 mb-3">
                                    <button class="btn btn-warning btn-lg w-100" onclick="quickArchive()">
                                        <i class="fas fa-archive me-2"></i><br>
                                        <strong>ARCHIVE OLD DATA</strong><br>
                                        <small>Move to Archive</small>
                                    </button>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <button class="btn btn-info btn-lg w-100" onclick="quickViewArchive()">
                                        <i class="fas fa-history me-2"></i><br>
                                        <strong>VIEW ARCHIVE</strong><br>
                                        <small>See Archived Data</small>
                                    </button>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <button class="btn btn-success btn-lg w-100" onclick="quickRestore()">
                                        <i class="fas fa-undo me-2"></i><br>
                                        <strong>RESTORE DATA</strong><br>
                                        <small>Bring Back Archive</small>
                                    </button>
                                </div>
                            </div>
                            <div class="alert alert-primary mt-3 mb-0">
                                <strong>Quick Archive Actions:</strong> These buttons work with your current date selection above.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Initialize dates
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('startDate').value = today;
            document.getElementById('endDate').value = today;
            document.getElementById('exportStartDate').value = today;
            document.getElementById('exportEndDate').value = today;
            
            // Load initial data
            loadDashboardData();
            loadCurrentTaxRate();
        });

        // Load dashboard data
        async function loadDashboardData() {
            try {
                // Load today's data
                const todayResponse = await fetch('database.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'get_daily_report' })
                });
                const todayData = await todayResponse.json();
                
                // Update today's stats
                document.getElementById('todayTransactions').textContent = todayData.total_transactions || 0;
                document.getElementById('todayGrossSales').textContent = '₱' + (parseFloat(todayData.gross_sales || 0)).toFixed(2);
                document.getElementById('todayTaxCollected').textContent = '₱' + (parseFloat(todayData.total_tax || 0)).toFixed(2);
                document.getElementById('todayNetSales').textContent = '₱' + (parseFloat(todayData.net_sales || 0)).toFixed(2);
                
                // Load monthly data
                const monthlyResponse = await fetch('database.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'get_monthly_report' })
                });
                const monthlyData = await monthlyResponse.json();
                
                // Update monthly stats
                document.getElementById('monthlyTransactions').textContent = monthlyData.total_transactions || 0;
                document.getElementById('monthlyGrossSales').textContent = '₱' + (parseFloat(monthlyData.total_gross_sales || 0)).toFixed(2);
                document.getElementById('monthlyTaxCollected').textContent = '₱' + (parseFloat(monthlyData.total_tax_collected || 0)).toFixed(2);
                document.getElementById('monthlyNetSales').textContent = '₱' + (parseFloat(monthlyData.total_net_sales || 0)).toFixed(2);
                
                // Load recent transactions
                loadRecentTransactions();
                
            } catch (error) {
                console.error('Error loading dashboard data:', error);
                showNotification('Error loading dashboard data', 'error');
            }
        }

        // Load recent transactions
        async function loadRecentTransactions() {
            try {
                const response = await fetch('database.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        action: 'get_transactions',
                        limit: 10
                    })
                });
                const transactions = await response.json();
                
                const tbody = document.querySelector('#recentTransactionsBody');
                
                if (!Array.isArray(transactions) || transactions.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="6" class="text-center">
                                <div class="text-muted">
                                    <i class="fas fa-receipt fa-2x mb-2"></i><br>
                                    No transactions found<br>
                                    <small>Start using the POS system to see transactions here</small>
                                </div>
                            </td>
                        </tr>
                    `;
                    return;
                }
                
                tbody.innerHTML = transactions.map(t => `
                    <tr>
                        <td>
                            <strong class="text-primary">${t.receipt_number || 'N/A'}</strong>
                        </td>
                        <td>
                            <small>
                                ${new Date(t.transaction_date).toLocaleDateString()}<br>
                                ${new Date(t.transaction_date).toLocaleTimeString()}
                            </small>
                        </td>
                        <td>₱${parseFloat(t.subtotal || 0).toFixed(2)}</td>
                        <td>₱${parseFloat(t.tax_amount || 0).toFixed(2)}</td>
                        <td><strong class="text-success">₱${parseFloat(t.total_amount || 0).toFixed(2)}</strong></td>
                        <td>
                            <span class="badge bg-success">${t.payment_method || 'Cash'}</span><br>
                            <small class="text-muted">${t.cashier_name || 'Unknown'}</small>
                        </td>
                    </tr>
                `).join('');
                
            } catch (error) {
                console.error('Error loading recent transactions:', error);
                const tbody = document.querySelector('#recentTransactionsBody');
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center text-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Error loading transactions: ${error.message}
                        </td>
                    </tr>
                `;
            }
        }

        // Search transactions
        async function searchTransactions() {
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            
            if (!startDate || !endDate) {
                showNotification('Please select both start and end dates', 'warning');
                return;
            }
            
            try {
                const response = await fetch('database.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        action: 'get_transactions',
                        start_date: startDate,
                        end_date: endDate,
                        limit: 1000
                    })
                });
                const transactions = await response.json();
                
                const tbody = document.querySelector('#allTransactionsBody');
                
                if (!Array.isArray(transactions) || transactions.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="8" class="text-center">
                                <div class="text-muted">
                                    <i class="fas fa-search fa-2x mb-2"></i><br>
                                    No transactions found for the selected period<br>
                                    <small>Try adjusting your date range</small>
                                </div>
                            </td>
                        </tr>
                    `;
                    return;
                }
                
                tbody.innerHTML = transactions.map(t => `
                    <tr>
                        <td><strong class="text-primary">${t.receipt_number || 'N/A'}</strong></td>
                        <td>
                            <small>
                                ${new Date(t.transaction_date).toLocaleDateString()}<br>
                                ${new Date(t.transaction_date).toLocaleTimeString()}
                            </small>
                        </td>
                        <td>₱${parseFloat(t.subtotal || 0).toFixed(2)}</td>
                        <td>
                            <span class="badge bg-info">${parseFloat(t.tax_rate || 0).toFixed(1)}%</span>
                        </td>
                        <td>₱${parseFloat(t.tax_amount || 0).toFixed(2)}</td>
                        <td><strong class="text-success">₱${parseFloat(t.total_amount || 0).toFixed(2)}</strong></td>
                        <td>
                            <span class="badge bg-primary">${t.payment_method || 'Cash'}</span>
                        </td>
                        <td>
                            <small>
                                <i class="fas fa-user me-1"></i>${t.cashier_name || 'Unknown'}
                            </small>
                        </td>
                    </tr>
                `).join('');
                
                showNotification(`Found ${transactions.length} transactions`, 'success');
                
            } catch (error) {
                console.error('Error searching transactions:', error);
                showNotification('Error searching transactions', 'error');
            }
        }

        // Load current tax rate
        async function loadCurrentTaxRate() {
            try {
                const response = await fetch('database.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'get_tax_rate' })
                });
                const data = await response.json();
                
                document.getElementById('taxRate').value = data.tax_rate;
                
            } catch (error) {
                console.error('Error loading tax rate:', error);
            }
        }

        // Update tax settings
        async function updateTaxSettings() {
            const taxRate = document.getElementById('taxRate').value;
            const taxName = document.getElementById('taxName').value;
            
            if (!taxRate || taxRate < 0 || taxRate > 100) {
                showNotification('Please enter a valid tax rate (0-100%)', 'warning');
                return;
            }
            
            try {
                const response = await fetch('database.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        action: 'update_tax_rate',
                        tax_rate: parseFloat(taxRate),
                        tax_name: taxName
                    })
                });
                const result = await response.json();
                
                if (result.success) {
                    showNotification('Tax settings updated successfully!', 'success');
                } else {
                    showNotification('Error updating tax settings', 'error');
                }
                
            } catch (error) {
                console.error('Error updating tax settings:', error);
                showNotification('Error updating tax settings', 'error');
            }
        }

        // Export to CSV
        function exportToCSV(archive = false) {
            const startDate = document.getElementById('exportStartDate').value;
            const endDate = document.getElementById('exportEndDate').value;
            
            if (!startDate || !endDate) {
                showNotification('Please select both start and end dates', 'warning');
                return;
            }
            
            const archiveParam = archive ? '&archive=true' : '';
            const actionText = archive ? 'Export & Archive' : 'CSV Export';
            const warningText = archive ? 
                `⚠️ This will EXPORT and ARCHIVE transactions from ${startDate} to ${endDate}.\n\nArchived transactions will be moved from your active database to archive storage.\n\nContinue?` :
                `Export transactions from ${startDate} to ${endDate} to CSV file?\n\nTransactions will remain in your active database.`;
            
            if (!confirm(warningText)) {
                return;
            }
            
            const url = `database.php?export=csv&start_date=${startDate}&end_date=${endDate}${archiveParam}`;
            window.open(url, '_blank');
            
            if (archive) {
                showNotification('🗄️ Export & Archive completed! Transactions moved to archive.', 'warning');
                // Refresh the dashboard to show updated numbers
                setTimeout(() => {
                    loadDashboardData();
                }, 2000);
            } else {
                showNotification('📤 CSV export completed!', 'success');
            }
        }
        
        // View archived transactions
        async function viewArchivedTransactions() {
            try {
                const response = await fetch('database.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        action: 'get_archived_transactions',
                        limit: 100
                    })
                });
                const archivedTransactions = await response.json();
                
                if (!Array.isArray(archivedTransactions) || archivedTransactions.length === 0) {
                    showNotification('No archived transactions found', 'info');
                    return;
                }
                
                // Create modal to show archived transactions
                const modal = document.createElement('div');
                modal.className = 'modal fade';
                modal.innerHTML = `
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">📚 Archived Transactions (${archivedTransactions.length})</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Receipt #</th>
                                                <th>Transaction Date</th>
                                                <th>Subtotal</th>
                                                <th>Tax</th>
                                                <th>Total</th>
                                                <th>Cashier</th>
                                                <th>Archived Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            ${archivedTransactions.map(t => `
                                                <tr>
                                                    <td><strong>${t.receipt_number || 'N/A'}</strong></td>
                                                    <td>${new Date(t.transaction_date).toLocaleString()}</td>
                                                    <td>₱${parseFloat(t.subtotal || 0).toFixed(2)}</td>
                                                    <td>₱${parseFloat(t.tax_amount || 0).toFixed(2)}</td>
                                                    <td><strong>₱${parseFloat(t.total_amount || 0).toFixed(2)}</strong></td>
                                                    <td>${t.cashier_name || 'Unknown'}</td>
                                                    <td><small>${new Date(t.archived_date).toLocaleDateString()}</small></td>
                                                </tr>
                                            `).join('')}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary" onclick="restoreArchivedTransactions()">
                                    <i class="fas fa-undo me-2"></i>Restore Archive
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                
                document.body.appendChild(modal);
                const bootstrapModal = new bootstrap.Modal(modal);
                bootstrapModal.show();
                
                modal.addEventListener('hidden.bs.modal', () => {
                    modal.remove();
                });
                
            } catch (error) {
                console.error('Error loading archived transactions:', error);
                showNotification('Error loading archived transactions', 'error');
            }
        }
        
        // Restore archived transactions
        async function restoreArchivedTransactions() {
            const startDate = prompt('Enter start date to restore (YYYY-MM-DD):');
            const endDate = prompt('Enter end date to restore (YYYY-MM-DD):');
            
            if (!startDate || !endDate) {
                showNotification('Both dates are required', 'warning');
                return;
            }
            
            if (!confirm(`Restore archived transactions from ${startDate} to ${endDate}?\n\nThis will move them back to your active database.`)) {
                return;
            }
            
            try {
                const response = await fetch('database.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        action: 'restore_transactions',
                        start_date: startDate,
                        end_date: endDate
                    })
                });
                const result = await response.json();
                
                if (result.success) {
                    showNotification(`✅ ${result.message}`, 'success');
                    loadDashboardData(); // Refresh dashboard
                    
                    // Close modal if open
                    const modal = document.querySelector('.modal.show');
                    if (modal) {
                        bootstrap.Modal.getInstance(modal).hide();
                    }
                } else {
                    showNotification(`❌ ${result.error}`, 'error');
                }
                
            } catch (error) {
                console.error('Error restoring transactions:', error);
                showNotification('Error restoring transactions', 'error');
            }
        }



        // Preview export data
        async function previewExportData() {
            const startDate = document.getElementById('exportStartDate').value;
            const endDate = document.getElementById('exportEndDate').value;
            
            if (!startDate || !endDate) {
                document.getElementById('exportPreview').style.display = 'none';
                return;
            }
            
            try {
                const response = await fetch('database.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ 
                        action: 'get_transactions',
                        start_date: startDate,
                        end_date: endDate,
                        limit: 10000
                    })
                });
                const transactions = await response.json();
                
                // Calculate totals
                let totalTransactions = 0;
                let grossSales = 0;
                let taxAmount = 0;
                let netSales = 0;
                
                if (Array.isArray(transactions)) {
                    totalTransactions = transactions.length;
                    transactions.forEach(t => {
                        grossSales += parseFloat(t.total_amount || 0);
                        taxAmount += parseFloat(t.tax_amount || 0);
                        netSales += parseFloat(t.subtotal || 0);
                    });
                }
                
                // Update preview display
                document.getElementById('previewTransactions').textContent = totalTransactions;
                document.getElementById('previewGrossSales').textContent = '₱' + grossSales.toFixed(2);
                document.getElementById('previewTaxAmount').textContent = '₱' + taxAmount.toFixed(2);
                document.getElementById('previewNetSales').textContent = '₱' + netSales.toFixed(2);
                document.getElementById('previewDateRange').textContent = `Data from ${startDate} to ${endDate} (${totalTransactions} transactions found)`;
                
                // Show preview section
                document.getElementById('exportPreview').style.display = 'block';
                
                if (totalTransactions === 0) {
                    showNotification('No transactions found for the selected date range', 'info');
                }
                
            } catch (error) {
                console.error('Error previewing export data:', error);
                showNotification('Error loading preview data', 'error');
                document.getElementById('exportPreview').style.display = 'none';
            }
        }

        // Show notification
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `alert alert-${type === 'success' ? 'success' : type === 'warning' ? 'warning' : type === 'error' ? 'danger' : 'info'} position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            notification.innerHTML = `
                ${message}
                <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 5000);
        }

        // Auto-refresh dashboard every 30 seconds
        setInterval(loadDashboardData, 30000);

        // Quick Archive Functions
        function quickArchive() {
            const startDate = document.getElementById('exportStartDate').value;
            const endDate = document.getElementById('exportEndDate').value;
            
            if (!startDate || !endDate) {
                alert('⚠️ Please select start and end dates first!');
                return;
            }
            
            if (confirm(`🗄️ ARCHIVE TRANSACTIONS\n\nThis will move transactions from ${startDate} to ${endDate} to archive storage.\n\nThey will be removed from your active database but safely stored in archive.\n\nContinue?`)) {
                exportToCSV(true); // Use existing export & archive function
            }
        }

        function quickViewArchive() {
            viewArchivedTransactions(); // Use existing view archive function
        }

        function quickRestore() {
            const startDate = prompt('Enter START date to restore (YYYY-MM-DD):');
            const endDate = prompt('Enter END date to restore (YYYY-MM-DD):');
            
            if (startDate && endDate) {
                if (confirm(`📤 RESTORE FROM ARCHIVE\n\nThis will move archived transactions from ${startDate} to ${endDate} back to your active database.\n\nContinue?`)) {
                    restoreArchivedTransactions(startDate, endDate);
                }
            }
        }
    </script>
</body>
</html>