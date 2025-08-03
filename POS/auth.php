<?php
// Ana Siomai FC - Authentication System
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Auth {
    
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header('Location: login.php');
            exit;
        }
    }
    
    public static function requireAdmin() {
        self::requireLogin();
        if (!self::isAdmin()) {
            header('Location: pos.php?error=access_denied');
            exit;
        }
    }
    
    public static function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }
    
    public static function isUser() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'user';
    }
    
    public static function getUserName() {
        return $_SESSION['user_name'] ?? 'User';
    }
    
    public static function getUserRole() {
        return $_SESSION['user_role'] ?? 'user';
    }
    
    public static function getUserId() {
        return $_SESSION['user_id'] ?? '';
    }
    
    public static function getLoginTime() {
        return $_SESSION['login_time'] ?? '';
    }
    
    public static function logout() {
        session_destroy();
        header('Location: login.php?logout=1');
        exit;
    }
    
    public static function getNavigation() {
        $userName = self::getUserName();
        $userRole = self::getUserRole();
        $isAdmin = self::isAdmin();
        
        $html = '<div class="user-info d-flex align-items-center gap-3">';
        
        // User info
        $roleIcon = $isAdmin ? 'fas fa-crown' : 'fas fa-user';
        $roleClass = $isAdmin ? 'text-warning' : 'text-info';
        
        $html .= '<div class="text-white">';
        $html .= '<i class="' . $roleIcon . ' ' . $roleClass . ' me-1"></i>';
        $html .= '<strong>' . $userName . '</strong><br>';
        $html .= '<small>' . ucfirst($userRole) . '</small>';
        $html .= '</div>';
        
        // Navigation buttons
        $html .= '<div class="btn-group">';
        
        if ($isAdmin) {
            $html .= '<a href="track-records.php" class="btn btn-light btn-sm" title="Analytics Dashboard">';
            $html .= '<i class="fas fa-chart-bar me-1"></i>Analytics';
            $html .= '</a>';
            
            $html .= '<a href="admin-panel.php" class="btn btn-info btn-sm" title="Admin Panel">';
            $html .= '<i class="fas fa-cog me-1"></i>Admin';
            $html .= '</a>';
        }
        
        $html .= '<a href="pos.php" class="btn btn-success btn-sm" title="POS System">';
        $html .= '<i class="fas fa-cash-register me-1"></i>POS';
        $html .= '</a>';
        
        $html .= '<a href="login.php?logout=1" class="btn btn-danger btn-sm" title="Logout">';
        $html .= '<i class="fas fa-sign-out-alt me-1"></i>Logout';
        $html .= '</a>';
        
        $html .= '</div></div>';
        
        return $html;
    }
}

// Note: Pages should explicitly call Auth::requireLogin() or Auth::requireAdmin() as needed
?>