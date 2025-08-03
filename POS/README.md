# 🐰 Ana Siomai FC - Professional POS System

[![PHP](https://img.shields.io/badge/PHP-7.4%2B-blue.svg)](https://php.net)
[![SQLite](https://img.shields.io/badge/Database-SQLite-green.svg)](https://sqlite.org)
[![Bootstrap](https://img.shields.io/badge/UI-Bootstrap%205-purple.svg)](https://getbootstrap.com)
[![License](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

> **Complete Point of Sale System with Advanced Analytics, User Management, and Data Archiving**

![Ana Siomai FC POS](https://img.shields.io/badge/Status-Production%20Ready-brightgreen.svg)

## 🌟 Features

### 💰 **Point of Sale**
- **Touch-optimized interface** for tablets and mobile devices
- **Real-time order management** with cart functionality
- **Automatic tax calculation** with configurable rates
- **Receipt generation** with transaction tracking
- **Multi-user cashier support**

### 📊 **Advanced Analytics**
- **Real-time dashboard** with sales metrics
- **Daily/Monthly reports** with visual charts
- **Transaction history** with detailed search
- **Tax reporting** and compliance tools
- **Performance tracking** and insights

### 🗄️ **Data Management**
- **Smart archiving system** for old transactions
- **CSV export** for accounting software
- **Data backup and restore** functionality
- **Database optimization** for speed
- **Historical data preservation**

### 👥 **User Management**
- **Role-based access control** (Admin, Manager, Cashier)
- **Secure authentication** system
- **User activity tracking**
- **Session management**

### 📱 **Mobile Ready**
- **Responsive design** for all devices
- **Touch-friendly interface** optimized for tablets
- **Offline capability** (coming soon)
- **PWA support** for mobile installation

## 🚀 Quick Start

### Prerequisites
- PHP 7.4 or higher
- Web server (Apache, Nginx, or PHP built-in server)
- SQLite support (usually included with PHP)

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/ana-siomai-fc-pos.git
   cd ana-siomai-fc-pos
   ```

2. **Start the development server**
   ```bash
   php -S localhost:8000
   ```

3. **Access the system**
   - Open your browser and go to: `http://localhost:8000`
   - Use demo accounts to get started

### Demo Accounts

| Role | Username | Password | Access Level |
|------|----------|----------|-------------|
| 👑 **Admin** | `admin` | `admin123` | Full system access + analytics |
| 👨‍💼 **Manager** | `manager` | `manager123` | Full system access + analytics |
| 👤 **Cashier** | `cashier` | `cashier123` | POS system only |

## 🎯 System Architecture

```
Ana Siomai FC POS/
├── 🏠 index.php          (Landing page)
├── 🔐 login.php          (Authentication)
├── 💰 pos.php            (Point of Sale)
├── 📊 track-records.php  (Analytics Dashboard)
├── 🗄️  database.php      (Data Management)
├── 🛡️  auth.php          (Authentication System)
├── 📱 mobile-optimize.css (Mobile Styles)
└── 🗃️  anasiomai_records.db (SQLite Database)
```

## 📋 Usage Guide

### For Cashiers
1. **Login** with cashier credentials
2. **Select menu items** by tapping/clicking
3. **Adjust quantities** with +/- buttons
4. **Process payment** and generate receipt
5. **View transaction** confirmation

### For Managers/Admins
1. **Access analytics** via Track Records tab
2. **View sales reports** and performance metrics
3. **Export data** for accounting purposes
4. **Manage tax settings** and rates
5. **Archive old data** to maintain performance

### Data Export & Archive
1. **Select date range** for export
2. **Preview totals** before exporting
3. **Choose export option**:
   - 📤 **Export Only**: Download CSV, keep data
   - 📦 **Export & Archive**: Download + move to archive
   - 📚 **View Archive**: See archived transactions
   - 📤 **Restore**: Bring back archived data

## ⚙️ Configuration

### Tax Settings
Configure tax rates through the admin panel:
- Default: 12% VAT
- Customizable tax name and rate
- Automatic calculation in transactions

### Database
- SQLite database auto-creates on first run
- No additional database setup required
- Automatic table initialization

## 🔧 Production Deployment

### Web Server Setup

#### Apache (.htaccess)
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]

# Security headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"
```

#### Nginx
```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
    fastcgi_index index.php;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}
```

### Security Considerations
- Change default passwords in production
- Use HTTPS for secure transactions
- Regular database backups
- File permission hardening
- Consider database upgrade for high volume

## 📊 Performance

### Optimization Features
- **Smart caching prevention** for development
- **Database archiving** for speed
- **Optimized queries** for large datasets
- **Mobile-first** responsive design
- **Lazy loading** for reports

### Scalability
- SQLite handles up to 100,000 transactions efficiently
- Archive system maintains performance
- Can migrate to MySQL/PostgreSQL for enterprise use

## 🛠️ Development

### File Structure
```
/
├── Core System Files
│   ├── index.php         # Landing page & routing
│   ├── login.php         # User authentication
│   ├── pos.php          # Main POS interface
│   ├── track-records.php # Analytics dashboard
│   ├── database.php     # Data layer & API
│   └── auth.php         # Authentication system
├── Styling
│   └── mobile-optimize.css # Responsive CSS
├── Data
│   └── anasiomai_records.db # SQLite database
└── Documentation
    ├── README.md        # This file
    └── README.txt       # Original docs
```

### API Endpoints (database.php)
- `POST /database.php` - Record transactions
- `GET /database.php?export=csv` - Export data
- `POST /database.php` - Archive/restore operations

## 📈 Roadmap

### Upcoming Features
- [ ] **Real-time notifications** with WebSockets  
- [ ] **Inventory management** system
- [ ] **Customer loyalty** program
- [ ] **Multi-location** support
- [ ] **Advanced reporting** with charts
- [ ] **Printer integration** for receipts
- [ ] **Offline mode** with service workers

## 🤝 Contributing

1. Fork the repository
2. Create feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🆘 Support

### Common Issues

**Q: Database not found error?**  
A: The SQLite database auto-creates. Ensure PHP has write permissions in the directory.

**Q: Session errors?**  
A: Check that session cookies are enabled and PHP session.save_path is writable.

**Q: Blank page on mobile?**  
A: Ensure you're accessing via `http://localhost:8000` not file:// URLs.

### Getting Help
- 📧 **Email**: support@anasiomai.com
- 💬 **Issues**: [GitHub Issues](https://github.com/yourusername/ana-siomai-fc-pos/issues)
- 📚 **Wiki**: [Documentation Wiki](https://github.com/yourusername/ana-siomai-fc-pos/wiki)

## 🎉 Acknowledgments

- **Bootstrap 5** for responsive UI framework
- **Font Awesome** for beautiful icons
- **SQLite** for reliable embedded database
- **PHP Community** for excellent documentation

---

<div align="center">

**Made with ❤️ for Ana Siomai FC**

*Professional POS System • Modern Analytics • Mobile Ready*

[![GitHub stars](https://img.shields.io/github/stars/yourusername/ana-siomai-fc-pos.svg?style=social&label=Star)](https://github.com/yourusername/ana-siomai-fc-pos)
[![GitHub forks](https://img.shields.io/github/forks/yourusername/ana-siomai-fc-pos.svg?style=social&label=Fork)](https://github.com/yourusername/ana-siomai-fc-pos/fork)

</div>