-- =====================================================
-- إصلاح جدول الإجازات
-- Fix Vacations Table
-- =====================================================

USE school_management;

CREATE TABLE IF NOT EXISTS vacations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT NULL,
    teacher_id INT NULL,
    vacation_type ENUM('annual', 'sick', 'emergency', 'unpaid') NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    reason TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE
);

SELECT 'Vacations table created successfully!' as Result;
