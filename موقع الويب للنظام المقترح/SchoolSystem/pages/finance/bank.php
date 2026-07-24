<?php
/**
 * إدارة البنك - ديناميكي
 * Bank Management - Dynamic
 */
$pageTitle = 'إدارة البنك';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$successMsg = $_GET['success'] ?? '';

// جلب الحسابات البنكية
$accounts = fetchAll("SELECT * FROM bank_accounts ORDER BY id");

// جلب آخر المعاملات
$transactions = fetchAll("SELECT bt.*, ba.bank_name, ba.account_number 
                          FROM bank_transactions bt
                          LEFT JOIN bank_accounts ba ON bt.account_id = ba.id
                          ORDER BY bt.transaction_date DESC LIMIT 50");

// إحصائيات
$totalBalance = fetchOne("SELECT COALESCE(SUM(current_balance), 0) as total FROM bank_accounts WHERE status = 'active'")['total'] ?? 0;
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<!-- إحصائيات -->
<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 25px;">
    <div class="stat-card money" style="padding: 20px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon"><i class="fas fa-university"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">إجمالي الأرصدة</div>
                <div style="font-size: 1.8rem; font-weight: 700;"><?php echo number_format($totalBalance); ?> ر.ي</div>
            </div>
        </div>
    </div>
    <div class="stat-card teachers" style="padding: 20px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon"><i class="fas fa-credit-card"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">عدد الحسابات</div>
                <div style="font-size: 1.8rem; font-weight: 700;"><?php echo count($accounts); ?></div>
            </div>
        </div>
    </div>
</div>

<div style="display: flex; gap: 10px; margin-bottom: 20px;">
    <button class="btn btn-primary" onclick="openModal('accountModal')">
        <i class="fas fa-plus"></i> إضافة حساب بنكي
    </button>
    <button class="btn btn-success" onclick="openModal('transactionModal')">
        <i class="fas fa-exchange-alt"></i> تسجيل معاملة
    </button>
</div>

<!-- الحسابات البنكية -->
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-bottom: 25px;">
    <?php foreach ($accounts as $acc): ?>
    <div class="table-container" style="padding: 25px;">
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
            <div>
                <h3 style="margin-bottom: 5px;"><?php echo htmlspecialchars($acc['bank_name']); ?></h3>
                <code style="font-size: 0.85rem;"><?php echo $acc['account_number']; ?></code>
            </div>
            <span class="badge badge-<?php echo $acc['status'] == 'active' ? 'success' : 'danger'; ?>">
                <?php echo $acc['status'] == 'active' ? 'نشط' : 'معطل'; ?>
            </span>
        </div>
        <div style="font-size: 2rem; font-weight: 700; color: var(--primary); margin-bottom: 10px;">
            <?php echo number_format($acc['current_balance']); ?>
            <span style="font-size: 1rem; color: var(--text-secondary);">ر.ي</span>
        </div>
        <div style="font-size: 0.85rem; color: var(--text-muted);">
            <?php echo $acc['account_type'] == 'savings' ? 'حساب توفير' : 'حساب جاري'; ?>
        </div>
    </div>
    <?php endforeach; ?>
    
    <?php if (count($accounts) == 0): ?>
    <div class="table-container" style="padding: 40px; text-align: center; color: var(--text-muted); grid-column: span 2;">
        <i class="fas fa-university" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;"></i>
        <p>لا توجد حسابات بنكية</p>
        <button class="btn btn-primary" onclick="openModal('accountModal')">
            <i class="fas fa-plus"></i> إضافة حساب
        </button>
    </div>
    <?php endif; ?>
</div>

<!-- سجل المعاملات -->
<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-exchange-alt" style="margin-left: 10px; color: var(--info);"></i>سجل المعاملات</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>التاريخ</th>
                <th>الحساب</th>
                <th>النوع</th>
                <th>المبلغ</th>
                <th>الوصف</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($transactions as $t): ?>
            <tr>
                <td><?php echo $t['transaction_date']; ?></td>
                <td><?php echo htmlspecialchars($t['bank_name'] ?? ''); ?></td>
                <td>
                    <?php if ($t['transaction_type'] == 'deposit'): ?>
                    <span class="badge badge-success">إيداع</span>
                    <?php else: ?>
                    <span class="badge badge-danger">سحب</span>
                    <?php endif; ?>
                </td>
                <td style="color: <?php echo $t['transaction_type'] == 'deposit' ? 'var(--success)' : 'var(--danger)'; ?>; font-weight: 600;">
                    <?php echo ($t['transaction_type'] == 'deposit' ? '+' : '-') . number_format($t['amount']); ?>
                </td>
                <td><?php echo htmlspecialchars($t['description'] ?? '-'); ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($transactions) == 0): ?>
            <tr><td colspan="5" style="text-align: center; padding: 30px; color: var(--text-muted);">لا توجد معاملات</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- مودال إضافة حساب -->
<div class="modal-overlay" id="accountModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-university" style="margin-left: 10px; color: var(--primary);"></i>إضافة حساب بنكي</h3>
            <button class="modal-close" onclick="closeModal('accountModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="accountForm" onsubmit="saveAccount(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label class="required">اسم البنك</label>
                    <input type="text" name="bank_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="required">رقم الحساب</label>
                    <input type="text" name="account_number" class="form-control" dir="ltr" required>
                </div>
                <div class="form-group">
                    <label>نوع الحساب</label>
                    <select name="account_type" class="form-control">
                        <option value="current">جاري</option>
                        <option value="savings">توفير</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>الرصيد الافتتاحي</label>
                    <input type="number" name="current_balance" class="form-control" value="0">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('accountModal')">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<!-- مودال معاملة -->
<div class="modal-overlay" id="transactionModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-exchange-alt" style="margin-left: 10px; color: var(--success);"></i>تسجيل معاملة</h3>
            <button class="modal-close" onclick="closeModal('transactionModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="transactionForm" onsubmit="saveTransaction(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label class="required">الحساب</label>
                    <select name="account_id" class="form-control" required>
                        <?php foreach ($accounts as $acc): ?>
                        <option value="<?php echo $acc['id']; ?>"><?php echo htmlspecialchars($acc['bank_name'] . ' - ' . $acc['account_number']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>نوع المعاملة</label>
                    <select name="transaction_type" class="form-control">
                        <option value="deposit">إيداع</option>
                        <option value="withdrawal">سحب</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="required">المبلغ</label>
                    <input type="number" name="amount" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>الوصف</label>
                    <input type="text" name="description" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> تأكيد</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('transactionModal')">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

function saveAccount(e) {
    e.preventDefault();
    const form = document.getElementById('accountForm');
    const formData = new FormData(form);
    fetch('/ERD/api/bank/add-account.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) location.href = 'bank.php?success=' + encodeURIComponent(data.message);
            else alert(data.message);
        });
}

function saveTransaction(e) {
    e.preventDefault();
    const form = document.getElementById('transactionForm');
    const formData = new FormData(form);
    fetch('/ERD/api/bank/add-transaction.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) location.href = 'bank.php?success=' + encodeURIComponent(data.message);
            else alert(data.message);
        });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
