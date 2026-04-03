# ☕ Campus Brew – College Cafe Website
## Complete Setup Guide (PHP + MySQL)

---

## 📁 Project Files
```
college_cafe/
├── index.php       → Home page
├── menu.php        → Full menu page
├── order.php       → Order placement form
├── cart.php        → Shopping cart (session-based)
├── contact.php     → Contact / Feedback form
├── login.php       → Admin login
├── admin.php       → Admin dashboard (view/manage orders)
├── logout.php      → Session destroy & redirect
├── style.css       → All CSS styles
└── database.sql    → MySQL setup file
```

---

## 🖥️ METHOD 1: Run Using XAMPP (Recommended for Windows)

### Step 1 — Download & Install XAMPP
1. Go to: https://www.apachefriends.org/
2. Download XAMPP for Windows
3. Install it (default settings are fine)

### Step 2 — Start XAMPP Servers
1. Open **XAMPP Control Panel**
2. Click **Start** next to **Apache**
3. Click **Start** next to **MySQL**
4. Both should show green status

### Step 3 — Copy Project Files
1. Open File Explorer
2. Go to: `C:\xampp\htdocs\`
3. Create a new folder: `college_cafe`
4. Copy **ALL** project files into: `C:\xampp\htdocs\college_cafe\`

### Step 4 — Setup Database
1. Open browser → go to: http://localhost/phpmyadmin
2. Click **"New"** in the left sidebar
3. Create database named: `campus_cafe`
4. Click on `campus_cafe` database
5. Click **"Import"** tab at the top
6. Click **"Choose File"** → select `database.sql`
7. Click **"Go"** at the bottom
8. You should see "Import has been successfully finished"

### Step 5 — Open the Website
Open your browser and go to:
```
http://localhost/college_cafe/index.php
```

---

## 🖥️ METHOD 2: Run Using WAMP (Alternative for Windows)

1. Download WampServer from: https://www.wampserver.com/
2. Install and start it (icon in system tray should be green)
3. Copy project to: `C:\wamp64\www\college_cafe\`
4. Open browser → http://localhost/phpmyadmin
5. Same database setup as above
6. Visit: http://localhost/college_cafe/

---

## 🐧 METHOD 3: Run on Linux/Mac (LAMP/MAMP)

```bash
# Ubuntu/Debian
sudo apt install apache2 php php-mysqli mysql-server -y
sudo service apache2 start
sudo service mysql start

# Copy files
sudo cp -r college_cafe/ /var/www/html/

# Setup database
mysql -u root -p
# Then run the SQL commands from database.sql
```

Visit: http://localhost/college_cafe/

---

## 🔐 Admin Login Credentials

```
URL:      http://localhost/college_cafe/login.php
Username: admin
Password: cafe123
```

---

## 🗄️ Database Connection Settings

In `order.php`, `contact.php`, `admin.php` — the DB connection is:
```php
$conn = new mysqli("localhost", "root", "", "campus_cafe");
//                   host         user   pass   database
```

**If your MySQL has a password**, change `""` to `"your_password"`.

---

## ✅ Features Included

| Feature | Description |
|---------|-------------|
| 🏠 Home Page | Hero section, popular items, features |
| 📋 Menu Page | Full categorized menu with table layout |
| 🛒 Order Page | Form → saves to MySQL database |
| 🛒 Cart Page | Session-based shopping cart |
| 📬 Contact Page | Feedback form → saves to database |
| 🔐 Admin Login | Session-based authentication |
| 🛠️ Admin Panel | View all orders, mark done, delete, stats |
| 📱 Responsive | Works on mobile, tablet, desktop |

---

## 🎨 Tech Stack

- **Frontend**: HTML5, CSS3 (custom, no Bootstrap)
- **Backend**: PHP 7.4+
- **Database**: MySQL (via mysqli)
- **Server**: Apache (via XAMPP/WAMP)
- **Sessions**: PHP Sessions (for cart & admin auth)

---

## 🔧 Troubleshooting

**"Connection failed" error?**
- Make sure MySQL is running in XAMPP
- Check that database name is `campus_cafe`
- Make sure you ran `database.sql`

**Page not loading?**
- Make sure Apache is running
- Check the URL: `http://localhost/college_cafe/`
- Files must be in `htdocs/college_cafe/` folder

**Blank page?**
- Enable PHP error display: add `<?php error_reporting(E_ALL); ini_set('display_errors',1); ?>` at top

---

*Made with ❤️ for college project submission*
