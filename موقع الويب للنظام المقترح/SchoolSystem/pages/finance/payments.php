<?php
/**
 * المدفوعات - ديناميكي
 * Payments - Dynamic
 */
$pageTitle = 'المدفوعات';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// رسائل
$successMsg = $_GET['success'] ?? '';

// جلب المدفوعات
$payments = fetchAll("SELECT p.*, s.full_name as student_name, s.student_code
                      FROM payments p
                      LEFT JOIN students s ON p.student_id = s.id
                      ORDER BY p.created_at DESC
                      LIMIT 100");

// إحصائيات
$totalPayments = fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM payments")['total'];
$todayPayments = fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE DATE(created_at) = CURDATE()")['total'];
$monthPayments = fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM payments WHERE MONTH(created_at) = MONTH(CURDATE())")['total'];

// جلب الطلاب للقائمة المنسدلة
$students = fetchAll("SELECT id, student_code, full_name FROM students WHERE status = 'active' ORDER BY full_name");

$paymentMethods = [
    'cash' => 'نقداً',
    'bank' => 'تحويل بنكي',
    'check' => 'شيك'
];
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<!-- إحصائيات -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 25px;">
    <div class="stat-card money" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">إجمالي المدفوعات</div>
                <div style="font-size: 1.5rem; font-weight: 700;"><?php echo number_format($totalPayments); ?> ر.ي</div>
            </div>
        </div>
    </div>
    <div class="stat-card students" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">مدفوعات اليوم</div>
                <div style="font-size: 1.5rem; font-weight: 700;"><?php echo number_format($todayPayments); ?> ر.ي</div>
            </div>
        </div>
    </div>
    <div class="stat-card teachers" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">مدفوعات الشهر</div>
                <div style="font-size: 1.5rem; font-weight: 700;"><?php echo number_format($monthPayments); ?> ر.ي</div>
            </div>
        </div>
    </div>
</div>

<div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
    <button class="btn btn-success" onclick="openModal('paymentModal')">
        <i class="fas fa-plus"></i> تسجيل دفعة جديدة
    </button>
    <button class="btn btn-secondary">
        <i class="fas fa-file-export"></i> تصدير التقرير
    </button>
</div>

<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-receipt" style="margin-left: 10px; color: var(--success);"></i>سجل المدفوعات</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>رقم الإيصال</th>
                <th>الطالب</th>
                <th>المبلغ</th>
                <th>طريقة الدفع</th>
                <th>التاريخ</th>
                <th>الملاحظات</th>
                <th style="width: 100px;">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($payments) > 0): ?>
                <?php foreach ($payments as $payment): ?>
                <tr id="payment-row-<?php echo $payment['id']; ?>">
                    <td><code>#<?php echo str_pad($payment['id'], 5, '0', STR_PAD_LEFT); ?></code></td>
                    <td>
                        <div>
                            <strong><?php echo htmlspecialchars($payment['student_name'] ?? 'غير محدد'); ?></strong>
                            <br><small style="color: var(--text-muted);"><?php echo $payment['student_code'] ?? ''; ?></small>
                        </div>
                    </td>
                    <td style="color: var(--success); font-weight: 600;"><?php echo number_format($payment['amount']); ?> ر.ي</td>
                    <td>
                        <span class="badge badge-secondary"><?php echo $paymentMethods[$payment['payment_method']] ?? $payment['payment_method']; ?></span>
                    </td>
                    <td><?php echo date('Y/m/d', strtotime($payment['created_at'])); ?></td>
                    <td><?php echo htmlspecialchars($payment['notes'] ?? '-'); ?></td>
                    <td>
                        <div style="display: flex; gap: 5px;">
                            <button class="btn-icon sm btn-secondary" title="طباعة إيصال">
                                <i class="fas fa-print"></i>
                            </button>
                            <button class="btn-icon sm btn-secondary" style="color: var(--danger);" title="حذف"
                                    onclick="deletePayment(<?php echo $payment['id']; ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        لا توجد مدفوعات مسجلة
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- مودال تسجيل دفعة -->
<div class="modal-overlay" id="paymentModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-cash-register" style="margin-left: 10px; color: var(--success);"></i>تسجيل دفعة جديدة</h3>
            <button class="modal-close" onclick="closeModal('paymentModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="paymentForm" onsubmit="savePayment(event)">
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group" style="grid-column: span 2;">
                        <label class="required">الطالب</label>
                        <select name="student_id" id="p_student_id" class="form-control" required>
                            <option value="">-- اختر الطالب --</option>
                            <?php foreach ($students as $student): ?>
                            <option value="<?php echo $student['id']; ?>">
                                <?php echo htmlspecialchars($student['student_code'] . ' - ' . $student['full_name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="required">المبلغ</label>
                        <input type="number" name="amount" id="p_amount" class="form-control" required min="1">
                    </div>
                    <div class="form-group">
                        <label>طريقة الدفع</label>
                        <select name="payment_method" id="p_payment_method" class="form-control">
                            <?php foreach ($paymentMethods as $key => $label): ?>
                            <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" style="grid-column: span 2;">
                        <label>ملاحظات</label>
                        <textarea name="notes" id="p_notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> تسجيل الدفعة</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('paymentModal')">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); document.getElementById('paymentForm').reset(); }

function savePayment(e) {
    e.preventDefault();
    const form = document.getElementById('paymentForm');
    const formData = new FormData(form);
    
    fetch('/ERD/api/payments/add.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'payments.php?success=' + encodeURIComponent(data.message);
            } else {
                alert(data.message || 'حدث خطأ');
            }
        });
}

function deletePayment(id) {
    if (!confirm('هل أنت متأكد من حذف هذه الدفعة؟')) return;
    fetch('/ERD/api/payments/delete.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'payments.php?success=' + encodeURIComponent('تم حذف الدفعة');
            } else {
                alert(data.message || 'حدث خطأ');
            }
        });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
