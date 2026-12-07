<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$dbHost = getenv('DB_HOST') ?: '127.0.0.1';
$dbPort = getenv('DB_PORT') ?: '3306';
$dbName = getenv('DB_NAME') ?: 'tangotaxisrilanka';
$dbUser = getenv('DB_USER') ?: 'root';
$dbPass = getenv('DB_PASSWORD') ?: '';

$pdo = null;
$dbDriver = 'mysql';

try {
    $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    $dbDriver = 'sqlite';
    $sqlitePath = __DIR__ . '/../storage/database.sqlite';
    if (!is_dir(dirname($sqlitePath))) {
        mkdir(dirname($sqlitePath), 0777, true);
    }
    $pdo = new PDO("sqlite:{$sqlitePath}", null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON;');
}

function initDatabaseSchema(PDO $pdo, string $driver): void {
    $autoInc = $driver === 'sqlite' ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT AUTO_INCREMENT PRIMARY KEY';
    $textType = $driver === 'sqlite' ? 'TEXT' : 'LONGTEXT';

    $queries = [
        "CREATE TABLE IF NOT EXISTS users (
            id {$autoInc},
            name VARCHAR(150) NOT NULL,
            email VARCHAR(190) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role VARCHAR(20) NOT NULL DEFAULT 'customer',
            phone VARCHAR(50) NULL,
            address TEXT NULL,
            reset_token VARCHAR(255) NULL,
            reset_expires DATETIME NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS categories (
            id {$autoInc},
            parent_id INT NULL,
            name VARCHAR(150) NOT NULL,
            slug VARCHAR(160) NOT NULL UNIQUE,
            image VARCHAR(255) NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS brands (
            id {$autoInc},
            name VARCHAR(150) NOT NULL,
            slug VARCHAR(160) NOT NULL UNIQUE,
            logo VARCHAR(255) NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS attributes (
            id {$autoInc},
            name VARCHAR(100) NOT NULL,
            values_list TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS products (
            id {$autoInc},
            category_id INT NULL,
            brand_id INT NULL,
            name VARCHAR(200) NOT NULL,
            slug VARCHAR(210) NOT NULL UNIQUE,
            description {$textType} NULL,
            regular_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            sale_price DECIMAL(10,2) NULL,
            stock INT NOT NULL DEFAULT 100,
            image VARCHAR(255) NULL,
            is_featured TINYINT(1) NOT NULL DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS product_variations (
            id {$autoInc},
            product_id INT NOT NULL,
            attribute_name VARCHAR(100) NOT NULL,
            attribute_value VARCHAR(100) NOT NULL,
            regular_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            sale_price DECIMAL(10,2) NULL,
            stock INT NOT NULL DEFAULT 50
        )",
        "CREATE TABLE IF NOT EXISTS orders (
            id {$autoInc},
            user_id INT NULL,
            order_number VARCHAR(50) NOT NULL UNIQUE,
            customer_name VARCHAR(150) NOT NULL,
            customer_email VARCHAR(190) NOT NULL,
            customer_phone VARCHAR(50) NOT NULL,
            shipping_address TEXT NOT NULL,
            payment_method VARCHAR(50) NOT NULL DEFAULT 'cod',
            total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
            status VARCHAR(30) NOT NULL DEFAULT 'pending',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS order_items (
            id {$autoInc},
            order_id INT NOT NULL,
            product_id INT NOT NULL,
            product_name VARCHAR(200) NOT NULL,
            variation_label VARCHAR(150) NULL,
            quantity INT NOT NULL DEFAULT 1,
            price DECIMAL(10,2) NOT NULL DEFAULT 0.00
        )",
        "CREATE TABLE IF NOT EXISTS blog_posts (
            id {$autoInc},
            title VARCHAR(200) NOT NULL,
            slug VARCHAR(210) NOT NULL UNIQUE,
            excerpt TEXT NULL,
            content {$textType} NOT NULL,
            image VARCHAR(255) NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'published',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )",
        "CREATE TABLE IF NOT EXISTS settings (
            setting_key VARCHAR(100) PRIMARY KEY,
            setting_value {$textType} NULL
        )"
    ];

    foreach ($queries as $sql) {
        $pdo->exec($sql);
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() === 0) {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute(['Admin User', 'admin@tangotaxisrilanka.com', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
        $stmt->execute(['Demo Traveler', 'traveler@example.com', password_hash('password123', PASSWORD_DEFAULT), 'customer']);
    }

    if ((int)$pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn() === 0) {
        $pdo->exec("INSERT INTO categories (name, slug) VALUES
            ('Airport Transfers', 'airport-transfers'),
            ('Island Tours', 'island-tours'),
            ('Safari & Wildlife', 'safari-wildlife'),
            ('Beach & Coastal', 'beach-coastal')
        ");
        $pdo->exec("INSERT INTO brands (name, slug) VALUES ('Tango Fleet', 'tango-fleet'), ('Ceylon Escapes', 'ceylon-escapes')");
        $pdo->exec("INSERT INTO products (category_id, brand_id, name, slug, description, regular_price, sale_price, is_featured) VALUES
            (4, 1, 'Southern Coast: Tangalle to Galle', 'tangalle-to-galle-tour', 'Golden beaches, Mirissa whale watching, stilt fishermen, and a guided sunset walk inside Galle Dutch Fort.', 210.00, 185.00, 1),
            (2, 2, 'Sigiriya & Kandy Heritage', 'sigiriya-kandy-heritage', 'Climb the iconic Lion Rock Fortress, visit Dambulla Cave Temple, and experience Kandy Sacred Tooth Relic.', 140.00, 120.00, 1),
            (3, 2, 'Yala National Park Leopard Safari', 'yala-leopard-safari', 'Early morning 4x4 safari jeep excursion with an expert wildlife tracker from Tangalle, Ella, or Galle.', 110.00, NULL, 1),
            (1, 1, 'Colombo Airport (CMB) to Tangalle Transfer', 'cmb-to-tangalle-transfer', 'Direct private expressway pickup with name board and chilled water.', 95.00, 85.00, 1)
        ");
        $pdo->exec("INSERT INTO blog_posts (title, slug, excerpt, content) VALUES
            ('Best Time to Visit Sri Lanka for a Coastal Road Trip', 'best-time-visit-sri-lanka', 'Discover the ideal months for exploring Tangalle, Galle, and the cultural triangle.', 'Sri Lanka offers year-round sunshine depending on which coast you visit. From December to April, the west and south coasts shine.')
        ");
        $pdo->exec("INSERT INTO settings (setting_key, setting_value) VALUES
            ('site_name', 'Tango Taxi Sri Lanka'),
            ('site_email', 'bookings@tangotaxisrilanka.com'),
            ('currency_symbol', '$'),
            ('order_email_template', 'Hello {{customer_name}},\n\nThank you for booking with Tango Taxi Sri Lanka! Your reference #{{order_number}} totaling {{total_amount}} is confirmed.')
        ");
    }
}

initDatabaseSchema($pdo, $dbDriver);

function e(?string $str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}
function isLoggedIn(): bool { return !empty($_SESSION['user_id']); }
function isAdmin(): bool { return !empty($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'; }
function redirect(string $path): void { header("Location: {$path}"); exit; }
function getSetting(PDO $pdo, string $key, string $default = ''): string {
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $val = $stmt->fetchColumn();
    return $val !== false && $val !== null ? (string)$val : $default;
}
