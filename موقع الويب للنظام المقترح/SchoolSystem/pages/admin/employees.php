<?php
/**
 * إدارة الموظفين - ديناميكي
 * Employees Management - Dynamic
 */
$pageTitle = 'إدارة الموظفين';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// رسائل
$successMsg = $_GET['success'] ?? '';

// جلب الموظفين
$employees = fetchAll("SELECT * FROM employees ORDER BY id DESC");
$totalEmployees = count($employees);

$statusLabels = [
    'active' => ['label' => 'نشط', 'class' => 'success'],
    'inactive' => ['label' => 'غير نشط', 'class' => 'danger'],
    'resigned' => ['label' => 'مستقيل', 'class' => 'warning'],
];

$departments = [
    'admin' => 'إداري',
    'finance' => 'مالي',
    'services' => 'خدمات',
    'security' => 'أمن',
    'it' => 'تقنية معلومات',
    'library' => 'مكتبة'
];
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<!-- إحصائيات -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 25px;">
    <div class="stat-card teachers" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon"><i class="fas fa-users-cog"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">إجمالي الموظفين</div>
                <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $totalEmployees; ?></div>
            </div>
        </div>
    </div>
</div>

<div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
    <button class="btn btn-primary" onclick="openModal('employeeModal')">
        <i class="fas fa-plus"></i> إضافة موظف
    </button>
</div>

<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-users-cog" style="margin-left: 10px; color: var(--primary);"></i>قائمة الموظفين</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>الكود</th>
                <th>الاسم</th>
                <th>القسم</th>
                <th>الوظيفة</th>
                <th>الهاتف</th>
                <th>الراتب</th>
                <th>الحالة</th>
                <th style="width: 120px;">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($totalEmployees > 0): ?>
                <?php foreach ($employees as $emp): ?>
                <tr id="emp-row-<?php echo $emp['id']; ?>">
                    <td><code><?php echo htmlspecialchars($emp['employee_code'] ?? 'EMP' . str_pad($emp['id'], 3, '0', STR_PAD_LEFT)); ?></code></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($emp['full_name']); ?>&background=f59e0b&color=fff" 
                                 style="width: 35px; height: 35px; border-radius: 50%;">
                            <span><?php echo htmlspecialchars($emp['full_name']); ?></span>
                        </div>
                    </td>
                    <td><?php echo $departments[$emp['department']] ?? $emp['department'] ?? '-'; ?></td>
                    <td><?php echo htmlspecialchars($emp['job_title'] ?? '-'); ?></td>
                    <td dir="ltr"><?php echo htmlspecialchars($emp['phone'] ?? '-'); ?></td>
                    <td><?php echo number_format($emp['salary'] ?? 0); ?> ر.ي</td>
                    <td>
                        <span class="badge badge-<?php echo $statusLabels[$emp['status']]['class'] ?? 'secondary'; ?>">
                            <?php echo $statusLabels[$emp['status']]['label'] ?? $emp['status']; ?>
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 5px;">
                            <button class="btn-icon sm btn-secondary" title="تعديل" onclick="editEmployee(<?php echo $emp['id']; ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-icon sm btn-secondary" style="color: var(--danger);" title="حذف"
                                    onclick="deleteEmployee(<?php echo $emp['id']; ?>, '<?php echo htmlspecialchars(addslashes($emp['full_name'])); ?>')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        <i class="fas fa-users-cog" style="font-size: 3rem; margin-bottom: 15px; display: block; opacity: 0.5;"></i>
                        لا يوجد موظفين
                        <br><br>
                        <button class="btn btn-primary" onclick="openModal('employeeModal')">
                            <i class="fas fa-plus"></i> إضافة أول موظف
                        </button>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- مودال إضافة/تعديل موظف -->
<div class="modal-overlay" id="employeeModal">
    <div class="modal" style="max-width: 700px;">
        <div class="modal-header">
            <h3 id="empModalTitle"><i class="fas fa-user-plus" style="margin-left: 10px; color: var(--warning);"></i>إضافة موظف جديد</h3>
            <button class="modal-close" onclick="closeModal('employeeModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="employeeForm" onsubmit="saveEmployee(event)">
            <input type="hidden" name="id" id="empId" value="">
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="required">اسم الموظف</label>
                        <input type="text" name="full_name" id="e_full_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>رقم الهوية</label>
                        <input type="text" name="national_id" id="e_national_id" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>القسم</label>
                        <select name="department" id="e_department" class="form-control">
                            <?php foreach ($departments as $key => $label): ?>
                            <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>المسمى الوظيفي</label>
                        <input type="text" name="job_title" id="e_job_title" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="required">رقم الهاتف</label>
                        <input type="tel" name="phone" id="e_phone" class="form-control" dir="ltr" required>
                    </div>
                    <div class="form-group">
                        <label>البريد الإلكتروني</label>
                        <input type="email" name="email" id="e_email" class="form-control" dir="ltr">
                    </div>
                    <div class="form-group">
                        <label>تاريخ التوظيف</label>
                        <input type="date" name="hire_date" id="e_hire_date" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>الراتب</label>
                        <input type="number" name="salary" id="e_salary" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('employeeModal')">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { 
    document.getElementById(id).classList.remove('active'); 
    document.getElementById('employeeForm').reset();
    document.getElementById('empId').value = '';
    document.getElementById('empModalTitle').innerHTML = '<i class="fas fa-user-plus" style="margin-left: 10px; color: var(--warning);"></i>إضافة موظف جديد';
}

function saveEmployee(e) {
    e.preventDefault();
    const form = document.getElementById('employeeForm');
    const formData = new FormData(form);
    const id = document.getElementById('empId').value;
    const url = id ? '/ERD/api/employees/update.php' : '/ERD/api/employees/add.php';
    
    fetch(url, { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'employees.php?success=' + encodeURIComponent(data.message);
            } else {
                alert(data.message || 'حدث خطأ');
            }
        });
}

function editEmployee(id) {
    fetch('/ERD/api/employees/get.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const e = data.data;
                document.getElementById('empId').value = e.id;
                document.getElementById('e_full_name').value = e.full_name || '';
                document.getElementById('e_national_id').value = e.national_id || '';
                document.getElementById('e_department').value = e.department || 'admin';
                document.getElementById('e_job_title').value = e.job_title || '';
                document.getElementById('e_phone').value = e.phone || '';
                document.getElementById('e_email').value = e.email || '';
                document.getElementById('e_hire_date').value = e.hire_date || '';
                document.getElementById('e_salary').value = e.salary || '';
                document.getElementById('empModalTitle').innerHTML = '<i class="fas fa-edit" style="margin-left: 10px; color: var(--warning);"></i>تعديل بيانات الموظف';
                openModal('employeeModal');
            }
        });
}

function deleteEmployee(id, name) {
    if (!confirm('هل أنت متأكد من حذف الموظف: ' + name + '؟')) return;
    fetch('/ERD/api/employees/delete.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'employees.php?success=' + encodeURIComponent('تم حذف الموظف بنجاح');
            } else {
                alert(data.message || 'حدث خطأ');
            }
        });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
