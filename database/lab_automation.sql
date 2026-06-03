-- ============================================================
-- LAB AUTOMATION SYSTEM - MySQL Database Script
-- Run this script in phpMyAdmin or MySQL CLI to create the DB
-- ============================================================

CREATE DATABASE IF NOT EXISTS lab_automation_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE lab_automation_db;

-- ------------------------------------------------------------
-- 1. USERS TABLE - Stores login accounts and roles
-- ------------------------------------------------------------
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('admin', 'engineer', 'supervisor') NOT NULL DEFAULT 'engineer',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 2. PRODUCT CATEGORIES TABLE
-- ------------------------------------------------------------
CREATE TABLE product_categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3. PRODUCTS TABLE
-- ------------------------------------------------------------
CREATE TABLE products (
    product_id CHAR(10) PRIMARY KEY COMMENT 'Must be exactly 10 digits',
    product_code VARCHAR(20) NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    revision_number VARCHAR(10) NOT NULL DEFAULT '01',
    manufacturing_number VARCHAR(50) NOT NULL,
    category_id INT NOT NULL,
    manufacturing_date DATE NOT NULL,
    current_status ENUM(
        'Manufactured',
        'Under Testing',
        'Passed',
        'Failed',
        'Sent For Re-Manufacturing',
        'Sent To CPRI',
        'Approved By CPRI',
        'Released To Market'
    ) NOT NULL DEFAULT 'Manufactured',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES product_categories(category_id),
    FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL,
    UNIQUE KEY uk_product_code_rev (product_code, revision_number)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 4. TESTING DEPARTMENTS TABLE
-- ------------------------------------------------------------
CREATE TABLE testing_departments (
    department_id INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(100) NOT NULL UNIQUE,
    department_code CHAR(2) NOT NULL UNIQUE COMMENT '2-char code for Test ID',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 5. TESTING TYPES TABLE
-- ------------------------------------------------------------
CREATE TABLE testing_types (
    testing_type_id INT AUTO_INCREMENT PRIMARY KEY,
    type_name VARCHAR(100) NOT NULL UNIQUE,
    testing_code CHAR(2) NOT NULL UNIQUE COMMENT '2-char code for Test ID',
    description TEXT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 6. TEST ENGINEERS TABLE
-- ------------------------------------------------------------
CREATE TABLE test_engineers (
    engineer_id INT AUTO_INCREMENT PRIMARY KEY,
    engineer_name VARCHAR(100) NOT NULL,
    employee_id VARCHAR(20) NOT NULL UNIQUE,
    contact_phone VARCHAR(20),
    contact_email VARCHAR(100),
    department_id INT,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES testing_departments(department_id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 7. TESTING RECORDS TABLE
-- ------------------------------------------------------------
CREATE TABLE testing_records (
    test_id CHAR(12) PRIMARY KEY COMMENT 'Auto-generated 12-digit Test ID',
    product_id CHAR(10) NOT NULL,
    testing_type_id INT NOT NULL,
    department_id INT NOT NULL,
    testing_date DATE NOT NULL,
    result ENUM('Passed', 'Failed', 'Pending') NOT NULL DEFAULT 'Pending',
    tested_by_engineer_id INT,
    tested_by_user_id INT,
    status VARCHAR(50) DEFAULT 'Active',
    roll_number INT NOT NULL COMMENT 'Sequential roll for Test ID generation',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    FOREIGN KEY (testing_type_id) REFERENCES testing_types(testing_type_id),
    FOREIGN KEY (department_id) REFERENCES testing_departments(department_id),
    FOREIGN KEY (tested_by_engineer_id) REFERENCES test_engineers(engineer_id) ON DELETE SET NULL,
    FOREIGN KEY (tested_by_user_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 8. TEST REMARKS TABLE - Detailed test remarks (unlimited text)
-- ------------------------------------------------------------
CREATE TABLE test_remarks (
    remark_id INT AUTO_INCREMENT PRIMARY KEY,
    test_id CHAR(12) NOT NULL UNIQUE,
    testing_criteria TEXT,
    expected_output TEXT,
    actual_output TEXT,
    result_analysis TEXT,
    engineer_remarks TEXT,
    additional_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (test_id) REFERENCES testing_records(test_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 9. PRODUCT STATUS HISTORY TABLE
-- ------------------------------------------------------------
CREATE TABLE product_status_history (
    history_id INT AUTO_INCREMENT PRIMARY KEY,
    product_id CHAR(10) NOT NULL,
    old_status VARCHAR(50),
    new_status VARCHAR(50) NOT NULL,
    changed_by INT,
    change_reason TEXT,
    changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    FOREIGN KEY (changed_by) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 10. AUDIT LOGS TABLE
-- ------------------------------------------------------------
CREATE TABLE audit_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),
    record_id VARCHAR(50),
    details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- INDEXES for faster search
-- ------------------------------------------------------------
CREATE INDEX idx_products_code ON products(product_code);
CREATE INDEX idx_products_name ON products(product_name);
CREATE INDEX idx_products_status ON products(current_status);
CREATE INDEX idx_testing_product ON testing_records(product_id);
CREATE INDEX idx_testing_date ON testing_records(testing_date);
CREATE INDEX idx_testing_result ON testing_records(result);
CREATE INDEX idx_audit_created ON audit_logs(created_at);

-- ============================================================
-- SAMPLE DATA
-- ============================================================

INSERT INTO product_categories (category_name, description) VALUES
('Switch Gears', 'Electrical switch gear products'),
('Fuses', 'Fuse products'),
('Capacitors', 'Capacitor products'),
('Resistors', 'Resistor products'),
('Other Appliances', 'Other electrical appliances');

INSERT INTO testing_departments (department_name, department_code, description) VALUES
('Electrical Lab', 'EL', 'Main electrical testing'),
('Safety Lab', 'SL', 'Safety compliance testing'),
('Quality Lab', 'QL', 'Quality assurance testing');

INSERT INTO testing_types (type_name, testing_code, description) VALUES
('Voltage Testing', 'VT', 'Tests voltage ratings and insulation'),
('Load Testing', 'LT', 'Tests under load conditions'),
('Resistance Testing', 'RT', 'Tests resistance values'),
('Safety Testing', 'ST', 'Safety compliance tests'),
('Quality Testing', 'QT', 'Overall quality checks');

-- Default passwords: admin123 / engineer123 / super123
INSERT INTO users (username, password_hash, full_name, email, role) VALUES
('admin', '$2y$10$a1R5eb/4eyVvUbQ/clSnh.UL6ziLZIevIsMLXnkb9Gs8Enxzr1xIK', 'System Administrator', 'admin@lab.com', 'admin'),
('engineer1', '$2y$10$3k9wpEPJJtlw8PU4yATTcegxbPFMpLrNCwDmecgDRNOhtU7voW2NO', 'John Engineer', 'john@lab.com', 'engineer'),
('supervisor1', '$2y$10$/b5NQE4ZFtWkYGjvdTe5CegjGxcns2JIgWO7XAOoHUNmCxtI162hK', 'Mary Supervisor', 'mary@lab.com', 'supervisor');

INSERT INTO test_engineers (engineer_name, employee_id, contact_phone, contact_email, department_id) VALUES
('Raj Kumar', 'EMP001', '9876543210', 'raj@lab.com', 1),
('Priya Sharma', 'EMP002', '9876543211', 'priya@lab.com', 2),
('Amit Patel', 'EMP003', '9876543212', 'amit@lab.com', 3);

INSERT INTO products (product_id, product_code, product_name, revision_number, manufacturing_number, category_id, manufacturing_date, current_status) VALUES
('1000000001', 'SG1001', 'Switch Gear Model A', '01', 'MFG-2024-001', 1, '2024-01-15', 'Under Testing'),
('1000000002', 'FU2001', 'High Voltage Fuse', '02', 'MFG-2024-002', 2, '2024-02-20', 'Passed'),
('1000000003', 'CP3001', 'Power Capacitor 50uF', '01', 'MFG-2024-003', 3, '2024-03-10', 'Manufactured'),
('1000000004', 'RS4001', 'Precision Resistor 10K', '01', 'MFG-2024-004', 4, '2024-04-05', 'Failed'),
('1000000005', 'OA5001', 'Control Panel Unit', '03', 'MFG-2024-005', 5, '2024-05-12', 'Sent To CPRI');

INSERT INTO product_status_history (product_id, old_status, new_status, change_reason) VALUES
('1000000001', NULL, 'Manufactured', 'Product created'),
('1000000001', 'Manufactured', 'Under Testing', 'Testing started'),
('1000000002', NULL, 'Manufactured', 'Product created'),
('1000000002', 'Manufactured', 'Under Testing', 'Testing started'),
('1000000002', 'Under Testing', 'Passed', 'All tests passed');

INSERT INTO testing_records (test_id, product_id, testing_type_id, department_id, testing_date, result, tested_by_engineer_id, roll_number) VALUES
('100101VT0001', '1000000001', 1, 1, '2024-06-01', 'Passed', 1, 1),
('100101LT0002', '1000000001', 2, 1, '2024-06-02', 'Pending', 1, 2),
('200102VT0001', '1000000002', 1, 1, '2024-06-05', 'Passed', 2, 1);

INSERT INTO test_remarks (test_id, testing_criteria, expected_output, actual_output, result_analysis, engineer_remarks) VALUES
('100101VT0001', 'Voltage must be within 220-240V', '235V', '234V', 'Within acceptable range', 'Test completed successfully'),
('200102VT0001', 'Breakdown voltage > 11kV', '>11kV', '12.5kV', 'Exceeds minimum requirement', 'Approved for CPRI');
