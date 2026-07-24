-- =====================================================
-- ملف SQL الشامل والنهائي لنظام مدرسة مكة الأهلية
-- COMPLETE & FINAL SQL FILE
-- يحتوي على جميع الجداول المطلوبة للنظام
-- =====================================================

USE school_management;

-- =====================================================
-- الجداول الأساسية (تأكد من وجودها)
-- =====================================================

-- 1. جدول الصفوف الدراسية
CREATE TABLE IF NOT EXISTS levels (
    id INT PRIMARY KEY AUTO_INCREMENT,
    level_name VARCHAR(100) NOT NULL,
    level_order INT DEFAULT 0,
    annual_fee DECIMAL(10,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. جدول الفصول
CREATE TABLE IF NOT EXISTS classes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    level_id INT,
    class_name VARCHAR(100),
    section VARCHAR(10) DEFAULT 'أ',
    capacity INT DEFAULT 30,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (level_id) REFERENCES levels(id) ON DELETE SET NULL
);

-- 3. جدول الطلاب
CREATE TABLE IF NOT EXISTS students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_code VARCHAR(20) UNIQUE,
    full_name VARCHAR(150) NOT NULL,
    gender ENUM('male', 'female') DEFAULT 'male',
    birth_date DATE,
    class_id INT,
    guardian_name VARCHAR(150),
    guardian_phone VARCHAR(20),
    guardian_email VARCHAR(100),
    address TEXT,
    status ENUM('active', 'inactive', 'graduated', 'transferred') DEFAULT 'active',
    enrollment_date DATE,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
);

-- 4. جدول المعلمين
CREATE TABLE IF NOT EXISTS teachers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(150) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    specialty VARCHAR(100),
    qualification VARCHAR(150),
    salary DECIMAL(10,2) DEFAULT 0,
    status ENUM('active', 'inactive', 'resigned') DEFAULT 'active',
    hire_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. جدول الموظفين
CREATE TABLE IF NOT EXISTS employees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(150) NOT NULL,
    job_title VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    salary DECIMAL(10,2) DEFAULT 0,
    status ENUM('active', 'inactive', 'resigned') DEFAULT 'active',
    hire_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 6. جدول المواد الدراسية
CREATE TABLE IF NOT EXISTS subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subject_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(20),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 7. جدول الرسوم الدراسية
CREATE TABLE IF NOT EXISTS fees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fee_name VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    fee_type VARCHAR(50),
    level_id INT,
    is_mandatory TINYINT(1) DEFAULT 1,
    academic_year VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 8. جدول المدفوعات
CREATE TABLE IF NOT EXISTS payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash', 'bank', 'check') DEFAULT 'cash',
    receipt_number VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE SET NULL
);

-- 9. جدول الاختبارات
CREATE TABLE IF NOT EXISTS exams (
    id INT PRIMARY KEY AUTO_INCREMENT,
    exam_name VARCHAR(150) NOT NULL,
    subject_id INT,
    class_id INT,
    exam_type ENUM('monthly', 'midterm', 'final', 'quiz') DEFAULT 'monthly',
    exam_date DATE,
    max_score INT DEFAULT 100,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE SET NULL,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
);

-- 10. جدول الدرجات
CREATE TABLE IF NOT EXISTS grades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    exam_id INT,
    score DECIMAL(5,2),
    grade_letter VARCHAR(5),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
);

-- 11. جدول حضور الطلاب
CREATE TABLE IF NOT EXISTS student_attendance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT,
    class_id INT,
    attendance_date DATE NOT NULL,
    status ENUM('present', 'absent', 'late', 'excused') DEFAULT 'present',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- 12. جدول المستخدمين
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    role VARCHAR(50) DEFAULT 'viewer',
    status VARCHAR(20) DEFAULT 'active',
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- الجداول الإضافية
-- =====================================================

-- 13. إعدادات المدرسة
CREATE TABLE IF NOT EXISTS school_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    school_name VARCHAR(200) NOT NULL DEFAULT 'مدرسة مكة الأهلية',
    school_name_en VARCHAR(200),
    address VARCHAR(255),
    phone VARCHAR(50),
    email VARCHAR(100),
    website VARCHAR(100),
    principal_name VARCHAR(150),
    established_year VARCHAR(10),
    logo_path VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 14. السنوات الدراسية
CREATE TABLE IF NOT EXISTS academic_years (
    id INT PRIMARY KEY AUTO_INCREMENT,
    year_name VARCHAR(50) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_current TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 15. التقييمات
CREATE TABLE IF NOT EXISTS evaluations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT,
    teacher_id INT,
    evaluation_period VARCHAR(100),
    performance_score INT DEFAULT 0,
    attendance_score INT DEFAULT 0,
    behavior_score INT DEFAULT 0,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 16. سجل السلوك
CREATE TABLE IF NOT EXISTS student_behavior (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    behavior_type ENUM('positive', 'negative', 'note') DEFAULT 'note',
    points INT DEFAULT 0,
    description TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 17. سجل الرسائل SMS
CREATE TABLE IF NOT EXISTS sms_log (
    id INT PRIMARY KEY AUTO_INCREMENT,
    message TEXT NOT NULL,
    target_type VARCHAR(50),
    recipients_count INT DEFAULT 0,
    status ENUM('pending', 'sent', 'failed') DEFAULT 'pending',
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    sent_by INT
);

-- 18. سجل البريد الإلكتروني
CREATE TABLE IF NOT EXISTS email_log (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    target_type VARCHAR(50),
    recipients_count INT DEFAULT 0,
    status ENUM('pending', 'sent', 'failed') DEFAULT 'pending',
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    sent_by INT
);

-- 19. الإشعارات
CREATE TABLE IF NOT EXISTS notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    message TEXT,
    type ENUM('info', 'success', 'warning', 'error') DEFAULT 'info',
    user_id INT,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 20. سجل النسخ الاحتياطي
CREATE TABLE IF NOT EXISTS backup_log (
    id INT PRIMARY KEY AUTO_INCREMENT,
    file_path VARCHAR(255),
    file_size VARCHAR(50),
    status ENUM('success', 'failed') DEFAULT 'success',
    error_message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 21. الجدول الدراسي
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

-- 22. حضور الموظفين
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

-- 23. الحسابات البنكية
CREATE TABLE IF NOT EXISTS bank_accounts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bank_name VARCHAR(100) NOT NULL,
    account_number VARCHAR(50) NOT NULL,
    account_type ENUM('current', 'savings') DEFAULT 'current',
    current_balance DECIMAL(12,2) DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 24. المعاملات البنكية
CREATE TABLE IF NOT EXISTS bank_transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    account_id INT NOT NULL,
    transaction_type ENUM('deposit', 'withdrawal') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    description VARCHAR(255),
    transaction_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 25. دفعات الرواتب
CREATE TABLE IF NOT EXISTS salary_payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT,
    teacher_id INT,
    amount DECIMAL(10,2) NOT NULL,
    payment_date DATE NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 26. الإجازات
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

-- 27. المصروفات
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

-- =====================================================
-- البيانات الأساسية
-- =====================================================

-- إعدادات المدرسة
INSERT INTO school_settings (id, school_name, school_name_en, address, phone, email) VALUES
(1, 'مدرسة مكة الأهلية', 'Makkah Private School', 'صنعاء - اليمن', '01234567', 'info@makkahschool.com')
ON DUPLICATE KEY UPDATE id = id;

-- المستخدم الافتراضي
INSERT INTO users (username, password, full_name, role, status) VALUES
('admin', 'admin123', 'مدير النظام', 'admin', 'active')
ON DUPLICATE KEY UPDATE username = username;

-- السنة الدراسية
INSERT INTO academic_years (year_name, start_date, end_date, is_current) VALUES
('2025-2026', '2025-09-01', '2026-06-30', 1)
ON DUPLICATE KEY UPDATE year_name = year_name;

-- الصفوف الدراسية
INSERT IGNORE INTO levels (level_name, level_order, annual_fee) VALUES
('الصف الأول', 1, 100000),
('الصف الثاني', 2, 100000),
('الصف الثالث', 3, 100000),
('الصف الرابع', 4, 110000),
('الصف الخامس', 5, 110000),
('الصف السادس', 6, 110000),
('الصف السابع', 7, 120000),
('الصف الثامن', 8, 120000),
('الصف التاسع', 9, 120000),
('الصف الأول الثانوي', 10, 150000),
('الصف الثاني الثانوي', 11, 150000),
('الصف الثالث الثانوي', 12, 150000);

-- حساب بنكي
INSERT INTO bank_accounts (bank_name, account_number, current_balance) VALUES
('البنك الأهلي', '1234567890', 5000000)
ON DUPLICATE KEY UPDATE bank_name = bank_name;

-- =====================================================
-- ملخص: 27 جدول
-- =====================================================
SELECT 'SUCCESS: All 27 tables created!' as Result, 
       (SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = 'school_management') as Total_Tables;
