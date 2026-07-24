<?php
/**
 * إدارة المصروفات - ديناميكي
 * Expenses Management - Dynamic
 */
$pageTitle = 'إدارة المصروفات';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$successMsg = $_GET['success'] ?? '';
$currentMonth = $_GET['month'] ?? date('Y-m');

// جلب المصروفات
$expenses = fetchAll("SELECT * FROM expenses WHERE DATE_FORMAT(expense_date, '%Y-%m') = ? ORDER BY expense_date DESC", [$currentMonth]);

// إحصائيات
$totalExpenses = fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM expenses WHERE DATE_FORMAT(expense_date, '%Y-%m') = ?", [$currentMonth])['total'];

$categories = [
    'utilities' => 'خدمات (كهرباء، ماء، إنترنت)',
    'maintenance' => 'صيانة',
    'supplies' => 'مستلزمات ومواد',
    'transport' => 'نقل ومواصلات',
    'events' => 'فعاليات وأنشطة',
    'other' => 'أخرى'
];
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<!-- إحصائيات -->
<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 25px;">
    <div class="stat-card classes" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon"><i class="fas fa-receipt"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">مصروفات الشهر</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--danger);"><?php echo number_format($totalExpenses); ?> ر.ي</div>
            </div>
        </div>
    </div>
    <div class="stat-card teachers" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon"><i class="fas fa-list"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">عدد العمليات</div>
                <div style="font-size: 1.5rem; font-weight: 700;"><?php echo count($expenses); ?></div>
            </div>
        </div>
    </div>
</div>

<!-- فلتر -->
<div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
    <form method="GET" style="display: flex; gap: 10px;">
        <input type="month" name="month" value="<?php echo $currentMonth; ?>" class="form-control" onchange="this.form.submit()">
    </form>
    <button class="btn btn-primary" onclick="openModal('expenseModal')">
        <i class="fas fa-plus"></i> إضافة مصروف
    </button>
</div>

<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-receipt" style="margin-left: 10px; color: var(--danger);"></i>سجل المصروفات</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>الوصف</th>
                <th>التصنيف</th>
                <th>المبلغ</th>
                <th>ملاحظات</th>
                <th style="width: 100px;">إجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($expenses as $exp): ?>
            <tr id="exp-row-<?php echo $exp['id']; ?>">
                <td><?php echo $exp['expense_date']; ?></td>
                <td><strong><?php echo htmlspecialchars($exp['description']); ?></strong></td>
                <td><span class="badge badge-secondary"><?php echo $categories[$exp['category']] ?? $exp['category']; ?></span></td>
                <td style="color: var(--danger); font-weight: 600;"><?php echo number_format($exp['amount']); ?> ر.ي</td>
                <td><?php echo htmlspecialchars($exp['notes'] ?? '-'); ?></td>
                <td>
                    <button class="btn-icon sm btn-secondary" title="تعديل" onclick="editExpense(<?php echo $exp['id']; ?>)">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn-icon sm btn-secondary" style="color: var(--danger);" onclick="deleteExpense(<?php echo $exp['id']; ?>)">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($expenses) == 0): ?>
            <tr><td colspan="6" style="text-align: center; padding: 40px; color: var(--text-muted);">لا توجد مصروفات في هذا الشهر</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- مودال إضافة مصروف -->
<div class="modal-overlay" id="expenseModal">
    <div class="modal">
        <div class="modal-header">
            <h3 id="expModalTitle"><i class="fas fa-receipt" style="margin-left: 10px; color: var(--danger);"></i>إضافة مصروف</h3>
            <button class="modal-close" onclick="closeModal('expenseModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="expenseForm" onsubmit="saveExpense(event)">
            <input type="hidden" name="id" id="expId" value="">
            <div class="modal-body">
                <div class="form-group">
                    <label class="required">الوصف</label>
                    <input type="text" name="description" id="exp_description" class="form-control" required>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="required">المبلغ</label>
                        <input type="number" name="amount" id="exp_amount" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>التصنيف</label>
                        <select name="category" id="exp_category" class="form-control">
                            <?php foreach ($categories as $k => $v): ?>
                            <option value="<?php echo $k; ?>"><?php echo $v; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>التاريخ</label>
                    <input type="date" name="expense_date" id="exp_date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label>ملاحظات</label>
                    <textarea name="notes" id="exp_notes" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('expenseModal')">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { 
    document.getElementById(id).classList.remove('active'); 
    document.getElementById('expenseForm').reset();
    document.getElementById('expId').value = '';
}

function saveExpense(e) {
    e.preventDefault();
    const form = document.getElementById('expenseForm');
    const formData = new FormData(form);
    const id = document.getElementById('expId').value;
    const url = id ? '/ERD/api/expenses/update.php' : '/ERD/api/expenses/add.php';
    
    fetch(url, { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'expenses.php?success=' + encodeURIComponent(data.message);
            } else { alert(data.message); }
        });
}

function editExpense(id) {
    fetch('/ERD/api/expenses/get.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const e = data.data;
                document.getElementById('expId').value = e.id;
                document.getElementById('exp_description').value = e.description;
                document.getElementById('exp_amount').value = e.amount;
                document.getElementById('exp_category').value = e.category;
                document.getElementById('exp_date').value = e.expense_date;
                document.getElementById('exp_notes').value = e.notes || '';
                openModal('expenseModal');
            }
        });
}

function deleteExpense(id) {
    if (!confirm('هل أنت متأكد من الحذف؟')) return;
    fetch('/ERD/api/expenses/delete.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) location.reload();
            else alert(data.message);
        });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
