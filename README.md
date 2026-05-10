## Student Information
- **Student Name:** Lê Hoàng Long
- **Student ID:** 1596873
# 🌐 SocialNet Deployment Guide (LEMP Stack)

This is the complete deployment guide for the **SocialNet** application on a fresh Ubuntu server using the **LEMP Stack (Linux, Nginx, MySQL, PHP)**.

The system includes:

* ✅ Professional **Light Mode UI**
* ✅ Dedicated MySQL database user
* ✅ Secure password hashing with BCRYPT
* ✅ Optimized Nginx configuration
* ✅ Automatic database initialization

---

# 🛠 1. Automated Database Initialization

We will create a dedicated database user named `social_app` instead of using the MySQL `root` account directly.

## Step 1 — Create Setup Script

```bash
nano setup_db.sh
```

## Step 2 — Paste the Following Script

```bash
#!/bin/bash

# Root password for MySQL server
ROOT_PASS="root"

# Application database credentials
APP_DB="socialnet"
APP_USER="social_app"
APP_PASS="AppPassword123!"

echo "--- Starting SocialNet Database Setup ---"

# Create database and dedicated user
mysql -u root -p$ROOT_PASS -e "
CREATE DATABASE IF NOT EXISTS $APP_DB
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS '$APP_USER'@'localhost'
IDENTIFIED BY '$APP_PASS';

GRANT ALL PRIVILEGES
ON $APP_DB.* TO '$APP_USER'@'localhost';

FLUSH PRIVILEGES;
"

# Initialize table using application user
mysql -u $APP_USER -p$APP_PASS $APP_DB -e "
CREATE TABLE IF NOT EXISTS account (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    fullname VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    description TEXT
);
"

echo "--- Setup Complete: User '$APP_USER' is ready ---"
```

## Step 3 — Run the Script

```bash
chmod +x setup_db.sh
./setup_db.sh
```

---

## Apply Permissions

```bash
sudo chown -R www-data:www-data /var/www/socialnet

sudo chmod -R 755 /var/www/socialnet
```

---

# ⚙️ 3. Nginx Web Server Configuration

Create a new Nginx site configuration file.

## Create Configuration File

```bash
sudo nano /etc/nginx/sites-available/socialnet
```

## Paste Configuration

```nginx
server {
	listen 80 default_server;
	listen [::]:80 default_server;
	root /var/www/socialnet;

	server_name _;
	location / {
		try_files $uri $uri/ =404;}
        location ~ \.php$ {
                include snippets/fastcgi-php.conf;
         fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;}
	
}
```

## Enable Site & Restart Nginx

```bash
sudo ln -s /etc/nginx/sites-available/socialnet \
/etc/nginx/sites-enabled/

sudo systemctl restart nginx
```

---

# 💻 4. Core Application Source Code

---

## 📄 File: `db.php`

### Database Connection Logic

```php
<?php

$host = 'localhost';
$db   = 'socialnet';

$user = 'social_app';
$pass = 'AppPassword123!';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {
    die("Database Connection Error.");
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
```

---

## 📄 File: `admin/newuser.php`

### Admin User Registration System

```php
<?php

require_once '../db.php';

$msg  = "";
$type = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user = trim($_POST['username']);
    $full = trim($_POST['fullname']);
    $pass = $_POST['password'];

    // Check duplicate username
    $check = $pdo->prepare(
        "SELECT COUNT(*) FROM account WHERE username = ?"
    );

    $check->execute([$user]);

    if ($check->fetchColumn() > 0) {

        $msg  = "Error: Username '$user' is already taken!";
        $type = "danger";

    } else {

        // Secure password hashing
        $hash = password_hash($pass, PASSWORD_DEFAULT);

        // Insert new account
        $stmt = $pdo->prepare(
            "INSERT INTO account (username, fullname, password)
             VALUES (?, ?, ?)"
        );

        $stmt->execute([$user, $full, $hash]);

        $msg  = "Success: Account created for $full!";
        $type = "success";
    }
}

?>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
rel="stylesheet"
>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-5 card p-4 shadow-sm">

            <h4 class="text-primary mb-4 text-center">
                Admin: User Registration
            </h4>

            <?php
            if($msg)
                echo "<div class='alert alert-$type'>$msg</div>";
            ?>

            <form method="post">

                <input
                    type="text"
                    name="username"
                    class="form-control mb-3"
                    placeholder="Username"
                    required
                >

                <input
                    type="text"
                    name="fullname"
                    class="form-control mb-3"
                    placeholder="Full Name"
                    required
                >

                <input
                    type="password"
                    name="password"
                    class="form-control mb-3"
                    placeholder="Password"
                    required
                >

                <button
                    type="submit"
                    class="btn btn-primary w-100 fw-bold"
                >
                    CREATE ACCOUNT
                </button>

            </form>

            <a
                href="../index.php"
                class="d-block text-center mt-3 small text-decoration-none"
            >
                ← Back to Portal
            </a>

        </div>

    </div>

</div>
```

---

# ✨ 5. Key System Features

## 🔹 English Interface

All menus, notifications, and alerts are fully translated into English for international use.

## 🔹 Search Engine

Integrated live-search functionality on the homepage for fast member filtering.

## 🔹 Duplicate Username Detection

Real-time database validation prevents username conflicts.

## 🔹 Secure Authentication

Security includes:

* Dedicated MySQL application user
* PDO prepared statements
* BCRYPT password hashing

## 🔹 Auto-Generated Avatars

Dynamic profile icons are generated automatically using the UI-Avatars API.

---

# 🚀 6. Usage Instructions

## Initialize Database

```bash
./setup_db.sh
```

## Create a Test Account

Open:

```text
http://<YOUR-IP>/admin/newuser.php
```

## Sign In

Open:

```text
http://<YOUR-IP>/signin.php
```

You can now access the SocialNet platform and test all social features.
