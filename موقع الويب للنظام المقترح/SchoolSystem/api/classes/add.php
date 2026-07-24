<?php
/**
 * API - إضافة فصل جديد
 * Add Class API
 */
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /ERD/pages/academic/classes.php');
    exit;
}

$levelId = $_POST['level_id'] ?? null;
$section = $_POST['section'] ?? '';
$capacity = $_POST['capacity'] ?? 30;

if (!$levelId || !$section) {
    header('Location: /ERD/pages/academic/classes.php?error=' . urlencode('الرجاء تعبئة جميع الحقول المطلوبة'));
    exit;
}

try {
    // جلب اسم الصف
    $level = fetchOne("SELECT level_name FROM levels WHERE id = ?", [$levelId]);
    $className = $level['level_name'] . ' / ' . $section;
    
    // إضافة الفصل
    execute("INSERT INTO classes (level_id, class_name, section, capacity, created_at) VALUES (?, ?, ?, ?, NOW())", 
            [$levelId, $className, $section, $capacity]);
    
    header('Location: /ERD/pages/academic/classes.php?success=' . urlencode('تم إضافة الفصل بنجاح'));
} catch (Exception $e) {
    header('Location: /ERD/pages/academic/classes.php?error=' . urlencode('حدث خطأ: ' . $e->getMessage()));
}
exit;
