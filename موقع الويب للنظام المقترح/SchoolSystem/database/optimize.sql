-- =====================================================
-- تحسين أداء قاعدة البيانات
-- Database Performance Optimization
-- =====================================================

USE school_management;

-- 1. إضافة فهارس (Indexes) للجداول كثيرة الاستخدام
-- =====================================================

-- جدول الطلاب: البحث بالاسم والكود والفصل
CREATE INDEX idx_students_search ON students(full_name, student_code, status);
CREATE INDEX idx_students_class ON students(class_id);

-- جدول الدرجات: البحث بالطالب والامتحان
CREATE INDEX idx_grades_student ON grades(student_id);
CREATE INDEX idx_grades_exam ON grades(exam_id);

-- جدول المدفوعات: البحث بالطالب والتاريخ
CREATE INDEX idx_payments_student ON payments(student_id);
CREATE INDEX idx_payments_date ON payments(created_at);

-- جدول الحضور: البحث بالتاريخ والفصل
CREATE INDEX idx_attendance_date_class ON student_attendance(attendance_date, class_id);

-- جدول الإشعارات: البحث بالمستخدم والحالة
CREATE INDEX idx_notifications_user ON notifications(user_id, is_read);


-- 2. تحسين البحث في سجل النشاطات
-- =====================================================
CREATE INDEX idx_activity_log_user ON activity_log(user_id);
CREATE INDEX idx_activity_log_date ON activity_log(created_at);
CREATE INDEX idx_activity_log_action ON activity_log(action);


-- 3. تنظيف البيانات المؤقتة (اختياري)
-- =====================================================
-- DELETE FROM notifications WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 YEAR);


SELECT 'Database optimization completed!' as Result;
