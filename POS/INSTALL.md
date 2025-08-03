# 🚀 Ana Siomai FC POS - Installation Guide

## 📋 Table of Contents
- [System Requirements](#system-requirements)
- [Quick Installation](#quick-installation)
- [Production Deployment](#production-deployment)
- [Configuration](#configuration)
- [Troubleshooting](#troubleshooting)

## 🔧 System Requirements

### Minimum Requirements
- **PHP**: 7.4 or higher
- **Web Server**: Apache, Nginx, or PHP built-in server
- **Database**: SQLite (included with PHP)
- **Memory**: 128MB RAM minimum
- **Storage**: 50MB free space

### Recommended Requirements
- **PHP**: 8.0 or higher
- **Memory**: 256MB+ RAM
- **Storage**: 500MB+ free space
- **HTTPS**: SSL certificate for production

### Supported Platforms
- ✅ **Windows** (XAMPP, WAMP, native PHP)
- ✅ **macOS** (MAMP, native PHP)
- ✅ **Linux** (Apache, Nginx, PHP-FPM)
- ✅ **Cloud** (AWS, DigitalOcean, Heroku)

## ⚡ Quick Installation

### Option 1: Development Server (Recommended for testing)

1. **Download/Clone the system**
   ```bash
   git clone https://github.com/yourusername/ana-siomai-fc-pos.git
   cd ana-siomai-fc-pos
   ```

2. **Start PHP server**
   ```bash
   php -S localhost:8000
   ```

3. **Access the system**
   - Open: `http://localhost:8000`
   - Login with demo accounts (see README.md)

### Option 2: XAMPP Installation (Windows)

1. **Install XAMPP**
   - Download from: https://www.apachefriends.org/
   - Install and start Apache

2. **Copy files**
   ```bash
   # Copy to XAMPP htdocs
   cp -r ana-siomai-fc-pos/ C:/xampp/htdocs/POS/
   ```

3. **Access system**
   - Open: `http://localhost/POS`

### Option 3: Linux Server

1. **Install dependencies**
   ```bash
   # Ubuntu/Debian
   sudo apt update
   sudo apt install apache2 php php-sqlite3 php-mbstring

   # CentOS/RHEL
   sudo yum install httpd php php-pdo php-sqlite3
   ```

2. **Copy files**
   ```bash
   sudo cp -r ana-siomai-fc-pos/ /var/www/html/pos/
   sudo chown -R www-data:www-data /var/www/html/pos/
   sudo chmod -R 755 /var/www/html/pos/
   ```

3. **Configure Apache**
   ```bash
   sudo systemctl enable apache2
   sudo systemctl start apache2
   ```

## 🏭 Production Deployment

### Pre-deployment Checklist

- [ ] **Change default passwords**
- [ ] **Enable HTTPS**
- [ ] **Set file permissions**
- [ ] **Configure backups**
- [ ] **Test all functionality**
- [ ] **Setup monitoring**

### Security Configuration

1. **Change Default Passwords**
   ```php
   // Edit login.php - Replace demo accounts
   $users = [
       'admin' => [
           'password' => 'YOUR_SECURE_ADMIN_PASSWORD',
           'role' => 'admin',
           'name' => 'Admin User'
       ],
       'cashier1' => [
           'password' => 'YOUR_SECURE_CASHIER_PASSWORD',
           'role' => 'user',
           'name' => 'Cashier One'
       ]
   ];
   ```

2. **File Permissions (Linux)**
   ```bash
   # Set proper permissions
   sudo chown -R www-data:www-data /var/www/html/pos/
   sudo chmod -R 644 /var/www/html/pos/
   sudo chmod -R 755 /var/www/html/pos/*.php
   sudo chmod 755 /var/www/html/pos/
   ```

3. **Database Security**
   ```bash
   # Protect database file
   sudo chmod 600 /var/www/html/pos/anasiomai_records.db
   sudo chown www-data:www-data /var/www/html/pos/anasiomai_records.db
   ```

### Web Server Configuration

#### Apache Configuration
Create `.htaccess` file:
```apache
# Security headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"
Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"

# Hide PHP version
Header unset X-Powered-By

# Prevent access to sensitive files
<Files "*.db">
    Require all denied
</Files>
<Files "*.log">
    Require all denied
</Files>

# Enable compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/javascript
</IfModule>
```

#### Nginx Configuration
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/html/pos;
    index index.php;

    # Security headers
    add_header X-Content-Type-Options nosniff;
    add_header X-Frame-Options DENY;
    add_header X-XSS-Protection "1; mode=block";

    # PHP handling
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Deny access to sensitive files
    location ~ \.(db|log)$ {
        deny all;
    }

    # Enable gzip compression
    gzip on;
    gzip_types text/css application/javascript text/plain application/json;
}
```

## ⚙️ Configuration

### Environment Setup

1. **Create config file** (optional)
   ```php
   <?php
   // config.php
   define('DB_PATH', __DIR__ . '/anasiomai_records.db');
   define('DEBUG_MODE', false);
   define('TIMEZONE', 'Asia/Manila');
   
   // Set timezone
   date_default_timezone_set(TIMEZONE);
   ?>
   ```

2. **Database Configuration**
   - Default: SQLite (no configuration needed)
   - For MySQL (advanced): Modify database.php constructor

### Performance Tuning

1. **PHP Settings**
   ```ini
   ; php.ini recommendations
   memory_limit = 256M
   max_execution_time = 60
   upload_max_filesize = 10M
   post_max_size = 10M
   session.gc_maxlifetime = 7200
   ```

2. **Enable OPcache**
   ```ini
   ; Enable OPcache for better performance
   opcache.enable=1
   opcache.memory_consumption=128
   opcache.max_accelerated_files=10000
   opcache.revalidate_freq=2
   ```

## 🆘 Troubleshooting

### Common Issues

#### Database Issues
```bash
# Problem: Database file not found
# Solution: Check file permissions
ls -la anasiomai_records.db
sudo chown www-data:www-data anasiomai_records.db
```

#### Permission Errors
```bash
# Problem: Can't write to database
# Solution: Fix directory permissions
sudo chmod 755 /var/www/html/pos/
sudo chmod 666 /var/www/html/pos/anasiomai_records.db
```

#### Session Problems
```bash
# Problem: Session not working
# Solution: Check session directory
sudo mkdir -p /var/lib/php/sessions
sudo chown www-data:www-data /var/lib/php/sessions
```

#### Blank Page Issues
1. **Check PHP errors**
   ```bash
   tail -f /var/log/apache2/error.log
   ```

2. **Enable error reporting** (development only)
   ```php
   <?php
   // Add to top of problematic file
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ?>
   ```

### Performance Issues

#### Slow Database
```sql
-- Optimize database (run in SQLite)
VACUUM;
ANALYZE;
```

#### Memory Issues
```bash
# Check PHP memory usage
php -m | grep -i memory
php -i | grep memory_limit
```

### Log Files

Check these locations for error logs:
- **Apache**: `/var/log/apache2/error.log`
- **Nginx**: `/var/log/nginx/error.log`
- **PHP**: `/var/log/php_errors.log`

## 📞 Support

### Getting Help

1. **Check logs** first for error messages
2. **Verify requirements** are met
3. **Test with demo data** before production
4. **Backup database** before major changes

### Contact Information
- 📧 **Email**: support@anasiomai.com
- 💬 **Issues**: GitHub Issues
- 📚 **Documentation**: README.md

---

## 🎉 Congratulations!

Your Ana Siomai FC POS system should now be running successfully!

### Next Steps:
1. ✅ **Change default passwords**
2. ✅ **Add your menu items**
3. ✅ **Configure tax settings**
4. ✅ **Train your staff**
5. ✅ **Setup regular backups**

**Happy selling!** 🐰💰