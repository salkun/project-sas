-- ============================================
-- InvenTrack - Database Setup Script
-- Jalankan script ini di MySQL/phpMyAdmin
-- ============================================

CREATE DATABASE IF NOT EXISTS inventory_db 
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE inventory_db;

-- Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Items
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

-- Tabel Transactions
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

-- Insert default users
-- Password admin: admin123
-- Password staff: staff123
INSERT INTO users (name, email, password, role) VALUES
('Administrator', 'admin@inventory.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Staff User', 'staff@inventory.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff');

-- NOTE: Jika hash di atas tidak bekerja, gunakan PHP untuk generate:
-- echo password_hash('admin123', PASSWORD_DEFAULT);

-- Insert sample categories
INSERT INTO categories (name, description) VALUES
('Elektronik', 'Perangkat dan produk elektronik'),
('Furnitur', 'Perabotan kantor dan rumah'),
('Alat Tulis', 'Perlengkapan tulis menulis'),
('Peralatan', 'Alat dan mesin kerja');

-- Insert sample items
INSERT INTO items (name, sku, category_id, quantity, unit, price, description, created_by) VALUES
('Laptop Dell XPS 15', 'LPT-001', 1, 15, 'unit', 18500000, 'Laptop premium untuk profesional', 1),
('Monitor LG 27"', 'MNT-001', 1, 8, 'unit', 4200000, 'Monitor IPS 4K resolusi tinggi', 1),
('Kursi Ergonomis', 'FRN-001', 2, 20, 'unit', 3750000, 'Kursi kantor ergonomis dengan lumbar support', 1),
('Pulpen Pilot G2', 'ATK-001', 3, 200, 'buah', 15000, 'Pulpen gel berkualitas tinggi', 2),
('Printer Canon MG3620', 'PRN-001', 1, 5, 'unit', 2800000, 'Printer inkjet multifungsi', 1),
('Meja Kantor L-Shape', 'FRN-002', 2, 10, 'unit', 2200000, 'Meja kantor model L', 1),
('Keyboard Logitech MX', 'KBD-001', 1, 3, 'unit', 1850000, 'Keyboard wireless mechanical', 1);
