-- =====================================================
-- ملف شامل لجميع الجداول الجديدة
-- Complete All New Tables SQL
-- نفذ هذا الملف في phpMyAdmin
-- =====================================================

USE school_management;

-- ===== 1. جدول إعدادات المدرسة =====
CREATE TABLE IF NOT EXISTS school_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    school_name VARCHAR(200) NOT NULL DEFAULT 'مدرسة مكة الأهلية',
    school_name_en VARCHAR(200) DEFAULT 'Makkah Private School',
    address VARCHAR(255),
    phone VARCHAR(50),
    email VARCHAR(100),
    website VARCHAR(100),
    principal_name VARCHAR(150),
    established_year VARCHAR(10),
    logo_path VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- إضافة بيانات افتراضية
INSERT INTO school_settings (id, school_name, school_name_en, address, phone, email) VALUES
(1, 'مدرسة مكة الأهلية', 'Makkah Private School', 'صنعاء - اليمن', '01234567', 'info@makkahschool.com')
ON DUPLICATE KEY UPDATE id = id;

-- ===== 2. جدول سجل السلوك =====
CREATE TABLE IF NOT EXISTS student_behavior (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    behavior_type ENUM('positive', 'negative', 'note') DEFAULT 'note',
    points INT DEFAULT 0,
    description TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===== 3. جدول سجل الرسائل SMS =====
CREATE TABLE IF NOT EXISTS sms_log (
    id INT PRIMARY KEY AUTO_INCREMENT,
    message TEXT NOT NULL,
    target_type VARCHAR(50),
    recipients_count INT DEFAULT 0,
    status ENUM('pending', 'sent', 'failed') DEFAULT 'pending',
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    sent_by INT
);

-- ===== 4. جدول الإشعارات =====
CREATE TABLE IF NOT EXISTS notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    message TEXT,
    type ENUM('info', 'success', 'warning', 'error') DEFAULT 'info',
    user_id INT,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===== 5. جدول الجدول الدراسي =====
CREATE TABLE IF NOT EXISTS schedule (
    id INT PRIMARY KEY AUTO_INCREMENT,
    class_id INT NOT NULL,
    subject_id INT NOT NULL,
    teacher_id INT,
    day_of_week TINYINT NOT NULL,
    period_number TINYINT NOT NULL,
    start_time TIME,
    end_time TIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===== 6. جدول حضور الموظفين =====
CREATE TABLE IF NOT EXISTS staff_attendance (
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

-- ===== 7. جدول الحسابات البنكية =====
CREATE TABLE IF NOT EXISTS bank_accounts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bank_name VARCHAR(100) NOT NULL,
    account_number VARCHAR(50) NOT NULL,
    account_type ENUM('current', 'savings') DEFAULT 'current',
    current_balance DECIMAL(12,2) DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===== 8. جدول المعاملات البنكية =====
CREATE TABLE IF NOT EXISTS bank_transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    account_id INT NOT NULL,
    transaction_type ENUM('deposit', 'withdrawal') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    description VARCHAR(255),
    transaction_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===== 9. جدول دفعات الرواتب =====
CREATE TABLE IF NOT EXISTS salary_payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT,
    teacher_id INT,
    amount DECIMAL(10,2) NOT NULL,
    payment_date DATE NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===== 10. جدول الإجازات =====
CREATE TABLE IF NOT EXISTS vacations (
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

-- ===== 11. جدول المصروفات =====
CREATE TABLE IF NOT EXISTS expenses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    description VARCHAR(255) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    category ENUM('utilities', 'maintenance', 'supplies', 'transport', 'events', 'other') DEFAULT 'other',
    expense_date DATE NOT NULL,
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===== بيانات تجريبية =====
-- إضافة حساب بنكي تجريبي
INSERT INTO bank_accounts (bank_name, account_number, current_balance) VALUES
('البنك الأهلي', '1234567890', 5000000)
ON DUPLICATE KEY UPDATE bank_name = VALUES(bank_name);

-- إضافة إشعارات تجريبية
INSERT INTO notifications (title, message, type) VALUES
('مرحباً بك في النظام', 'تم تفعيل حسابك بنجاح', 'success')
ON DUPLICATE KEY UPDATE title = VALUES(title);

SELECT 'All tables created successfully!' as result;
