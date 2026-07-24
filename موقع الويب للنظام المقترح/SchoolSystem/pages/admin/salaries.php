<?php
/**
 * إدارة الرواتب - ديناميكي
 * Salaries Management - Dynamic
 */
$pageTitle = 'إدارة الرواتب';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$successMsg = $_GET['success'] ?? '';
$currentMonth = $_GET['month'] ?? date('Y-m');

// جلب الموظفين مع رواتبهم
$employees = fetchAll("SELECT e.*, 
                        (SELECT SUM(amount) FROM salary_payments WHERE employee_id = e.id AND DATE_FORMAT(payment_date, '%Y-%m') = ?) as paid_this_month
                        FROM employees e WHERE e.status = 'active' ORDER BY e.full_name", [$currentMonth]);

// جلب المعلمين
$teachers = fetchAll("SELECT t.*, 
                       (SELECT SUM(amount) FROM salary_payments WHERE teacher_id = t.id AND DATE_FORMAT(payment_date, '%Y-%m') = ?) as paid_this_month
                       FROM teachers t WHERE t.status = 'active' ORDER BY t.full_name", [$currentMonth]);

// إحصائيات
$totalSalaries = 0;
$totalPaid = 0;
foreach ($employees as $e) { $totalSalaries += $e['salary'] ?? 0; $totalPaid += $e['paid_this_month'] ?? 0; }
foreach ($teachers as $t) { $totalSalaries += $t['salary'] ?? 0; $totalPaid += $t['paid_this_month'] ?? 0; }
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
                <div style="font-size: 0.85rem; color: var(--text-secondary);">إجمالي الرواتب</div>
                <div style="font-size: 1.5rem; font-weight: 700;"><?php echo number_format($totalSalaries); ?> ر.ي</div>
            </div>
        </div>
    </div>
    <div class="stat-card students" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">المدفوع</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--success);"><?php echo number_format($totalPaid); ?> ر.ي</div>
            </div>
        </div>
    </div>
    <div class="stat-card classes" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon"><i class="fas fa-exclamation-circle"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">المتبقي</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--danger);"><?php echo number_format($totalSalaries - $totalPaid); ?> ر.ي</div>
            </div>
        </div>
    </div>
</div>

<!-- فلتر الشهر -->
<div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
    <form method="GET" style="display: flex; gap: 10px;">
        <input type="month" name="month" value="<?php echo $currentMonth; ?>" class="form-control" onchange="this.form.submit()">
    </form>
    <button class="btn btn-success" onclick="openModal('paymentModal')">
        <i class="fas fa-plus"></i> صرف راتب
    </button>
</div>

<!-- جدول رواتب الموظفين -->
<div class="table-container" style="margin-bottom: 25px;">
    <div class="table-header">
        <h2><i class="fas fa-users-cog" style="margin-left: 10px; color: var(--warning);"></i>رواتب الموظفين</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>الموظف</th>
                <th>القسم</th>
                <th>الراتب الأساسي</th>
                <th>المدفوع هذا الشهر</th>
                <th>المتبقي</th>
                <th>الحالة</th>
                <th style="width: 100px;">إجراء</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($employees as $emp): 
                $salary = $emp['salary'] ?? 0;
                $paid = $emp['paid_this_month'] ?? 0;
                $remaining = $salary - $paid;
                $status = $remaining <= 0 ? 'paid' : ($paid > 0 ? 'partial' : 'pending');
            ?>
            <tr>
                <td><?php echo htmlspecialchars($emp['full_name']); ?></td>
                <td><?php echo $emp['department'] ?? '-'; ?></td>
                <td><?php echo number_format($salary); ?> ر.ي</td>
                <td style="color: var(--success);"><?php echo number_format($paid); ?></td>
                <td style="color: var(--danger);"><?php echo number_format($remaining); ?></td>
                <td>
                    <?php if ($status == 'paid'): ?>
                    <span class="badge badge-success">مدفوع</span>
                    <?php elseif ($status == 'partial'): ?>
                    <span class="badge badge-warning">جزئي</span>
                    <?php else: ?>
                    <span class="badge badge-danger">معلق</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($remaining > 0): ?>
                    <button class="btn btn-success btn-sm" onclick="paySalary('employee', <?php echo $emp['id']; ?>, '<?php echo htmlspecialchars($emp['full_name']); ?>', <?php echo $remaining; ?>)">
                        <i class="fas fa-money-bill"></i> صرف
                    </button>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($employees) == 0): ?>
            <tr><td colspan="7" style="text-align: center; padding: 30px; color: var(--text-muted);">لا يوجد موظفين</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- جدول رواتب المعلمين -->
<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-chalkboard-teacher" style="margin-left: 10px; color: var(--success);"></i>رواتب المعلمين</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>المعلم</th>
                <th>التخصص</th>
                <th>الراتب الأساسي</th>
                <th>المدفوع هذا الشهر</th>
                <th>المتبقي</th>
                <th>الحالة</th>
                <th style="width: 100px;">إجراء</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($teachers as $t): 
                $salary = $t['salary'] ?? 0;
                $paid = $t['paid_this_month'] ?? 0;
                $remaining = $salary - $paid;
                $status = $remaining <= 0 ? 'paid' : ($paid > 0 ? 'partial' : 'pending');
            ?>
            <tr>
                <td><?php echo htmlspecialchars($t['full_name']); ?></td>
                <td><?php echo $t['specialization'] ?? '-'; ?></td>
                <td><?php echo number_format($salary); ?> ر.ي</td>
                <td style="color: var(--success);"><?php echo number_format($paid); ?></td>
                <td style="color: var(--danger);"><?php echo number_format($remaining); ?></td>
                <td>
                    <?php if ($status == 'paid'): ?>
                    <span class="badge badge-success">مدفوع</span>
                    <?php elseif ($status == 'partial'): ?>
                    <span class="badge badge-warning">جزئي</span>
                    <?php else: ?>
                    <span class="badge badge-danger">معلق</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($remaining > 0): ?>
                    <button class="btn btn-success btn-sm" onclick="paySalary('teacher', <?php echo $t['id']; ?>, '<?php echo htmlspecialchars($t['full_name']); ?>', <?php echo $remaining; ?>)">
                        <i class="fas fa-money-bill"></i> صرف
                    </button>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($teachers) == 0): ?>
            <tr><td colspan="7" style="text-align: center; padding: 30px; color: var(--text-muted);">لا يوجد معلمين</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- مودال صرف راتب -->
<div class="modal-overlay" id="paymentModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-money-bill-wave" style="margin-left: 10px; color: var(--success);"></i>صرف راتب</h3>
            <button class="modal-close" onclick="closeModal('paymentModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="salaryForm" onsubmit="saveSalaryPayment(event)">
            <input type="hidden" name="type" id="pay_type" value="">
            <input type="hidden" name="person_id" id="pay_person_id" value="">
            <div class="modal-body">
                <div class="form-group">
                    <label>الموظف/المعلم</label>
                    <input type="text" id="pay_name" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label class="required">المبلغ</label>
                    <input type="number" name="amount" id="pay_amount" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>ملاحظات</label>
                    <textarea name="notes" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> تأكيد الصرف</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('paymentModal')">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

function paySalary(type, id, name, amount) {
    document.getElementById('pay_type').value = type;
    document.getElementById('pay_person_id').value = id;
    document.getElementById('pay_name').value = name;
    document.getElementById('pay_amount').value = amount;
    openModal('paymentModal');
}

function saveSalaryPayment(e) {
    e.preventDefault();
    const form = document.getElementById('salaryForm');
    const formData = new FormData(form);
    
    fetch('/ERD/api/salaries/pay.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'salaries.php?success=' + encodeURIComponent(data.message);
            } else {
                alert(data.message || 'حدث خطأ');
            }
        });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
