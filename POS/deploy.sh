#!/bin/bash
# Ana Siomai FC POS - Deployment Script

set -e # Exit on any error

echo "🐰 Ana Siomai FC POS - Deployment Script"
echo "========================================"

# Configuration
PROJECT_NAME="ana-siomai-fc-pos"
BACKUP_DIR="./backup"
DEPLOY_DIR="/var/www/html/pos"
WEB_USER="www-data"

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Helper functions
print_info() {
    echo -e "${BLUE}ℹ️  $1${NC}"
}

print_success() {
    echo -e "${GREEN}✅ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

print_error() {
    echo -e "${RED}❌ $1${NC}"
}

# Check if running as root
check_permissions() {
    if [[ $EUID -ne 0 ]]; then
        print_error "This script must be run as root (use sudo)"
        exit 1
    fi
}

# Backup existing installation
backup_existing() {
    if [ -d "$DEPLOY_DIR" ]; then
        print_info "Backing up existing installation..."
        mkdir -p "$BACKUP_DIR"
        timestamp=$(date +%Y%m%d_%H%M%S)
        cp -r "$DEPLOY_DIR" "$BACKUP_DIR/pos_backup_$timestamp"
        print_success "Backup created: $BACKUP_DIR/pos_backup_$timestamp"
    fi
}

# Install system dependencies
install_dependencies() {
    print_info "Installing system dependencies..."
    
    # Detect OS
    if [ -f /etc/debian_version ]; then
        # Debian/Ubuntu
        apt update
        apt install -y apache2 php php-sqlite3 php-mbstring php-curl php-json git
        systemctl enable apache2
        systemctl start apache2
    elif [ -f /etc/redhat-release ]; then
        # CentOS/RHEL
        yum install -y httpd php php-pdo php-sqlite3 php-mbstring php-curl php-json git
        systemctl enable httpd
        systemctl start httpd
    else
        print_warning "Unknown OS. Please install Apache and PHP manually."
    fi
    
    print_success "Dependencies installed"
}

# Deploy application files
deploy_files() {
    print_info "Deploying application files..."
    
    # Create deployment directory
    mkdir -p "$DEPLOY_DIR"
    
    # Copy application files
    cp -r ./* "$DEPLOY_DIR/"
    
    # Set ownership and permissions
    chown -R "$WEB_USER:$WEB_USER" "$DEPLOY_DIR"
    chmod -R 755 "$DEPLOY_DIR"
    chmod 644 "$DEPLOY_DIR"/*.php
    
    # Secure sensitive files
    if [ -f "$DEPLOY_DIR/config.php" ]; then
        chmod 600 "$DEPLOY_DIR/config.php"
    fi
    
    # Create necessary directories
    mkdir -p "$DEPLOY_DIR/backups"
    mkdir -p "$DEPLOY_DIR/logs"
    chown -R "$WEB_USER:$WEB_USER" "$DEPLOY_DIR/backups"
    chown -R "$WEB_USER:$WEB_USER" "$DEPLOY_DIR/logs"
    
    print_success "Files deployed to $DEPLOY_DIR"
}

# Configure web server
configure_webserver() {
    print_info "Configuring web server..."
    
    # Create Apache virtual host (optional)
    cat > /etc/apache2/sites-available/ana-siomai-pos.conf << EOF
<VirtualHost *:80>
    ServerName ana-siomai-pos.local
    DocumentRoot $DEPLOY_DIR
    
    <Directory $DEPLOY_DIR>
        AllowOverride All
        Require all granted
    </Directory>
    
    # Security headers
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY
    Header always set X-XSS-Protection "1; mode=block"
    
    # Hide sensitive files
    <Files "*.db">
        Require all denied
    </Files>
    <Files "*.log">
        Require all denied
    </Files>
    
    ErrorLog \${APACHE_LOG_DIR}/ana-siomai-pos_error.log
    CustomLog \${APACHE_LOG_DIR}/ana-siomai-pos_access.log combined
</VirtualHost>
EOF
    
    # Enable site and required modules
    a2ensite ana-siomai-pos.conf
    a2enmod rewrite
    a2enmod headers
    systemctl reload apache2
    
    print_success "Web server configured"
}

# Initialize database
init_database() {
    print_info "Initializing database..."
    
    # The database will be auto-created on first access
    # Just ensure proper permissions
    if [ -f "$DEPLOY_DIR/anasiomai_records.db" ]; then
        chown "$WEB_USER:$WEB_USER" "$DEPLOY_DIR/anasiomai_records.db"
        chmod 664 "$DEPLOY_DIR/anasiomai_records.db"
    fi
    
    print_success "Database ready"
}

# Create systemd service for maintenance (optional)
create_maintenance_service() {
    print_info "Creating maintenance service..."
    
    cat > /etc/systemd/system/ana-siomai-maintenance.service << EOF
[Unit]
Description=Ana Siomai FC POS Maintenance
After=network.target

[Service]
Type=oneshot
User=$WEB_USER
WorkingDirectory=$DEPLOY_DIR
ExecStart=/usr/bin/php -f $DEPLOY_DIR/maintenance.php

[Install]
WantedBy=multi-user.target
EOF

    # Create maintenance timer (daily)
    cat > /etc/systemd/system/ana-siomai-maintenance.timer << EOF
[Unit]
Description=Run Ana Siomai FC POS Maintenance Daily
Requires=ana-siomai-maintenance.service

[Timer]
OnCalendar=daily
Persistent=true

[Install]
WantedBy=timers.target
EOF

    systemctl daemon-reload
    systemctl enable ana-siomai-maintenance.timer
    systemctl start ana-siomai-maintenance.timer
    
    print_success "Maintenance service created"
}

# Security hardening
security_hardening() {
    print_info "Applying security hardening..."
    
    # Set proper file permissions
    find "$DEPLOY_DIR" -type f -name "*.php" -exec chmod 644 {} \;
    find "$DEPLOY_DIR" -type d -exec chmod 755 {} \;
    
    # Secure database
    if [ -f "$DEPLOY_DIR/anasiomai_records.db" ]; then
        chmod 660 "$DEPLOY_DIR/anasiomai_records.db"
    fi
    
    # Create .htaccess for additional security
    cat > "$DEPLOY_DIR/.htaccess" << 'EOF'
# Security headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"

# Hide sensitive files
<Files "*.db">
    Require all denied
</Files>
<Files "*.log">
    Require all denied
</Files>
<Files "config.php">
    Require all denied
</Files>

# Prevent directory browsing
Options -Indexes

# Enable compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/css application/javascript text/plain application/json
</IfModule>
EOF
    
    print_success "Security hardening applied"
}

# Main deployment function
main() {
    echo
    print_info "Starting deployment process..."
    echo
    
    # Pre-deployment checks
    check_permissions
    
    # Deployment steps
    backup_existing
    install_dependencies
    deploy_files
    configure_webserver
    init_database
    create_maintenance_service
    security_hardening
    
    echo
    print_success "🎉 Deployment completed successfully!"
    echo
    print_info "Access your POS system at: http://$(hostname -I | awk '{print $1}')/pos"
    print_info "Or configure your domain to point to: $DEPLOY_DIR"
    echo
    print_warning "Don't forget to:"
    print_warning "1. Change default passwords"
    print_warning "2. Configure SSL certificate"
    print_warning "3. Setup regular backups"
    print_warning "4. Test all functionality"
    echo
}

# Run main function if script is executed directly
if [[ "${BASH_SOURCE[0]}" == "${0}" ]]; then
    main "$@"
fi