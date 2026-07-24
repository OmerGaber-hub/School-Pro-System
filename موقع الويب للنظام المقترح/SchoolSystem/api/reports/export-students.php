<?php
/**
 * تصدير قائمة الطلاب إلى Excel/CSV
 * Export Students List to Excel/CSV
 */
require_once '../../config/database.php';

$classId = $_GET['class'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT s.student_code, s.full_name, s.gender, s.birth_date, 
               l.level_name, c.section, s.guardian_name, s.guardian_phone, s.status
        FROM students s
        LEFT JOIN classes c ON s.class_id = c.id
        LEFT JOIN levels l ON c.level_id = l.id
        WHERE 1=1";

$params = [];
if ($classId) { $sql .= " AND s.class_id = ?"; $params[] = $classId; }
if ($status) { $sql .= " AND s.status = ?"; $params[] = $status; }
$sql .= " ORDER BY l.level_order, s.full_name";

$students = fetchAll($sql, $params);

$filename = 'students_' . date('Y-m-d') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

echo "\xEF\xBB\xBF";
$output = fopen('php://output', 'w');

fputcsv($output, ['كود الطالب', 'الاسم', 'الجنس', 'تاريخ الميلاد', 'الصف', 'الشعبة', 'ولي الأمر', 'الهاتف', 'الحالة']);

foreach ($students as $s) {
    fputcsv($output, [
        $s['student_code'],
        $s['full_name'],
        $s['gender'] == 'male' ? 'ذكر' : 'أنثى',
        $s['birth_date'] ?? '',
        $s['level_name'] ?? '',
        $s['section'] ?? '',
        $s['guardian_name'] ?? '',
        $s['guardian_phone'] ?? '',
        $s['status'] == 'active' ? 'نشط' : 'غير نشط'
    ]);
}

fclose($output);
exit;
