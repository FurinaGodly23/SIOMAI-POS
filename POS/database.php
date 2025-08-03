<?php
// Ana Siomai FC - Database Management System
// Complete tracking and recording system with tax management

class Database {
    private $pdo;
    
    public function __construct() {
        try {
            $this->pdo = new PDO('sqlite:anasiomai_records.db');
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->initializeTables();
        } catch(PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
    
    private function initializeTables() {
        // Transactions table - records every sale
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS transactions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            transaction_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            subtotal DECIMAL(10,2) NOT NULL,
            tax_rate DECIMAL(5,2) NOT NULL,
            tax_amount DECIMAL(10,2) NOT NULL,
            total_amount DECIMAL(10,2) NOT NULL,
            payment_method VARCHAR(50) DEFAULT 'Cash',
            cashier_name VARCHAR(100) DEFAULT 'System',
            notes TEXT,
            receipt_number VARCHAR(50) UNIQUE
        )");
        
        // Transaction items table - detailed items per transaction
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS transaction_items (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            transaction_id INTEGER,
            item_id VARCHAR(50) NOT NULL,
            item_name VARCHAR(100) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            quantity INTEGER NOT NULL,
            total DECIMAL(10,2) NOT NULL,
            FOREIGN KEY (transaction_id) REFERENCES transactions(id)
        )");
        
        // Tax settings table
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS tax_settings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            tax_rate DECIMAL(5,2) NOT NULL DEFAULT 12.00,
            tax_name VARCHAR(50) DEFAULT 'VAT',
            is_active INTEGER DEFAULT 1,
            updated_date DATETIME DEFAULT CURRENT_TIMESTAMP
        )");
        
        // Daily summaries table for quick reporting
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS daily_summaries (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            summary_date DATE UNIQUE,
            total_transactions INTEGER DEFAULT 0,
            gross_sales DECIMAL(10,2) DEFAULT 0,
            total_tax DECIMAL(10,2) DEFAULT 0,
            net_sales DECIMAL(10,2) DEFAULT 0,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");
        
        // System settings
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS system_settings (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            setting_name VARCHAR(50) UNIQUE,
            setting_value TEXT,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");
        
        // Archive tables for old transactions
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS archived_transactions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            original_id INTEGER,
            transaction_date DATETIME,
            subtotal DECIMAL(10,2) NOT NULL,
            tax_rate DECIMAL(5,2) NOT NULL,
            tax_amount DECIMAL(10,2) NOT NULL,
            total_amount DECIMAL(10,2) NOT NULL,
            payment_method VARCHAR(50) DEFAULT 'Cash',
            cashier_name VARCHAR(100) DEFAULT 'System',
            notes TEXT,
            receipt_number VARCHAR(50),
            archived_date DATETIME DEFAULT CURRENT_TIMESTAMP
        )");
        
        $this->pdo->exec("CREATE TABLE IF NOT EXISTS archived_transaction_items (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            archived_transaction_id INTEGER,
            original_transaction_id INTEGER,
            item_id VARCHAR(50) NOT NULL,
            item_name VARCHAR(100) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            quantity INTEGER NOT NULL,
            total DECIMAL(10,2) NOT NULL,
            FOREIGN KEY (archived_transaction_id) REFERENCES archived_transactions(id)
        )");
        
        // Insert default tax rate if not exists
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM tax_settings");
        if ($stmt->fetchColumn() == 0) {
            $this->pdo->exec("INSERT INTO tax_settings (tax_rate, tax_name) VALUES (12.00, 'VAT (12%)')");
        }
        
        // Insert default system settings
        $this->pdo->exec("INSERT OR IGNORE INTO system_settings (setting_name, setting_value) VALUES 
            ('store_name', 'Ana Siomai FC'),
            ('store_address', 'Your Store Address'),
            ('store_phone', '0956-710-3416'),
            ('store_facebook', '@anasiomaicf'),
            ('receipt_footer', 'Thank you for your purchase! Visit us again soon! 🥟')");
    }
    
    public function getCurrentTaxRate() {
        $stmt = $this->pdo->query("SELECT tax_rate FROM tax_settings WHERE is_active = 1 ORDER BY id DESC LIMIT 1");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['tax_rate'] : 12.00;
    }
    
    public function updateTaxRate($rate, $name = 'VAT') {
        $stmt = $this->pdo->prepare("UPDATE tax_settings SET tax_rate = ?, tax_name = ?, updated_date = CURRENT_TIMESTAMP WHERE is_active = 1");
        return $stmt->execute([$rate, $name]);
    }
    
    public function recordTransaction($items, $paymentMethod = 'Cash', $cashierName = 'System') {
        try {
            $this->pdo->beginTransaction();
            
            // Calculate totals
            $subtotal = 0;
            foreach ($items as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }
            
            $taxRate = $this->getCurrentTaxRate();
            $taxAmount = $subtotal * ($taxRate / 100);
            $totalAmount = $subtotal + $taxAmount;
            
            $receiptNumber = 'ASF-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            
            // Insert transaction
            $stmt = $this->pdo->prepare("INSERT INTO transactions 
                (subtotal, tax_rate, tax_amount, total_amount, payment_method, cashier_name, receipt_number) 
                VALUES (?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->execute([$subtotal, $taxRate, $taxAmount, $totalAmount, $paymentMethod, $cashierName, $receiptNumber]);
            
            $transactionId = $this->pdo->lastInsertId();
            
            // Insert transaction items
            $stmt = $this->pdo->prepare("INSERT INTO transaction_items 
                (transaction_id, item_id, item_name, price, quantity, total) 
                VALUES (?, ?, ?, ?, ?, ?)");
            
            foreach ($items as $item) {
                $itemTotal = $item['price'] * $item['quantity'];
                $stmt->execute([
                    $transactionId, 
                    $item['id'], 
                    $item['name'], 
                    $item['price'], 
                    $item['quantity'], 
                    $itemTotal
                ]);
            }
            
            // Update daily summary
            $this->updateDailySummary(date('Y-m-d'), $totalAmount, $taxAmount, $subtotal);
            
            $this->pdo->commit();
            
            return [
                'success' => true,
                'transaction_id' => $transactionId,
                'receipt_number' => $receiptNumber,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $totalAmount
            ];
            
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    private function updateDailySummary($date, $totalAmount, $taxAmount, $netAmount) {
        $stmt = $this->pdo->prepare("INSERT OR REPLACE INTO daily_summaries 
            (summary_date, total_transactions, gross_sales, total_tax, net_sales, updated_at) 
            VALUES (?, 
                COALESCE((SELECT total_transactions FROM daily_summaries WHERE summary_date = ?), 0) + 1,
                COALESCE((SELECT gross_sales FROM daily_summaries WHERE summary_date = ?), 0) + ?,
                COALESCE((SELECT total_tax FROM daily_summaries WHERE summary_date = ?), 0) + ?,
                COALESCE((SELECT net_sales FROM daily_summaries WHERE summary_date = ?), 0) + ?,
                CURRENT_TIMESTAMP)");
        
        $stmt->execute([$date, $date, $date, $totalAmount, $date, $taxAmount, $date, $netAmount]);
    }
    
    public function getDailyReport($date = null) {
        $date = $date ?: date('Y-m-d');
        $stmt = $this->pdo->prepare("SELECT * FROM daily_summaries WHERE summary_date = ?");
        $stmt->execute([$date]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getTransactions($startDate = null, $endDate = null, $limit = 100) {
        $startDate = $startDate ?: date('Y-m-d');
        $endDate = $endDate ?: date('Y-m-d');
        
        $stmt = $this->pdo->prepare("SELECT * FROM transactions 
            WHERE DATE(transaction_date) BETWEEN ? AND ? 
            ORDER BY transaction_date DESC LIMIT ?");
        
        $stmt->execute([$startDate, $endDate, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getTransactionDetails($transactionId) {
        $stmt = $this->pdo->prepare("SELECT t.*, ti.* FROM transactions t 
            LEFT JOIN transaction_items ti ON t.id = ti.transaction_id 
            WHERE t.id = ?");
        
        $stmt->execute([$transactionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getMonthlyReport($year = null, $month = null) {
        $year = $year ?: date('Y');
        $month = $month ?: date('m');
        
        $stmt = $this->pdo->prepare("SELECT 
            COUNT(*) as total_transactions,
            SUM(gross_sales) as total_gross_sales,
            SUM(total_tax) as total_tax_collected,
            SUM(net_sales) as total_net_sales,
            AVG(gross_sales) as avg_daily_sales
            FROM daily_summaries 
            WHERE strftime('%Y', summary_date) = ? AND strftime('%m', summary_date) = ?");
        
        $stmt->execute([$year, str_pad($month, 2, '0', STR_PAD_LEFT)]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function exportToCSV($startDate, $endDate, $archiveAfterExport = false) {
        $transactions = $this->getTransactions($startDate, $endDate, 10000);
        
        if (empty($transactions)) {
            return ['success' => false, 'error' => 'No transactions found for the selected date range'];
        }
        
        $filename = "anasiomai_sales_" . $startDate . "_to_" . $endDate . ".csv";
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // CSV Headers
        fputcsv($output, [
            'Receipt Number', 'Date', 'Time', 'Subtotal', 'Tax Rate (%)', 
            'Tax Amount', 'Total Amount', 'Payment Method', 'Cashier'
        ]);
        
        foreach ($transactions as $transaction) {
            fputcsv($output, [
                $transaction['receipt_number'],
                date('Y-m-d', strtotime($transaction['transaction_date'])),
                date('H:i:s', strtotime($transaction['transaction_date'])),
                number_format($transaction['subtotal'], 2),
                number_format($transaction['tax_rate'], 2),
                number_format($transaction['tax_amount'], 2),
                number_format($transaction['total_amount'], 2),
                $transaction['payment_method'],
                $transaction['cashier_name']
            ]);
        }
        
        fclose($output);
        
        // Archive transactions if requested
        if ($archiveAfterExport) {
            $this->archiveTransactions($startDate, $endDate);
        }
        
        exit;
    }
    
    public function archiveTransactions($startDate, $endDate) {
        try {
            $this->pdo->beginTransaction();
            
            // Get transactions to archive
            $transactions = $this->getTransactions($startDate, $endDate, 10000);
            
            foreach ($transactions as $transaction) {
                // Insert into archive table
                $stmt = $this->pdo->prepare("INSERT INTO archived_transactions 
                    (original_id, transaction_date, subtotal, tax_rate, tax_amount, total_amount, 
                     payment_method, cashier_name, notes, receipt_number) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                $stmt->execute([
                    $transaction['id'],
                    $transaction['transaction_date'],
                    $transaction['subtotal'],
                    $transaction['tax_rate'],
                    $transaction['tax_amount'],
                    $transaction['total_amount'],
                    $transaction['payment_method'],
                    $transaction['cashier_name'],
                    $transaction['notes'] ?? '',
                    $transaction['receipt_number']
                ]);
                
                $archivedTransactionId = $this->pdo->lastInsertId();
                
                // Get and archive transaction items
                $itemStmt = $this->pdo->prepare("SELECT * FROM transaction_items WHERE transaction_id = ?");
                $itemStmt->execute([$transaction['id']]);
                $items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($items as $item) {
                    $archiveItemStmt = $this->pdo->prepare("INSERT INTO archived_transaction_items 
                        (archived_transaction_id, original_transaction_id, item_id, item_name, price, quantity, total) 
                        VALUES (?, ?, ?, ?, ?, ?, ?)");
                    
                    $archiveItemStmt->execute([
                        $archivedTransactionId,
                        $item['transaction_id'],
                        $item['item_id'],
                        $item['item_name'],
                        $item['price'],
                        $item['quantity'],
                        $item['total']
                    ]);
                }
                
                // Delete original transaction items
                $deleteItemsStmt = $this->pdo->prepare("DELETE FROM transaction_items WHERE transaction_id = ?");
                $deleteItemsStmt->execute([$transaction['id']]);
                
                // Delete original transaction
                $deleteTransactionStmt = $this->pdo->prepare("DELETE FROM transactions WHERE id = ?");
                $deleteTransactionStmt->execute([$transaction['id']]);
            }
            
            // Update daily summaries to reflect archived transactions
            $this->updateDailySummariesAfterArchive($startDate, $endDate);
            
            $this->pdo->commit();
            
            return [
                'success' => true, 
                'archived_count' => count($transactions),
                'message' => count($transactions) . ' transactions archived successfully'
            ];
            
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return ['success' => false, 'error' => 'Archive failed: ' . $e->getMessage()];
        }
    }
    
    private function updateDailySummariesAfterArchive($startDate, $endDate) {
        // Recalculate daily summaries for the affected date range
        $stmt = $this->pdo->prepare("SELECT DATE(transaction_date) as date,
            COUNT(*) as count,
            SUM(total_amount) as gross,
            SUM(tax_amount) as tax,
            SUM(subtotal) as net
            FROM transactions 
            WHERE DATE(transaction_date) BETWEEN ? AND ?
            GROUP BY DATE(transaction_date)");
        
        $stmt->execute([$startDate, $endDate]);
        $summaries = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Update or delete daily summaries
        foreach ($summaries as $summary) {
            $updateStmt = $this->pdo->prepare("UPDATE daily_summaries SET 
                total_transactions = ?, gross_sales = ?, total_tax = ?, net_sales = ?, updated_at = CURRENT_TIMESTAMP
                WHERE summary_date = ?");
            
            $updateStmt->execute([
                $summary['count'],
                $summary['gross'],
                $summary['tax'],
                $summary['net'],
                $summary['date']
            ]);
        }
        
        // Delete summaries for dates with no remaining transactions
        $deleteStmt = $this->pdo->prepare("DELETE FROM daily_summaries 
            WHERE summary_date BETWEEN ? AND ? 
            AND summary_date NOT IN (
                SELECT DISTINCT DATE(transaction_date) FROM transactions 
                WHERE DATE(transaction_date) BETWEEN ? AND ?
            )");
        
        $deleteStmt->execute([$startDate, $endDate, $startDate, $endDate]);
    }
    
    public function getArchivedTransactions($startDate = null, $endDate = null, $limit = 100) {
        $startDate = $startDate ?: date('Y-m-d', strtotime('-1 year'));
        $endDate = $endDate ?: date('Y-m-d');
        
        $stmt = $this->pdo->prepare("SELECT * FROM archived_transactions 
            WHERE DATE(transaction_date) BETWEEN ? AND ? 
            ORDER BY transaction_date DESC LIMIT ?");
        
        $stmt->execute([$startDate, $endDate, $limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function restoreTransactions($startDate, $endDate) {
        try {
            $this->pdo->beginTransaction();
            
            // Get archived transactions to restore
            $stmt = $this->pdo->prepare("SELECT * FROM archived_transactions 
                WHERE DATE(transaction_date) BETWEEN ? AND ?");
            $stmt->execute([$startDate, $endDate]);
            $archivedTransactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($archivedTransactions as $archived) {
                // Restore transaction
                $restoreStmt = $this->pdo->prepare("INSERT INTO transactions 
                    (transaction_date, subtotal, tax_rate, tax_amount, total_amount, 
                     payment_method, cashier_name, notes, receipt_number) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                $restoreStmt->execute([
                    $archived['transaction_date'],
                    $archived['subtotal'],
                    $archived['tax_rate'],
                    $archived['tax_amount'],
                    $archived['total_amount'],
                    $archived['payment_method'],
                    $archived['cashier_name'],
                    $archived['notes'],
                    $archived['receipt_number']
                ]);
                
                $restoredTransactionId = $this->pdo->lastInsertId();
                
                // Restore transaction items
                $itemStmt = $this->pdo->prepare("SELECT * FROM archived_transaction_items 
                    WHERE archived_transaction_id = ?");
                $itemStmt->execute([$archived['id']]);
                $items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach ($items as $item) {
                    $restoreItemStmt = $this->pdo->prepare("INSERT INTO transaction_items 
                        (transaction_id, item_id, item_name, price, quantity, total) 
                        VALUES (?, ?, ?, ?, ?, ?)");
                    
                    $restoreItemStmt->execute([
                        $restoredTransactionId,
                        $item['item_id'],
                        $item['item_name'],
                        $item['price'],
                        $item['quantity'],
                        $item['total']
                    ]);
                }
                
                // Delete from archive
                $deleteItemsStmt = $this->pdo->prepare("DELETE FROM archived_transaction_items 
                    WHERE archived_transaction_id = ?");
                $deleteItemsStmt->execute([$archived['id']]);
                
                $deleteTransactionStmt = $this->pdo->prepare("DELETE FROM archived_transactions WHERE id = ?");
                $deleteTransactionStmt->execute([$archived['id']]);
            }
            
            // Recalculate daily summaries
            foreach ($archivedTransactions as $transaction) {
                $date = date('Y-m-d', strtotime($transaction['transaction_date']));
                $this->updateDailySummary($date, $transaction['total_amount'], 
                    $transaction['tax_amount'], $transaction['subtotal']);
            }
            
            $this->pdo->commit();
            
            return [
                'success' => true, 
                'restored_count' => count($archivedTransactions),
                'message' => count($archivedTransactions) . ' transactions restored successfully'
            ];
            
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return ['success' => false, 'error' => 'Restore failed: ' . $e->getMessage()];
        }
    }
}

// API Endpoint Handler
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    $db = new Database();
    $input = json_decode(file_get_contents('php://input'), true);
    
    switch ($input['action'] ?? '') {
        case 'record_transaction':
            $result = $db->recordTransaction(
                $input['items'], 
                $input['payment_method'] ?? 'Cash', 
                $input['cashier_name'] ?? 'System'
            );
            echo json_encode($result);
            break;
            
        case 'get_tax_rate':
            echo json_encode(['tax_rate' => $db->getCurrentTaxRate()]);
            break;
            
        case 'update_tax_rate':
            $result = $db->updateTaxRate($input['tax_rate'], $input['tax_name'] ?? 'VAT');
            echo json_encode(['success' => $result]);
            break;
            
        case 'get_daily_report':
            $report = $db->getDailyReport($input['date'] ?? null);
            echo json_encode($report ?: []);
            break;
            
        case 'get_monthly_report':
            $report = $db->getMonthlyReport($input['year'] ?? null, $input['month'] ?? null);
            echo json_encode($report ?: []);
            break;
            
        case 'get_transactions':
            $transactions = $db->getTransactions(
                $input['start_date'] ?? null, 
                $input['end_date'] ?? null, 
                $input['limit'] ?? 100
            );
            echo json_encode($transactions);
            break;
            
        case 'archive_transactions':
            $result = $db->archiveTransactions($input['start_date'], $input['end_date']);
            echo json_encode($result);
            break;
            
        case 'get_archived_transactions':
            $transactions = $db->getArchivedTransactions(
                $input['start_date'] ?? null, 
                $input['end_date'] ?? null, 
                $input['limit'] ?? 100
            );
            echo json_encode($transactions);
            break;
            
        case 'restore_transactions':
            $result = $db->restoreTransactions($input['start_date'], $input['end_date']);
            echo json_encode($result);
            break;
            
        default:
            echo json_encode(['error' => 'Invalid action']);
    }
}

// Export endpoint
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['export'])) {
    $db = new Database();
    $archiveAfterExport = isset($_GET['archive']) && $_GET['archive'] === 'true';
    $db->exportToCSV(
        $_GET['start_date'] ?? date('Y-m-d'), 
        $_GET['end_date'] ?? date('Y-m-d'),
        $archiveAfterExport
    );
}
?>