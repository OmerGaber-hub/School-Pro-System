-- =====================================================
-- جداول إضافية مطلوبة
-- Additional Required Tables
-- =====================================================

USE school_management;

-- جدول أنواع الرسوم
CREATE TABLE IF NOT EXISTS fee_types (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fee_name VARCHAR(100) NOT NULL,
    default_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    is_mandatory TINYINT(1) DEFAULT 1,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- إضافة أنواع رسوم افتراضية
INSERT INTO fee_types (fee_name, default_amount, is_mandatory) VALUES
('الرسوم الدراسية', 150000, 1),
('رسوم الكتب', 20000, 1),
('رسوم النقل', 30000, 0),
('رسوم الأنشطة', 10000, 0)
ON DUPLICATE KEY UPDATE fee_name = VALUES(fee_name);

-- جدول الموظفين
CREATE TABLE IF NOT EXISTS employees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_code VARCHAR(20) UNIQUE,
    full_name VARCHAR(150) NOT NULL,
    national_id VARCHAR(20),
    department ENUM('admin', 'finance', 'services', 'security', 'it', 'library') DEFAULT 'admin',
    job_title VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    hire_date DATE,
    salary DECIMAL(10,2) DEFAULT 0,
    status ENUM('active', 'inactive', 'resigned') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP
);

-- جدول الاختبارات
CREATE TABLE IF NOT EXISTS exams (
    id INT PRIMARY KEY AUTO_INCREMENT,
    exam_name VARCHAR(150) NOT NULL,
    exam_type ENUM('monthly', 'midterm', 'final', 'quiz') DEFAULT 'monthly',
    subject_id INT,
    class_id INT,
    max_score DECIMAL(5,2) DEFAULT 100,
    exam_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE SET NULL,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
);

-- جدول الدرجات
CREATE TABLE IF NOT EXISTS grades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    exam_id INT NOT NULL,
    score DECIMAL(5,2),
    grade_letter VARCHAR(2),
    notes TEXT,
    entered_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE
);

-- جدول حضور الطلاب
CREATE TABLE IF NOT EXISTS student_attendance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    class_id INT,
    attendance_date DATE NOT NULL,
    status ENUM('present', 'absent', 'late', 'excused') DEFAULT 'present',
    notes TEXT,
    recorded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (student_id, attendance_date)
);

-- جدول رسوم الطلاب
CREATE TABLE IF NOT EXISTS student_fees (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    fee_type_id INT,
    academic_year_id INT,
    base_amount DECIMAL(10,2),
    discount_amount DECIMAL(10,2) DEFAULT 0,
    net_amount DECIMAL(10,2),
    status ENUM('pending', 'partial', 'paid') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

-- إضافة أعمدة مفقودة لجدول الطلاب
ALTER TABLE students ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP;
ALTER TABLE students ADD COLUMN IF NOT EXISTS guardian_relation VARCHAR(50) DEFAULT 'father';

-- إضافة أعمدة مفقودة لجدول المعلمين  
ALTER TABLE teachers ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP NULL ON UPDATE CURRENT_TIMESTAMP;

-- إضافة أعمدة مفقودة لجدول أولياء الأمور
ALTER TABLE guardians ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

SELECT 'Tables created/updated successfully!' as status;
