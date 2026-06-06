# IT Accessories Tracking Management System
### Built with PHP + MySQL + Bootstrap 5

---

## 🚀 Quick Setup Guide (XAMPP)

### Step 1 — Copy Files
Place the `it-tracker` folder inside:
```
C:\xampp\htdocs\it-tracker\
```

### Step 2 — Import Database
1. Start **XAMPP** (Apache + MySQL)
2. Open **phpMyAdmin**: http://localhost/phpmyadmin
3. Click **Import** tab
4. Choose file: `it-tracker/database.sql`
5. Click **Go**

### Step 3 — Create Admin Account
Open your browser and go to:
```
http://localhost/it-tracker/setup.php
```
- Set username: `admin`
- Set password: `admin123` (or your choice)
- Click **Create Admin Account**
- **Delete `setup.php` after this step!**

### Step 4 — Login
```
http://localhost/it-tracker/login.php
```
Use the credentials you just created.

---

## 📁 Folder Structure
```
/it-tracker
├── login.php              ← Login page
├── logout.php             ← Logout
├── dashboard.php          ← Main dashboard with stats
├── search.php             ← Search by SNID or Serial Number
├── add_product.php        ← Add / Edit products
├── issue_product.php      ← Issue product to employee
├── return_product.php     ← Process product return
├── setup.php              ← Initial admin setup (delete after use)
├── database.sql           ← Import this into MySQL
│
├── /admin
│   ├── products.php       ← All products list
│   ├── employees.php      ← Employee management
│   ├── departments.php    ← Department management
│   ├── floors.php         ← Floor management
│   ├── history.php        ← Issue/return history
│   ├── reports.php        ← Reports & analytics
│   └── change_password.php
│
├── /includes
│   ├── config.php         ← DB config & helper functions
│   ├── header.php         ← HTML head
│   ├── sidebar.php        ← Navigation sidebar
│   └── footer.php         ← Scripts & closing tags
│
└── /assets
    ├── /css/style.css     ← Main stylesheet
    └── /js/app.js         ← JavaScript
```

---

## 🔍 How to Search SNID
1. Use the search bar in the **sidebar** or go to **Search SNID** page
2. Enter the SNID (e.g. `SNID-001`) or Serial Number
3. System shows:
   - Product details (name, description, category)
   - Current status (Available / In Use / Repair)
   - Who is using it (employee, department, floor, location)
   - Who approved the issue
   - Date of issue
   - Full movement history

---

## 🛡️ Security Notes
- Passwords are hashed with **bcrypt** (`password_hash`)
- All inputs are sanitized with `mysqli_real_escape_string`
- Session-based authentication
- SQL injection prevented with prepared statements
- Remember to **delete setup.php** after first use

---

## 📋 Default Sample Data
The database comes with sample data:
- **6 departments**, **6 floors**, **5 employees**
- **8 sample products** (SNID-001 to SNID-008)
- **3 active issues** (ready to search)

Try searching: `SNID-001` to see a full tracking result.

---

## ⚙️ Database Config
Edit `includes/config.php` if needed:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');    // XAMPP default
define('DB_PASS', '');        // XAMPP default (empty)
define('DB_NAME', 'it_tracker');
```
