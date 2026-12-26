# Lebanese Software Engineers Forum — Teammate Setup & Usage Manual

Welcome to the **Lebanese Software Engineers Forum** repository! This guide will walk you through cloning the project, setting up your local environment (Windows, macOS, or Linux), configuring the database, and running the application locally.

## 📋 Prerequisites

Before starting, ensure you have the following installed on your machine:

* **Git** (to clone the repository)

* **PHP 8.1+** with the `PDO`, `pdo_mysql` and `mbstring` extensions enabled

* **MySQL / MariaDB** (via XAMPP, LAMPP, MAMP, Laragon, or native installation)

## 🚀 Step 1: Clone the Repository

Open your terminal (Command Prompt/PowerShell on Windows, Terminal on macOS/Linux) and run:

```
git clone --branch forum-with-posts https://github.com/zeinkayal/Online-Forum-Php-Project.git
cd Online-Forum-Php-Project
```

## 🗄️ Step 2: Database Setup

1. Start your **MySQL / MariaDB** server (via XAMPP Control Panel, MAMP, or system service).

2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) or your preferred MySQL CLI client.

3. Create the database named in `src/config/config.php`. The default is `Forum`.

```
CREATE DATABASE IF NOT EXISTS Forum CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE Forum;
```

4. In phpMyAdmin, select `Forum` and use **Import** to load [Database/users.sql](Database/users.sql) first, then [Database/posts.sql](Database/posts.sql). If you already have the forum's `users` table, import only `posts.sql`.

   You can also start the MySQL client from the project root and run these commands for a fresh database.

   ```sql
   USE Forum;
   SOURCE Database/users.sql;
   SOURCE Database/posts.sql;
   ```

## ⚙️ Step 3: Configure Database Credentials

1. Locate the configuration directory at `src/config/config.php` (or create it if ignored by Git).

2. Update the file with your local MySQL credentials:

```
<?php

return [
    'host' => '127.0.0.1',
    'dbname' => 'Forum',
    'username' => 'root',
    'password' => '' // Default is empty on XAMPP/LAMPP; 'root' on MAMP
];

```

## 💻 Step 4: Platform-Specific PHP & Server Setup

Because this project uses Vanilla PHP with a custom PSR-4 autoloader and a `public/` document root, we run it using PHP's built-in development server.

> Keep the exact directory names (`public/`, `src/`, `Views/`) on case-sensitive file systems.

### 🪟 Windows (XAMPP / Laragon)

1. Ensure MySQL is running in your **XAMPP Control Panel**.

2. Open PowerShell or Command Prompt in the project root folder.

3. Verify PHP and PDO are available:

   ```
   php -m
   
   ```

   *(If `php` is not recognized, add `C:\xampp\php` to your System Environment Variables `PATH`, or run `C:\xampp\php\php.exe` directly).*

4. Ensure `extension=pdo_mysql` and `extension=mbstring` are uncommented in `C:\xampp\php\php.ini`.

5. Start the server:

   ```
   php -S localhost:3000 -t public
   
   ```

### 🍎 macOS (MAMP / Homebrew)

1. Start MySQL via **MAMP** or Homebrew (`brew services start mysql`).

2. Open Terminal in the project root folder.

3. If using Homebrew PHP, verify PDO is loaded (`php -m | grep pdo`). If using MAMP's PHP binary, invoke it directly (replace `<version>` with your MAMP PHP version):

   ```
   /Applications/MAMP/bin/php/php<version>/bin/php -S localhost:3000 -t public
   
   ```

   *(Or if using system/Homebrew PHP)*:

   ```
   php -S localhost:3000 -t public
   
   ```

### 🐧 Linux (LAMPP / XAMPP for Linux)

1. Start your LAMPP MySQL service:

   ```
   sudo /opt/lampp/lampp startmysql
   
   ```

2. **Use LAMPP's PHP binary** rather than the OS default `php` binary, as LAMPP bundles `PDO` and `pdo_mysql` pre-compiled:

   ```
   /opt/lampp/bin/php -S localhost:3000 -t public
   
   ```

   *(Tip: To verify PDO is active, run `/opt/lampp/bin/php -m | grep -i pdo`).*

## 🌐 Step 5: Verify & Use the Application

Once the terminal displays:

```
PHP Development Server (http://localhost:3000) started

```

Open your browser and navigate to:

* **Home Page:** `http://localhost:3000/`

* **Register:** `http://localhost:3000/register`

* **Login:** `http://localhost:3000/login`

* **Posts:** `http://localhost:3000/posts`

* **Logout:** `http://localhost:3000/logout`

### Quick Verification Checklist:

1. Register a new account on `/register`.

2. Confirm the new row appears in your MySQL `users` table with a securely hashed password (`$2y$...`).

3. Log in via `/login` and confirm your username appears in the navigation bar.

4. Open [Create post](http://localhost:3000/posts/create), publish a test post, and check that you can edit and delete it.

5. Click **Logout** and verify you are redirected to `/` with your session cleared.

## 🛠️ Troubleshooting Common Issues

| Issue / Error | CausePHP instead of XAMPP/LAMPP/MAMP PHP, or `pdo_mysql` | Fix | 
| ----- | ----- | ----- | 
| `Class "PDO" not found` | Running OS  is disabled. | Run the explicit path to your stack's PHP binary (e.g., `/opt/lampp/bin/php`) or uncomment `extension=pdo_mysql` in `php.ini`. | 
| `Class "App\..." not found` | Mismatched folder casing or missing `.php` extension in `public/index.php`. | Ensure folders inside `src/` match namespaces (`Database/`, `DAO/`, `Entity/`, `Services/`, `Controllers/`). | 
| `404 Not Found` on `/css/style.css` | Server wasn't started with `-t public` or CSS is outside `public/`. | Always include `-t public` when starting the server, and keep stylesheets in `public/css/style.css`. | 
| `SQLSTATE[HY000] [2002]` | MySQL service is not running or `host` is set to `localhost` instead of `127.0.0.1`. | Start MySQL and set `'host' => '127.0.0.1'` in `config.php`. | 
