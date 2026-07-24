<?php
/**
 * التقارير المالية - ديناميكي
 * Financial Reports - Dynamic
 */
$pageTitle = 'التقارير المالية';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$currentMonth = $_GET['month'] ?? date('Y-m');
$currentYear = substr($currentMonth, 0, 4);

// إحصائيات الإيرادات
$paymentsResult = fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE DATE_FORMAT(created_at, '%Y-%m') = ?", [$currentMonth]);
$totalPayments = $paymentsResult ? $paymentsResult['total'] : 0;

$yearPaymentsResult = fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE YEAR(created_at) = ?", [$currentYear]);
$yearPayments = $yearPaymentsResult ? $yearPaymentsResult['total'] : 0;

// إحصائيات المصروفات
$expensesResult = fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE DATE_FORMAT(expense_date, '%Y-%m') = ?", [$currentMonth]);
$totalExpenses = $expensesResult ? $expensesResult['total'] : 0;

$yearExpensesResult = fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE YEAR(expense_date) = ?", [$currentYear]);
$yearExpenses = $yearExpensesResult ? $yearExpensesResult['total'] : 0;

// إحصائيات الرواتب
$salariesResult = fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM salary_payments WHERE DATE_FORMAT(payment_date, '%Y-%m') = ?", [$currentMonth]);
$totalSalaries = $salariesResult ? $salariesResult['total'] : 0;

// صافي الربح
$netProfit = $totalPayments - $totalExpenses - $totalSalaries;
$yearNetProfit = $yearPayments - $yearExpenses;


// تفاصيل الإيرادات بالفصول
$revenueByLevel = fetchAll("SELECT l.level_name, COALESCE(SUM(p.amount), 0) as total
                            FROM payments p
                            LEFT JOIN students s ON p.student_id = s.id
                            LEFT JOIN classes c ON s.class_id = c.id
                            LEFT JOIN levels l ON c.level_id = l.id
                            WHERE DATE_FORMAT(p.created_at, '%Y-%m') = ?
                            GROUP BY l.id, l.level_name
                            ORDER BY total DESC", [$currentMonth]);

// تفاصيل المصروفات بالتصنيف
$expensesByCategory = fetchAll("SELECT category, COALESCE(SUM(amount), 0) as total
                                FROM expenses 
                                WHERE DATE_FORMAT(expense_date, '%Y-%m') = ?
                                GROUP BY category", [$currentMonth]);

$categoryLabels = [
    'utilities' => 'خدمات',
    'maintenance' => 'صيانة',
    'supplies' => 'مستلزمات',
    'transport' => 'نقل',
    'events' => 'فعاليات',
    'other' => 'أخرى'
];
?>

<style>
    .report-card {
        background: var(--bg-card);
        border-radius: var(--border-radius);
        padding: 25px;
        border: 1px solid var(--border-color);
    }
    .report-card h3 {
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 1px solid var(--border-color);
    }
</style>

<!-- فلتر -->
<div style="margin-bottom: 25px;">
    <form method="GET" style="display: flex; gap: 10px;">
        <input type="month" name="month" value="<?php echo $currentMonth; ?>" class="form-control" style="width: 200px;" onchange="this.form.submit()">
        <button type="button" class="btn btn-secondary" onclick="window.print()">
            <i class="fas fa-print"></i> طباعة
        </button>
        <a href="/ERD/api/reports/export-excel.php?month=<?php echo $currentMonth; ?>" class="btn btn-success">
            <i class="fas fa-file-excel"></i> تصدير Excel
        </a>
    </form>
</div>

<!-- ملخص مالي -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 25px;">
    <div class="stat-card students" style="padding: 20px;">
        <div style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;">الإيرادات (الشهر)</div>
        <div style="font-size: 1.8rem; font-weight: 700; color: var(--success);"><?php echo number_format($totalPayments); ?></div>
    </div>
    <div class="stat-card classes" style="padding: 20px;">
        <div style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;">المصروفات (الشهر)</div>
        <div style="font-size: 1.8rem; font-weight: 700; color: var(--danger);"><?php echo number_format($totalExpenses); ?></div>
    </div>
    <div class="stat-card teachers" style="padding: 20px;">
        <div style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;">الرواتب (الشهر)</div>
        <div style="font-size: 1.8rem; font-weight: 700; color: var(--warning);"><?php echo number_format($totalSalaries); ?></div>
    </div>
    <div class="stat-card money" style="padding: 20px;">
        <div style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 5px;">صافي الربح</div>
        <div style="font-size: 1.8rem; font-weight: 700; color: <?php echo $netProfit >= 0 ? 'var(--success)' : 'var(--danger)'; ?>;">
            <?php echo number_format($netProfit); ?>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-bottom: 25px;">
    <!-- الإيرادات حسب الصف -->
    <div class="report-card">
        <h3><i class="fas fa-chart-bar" style="margin-left: 10px; color: var(--success);"></i>الإيرادات حسب الصف</h3>
        <?php if (count($revenueByLevel) > 0): ?>
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr><th>الصف</th><th>المبلغ</th></tr>
            </thead>
            <tbody>
                <?php foreach ($revenueByLevel as $r): ?>
                <tr>
                    <td><?php echo htmlspecialchars($r['level_name'] ?? 'غير محدد'); ?></td>
                    <td style="color: var(--success);"><?php echo number_format($r['total']); ?> ر.ي</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p style="text-align: center; color: var(--text-muted); padding: 30px;">لا توجد إيرادات</p>
        <?php endif; ?>
    </div>
    
    <!-- المصروفات حسب التصنيف -->
    <div class="report-card">
        <h3><i class="fas fa-chart-pie" style="margin-left: 10px; color: var(--danger);"></i>المصروفات حسب التصنيف</h3>
        <?php if (count($expensesByCategory) > 0): ?>
        <table class="data-table" style="width: 100%;">
            <thead>
                <tr><th>التصنيف</th><th>المبلغ</th></tr>
            </thead>
            <tbody>
                <?php foreach ($expensesByCategory as $e): ?>
                <tr>
                    <td><?php echo $categoryLabels[$e['category']] ?? $e['category']; ?></td>
                    <td style="color: var(--danger);"><?php echo number_format($e['total']); ?> ر.ي</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <p style="text-align: center; color: var(--text-muted); padding: 30px;">لا توجد مصروفات</p>
        <?php endif; ?>
    </div>
</div>

<!-- ملخص السنة -->
<div class="report-card">
    <h3><i class="fas fa-calendar" style="margin-left: 10px; color: var(--primary);"></i>ملخص السنة <?php echo $currentYear; ?></h3>
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; text-align: center;">
        <div>
            <div style="font-size: 0.9rem; color: var(--text-secondary);">إجمالي الإيرادات</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--success);"><?php echo number_format($yearPayments); ?></div>
        </div>
        <div>
            <div style="font-size: 0.9rem; color: var(--text-secondary);">إجمالي المصروفات</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--danger);"><?php echo number_format($yearExpenses); ?></div>
        </div>
        <div>
            <div style="font-size: 0.9rem; color: var(--text-secondary);">صافي الربح</div>
            <div style="font-size: 2rem; font-weight: 700; color: <?php echo $yearNetProfit >= 0 ? 'var(--success)' : 'var(--danger)'; ?>;">
                <?php echo number_format($yearNetProfit); ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
