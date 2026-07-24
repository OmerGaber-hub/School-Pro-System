<?php
/**
 * التقرير المالي الشهري - للطباعة
 * Monthly Financial Report - Print Version
 */
require_once '../config/database.php';

$month = $_GET['month'] ?? date('Y-m');
$monthStart = $month . '-01';
$monthEnd = date('Y-m-t', strtotime($monthStart));

// الإيرادات
$totalPayments = fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM payments 
                           WHERE created_at BETWEEN ? AND ?", [$monthStart, $monthEnd . ' 23:59:59'])['total'];

// المصروفات
$totalExpenses = fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM expenses 
                           WHERE expense_date BETWEEN ? AND ?", [$monthStart, $monthEnd])['total'];

// الرواتب
$totalSalaries = fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM salary_payments 
                           WHERE payment_date BETWEEN ? AND ?", [$monthStart, $monthEnd])['total'];

// تفاصيل الإيرادات بالأيام
$dailyPayments = fetchAll("SELECT DATE(created_at) as day, SUM(amount) as total, COUNT(*) as count
                           FROM payments WHERE created_at BETWEEN ? AND ?
                           GROUP BY DATE(created_at) ORDER BY day", [$monthStart, $monthEnd . ' 23:59:59']);

// تفاصيل المصروفات بالتصنيف
$expensesByCategory = fetchAll("SELECT category, SUM(amount) as total
                                FROM expenses WHERE expense_date BETWEEN ? AND ?
                                GROUP BY category", [$monthStart, $monthEnd]);

$categories = [
    'utilities' => 'خدمات',
    'maintenance' => 'صيانة',
    'supplies' => 'مستلزمات',
    'transport' => 'نقل',
    'events' => 'فعاليات',
    'other' => 'أخرى'
];

$netProfit = $totalPayments - $totalExpenses - $totalSalaries;

$monthNames = [
    1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل',
    5 => 'مايو', 6 => 'يونيو', 7 => 'يوليو', 8 => 'أغسطس',
    9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'
];
$currentMonth = intval(date('m', strtotime($month)));
$currentYear = date('Y', strtotime($month));
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>التقرير المالي - <?php echo $monthNames[$currentMonth] . ' ' . $currentYear; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Tajawal', Arial, sans-serif;
            font-size: 11pt;
            background: white;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px double #333;
        }
        .school-name { font-size: 20pt; font-weight: bold; color: #2563eb; }
        .report-title { font-size: 16pt; margin: 10px 0; }
        .report-period { color: #666; }
        
        .summary-cards {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }
        .summary-card {
            flex: 1;
            padding: 20px;
            text-align: center;
            border: 2px solid #ddd;
            border-radius: 10px;
        }
        .summary-card.income { border-color: #16a34a; background: #f0fdf4; }
        .summary-card.expense { border-color: #dc2626; background: #fef2f2; }
        .summary-card.salary { border-color: #f59e0b; background: #fffbeb; }
        .summary-card.net { border-color: #2563eb; background: #eff6ff; }
        .summary-label { font-size: 10pt; color: #666; }
        .summary-value { font-size: 20pt; font-weight: bold; margin-top: 5px; }
        .income .summary-value { color: #16a34a; }
        .expense .summary-value { color: #dc2626; }
        .salary .summary-value { color: #f59e0b; }
        .net .summary-value { color: <?php echo $netProfit >= 0 ? '#16a34a' : '#dc2626'; ?>; }
        
        .section { margin-bottom: 25px; }
        .section-title {
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid #2563eb;
            color: #2563eb;
        }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px 10px; text-align: center; }
        th { background: #f8f9fa; font-weight: bold; }
        .text-right { text-align: right; }
        .text-success { color: #16a34a; }
        .text-danger { color: #dc2626; }
        
        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            padding-top: 20px;
            border-top: 1px solid #ddd;
        }
        .signature { text-align: center; }
        .signature-line { border-top: 1px solid #333; margin-top: 50px; padding-top: 5px; width: 150px; }
        
        @media print {
            body { padding: 10px; }
            .no-print { display: none; }
        }
        .print-btn {
            position: fixed;
            top: 10px;
            left: 10px;
            padding: 10px 25px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <button class="print-btn no-print" onclick="window.print()">🖨️ طباعة</button>
    
    <div class="header">
        <div class="school-name">مدرسة مكة الأهلية</div>
        <div class="report-title">التقرير المالي الشهري</div>
        <div class="report-period"><?php echo $monthNames[$currentMonth] . ' ' . $currentYear; ?></div>
    </div>
    
    <div class="summary-cards">
        <div class="summary-card income">
            <div class="summary-label">إجمالي الإيرادات</div>
            <div class="summary-value"><?php echo number_format($totalPayments); ?></div>
        </div>
        <div class="summary-card expense">
            <div class="summary-label">إجمالي المصروفات</div>
            <div class="summary-value"><?php echo number_format($totalExpenses); ?></div>
        </div>
        <div class="summary-card salary">
            <div class="summary-label">الرواتب</div>
            <div class="summary-value"><?php echo number_format($totalSalaries); ?></div>
        </div>
        <div class="summary-card net">
            <div class="summary-label">صافي الربح</div>
            <div class="summary-value"><?php echo number_format($netProfit); ?></div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">تفاصيل الإيرادات اليومية</div>
        <?php if (count($dailyPayments) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>التاريخ</th>
                    <th>عدد الدفعات</th>
                    <th>المبلغ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dailyPayments as $dp): ?>
                <tr>
                    <td><?php echo $dp['day']; ?></td>
                    <td><?php echo $dp['count']; ?></td>
                    <td class="text-success"><?php echo number_format($dp['total']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p style="text-align: center; color: #666; padding: 20px;">لا توجد إيرادات في هذا الشهر</p>
        <?php endif; ?>
    </div>
    
    <div class="section">
        <div class="section-title">تفاصيل المصروفات حسب التصنيف</div>
        <?php if (count($expensesByCategory) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>التصنيف</th>
                    <th>المبلغ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($expensesByCategory as $ec): ?>
                <tr>
                    <td class="text-right"><?php echo $categories[$ec['category']] ?? $ec['category']; ?></td>
                    <td class="text-danger"><?php echo number_format($ec['total']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p style="text-align: center; color: #666; padding: 20px;">لا توجد مصروفات في هذا الشهر</p>
        <?php endif; ?>
    </div>
    
    <div class="footer">
        <div class="signature">
            <div class="signature-line">المحاسب</div>
        </div>
        <div style="text-align: center; font-size: 10pt; color: #666;">
            <p>تاريخ الطباعة: <?php echo date('Y/m/d H:i'); ?></p>
        </div>
        <div class="signature">
            <div class="signature-line">مدير المدرسة</div>
        </div>
    </div>
</body>
</html>
