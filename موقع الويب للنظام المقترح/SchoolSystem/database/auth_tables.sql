-- =====================================================
-- جداول المصادقة والباقي
-- Authentication and Remaining Tables  
-- =====================================================

USE school_management;

-- جدول المستخدمين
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
INSERT INTO users (username, password, full_name, role, status) VALUES
('admin', 'admin123', 'مدير النظام', 'admin', 'active'),
('teacher', 'teacher123', 'أ. محمد أحمد', 'teacher', 'active'),
('accountant', 'account123', 'أ. علي المحاسب', 'accountant', 'active')
ON DUPLICATE KEY UPDATE full_name = VALUES(full_name);

-- جدول دفعات الرواتب
CREATE TABLE IF NOT EXISTS salary_payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT,
    teacher_id INT,
    amount DECIMAL(10,2) NOT NULL,
    payment_date DATE NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE SET NULL,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
);

-- جدول الإجازات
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
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE SET NULL,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
);

-- جدول المصروفات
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

-- جدول الجدول الدراسي
CREATE TABLE IF NOT EXISTS schedule (
    id INT PRIMARY KEY AUTO_INCREMENT,
    class_id INT NOT NULL,
    subject_id INT NOT NULL,
    teacher_id INT,
    day_of_week TINYINT NOT NULL,    -- 0=Sunday, 1=Monday, etc.
    period_number TINYINT NOT NULL,   -- 1-6
    start_time TIME,
    end_time TIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
);

SELECT 'Authentication tables created successfully!' as status;
