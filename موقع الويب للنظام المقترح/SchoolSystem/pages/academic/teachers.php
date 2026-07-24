<?php
/**
 * إدارة المعلمين - ديناميكية
 * Teachers Management - Dynamic
 */
$pageTitle = 'إدارة المعلمين';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// رسائل
$successMsg = $_GET['success'] ?? '';
$errorMsg = $_GET['error'] ?? '';

// جلب المعلمين
$teachers = getTeachers();
$totalTeachers = getTeachersCount('active');

$statusLabels = [
    'active' => ['label' => 'نشط', 'class' => 'success'],
    'inactive' => ['label' => 'غير نشط', 'class' => 'danger'],
    'resigned' => ['label' => 'مستقيل', 'class' => 'warning'],
];
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<?php if ($errorMsg): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($errorMsg); ?></div>
<?php endif; ?>

<!-- إحصائيات -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 25px;">
    <div class="stat-card teachers" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon" style="width: 45px; height: 45px; font-size: 1rem;"><i class="fas fa-chalkboard-teacher"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">إجمالي المعلمين</div>
                <div style="font-size: 1.5rem; font-weight: 700;"><?php echo number_format($totalTeachers); ?></div>
            </div>
        </div>
    </div>
</div>

<!-- شريط الأدوات -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <button class="btn btn-primary" onclick="openModal('teacherModal')">
        <i class="fas fa-plus"></i> إضافة معلم
    </button>
</div>

<!-- جدول المعلمين -->
<div class="table-container">
    <div class="table-header">
        <h2>قائمة المعلمين (<?php echo count($teachers); ?>)</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>الكود</th>
                <th>اسم المعلم</th>
                <th>التخصص</th>
                <th>الهاتف</th>
                <th>الحالة</th>
                <th style="width: 150px;">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($teachers) > 0): ?>
                <?php foreach ($teachers as $teacher): ?>
                <tr id="teacher-row-<?php echo $teacher['id']; ?>">
                    <td><code><?php echo htmlspecialchars($teacher['teacher_code'] ?? 'N/A'); ?></code></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($teacher['full_name']); ?>&background=10b981&color=fff" 
                                 style="width: 35px; height: 35px; border-radius: 50%;">
                            <span><?php echo htmlspecialchars($teacher['full_name']); ?></span>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($teacher['specialization'] ?? '-'); ?></td>
                    <td dir="ltr"><?php echo htmlspecialchars($teacher['phone'] ?? '-'); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $statusLabels[$teacher['status']]['class'] ?? 'secondary'; ?>">
                            <?php echo $statusLabels[$teacher['status']]['label'] ?? $teacher['status']; ?>
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 5px;">
                            <button class="btn-icon sm btn-secondary" title="عرض" onclick="viewTeacher(<?php echo $teacher['id']; ?>)">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-icon sm btn-secondary" title="تعديل" onclick="editTeacherModal(<?php echo $teacher['id']; ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-icon sm btn-secondary" style="color: var(--danger);" title="حذف"
                                    onclick="deleteTeacher(<?php echo $teacher['id']; ?>, '<?php echo htmlspecialchars(addslashes($teacher['full_name'])); ?>')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 50px; color: var(--text-muted);">
                        <i class="fas fa-chalkboard-teacher" style="font-size: 3rem; margin-bottom: 15px; display: block; opacity: 0.5;"></i>
                        لا يوجد معلمين
                        <br><br>
                        <button class="btn btn-primary" onclick="openModal('teacherModal')">
                            <i class="fas fa-plus"></i> إضافة أول معلم
                        </button>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- مودال إضافة/تعديل معلم -->
<div class="modal-overlay" id="teacherModal">
    <div class="modal" style="max-width: 700px;">
        <div class="modal-header">
            <h3 id="teacherModalTitle"><i class="fas fa-chalkboard-teacher" style="margin-left: 10px; color: var(--success);"></i>إضافة معلم جديد</h3>
            <button class="modal-close" onclick="closeModal('teacherModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="teacherForm" onsubmit="saveTeacher(event)">
            <input type="hidden" name="id" id="teacherId" value="">
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="required">اسم المعلم الكامل</label>
                        <input type="text" name="full_name" id="t_full_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>رقم الهوية</label>
                        <input type="text" name="national_id" id="t_national_id" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>التخصص</label>
                        <input type="text" name="specialization" id="t_specialization" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>المؤهل العلمي</label>
                        <input type="text" name="qualification" id="t_qualification" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="required">رقم الهاتف</label>
                        <input type="tel" name="phone" id="t_phone" class="form-control" dir="ltr" required>
                    </div>
                    <div class="form-group">
                        <label>البريد الإلكتروني</label>
                        <input type="email" name="email" id="t_email" class="form-control" dir="ltr">
                    </div>
                    <div class="form-group">
                        <label>تاريخ التوظيف</label>
                        <input type="date" name="hire_date" id="t_hire_date" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>الراتب</label>
                        <input type="number" name="salary" id="t_salary" class="form-control">
                    </div>
                    <div class="form-group" style="grid-column: span 2;">
                        <label>العنوان</label>
                        <input type="text" name="address" id="t_address" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="saveTeacherBtn">
                    <i class="fas fa-save"></i> حفظ
                </button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('teacherModal')">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { 
    document.getElementById(id).classList.remove('active'); 
    document.getElementById('teacherForm').reset();
    document.getElementById('teacherId').value = '';
    document.getElementById('teacherModalTitle').innerHTML = '<i class="fas fa-chalkboard-teacher" style="margin-left: 10px; color: var(--success);"></i>إضافة معلم جديد';
}

function editTeacherModal(id) {
    fetch('/ERD/api/teachers/get.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const t = data.data;
                document.getElementById('teacherId').value = t.id;
                document.getElementById('t_full_name').value = t.full_name || '';
                document.getElementById('t_national_id').value = t.national_id || '';
                document.getElementById('t_specialization').value = t.specialization || '';
                document.getElementById('t_qualification').value = t.qualification || '';
                document.getElementById('t_phone').value = t.phone || '';
                document.getElementById('t_email').value = t.email || '';
                document.getElementById('t_hire_date').value = t.hire_date || '';
                document.getElementById('t_salary').value = t.salary || '';
                document.getElementById('t_address').value = t.address || '';
                
                document.getElementById('teacherModalTitle').innerHTML = '<i class="fas fa-edit" style="margin-left: 10px; color: var(--warning);"></i>تعديل بيانات المعلم';
                openModal('teacherModal');
            } else {
                alert(data.message || 'خطأ');
            }
        });
}

function saveTeacher(e) {
    e.preventDefault();
    const form = document.getElementById('teacherForm');
    const formData = new FormData(form);
    const id = document.getElementById('teacherId').value;
    const url = id ? '/ERD/api/teachers/update.php' : '/ERD/api/teachers/add.php';
    
    fetch(url, { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'teachers.php?success=' + encodeURIComponent(data.message);
            } else {
                alert(data.message || 'حدث خطأ');
            }
        });
}

function deleteTeacher(id, name) {
    if (!confirm('هل أنت متأكد من حذف المعلم: ' + name + '؟')) return;
    
    fetch('/ERD/api/teachers/delete.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.getElementById('teacher-row-' + id).remove();
            } else {
                alert(data.message || 'حدث خطأ');
            }
        });
}

function viewTeacher(id) {
    window.location.href = 'teacher-profile.php?id=' + id;
}
</script>

<?php require_once '../../includes/footer.php'; ?>
