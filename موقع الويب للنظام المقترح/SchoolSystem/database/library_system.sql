-- =====================================================
-- الإضافات الوظيفية 1: نظام المكتبة
-- Functional Additions 1: Library System
-- =====================================================

USE school_management;

-- 1. جدول الكتب
CREATE TABLE IF NOT EXISTS books (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(150),
    isbn VARCHAR(50),
    category VARCHAR(100),
    publish_year INT,
    copies_count INT DEFAULT 1,
    available_copies INT DEFAULT 1,
    shelf_location VARCHAR(50),
    added_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. جدول الاستعارات
CREATE TABLE IF NOT EXISTS borrowings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    book_id INT NOT NULL,
    student_id INT,
    teacher_id INT,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE,
    status ENUM('active', 'returned', 'overdue') DEFAULT 'active',
    notes TEXT,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- إضافة كتب افتراضية
INSERT INTO books (title, author, category, copies_count, available_copies, shelf_location) VALUES
('مقدمة ابن خلدون', 'ابن خلدون', 'تاريخ', 5, 5, 'A-101'),
('الرحيق المختوم', 'صفي الرحمن المباركفوري', 'إسلاميات', 10, 10, 'B-205'),
('The Great Gatsby', 'F. Scott Fitzgerald', 'English Literature', 3, 3, 'C-103'),
('الفيزياء المسلية', 'ياكوف بيريلمان', 'علوم', 4, 4, 'D-401');

SELECT 'Library tables created!' as Result;
