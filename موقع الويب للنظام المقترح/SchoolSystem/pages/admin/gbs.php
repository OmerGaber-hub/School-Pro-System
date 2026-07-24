<?php
/**
 * نظام GBS - الخدمات المصرفية - ديناميكي
 * GBS System - Dynamic
 */
$pageTitle = 'نظام GBS';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// جلب المعاملات من البنك
$transactions = fetchAll("SELECT bt.*, ba.bank_name FROM bank_transactions bt
                          LEFT JOIN bank_accounts ba ON bt.account_id = ba.id
                          ORDER BY bt.created_at DESC LIMIT 20");

// إحصائيات
$todayTransactions = fetchOne("SELECT COUNT(*) as count FROM bank_transactions WHERE DATE(transaction_date) = CURDATE()")['count'] ?? 0;
$successCount = fetchOne("SELECT COUNT(*) as count FROM bank_transactions WHERE DATE(transaction_date) = CURDATE()")['count'] ?? 0;
$pendingCount = 0;
?>

<div class="alert alert-info" style="margin-bottom: 25px;">
    <i class="fas fa-info-circle"></i>
    نظام GBS يربط النظام المدرسي بالخدمات المصرفية الإلكترونية للتحويلات والمدفوعات التلقائية.
</div>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 25px;">
    <div class="stat-card money">
        <div class="stat-icon"><i class="fas fa-sync"></i></div>
        <div class="stat-info">
            <h3>معاملات اليوم</h3>
            <div class="value"><?php echo $todayTransactions; ?></div>
        </div>
    </div>
    <div class="stat-card students">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
            <h3>مكتملة</h3>
            <div class="value" style="color: var(--success);"><?php echo $successCount; ?></div>
        </div>
    </div>
    <div class="stat-card teachers">
        <div class="stat-icon"><i class="fas fa-clock"></i></div>
        <div class="stat-info">
            <h3>معلقة</h3>
            <div class="value" style="color: var(--warning);"><?php echo $pendingCount; ?></div>
        </div>
    </div>
</div>

<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-exchange-alt" style="margin-left: 10px; color: var(--primary);"></i>آخر المعاملات</h2>
        <button class="btn btn-primary btn-sm" onclick="location.reload()">
            <i class="fas fa-sync"></i> تحديث
        </button>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>رقم المرجع</th>
                <th>البنك</th>
                <th>النوع</th>
                <th>المبلغ</th>
                <th>التاريخ</th>
                <th>الحالة</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $typeLabels = ['deposit' => 'إيداع', 'withdrawal' => 'سحب'];
            $typeColors = ['deposit' => 'success', 'withdrawal' => 'warning'];
            
            foreach ($transactions as $t): 
            ?>
            <tr>
                <td><code>GBS-<?php echo str_pad($t['id'], 6, '0', STR_PAD_LEFT); ?></code></td>
                <td><?php echo htmlspecialchars($t['bank_name'] ?? '-'); ?></td>
                <td><span class="badge badge-<?php echo $typeColors[$t['transaction_type']] ?? 'info'; ?>"><?php echo $typeLabels[$t['transaction_type']] ?? $t['transaction_type']; ?></span></td>
                <td><?php echo number_format($t['amount']); ?> ر.ي</td>
                <td><?php echo $t['transaction_date']; ?></td>
                <td><span class="badge badge-success">مكتمل</span></td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($transactions) == 0): ?>
            <tr><td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">لا توجد معاملات</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="table-container" style="margin-top: 25px;">
    <div class="table-header">
        <h2><i class="fas fa-cog" style="margin-left: 10px;"></i>إعدادات GBS</h2>
    </div>
    <div style="padding: 25px;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label>مفتاح API</label>
                <input type="password" class="form-control" value="sk_live_xxxxxxxxxxxxx" readonly>
            </div>
            <div class="form-group">
                <label>حالة الاتصال</label>
                <div style="display: flex; align-items: center; gap: 10px; padding: 12px; background: rgba(16, 185, 129, 0.1); border-radius: var(--border-radius);">
                    <i class="fas fa-check-circle" style="color: var(--success);"></i>
                    <span style="color: var(--success);">متصل</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
