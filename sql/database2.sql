-- --------------------------------------------------------
-- Database: philstar_autoworks (updated with activity_log)
-- --------------------------------------------------------

DROP DATABASE IF EXISTS philstar_autoworks;
CREATE DATABASE philstar_autoworks;
USE philstar_autoworks;

-- ========== USERS TABLE ==========
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    role ENUM('admin','customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========== CUSTOMERS TABLE ==========
CREATE TABLE customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    address TEXT,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- ========== VEHICLES TABLE ==========
CREATE TABLE vehicles (
    vehicle_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    plate_number VARCHAR(20) NOT NULL UNIQUE,
    brand VARCHAR(50),
    model VARCHAR(50),
    year YEAR,
    chassis_number VARCHAR(50),
    odometer INT,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE CASCADE
);

-- ========== SERVICE REQUESTS (INQUIRIES) ==========
CREATE TABLE service_requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    vehicle_id INT NOT NULL,
    concerns TEXT NOT NULL,
    additional_notes TEXT,
    preferred_date DATE,
    preferred_time TIME,
    status ENUM('pending','confirmed','in-progress','completed','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id),
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(vehicle_id)
);

-- ========== SERVICE RECORDS ==========
CREATE TABLE service_records (
    record_id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL UNIQUE,
    diagnosis TEXT,
    parts_used TEXT,
    labor_cost DECIMAL(10,2) DEFAULT 0.00,
    parts_cost DECIMAL(10,2) DEFAULT 0.00,
    total_cost DECIMAL(10,2) GENERATED ALWAYS AS (labor_cost + parts_cost) STORED,
    completed_at DATETIME,
    FOREIGN KEY (request_id) REFERENCES service_requests(request_id)
);

-- ========== INVENTORY ==========
CREATE TABLE inventory (
    part_id INT AUTO_INCREMENT PRIMARY KEY,
    part_name VARCHAR(100) NOT NULL,
    part_number VARCHAR(50),
    quantity INT NOT NULL DEFAULT 0,
    reorder_level INT DEFAULT 5,
    unit_price DECIMAL(10,2) NOT NULL,
    supplier VARCHAR(100),
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ========== TRANSACTIONS ==========
CREATE TABLE transactions (
    transaction_id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    record_id INT NOT NULL,
    payment_method ENUM('cash','gcash','bank_transfer','credit_card') DEFAULT 'cash',
    amount DECIMAL(10,2) NOT NULL,
    transaction_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (request_id) REFERENCES service_requests(request_id),
    FOREIGN KEY (record_id) REFERENCES service_records(record_id)
);

-- ========== EXPENSES ==========
CREATE TABLE expenses (
    expense_id INT AUTO_INCREMENT PRIMARY KEY,
    description VARCHAR(255) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    expense_date DATE NOT NULL,
    category VARCHAR(50)
);

-- ========== NOTIFICATIONS ==========
CREATE TABLE notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- ========== SETTINGS ==========
CREATE TABLE settings (
    setting_key VARCHAR(50) PRIMARY KEY,
    setting_value TEXT NOT NULL
);

-- ========== ACTIVITY LOG (NEW) ==========
CREATE TABLE activity_log (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    user_name VARCHAR(100) NOT NULL,
    action VARCHAR(255) NOT NULL,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- ========== VERIFICATION CODES (optional – kept for compatibility but not used) ==========
CREATE TABLE IF NOT EXISTS verification_codes (
    code_id INT AUTO_INCREMENT PRIMARY KEY,
    phone VARCHAR(20) NOT NULL,
    code VARCHAR(6) NOT NULL,
    expires_at DATETIME NOT NULL,
    used TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (phone, code)
);

-- ========== DEFAULT DATA ==========

-- Default admin (password = 'admin123' hashed)
INSERT INTO users (email, password, full_name, role) VALUES
('admin@philstar.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin');

-- Sample inventory
INSERT INTO inventory (part_name, part_number, quantity, reorder_level, unit_price, supplier) VALUES
('Engine Oil 5W-30', 'EO-5W30', 25, 10, 450.00, 'Shell'),
('Oil Filter', 'OF-101', 30, 8, 250.00, 'Fram'),
('Brake Pads (Front)', 'BP-F-GM', 15, 5, 1200.00, 'ACDelco'),
('Air Filter', 'AF-202', 20, 5, 350.00, 'K&N'),
('Spark Plug', 'SP-303', 40, 15, 180.00, 'NGK');

-- Sample expenses
INSERT INTO expenses (description, amount, expense_date, category) VALUES
('Shop rent', 15000.00, CURDATE(), 'Rent'),
('Electricity bill', 3200.00, CURDATE(), 'Utilities');

-- Default settings
INSERT INTO settings (setting_key, setting_value) VALUES
('admin_registration_code', 'PHILSTAR2024'),
('shop_name', 'Philstar Autoworks'),
('shop_phone', '0919 458 3828'),
('shop_email', 'kherslyn11@gmail.com'),
('shop_address', 'Carlos, Tibayan Street, Molino 3, Bacoor, Cavite'),
('shop_map_link', 'https://maps.google.com/?q=Carlos+Tibayan+Street+Molino+3+Bacoor+Cavite'),
('payment_methods', 'Cash,GCash,Bank Transfer');