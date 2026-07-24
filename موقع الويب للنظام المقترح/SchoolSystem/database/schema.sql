-- =====================================================
-- نظام إدارة مدرسة مكة الأهلية - قاعدة البيانات
-- School Management System Database
-- =====================================================

CREATE DATABASE IF NOT EXISTS school_management 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE school_management;

-- =====================================================
-- جداول النظام الأساسية
-- =====================================================

-- المستخدمين
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    role ENUM('admin', 'manager', 'teacher', 'accountant', 'viewer') DEFAULT 'viewer',
    avatar VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- إعدادات المدرسة
CREATE TABLE school_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    school_name VARCHAR(200) DEFAULT 'مدرسة مكة الأهلية',
    school_name_en VARCHAR(200) DEFAULT 'Makkah Private School',
    logo VARCHAR(255),
    address TEXT,
    city VARCHAR(100) DEFAULT 'إب',
    country VARCHAR(100) DEFAULT 'اليمن',
    phone VARCHAR(50),
    email VARCHAR(100),
    website VARCHAR(200),
    tax_number VARCHAR(50),
    currency VARCHAR(10) DEFAULT 'YER',
    academic_year VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- السنوات الدراسية
CREATE TABLE academic_years (
    id INT PRIMARY KEY AUTO_INCREMENT,
    year_name VARCHAR(50) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_current BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- الفصول الدراسية (الترم)
CREATE TABLE terms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    academic_year_id INT,
    term_name VARCHAR(50) NOT NULL,
    start_date DATE,
    end_date DATE,
    is_current BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE CASCADE
);

-- =====================================================
-- الشؤون الأكاديمية
-- =====================================================

-- المراحل الدراسية
CREATE TABLE levels (
    id INT PRIMARY KEY AUTO_INCREMENT,
    level_name VARCHAR(100) NOT NULL,
    level_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- الفصول/الصفوف
CREATE TABLE classes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    class_name VARCHAR(100) NOT NULL,
    level_id INT,
    section VARCHAR(10),
    capacity INT DEFAULT 30,
    teacher_id INT,
    academic_year_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (level_id) REFERENCES levels(id) ON DELETE SET NULL,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE SET NULL
);

-- أولياء الأمور
CREATE TABLE guardians (
    id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    national_id VARCHAR(20),
    phone VARCHAR(20),
    phone2 VARCHAR(20),
    email VARCHAR(100),
    occupation VARCHAR(100),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- الطلاب
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_code VARCHAR(20) UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    national_id VARCHAR(20),
    birth_date DATE,
    gender ENUM('male', 'female') DEFAULT 'male',
    class_id INT,
    guardian_id INT,
    guardian_relation VARCHAR(50),
    phone VARCHAR(20),
    address TEXT,
    enrollment_date DATE,
    status ENUM('active', 'inactive', 'graduated', 'transferred') DEFAULT 'active',
    photo VARCHAR(255),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL,
    FOREIGN KEY (guardian_id) REFERENCES guardians(id) ON DELETE SET NULL
);

-- المواد الدراسية
CREATE TABLE subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subject_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(20),
    level_id INT,
    max_score DECIMAL(5,2) DEFAULT 100,
    pass_score DECIMAL(5,2) DEFAULT 50,
    weekly_hours INT DEFAULT 2,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (level_id) REFERENCES levels(id) ON DELETE SET NULL
);

-- المعلمين
CREATE TABLE teachers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    teacher_code VARCHAR(20) UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    national_id VARCHAR(20),
    birth_date DATE,
    gender ENUM('male', 'female') DEFAULT 'male',
    specialization VARCHAR(100),
    qualification VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    hire_date DATE,
    salary DECIMAL(12,2) DEFAULT 0,
    status ENUM('active', 'inactive', 'resigned') DEFAULT 'active',
    photo VARCHAR(255),
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ربط المعلم بالمادة والفصل
CREATE TABLE teacher_subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    teacher_id INT NOT NULL,
    subject_id INT NOT NULL,
    class_id INT NOT NULL,
    academic_year_id INT,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE SET NULL
);

-- الجدول الدراسي
CREATE TABLE schedule (
    id INT PRIMARY KEY AUTO_INCREMENT,
    class_id INT NOT NULL,
    subject_id INT NOT NULL,
    teacher_id INT NOT NULL,
    day_of_week TINYINT NOT NULL, -- 0=Sunday, 6=Saturday
    period_number TINYINT NOT NULL,
    start_time TIME,
    end_time TIME,
    academic_year_id INT,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE
);

-- الاختبارات
CREATE TABLE exams (
    id INT PRIMARY KEY AUTO_INCREMENT,
    exam_name VARCHAR(100) NOT NULL,
    exam_type ENUM('monthly', 'midterm', 'final', 'quiz') DEFAULT 'monthly',
    subject_id INT NOT NULL,
    class_id INT NOT NULL,
    term_id INT,
    exam_date DATE,
    max_score DECIMAL(5,2) DEFAULT 100,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (term_id) REFERENCES terms(id) ON DELETE SET NULL
);

-- الدرجات
CREATE TABLE grades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    exam_id INT NOT NULL,
    score DECIMAL(5,2),
    grade_letter VARCHAR(2),
    notes TEXT,
    entered_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
    FOREIGN KEY (entered_by) REFERENCES users(id) ON DELETE SET NULL
);

-- حضور الطلاب
CREATE TABLE student_attendance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    class_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('present', 'absent', 'late', 'excused') DEFAULT 'present',
    notes TEXT,
    recorded_by INT,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL,
    UNIQUE KEY unique_attendance (student_id, attendance_date)
);

-- السلوك
CREATE TABLE behavior (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    behavior_type ENUM('positive', 'negative') DEFAULT 'positive',
    category VARCHAR(50),
    description TEXT,
    action_taken TEXT,
    behavior_date DATE,
    recorded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL
);

-- =====================================================
-- الشؤون الإدارية
-- =====================================================

-- الموظفين (غير المعلمين)
CREATE TABLE employees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_code VARCHAR(20) UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    national_id VARCHAR(20),
    birth_date DATE,
    gender ENUM('male', 'female') DEFAULT 'male',
    department VARCHAR(100),
    position VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    hire_date DATE,
    salary DECIMAL(12,2) DEFAULT 0,
    status ENUM('active', 'inactive', 'resigned') DEFAULT 'active',
    photo VARCHAR(255),
    user_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- الرواتب
CREATE TABLE salaries (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_type ENUM('teacher', 'employee') NOT NULL,
    employee_id INT NOT NULL,
    month INT NOT NULL,
    year INT NOT NULL,
    basic_salary DECIMAL(12,2) DEFAULT 0,
    allowances DECIMAL(12,2) DEFAULT 0,
    deductions DECIMAL(12,2) DEFAULT 0,
    net_salary DECIMAL(12,2) DEFAULT 0,
    payment_date DATE,
    payment_status ENUM('pending', 'paid', 'cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- حضور الموظفين
CREATE TABLE employee_attendance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_type ENUM('teacher', 'employee') NOT NULL,
    employee_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    check_in TIME,
    check_out TIME,
    status ENUM('present', 'absent', 'late', 'leave') DEFAULT 'present',
    notes TEXT,
    UNIQUE KEY unique_emp_attendance (employee_type, employee_id, attendance_date)
);

-- الإجازات
CREATE TABLE vacations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_type ENUM('teacher', 'employee') NOT NULL,
    employee_id INT NOT NULL,
    vacation_type ENUM('annual', 'sick', 'unpaid', 'emergency', 'other') DEFAULT 'annual',
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    days_count INT DEFAULT 1,
    reason TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    approved_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
);

-- التقييمات
CREATE TABLE evaluations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_type ENUM('teacher', 'employee') NOT NULL,
    employee_id INT NOT NULL,
    evaluation_date DATE,
    period VARCHAR(50),
    performance_score DECIMAL(5,2),
    attendance_score DECIMAL(5,2),
    behavior_score DECIMAL(5,2),
    total_score DECIMAL(5,2),
    grade VARCHAR(10),
    notes TEXT,
    evaluated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (evaluated_by) REFERENCES users(id) ON DELETE SET NULL
);

-- =====================================================
-- الشؤون المالية
-- =====================================================

-- أنواع الرسوم
CREATE TABLE fee_types (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fee_name VARCHAR(100) NOT NULL,
    description TEXT,
    default_amount DECIMAL(12,2) DEFAULT 0,
    is_mandatory BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- رسوم الطلاب
CREATE TABLE student_fees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    fee_type_id INT NOT NULL,
    academic_year_id INT,
    amount DECIMAL(12,2) NOT NULL,
    discount DECIMAL(12,2) DEFAULT 0,
    net_amount DECIMAL(12,2) NOT NULL,
    paid_amount DECIMAL(12,2) DEFAULT 0,
    balance DECIMAL(12,2) DEFAULT 0,
    due_date DATE,
    status ENUM('pending', 'partial', 'paid', 'overdue') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (fee_type_id) REFERENCES fee_types(id) ON DELETE CASCADE,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE SET NULL
);

-- المدفوعات
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_fee_id INT NOT NULL,
    student_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    payment_date DATE NOT NULL,
    payment_method ENUM('cash', 'bank', 'check', 'transfer') DEFAULT 'cash',
    receipt_number VARCHAR(50),
    bank_account_id INT,
    notes TEXT,
    received_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_fee_id) REFERENCES student_fees(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (received_by) REFERENCES users(id) ON DELETE SET NULL
);

-- فئات المصروفات
CREATE TABLE expense_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- المصروفات
CREATE TABLE expenses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT,
    description TEXT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    expense_date DATE NOT NULL,
    payment_method ENUM('cash', 'bank', 'check', 'transfer') DEFAULT 'cash',
    receipt_number VARCHAR(50),
    vendor VARCHAR(100),
    bank_account_id INT,
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES expense_categories(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- =====================================================
-- البنك و GBS 🟡
-- =====================================================

-- الحسابات البنكية
CREATE TABLE bank_accounts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    account_name VARCHAR(100) NOT NULL,
    bank_name VARCHAR(100) NOT NULL,
    account_number VARCHAR(50) NOT NULL,
    iban VARCHAR(50),
    swift_code VARCHAR(20),
    branch VARCHAR(100),
    currency VARCHAR(10) DEFAULT 'YER',
    opening_balance DECIMAL(15,2) DEFAULT 0,
    current_balance DECIMAL(15,2) DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- التحويلات البنكية
CREATE TABLE bank_transfers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    from_account_id INT,
    to_account_id INT,
    amount DECIMAL(15,2) NOT NULL,
    transfer_date DATE NOT NULL,
    reference_number VARCHAR(50),
    description TEXT,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'completed',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (from_account_id) REFERENCES bank_accounts(id) ON DELETE SET NULL,
    FOREIGN KEY (to_account_id) REFERENCES bank_accounts(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- GBS المعاملات
CREATE TABLE gbs_transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    transaction_type ENUM('deposit', 'withdrawal', 'transfer', 'payment') NOT NULL,
    bank_account_id INT,
    amount DECIMAL(15,2) NOT NULL,
    transaction_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    reference_number VARCHAR(50),
    external_reference VARCHAR(100),
    description TEXT,
    status ENUM('pending', 'completed', 'failed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (bank_account_id) REFERENCES bank_accounts(id) ON DELETE SET NULL
);

-- إعدادات GBS
CREATE TABLE gbs_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(50) UNIQUE NOT NULL,
    setting_value TEXT,
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- =====================================================
-- الإشعارات 🟡
-- =====================================================

-- الإشعارات
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    title VARCHAR(200) NOT NULL,
    message TEXT,
    type ENUM('info', 'warning', 'success', 'error') DEFAULT 'info',
    is_read BOOLEAN DEFAULT FALSE,
    link VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- سجل الرسائل النصية
CREATE TABLE sms_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    recipient_phone VARCHAR(20) NOT NULL,
    recipient_name VARCHAR(100),
    recipient_type ENUM('guardian', 'teacher', 'employee', 'other') DEFAULT 'guardian',
    recipient_id INT,
    message TEXT NOT NULL,
    status ENUM('pending', 'sent', 'failed') DEFAULT 'pending',
    sent_at DATETIME,
    error_message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- سجل البريد الإلكتروني
CREATE TABLE email_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    recipient_email VARCHAR(100) NOT NULL,
    recipient_name VARCHAR(100),
    recipient_type ENUM('guardian', 'teacher', 'employee', 'other') DEFAULT 'guardian',
    recipient_id INT,
    subject VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    status ENUM('pending', 'sent', 'failed') DEFAULT 'pending',
    sent_at DATETIME,
    error_message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- البيانات الافتراضية
-- =====================================================

-- إدراج مستخدم أدمن افتراضي
INSERT INTO users (username, password, full_name, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'مدير النظام', 'admin');
-- كلمة المرور: password

-- إدراج إعدادات المدرسة
INSERT INTO school_settings (school_name, school_name_en, city, country) VALUES
('مدرسة مكة الأهلية', 'Makkah Private School', 'إب', 'اليمن');

-- إدراج السنة الدراسية الحالية
INSERT INTO academic_years (year_name, start_date, end_date, is_current) VALUES
('2025-2026', '2025-09-01', '2026-06-30', TRUE);

-- إدراج الفصول الدراسية
INSERT INTO terms (academic_year_id, term_name, is_current) VALUES
(1, 'الفصل الأول', TRUE),
(1, 'الفصل الثاني', FALSE);

-- إدراج المراحل الدراسية
INSERT INTO levels (level_name, level_order) VALUES
('الصف الأول', 1),
('الصف الثاني', 2),
('الصف الثالث', 3),
('الصف الرابع', 4),
('الصف الخامس', 5),
('الصف السادس', 6),
('الصف السابع', 7),
('الصف الثامن', 8),
('الصف التاسع', 9);

-- إدراج أنواع الرسوم
INSERT INTO fee_types (fee_name, default_amount, is_mandatory) VALUES
('الرسوم الدراسية', 150000, TRUE),
('رسوم الكتب', 20000, TRUE),
('رسوم النقل', 30000, FALSE),
('رسوم الأنشطة', 10000, FALSE);

-- إدراج فئات المصروفات
INSERT INTO expense_categories (category_name) VALUES
('رواتب'),
('إيجار'),
('كهرباء ومياه'),
('صيانة'),
('مستلزمات مكتبية'),
('أخرى');
