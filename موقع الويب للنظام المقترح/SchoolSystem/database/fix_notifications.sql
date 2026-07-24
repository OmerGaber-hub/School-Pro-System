-- =====================================================
-- إصلاح الإشعارات والصفوف
-- Fix Notifications and Levels
-- نفذ هذا الملف في phpMyAdmin
-- =====================================================

USE school_management;

-- جدول الإشعارات
CREATE TABLE IF NOT EXISTS notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    message TEXT,
    type ENUM('info', 'success', 'warning', 'error') DEFAULT 'info',
    user_id INT,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- إضافة إشعارات تجريبية
INSERT INTO notifications (title, message, type, is_read) VALUES
('مرحباً بك في النظام', 'تم تفعيل حسابك بنجاح', 'success', 0),
('رسوم متأخرة', '15 طالب لديهم رسوم متأخرة تحتاج للمتابعة', 'warning', 0),
('تحديث النظام', 'يتوفر تحديث جديد للنظام', 'info', 0);

-- حذف الصفوف القديمة وإضافة الجديدة
DELETE FROM levels;

-- الصفوف الأساسية (1-9)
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

-- الصفوف الثانوية
INSERT INTO levels (level_name, level_order) VALUES
('الصف الأول الثانوي', 10),
('الصف الثاني الثانوي', 11),
('الصف الثالث الثانوي', 12);

SELECT 'Done! Notifications and Levels fixed!' as result;
