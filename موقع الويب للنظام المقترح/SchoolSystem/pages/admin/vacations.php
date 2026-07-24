<?php
/**
 * إدارة الإجازات - ديناميكي
 * Vacations Management - Dynamic
 */
$pageTitle = 'إدارة الإجازات';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$successMsg = $_GET['success'] ?? '';

// جلب الإجازات
$vacations = fetchAll("SELECT v.*, 
                        COALESCE(e.full_name, t.full_name) as person_name,
                        CASE WHEN v.employee_id IS NOT NULL THEN 'موظف' ELSE 'معلم' END as person_type
                        FROM vacations v
                        LEFT JOIN employees e ON v.employee_id = e.id
                        LEFT JOIN teachers t ON v.teacher_id = t.id
                        ORDER BY v.created_at DESC LIMIT 50");

$vacationTypes = [
    'annual' => 'سنوية',
    'sick' => 'مرضية',
    'emergency' => 'طارئة',
    'unpaid' => 'بدون راتب'
];

$statusLabels = [
    'pending' => ['label' => 'معلقة', 'class' => 'warning'],
    'approved' => ['label' => 'موافق عليها', 'class' => 'success'],
    'rejected' => ['label' => 'مرفوضة', 'class' => 'danger']
];

// جلب الموظفين والمعلمين
$employees = fetchAll("SELECT id, full_name FROM employees WHERE status = 'active'");
$teachers = fetchAll("SELECT id, full_name FROM teachers WHERE status = 'active'");
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
    <button class="btn btn-primary" onclick="openModal('vacationModal')">
        <i class="fas fa-plus"></i> طلب إجازة
    </button>
</div>

<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-umbrella-beach" style="margin-left: 10px; color: var(--info);"></i>سجل الإجازات</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>الموظف/المعلم</th>
                <th>النوع</th>
                <th>نوع الإجازة</th>
                <th>من تاريخ</th>
                <th>إلى تاريخ</th>
                <th>الأيام</th>
                <th>الحالة</th>
                <th style="width: 150px;">إجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($vacations as $v): 
                $days = (strtotime($v['end_date']) - strtotime($v['start_date'])) / 86400 + 1;
            ?>
            <tr id="vac-row-<?php echo $v['id']; ?>">
                <td><?php echo htmlspecialchars($v['person_name'] ?? 'غير محدد'); ?></td>
                <td><span class="badge badge-secondary"><?php echo $v['person_type']; ?></span></td>
                <td><?php echo $vacationTypes[$v['vacation_type']] ?? $v['vacation_type']; ?></td>
                <td><?php echo $v['start_date']; ?></td>
                <td><?php echo $v['end_date']; ?></td>
                <td><?php echo $days; ?> يوم</td>
                <td>
                    <span class="badge badge-<?php echo $statusLabels[$v['status']]['class'] ?? 'secondary'; ?>">
                        <?php echo $statusLabels[$v['status']]['label'] ?? $v['status']; ?>
                    </span>
                </td>
                <td>
                    <?php if ($v['status'] == 'pending'): ?>
                    <button class="btn btn-success btn-sm" onclick="updateVacation(<?php echo $v['id']; ?>, 'approved')">
                        <i class="fas fa-check"></i>
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="updateVacation(<?php echo $v['id']; ?>, 'rejected')">
                        <i class="fas fa-times"></i>
                    </button>
                    <?php endif; ?>
                    <button class="btn-icon sm btn-secondary" style="color: var(--danger);" onclick="deleteVacation(<?php echo $v['id']; ?>)">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($vacations) == 0): ?>
            <tr><td colspan="8" style="text-align: center; padding: 40px; color: var(--text-muted);">لا توجد إجازات</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- مودال طلب إجازة -->
<div class="modal-overlay" id="vacationModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-umbrella-beach" style="margin-left: 10px; color: var(--info);"></i>طلب إجازة</h3>
            <button class="modal-close" onclick="closeModal('vacationModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="vacationForm" onsubmit="saveVacation(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label class="required">الموظف/المعلم</label>
                    <select name="person" id="v_person" class="form-control" required>
                        <option value="">-- اختر --</option>
                        <optgroup label="الموظفين">
                            <?php foreach ($employees as $e): ?>
                            <option value="employee_<?php echo $e['id']; ?>"><?php echo htmlspecialchars($e['full_name']); ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                        <optgroup label="المعلمين">
                            <?php foreach ($teachers as $t): ?>
                            <option value="teacher_<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['full_name']); ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    </select>
                </div>
                <div class="form-group">
                    <label>نوع الإجازة</label>
                    <select name="vacation_type" class="form-control">
                        <?php foreach ($vacationTypes as $k => $v): ?>
                        <option value="<?php echo $k; ?>"><?php echo $v; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="required">من تاريخ</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="required">إلى تاريخ</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>السبب</label>
                    <textarea name="reason" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('vacationModal')">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

function saveVacation(e) {
    e.preventDefault();
    const form = document.getElementById('vacationForm');
    const formData = new FormData(form);
    
    fetch('/ERD/api/vacations/add.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'vacations.php?success=' + encodeURIComponent(data.message);
            } else { alert(data.message); }
        });
}

function updateVacation(id, status) {
    fetch('/ERD/api/vacations/update.php?id=' + id + '&status=' + status)
        .then(r => r.json())
        .then(data => {
            if (data.success) location.reload();
            else alert(data.message);
        });
}

function deleteVacation(id) {
    if (!confirm('هل أنت متأكد؟')) return;
    fetch('/ERD/api/vacations/delete.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) location.reload();
            else alert(data.message);
        });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
