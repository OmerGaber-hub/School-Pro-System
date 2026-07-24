-- =====================================================
-- إصلاح جدول المستخدمين
-- Fix Users Table
-- =====================================================

USE school_management;

-- تعطيل فحص المفاتيح الأجنبية
SET FOREIGN_KEY_CHECKS = 0;

-- حذف الجدول القديم وإعادة إنشائه
DROP TABLE IF EXISTS users;

CREATE TABLE users (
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

-- إضافة المستخدمين التجريبيين
INSERT INTO users (username, password, full_name, role, status) VALUES
('admin', 'admin123', 'مدير النظام', 'admin', 'active'),
('teacher', 'teacher123', 'أ. محمد أحمد', 'teacher', 'active'),
('accountant', 'account123', 'أ. علي المحاسب', 'accountant', 'active');

-- إعادة تفعيل فحص المفاتيح الأجنبية
SET FOREIGN_KEY_CHECKS = 1;

SELECT 'Users table fixed!' as result;
