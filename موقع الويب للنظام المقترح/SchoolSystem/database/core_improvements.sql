-- =====================================================
-- التحسينات الأساسية - SQL
-- Core Improvements SQL
-- =====================================================

USE school_management;

-- ===== 1. ربط المواد بالصفوف =====
CREATE TABLE IF NOT EXISTS subject_levels (
    id INT PRIMARY KEY AUTO_INCREMENT,
    subject_id INT NOT NULL,
    level_id INT NOT NULL,
    UNIQUE KEY unique_subject_level (subject_id, level_id),
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (level_id) REFERENCES levels(id) ON DELETE CASCADE
);

-- ربط المواد الأساسية (لجميع الصفوف)
INSERT IGNORE INTO subject_levels (subject_id, level_id)
SELECT s.id, l.id FROM subjects s, levels l 
WHERE s.subject_code IN ('QRN', 'ISL', 'ARB', 'ENG', 'MTH', 'PE', 'ART');

-- ربط مواد العلوم والاجتماعيات (من الصف 4 إلى 9)
INSERT IGNORE INTO subject_levels (subject_id, level_id)
SELECT s.id, l.id FROM subjects s, levels l 
WHERE s.subject_code IN ('SCI', 'SOC', 'CMP') AND l.level_order BETWEEN 4 AND 9;

-- ربط مواد الثانوية (10-12)
INSERT IGNORE INTO subject_levels (subject_id, level_id)
SELECT s.id, l.id FROM subjects s, levels l 
WHERE s.subject_code IN ('PHY', 'CHM', 'BIO', 'HIS', 'GEO') AND l.level_order >= 10;


-- ===== 2. جدول الصلاحيات =====
CREATE TABLE IF NOT EXISTS permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    permission_name VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(200)
);

CREATE TABLE IF NOT EXISTS role_permissions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    role VARCHAR(50) NOT NULL,
    permission_name VARCHAR(50) NOT NULL,
    UNIQUE KEY unique_role_permission (role, permission_name)
);

-- إضافة الصلاحيات
INSERT IGNORE INTO permissions (permission_name, description) VALUES
('view_students', 'عرض الطلاب'),
('manage_students', 'إدارة الطلاب'),
('view_teachers', 'عرض المعلمين'),
('manage_teachers', 'إدارة المعلمين'),
('view_employees', 'عرض الموظفين'),
('manage_employees', 'إدارة الموظفين'),
('enter_grades', 'إدخال الدرجات'),
('view_grades', 'عرض الدرجات'),
('enter_attendance', 'تسجيل الحضور'),
('view_finance', 'عرض الماليات'),
('manage_finance', 'إدارة الماليات'),
('manage_settings', 'إدارة الإعدادات'),
('manage_users', 'إدارة المستخدمين'),
('view_reports', 'عرض التقارير'),
('send_notifications', 'إرسال الإشعارات');

-- صلاحيات المدير (كل شيء)
INSERT IGNORE INTO role_permissions (role, permission_name)
SELECT 'admin', permission_name FROM permissions;

-- صلاحيات المعلم
INSERT IGNORE INTO role_permissions (role, permission_name) VALUES
('teacher', 'view_students'),
('teacher', 'enter_grades'),
('teacher', 'view_grades'),
('teacher', 'enter_attendance'),
('teacher', 'view_reports');

-- صلاحيات المحاسب
INSERT IGNORE INTO role_permissions (role, permission_name) VALUES
('accountant', 'view_students'),
('accountant', 'view_finance'),
('accountant', 'manage_finance'),
('accountant', 'view_reports');

-- صلاحيات المشاهد
INSERT IGNORE INTO role_permissions (role, permission_name) VALUES
('viewer', 'view_students'),
('viewer', 'view_grades'),
('viewer', 'view_reports');


-- ===== 3. جدول سجل النشاطات =====
CREATE TABLE IF NOT EXISTS activity_log (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    table_name VARCHAR(50),
    record_id INT,
    old_values TEXT,
    new_values TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- ===== 4. تحديث جدول المستخدمين =====
-- إضافة عمود لكلمة المرور المشفرة
ALTER TABLE users ADD COLUMN IF NOT EXISTS password_hash VARCHAR(255);

-- تحديث كلمات المرور الحالية (سيتم تشفيرها من PHP)

SELECT 'Core improvements tables created!' as Result;
