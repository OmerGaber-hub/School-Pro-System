<?php
/**
 * المتأخرات - ديناميكي
 * Arrears Management - Dynamic
 */
$pageTitle = 'المتأخرات والمستحقات';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// جلب الطلاب المتأخرين
$arrears = fetchAll("SELECT s.id, s.student_code, s.full_name, 
                     c.class_name, l.level_name,
                     COALESCE(sf.net_amount, 0) as total_fees,
                     COALESCE((SELECT SUM(amount) FROM payments WHERE student_id = s.id), 0) as paid,
                     COALESCE(sf.net_amount, 0) - COALESCE((SELECT SUM(amount) FROM payments WHERE student_id = s.id), 0) as arrear
                     FROM students s
                     LEFT JOIN classes c ON s.class_id = c.id
                     LEFT JOIN levels l ON c.level_id = l.id
                     LEFT JOIN student_fees sf ON sf.student_id = s.id
                     WHERE s.status = 'active'
                     HAVING arrear > 0
                     ORDER BY arrear DESC
                     LIMIT 100");

// إحصائيات
$totalArrears = 0;
foreach ($arrears as $a) { $totalArrears += $a['arrear']; }
$arrearsCount = count($arrears);
?>

<!-- إحصائيات -->
<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 25px;">
    <div class="stat-card classes" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">إجمالي المتأخرات</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--danger);"><?php echo number_format($totalArrears); ?> ر.ي</div>
            </div>
        </div>
    </div>
    <div class="stat-card students" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">عدد الطلاب المتأخرين</div>
                <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $arrearsCount; ?></div>
            </div>
        </div>
    </div>
</div>

<div style="margin-bottom: 20px;">
    <button class="btn btn-secondary">
        <i class="fas fa-file-export"></i> تصدير التقرير
    </button>
    <button class="btn btn-secondary">
        <i class="fas fa-bell"></i> إرسال تذكيرات
    </button>
</div>

<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-exclamation-triangle" style="margin-left: 10px; color: var(--danger);"></i>قائمة المتأخرات</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>كود الطالب</th>
                <th>اسم الطالب</th>
                <th>الصف</th>
                <th>إجمالي الرسوم</th>
                <th>المدفوع</th>
                <th>المتأخر</th>
                <th style="width: 150px;">إجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($arrears as $a): ?>
            <tr>
                <td><code><?php echo htmlspecialchars($a['student_code']); ?></code></td>
                <td>
                    <a href="/ERD/pages/academic/student-profile.php?id=<?php echo $a['id']; ?>" style="color: var(--primary);">
                        <?php echo htmlspecialchars($a['full_name']); ?>
                    </a>
                </td>
                <td><?php echo htmlspecialchars($a['level_name'] ?? ''); ?></td>
                <td><?php echo number_format($a['total_fees']); ?> ر.ي</td>
                <td style="color: var(--success);"><?php echo number_format($a['paid']); ?></td>
                <td style="color: var(--danger); font-weight: 700;"><?php echo number_format($a['arrear']); ?></td>
                <td>
                    <a href="/ERD/pages/finance/payments.php?student=<?php echo $a['id']; ?>" class="btn btn-success btn-sm">
                        <i class="fas fa-money-bill"></i> تسجيل دفعة
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if ($arrearsCount == 0): ?>
            <tr>
                <td colspan="7" style="text-align: center; padding: 50px; color: var(--text-muted);">
                    <i class="fas fa-check-circle" style="font-size: 3rem; margin-bottom: 15px; display: block; color: var(--success);"></i>
                    لا توجد متأخرات! جميع الطلاب سددوا رسومهم.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once '../../includes/footer.php'; ?>
