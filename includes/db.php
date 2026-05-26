<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'inventory_db');

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
                DB_USER,
                DB_PASS,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                 PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
            );
        } catch (PDOException $e) {
            die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
        }
    }
    return $pdo;
}

// SQL Setup Script - run this once
$setupSQL = "
CREATE DATABASE IF NOT EXISTS inventory_db CHARACTER SET utf8 COLLATE utf8_general_ci;
USE inventory_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    sku VARCHAR(50) UNIQUE NOT NULL,
    category_id INT,
    quantity INT DEFAULT 0,
    unit VARCHAR(30),
    price DECIMAL(15,2) DEFAULT 0,
    description TEXT,
    status ENUM('active','inactive') DEFAULT 'active',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_id INT,
    user_id INT,
    type ENUM('in','out') NOT NULL,
    quantity INT NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

INSERT IGNORE INTO users (name, email, password, role) VALUES
('Administrator', 'admin@inventory.com', '" . password_hash('admin123', PASSWORD_DEFAULT) . "', 'admin'),
('Staff User', 'staff@inventory.com', '" . password_hash('staff123', PASSWORD_DEFAULT) . "', 'staff');

INSERT IGNORE INTO categories (name, description) VALUES
('Elektronik', 'Perangkat dan produk elektronik'),
('Furnitur', 'Perabotan kantor dan rumah'),
('Alat Tulis', 'Perlengkapan tulis menulis'),
('Peralatan', 'Alat dan mesin kerja');

INSERT IGNORE INTO items (name, sku, category_id, quantity, unit, price, description, created_by) VALUES
('Laptop Dell XPS 15', 'LPT-001', 1, 15, 'unit', 18500000, 'Laptop premium untuk profesional', 1),
('Monitor LG 27\"', 'MNT-001', 1, 8, 'unit', 4200000, 'Monitor IPS 4K resolusi tinggi', 1),
('Kursi Ergonomis', 'FRN-001', 2, 20, 'unit', 3750000, 'Kursi kantor ergonomis dengan lumbar support', 1),
('Pulpen Pilot G2', 'ATK-001', 3, 200, 'buah', 15000, 'Pulpen gel berkualitas tinggi', 2),
('Printer Canon', 'PRN-001', 1, 5, 'unit', 2800000, 'Printer inkjet multifungsi', 1);
";
?>
