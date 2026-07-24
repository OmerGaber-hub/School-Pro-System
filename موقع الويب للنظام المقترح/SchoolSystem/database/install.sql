-- =====================================================
-- ملف التثبيت الشامل - نفذ هذا الملف أولاً
-- Complete Installation File - Execute This First
-- =====================================================

USE school_management;

-- ===== جدول المستخدمين =====
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    role ENUM('admin', 'manager', 'teacher', 'accountant', 'viewer') DEFAULT 'viewer',
    status ENUM('active', 'inactive') DEFAULT 'active',
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- إضافة مستخدمين تجريبيين
INSERT IGNORE INTO users (username, password, full_name, role, status) VALUES
('admin', 'admin123', 'مدير النظام', 'admin', 'active'),
('teacher', 'teacher123', 'أ. محمد أحمد', 'teacher', 'active'),
('accountant', 'account123', 'أ. علي المحاسب', 'accountant', 'active');

-- ===== إضافة عمود status للموظفين إذا لم يكن موجوداً =====
-- تحقق يدوياً وأضف إذا لزم الأمر:
-- ALTER TABLE employees ADD COLUMN status ENUM('active', 'inactive', 'resigned') DEFAULT 'active';

-- ===== جدول دفعات الرواتب =====
DROP TABLE IF EXISTS salary_payments;
CREATE TABLE salary_payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT,
    teacher_id INT,
    amount DECIMAL(10,2) NOT NULL,
    payment_date DATE NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===== جدول الإجازات =====
DROP TABLE IF EXISTS vacations;
CREATE TABLE vacations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT,
    teacher_id INT,
    vacation_type ENUM('annual', 'sick', 'emergency', 'unpaid') DEFAULT 'annual',
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    reason TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    approved_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===== جدول المصروفات =====
DROP TABLE IF EXISTS expenses;
CREATE TABLE expenses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    description VARCHAR(255) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    category ENUM('utilities', 'maintenance', 'supplies', 'transport', 'events', 'other') DEFAULT 'other',
    expense_date DATE NOT NULL,
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===== جدول حضور الموظفين =====
DROP TABLE IF EXISTS staff_attendance;
CREATE TABLE staff_attendance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT,
    teacher_id INT,
    attendance_date DATE NOT NULL,
    status ENUM('present', 'absent', 'late', 'leave') DEFAULT 'present',
    check_in TIME,
    check_out TIME,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===== جدول الحسابات البنكية =====
DROP TABLE IF EXISTS bank_transactions;
DROP TABLE IF EXISTS bank_accounts;
CREATE TABLE bank_accounts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bank_name VARCHAR(100) NOT NULL,
    account_number VARCHAR(50) NOT NULL,
    account_type ENUM('current', 'savings') DEFAULT 'current',
    current_balance DECIMAL(12,2) DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===== جدول المعاملات البنكية =====
CREATE TABLE bank_transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    account_id INT NOT NULL,
    transaction_type ENUM('deposit', 'withdrawal') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    description VARCHAR(255),
    transaction_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (account_id) REFERENCES bank_accounts(id) ON DELETE CASCADE
);

-- ===== بيانات تجريبية للبنك =====
INSERT INTO bank_accounts (bank_name, account_number, account_type, current_balance) VALUES
('البنك الأهلي', '1234567890', 'current', 5000000),
('بنك اليمن والخليج', '0987654321', 'savings', 2500000);

SELECT 'All tables created successfully!' as result;
