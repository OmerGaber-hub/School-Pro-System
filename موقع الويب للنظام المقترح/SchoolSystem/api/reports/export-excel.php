<?php
/**
 * تصدير التقرير المالي إلى Excel/CSV
 * Export Financial Report to Excel/CSV
 */
require_once '../../config/database.php';

$month = $_GET['month'] ?? date('Y-m');
$monthStart = $month . '-01';
$monthEnd = date('Y-m-t', strtotime($monthStart));

// جلب البيانات
$payments = fetchAll("SELECT p.*, s.full_name, s.student_code FROM payments p 
                      LEFT JOIN students s ON p.student_id = s.id 
                      WHERE DATE(p.created_at) BETWEEN ? AND ?
                      ORDER BY p.created_at", [$monthStart, $monthEnd]);

$expenses = fetchAll("SELECT * FROM expenses WHERE expense_date BETWEEN ? AND ? ORDER BY expense_date", [$monthStart, $monthEnd]);

// إعداد ملف CSV
$filename = 'financial_report_' . $month . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

// BOM for UTF-8
echo "\xEF\xBB\xBF";

$output = fopen('php://output', 'w');

// الإيرادات
fputcsv($output, ['=== الإيرادات (المدفوعات) ===']);
fputcsv($output, ['التاريخ', 'اسم الطالب', 'كود الطالب', 'المبلغ', 'طريقة الدفع', 'ملاحظات']);

$totalPayments = 0;
foreach ($payments as $p) {
    fputcsv($output, [
        date('Y-m-d', strtotime($p['created_at'])),
        $p['full_name'] ?? '',
        $p['student_code'] ?? '',
        $p['amount'],
        $p['payment_method'] ?? 'نقدي',
        $p['notes'] ?? ''
    ]);
    $totalPayments += $p['amount'];
}
fputcsv($output, ['', '', 'الإجمالي:', $totalPayments, '', '']);
fputcsv($output, []);

// المصروفات
fputcsv($output, ['=== المصروفات ===']);
fputcsv($output, ['التاريخ', 'الوصف', 'التصنيف', 'المبلغ', 'ملاحظات']);

$totalExpenses = 0;
foreach ($expenses as $e) {
    fputcsv($output, [
        $e['expense_date'],
        $e['description'],
        $e['category'],
        $e['amount'],
        $e['notes'] ?? ''
    ]);
    $totalExpenses += $e['amount'];
}
fputcsv($output, ['', 'الإجمالي:', '', $totalExpenses, '']);
fputcsv($output, []);

// الملخص
fputcsv($output, ['=== الملخص ===']);
fputcsv($output, ['إجمالي الإيرادات:', $totalPayments]);
fputcsv($output, ['إجمالي المصروفات:', $totalExpenses]);
fputcsv($output, ['صافي الربح:', $totalPayments - $totalExpenses]);

fclose($output);
exit;
