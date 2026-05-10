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