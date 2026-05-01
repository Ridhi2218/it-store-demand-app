# CFEES Demand Requisition System

## 📁 Folder Structure

```
demand_system/
├── config.php                 # Database configuration and session management
├── index.php                  # Main login page
├── login.php                  # Alternative login page
├── logout.php                 # Logout functionality
├── demand_system.sql          # Database schema and data
├── README.md                  # This file
├── user/                      # User module
│   ├── dashboard.php          # User dashboard
│   ├── new_demand.php         # Submit new demand
│   └── view_demand.php        # View demand details
├── adigh/                     # AD/GH module
│   └── dashboard.php          # AD/GH approval dashboard
└── it/                        # IT module
    └── dashboard.php          # IT assignment dashboard
```

## 🚀 Setup Instructions

### 1. Database Setup
1. Import `demand_system.sql` into your MySQL database
2. Update database credentials in `config.php` if needed

### 2. Web Server Setup
1. Place all files in your web server directory (e.g., `c:/wamp/www/cfees_project/`)
2. Ensure folder structure is maintained

### 3. Access URLs
- **Login Page**: `http://localhost/cfees_project/`
- **User Dashboard**: `http://localhost/cfees_project/user/dashboard.php`
- **AD/GH Dashboard**: `http://localhost/cfees_project/adigh/dashboard.php`
- **IT Dashboard**: `http://localhost/cfees_project/it/dashboard.php`

## 👥 User Roles & Access

### **User Role**
- Submit new demands
- View own demands
- Track demand status

### **AD/GH Role**
- Approve/reject pending demands
- View action history
- Add remarks on approvals/rejections

### **IT Role**
- Assign IP addresses to approved demands
- Mark demands as completed
- View all demand statistics

## 🔑 Default Login Credentials

| Role | Username | Password |
|------|----------|----------|
| User | testuser | password |
| AD/GH | adigh | password |
| IT | itadmin | password |

## 📋 Features

### **User Features**
- ✅ Submit demand requisitions
- ✅ View personal demand history
- ✅ Track demand status in real-time
- ✅ Detailed demand view with all information

### **AD/GH Features**
- ✅ Approve/reject pending demands
- ✅ Add approval/rejection remarks
- ✅ View action history
- ✅ Statistics dashboard

### **IT Features**
- ✅ Assign IP addresses to approved demands
- ✅ Track allocation details
- ✅ Mark demands as completed
- ✅ Comprehensive statistics

## 🛠️ Technical Details

### **Database Tables**
- `users` - User authentication and roles
- `demands` - Demand requisitions
- `groups` - Department groups
- `demand_types` - Types of demands
- `approvals` - Approval history
- `it_assignments` - IT assignment records

### **Security Features**
- ✅ Session-based authentication
- ✅ Role-based access control
- ✅ SQL injection prevention
- ✅ XSS protection
- ✅ Input validation

### **UI/UX Features**
- ✅ Responsive design
- ✅ Modern gradient styling
- ✅ Status badges
- ✅ Interactive forms
- ✅ Real-time statistics

## 🔧 Configuration

### **Database Configuration** (config.php)
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'demand_system');
```

### **Base URL Configuration**
```php
define('BASE_URL', 'http://localhost/cfees_project/');
```

## 📞 Support

For any issues or questions:
1. Check database connection
2. Verify folder structure
3. Ensure proper file permissions
4. Check PHP error logs

---

**CFEES Demand Requisition System** - Efficient demand management for CFEES organization.
