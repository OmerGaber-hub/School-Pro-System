<?php
/**
 * إدارة الطلاب - ديناميكية كاملة
 * Students Management - Fully Dynamic
 */
$pageTitle = 'إدارة الطلاب';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// رسائل
$successMsg = $_GET['success'] ?? '';
$errorMsg = $_GET['error'] ?? '';

// معالجة الفلاتر
$filters = [
    'status' => $_GET['status'] ?? '',
    'class_id' => $_GET['class'] ?? '',
    'level_id' => $_GET['level'] ?? '',
    'search' => $_GET['search'] ?? ''
];

// التحقق من وضع التعديل
$editMode = isset($_GET['edit']);
$editStudent = null;
if ($editMode && $_GET['edit']) {
    $editStudent = getStudentById($_GET['edit']);
}

// جلب البيانات
$totalStudents = getStudentsCount();
$students = getStudents($filters);
$levels = getLevels();
$classes = getClasses();

$statusLabels = [
    'active' => ['label' => 'نشط', 'class' => 'success'],
    'inactive' => ['label' => 'غير نشط', 'class' => 'danger'],
    'graduated' => ['label' => 'متخرج', 'class' => 'info'],
    'transferred' => ['label' => 'منتقل', 'class' => 'warning'],
];
?>

<?php if ($successMsg): ?>
<div class="alert alert-success" id="successAlert">
    <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?>
</div>
<?php endif; ?>

<?php if ($errorMsg): ?>
<div class="alert alert-danger" id="errorAlert">
    <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($errorMsg); ?>
</div>
<?php endif; ?>

<!-- إحصائيات -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 25px;">
    <div class="stat-card students" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon" style="width: 45px; height: 45px; font-size: 1rem;"><i class="fas fa-users"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">إجمالي الطلاب</div>
                <div style="font-size: 1.5rem; font-weight: 700;"><?php echo number_format($totalStudents); ?></div>
            </div>
        </div>
    </div>
    <div class="stat-card teachers" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon" style="width: 45px; height: 45px; font-size: 1rem;"><i class="fas fa-book"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">المرحلة الأساسية</div>
                <div style="font-size: 1.5rem; font-weight: 700;"><?php echo number_format(getStudentsCountByStage('basic')); ?></div>
            </div>
        </div>
    </div>
    <div class="stat-card classes" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon" style="width: 45px; height: 45px; font-size: 1rem;"><i class="fas fa-award"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">المرحلة الثانوية</div>
                <div style="font-size: 1.5rem; font-weight: 700;"><?php echo number_format(getStudentsCountByStage('secondary')); ?></div>
            </div>
        </div>
    </div>
    <div class="stat-card money" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon" style="width: 45px; height: 45px; font-size: 1rem;"><i class="fas fa-door-open"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">عدد الفصول</div>
                <div style="font-size: 1.5rem; font-weight: 700;"><?php echo number_format(getClassesCount()); ?></div>
            </div>
        </div>
    </div>
</div>

<!-- شريط الأدوات -->
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
    <div style="display: flex; gap: 10px;">
        <button class="btn btn-primary" onclick="openModal('studentModal')">
            <i class="fas fa-plus"></i> إضافة طالب
        </button>
        <button class="btn btn-secondary">
            <i class="fas fa-file-export"></i> تصدير
        </button>
    </div>
    
    <form method="GET" style="display: flex; gap: 10px; flex-wrap: wrap;">
        <select name="level" class="form-control" style="width: 180px;" onchange="this.form.submit()">
            <option value="">كل الصفوف</option>
            <?php foreach ($levels as $level): ?>
            <option value="<?php echo $level['id']; ?>" <?php echo $filters['level_id'] == $level['id'] ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($level['level_name']); ?>
            </option>
            <?php endforeach; ?>
        </select>
        <select name="status" class="form-control" style="width: 120px;" onchange="this.form.submit()">
            <option value="">كل الحالات</option>
            <option value="active" <?php echo $filters['status'] === 'active' ? 'selected' : ''; ?>>نشط</option>
            <option value="inactive" <?php echo $filters['status'] === 'inactive' ? 'selected' : ''; ?>>غير نشط</option>
        </select>
        <div class="search-box" style="width: 200px;">
            <input type="text" name="search" placeholder="بحث..." value="<?php echo htmlspecialchars($filters['search']); ?>">
            <button type="submit" style="all: unset; cursor: pointer;"><i class="fas fa-search"></i></button>
        </div>
    </form>
</div>

<!-- جدول الطلاب -->
<div class="table-container">
    <div class="table-header">
        <h2>قائمة الطلاب (<?php echo count($students); ?>)</h2>
    </div>
    <table class="data-table" id="studentsTable">
        <thead>
            <tr>
                <th style="width: 40px;"><input type="checkbox" class="select-all"></th>
                <th>الكود</th>
                <th>اسم الطالب</th>
                <th>الصف / الشُعبة</th>
                <th>ولي الأمر</th>
                <th>الهاتف</th>
                <th>الحالة</th>
                <th style="width: 150px;">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($students) > 0): ?>
                <?php foreach ($students as $student): ?>
                <tr id="row-<?php echo $student['id']; ?>">
                    <td><input type="checkbox" class="select-row" value="<?php echo $student['id']; ?>"></td>
                    <td><code><?php echo htmlspecialchars($student['student_code'] ?? 'N/A'); ?></code></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($student['full_name']); ?>&background=667eea&color=fff" 
                                 style="width: 35px; height: 35px; border-radius: 50%;">
                            <span><?php echo htmlspecialchars($student['full_name']); ?></span>
                        </div>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($student['level_name'] ?? 'غير محدد'); ?>
                        <?php if (!empty($student['section'])): ?>
                        <span class="badge badge-primary"><?php echo htmlspecialchars($student['section']); ?></span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($student['guardian_name'] ?? '-'); ?></td>
                    <td dir="ltr"><?php echo htmlspecialchars($student['guardian_phone'] ?? $student['phone'] ?? '-'); ?></td>
                    <td>
                        <span class="badge badge-<?php echo $statusLabels[$student['status']]['class'] ?? 'secondary'; ?>">
                            <?php echo $statusLabels[$student['status']]['label'] ?? $student['status']; ?>
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 5px;">
                            <a href="student-profile.php?id=<?php echo $student['id']; ?>" class="btn-icon sm btn-secondary" title="عرض">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="btn-icon sm btn-secondary" title="تعديل" 
                                    onclick="editStudentModal(<?php echo $student['id']; ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-icon sm btn-secondary" style="color: var(--danger);" title="حذف"
                                    onclick="deleteStudent(<?php echo $student['id']; ?>, '<?php echo htmlspecialchars(addslashes($student['full_name'])); ?>')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" style="text-align: center; padding: 50px; color: var(--text-muted);">
                        <i class="fas fa-users" style="font-size: 3rem; margin-bottom: 15px; display: block; opacity: 0.5;"></i>
                        لا يوجد طلاب
                        <br><br>
                        <button class="btn btn-primary" onclick="openModal('studentModal')">
                            <i class="fas fa-plus"></i> إضافة أول طالب
                        </button>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- مودال إضافة/تعديل طالب -->
<div class="modal-overlay" id="studentModal">
    <div class="modal" style="max-width: 750px;">
        <div class="modal-header">
            <h3 id="modalTitle"><i class="fas fa-user-plus" style="margin-left: 10px; color: var(--primary);"></i>إضافة طالب جديد</h3>
            <button class="modal-close" onclick="closeModal('studentModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="studentForm" onsubmit="saveStudent(event)">
            <input type="hidden" name="id" id="studentId" value="">
            <div class="modal-body">
                <!-- البيانات الشخصية -->
                <h4 style="margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid var(--border-color); color: var(--text-secondary);">
                    <i class="fas fa-user" style="margin-left: 8px;"></i>البيانات الشخصية
                </h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="required">اسم الطالب الكامل</label>
                        <input type="text" name="full_name" id="full_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>رقم الهوية</label>
                        <input type="text" name="national_id" id="national_id" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="required">تاريخ الميلاد</label>
                        <input type="date" name="birth_date" id="birth_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="required">الجنس</label>
                        <select name="gender" id="gender" class="form-control" required>
                            <option value="male">ذكر</option>
                            <option value="female">أنثى</option>
                        </select>
                    </div>
                </div>
                
                <!-- البيانات الدراسية -->
                <h4 style="margin: 25px 0 15px; padding-bottom: 10px; border-bottom: 1px solid var(--border-color); color: var(--text-secondary);">
                    <i class="fas fa-graduation-cap" style="margin-left: 8px;"></i>البيانات الدراسية
                </h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="required">الفصل (الشُعبة)</label>
                        <select name="class_id" id="class_id" class="form-control" required>
                            <option value="">اختر الفصل</option>
                            <?php foreach ($classes as $class): ?>
                            <option value="<?php echo $class['id']; ?>">
                                <?php echo htmlspecialchars(($class['level_name'] ?? '') . ' - ' . ($class['section'] ?? 'أ')); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>الحالة</label>
                        <select name="status" id="status" class="form-control">
                            <option value="active">نشط</option>
                            <option value="inactive">غير نشط</option>
                            <option value="graduated">متخرج</option>
                            <option value="transferred">منتقل</option>
                        </select>
                    </div>
                </div>
                
                <!-- بيانات ولي الأمر -->
                <h4 style="margin: 25px 0 15px; padding-bottom: 10px; border-bottom: 1px solid var(--border-color); color: var(--text-secondary);">
                    <i class="fas fa-user-tie" style="margin-left: 8px;"></i>بيانات ولي الأمر
                </h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="required">اسم ولي الأمر</label>
                        <input type="text" name="guardian_name" id="guardian_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>صلة القرابة</label>
                        <select name="guardian_relation" id="guardian_relation" class="form-control">
                            <option value="father">أب</option>
                            <option value="mother">أم</option>
                            <option value="brother">أخ</option>
                            <option value="uncle">عم / خال</option>
                            <option value="other">أخرى</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="required">رقم الهاتف</label>
                        <input type="tel" name="guardian_phone" id="guardian_phone" class="form-control" dir="ltr" required>
                    </div>
                    <div class="form-group">
                        <label>العنوان</label>
                        <input type="text" name="address" id="address" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" id="saveBtn">
                    <i class="fas fa-save"></i> حفظ
                </button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('studentModal')">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
// فتح مودال
function openModal(id) {
    document.getElementById(id).classList.add('active');
}

// إغلاق مودال
function closeModal(id) {
    document.getElementById(id).classList.remove('active');
    resetForm();
}

// إعادة تعيين النموذج
function resetForm() {
    document.getElementById('studentForm').reset();
    document.getElementById('studentId').value = '';
    document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus" style="margin-left: 10px; color: var(--primary);"></i>إضافة طالب جديد';
}

// تعديل طالب - فتح المودال
function editStudentModal(id) {
    fetch('/ERD/api/students/get.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const s = data.data;
                document.getElementById('studentId').value = s.id;
                document.getElementById('full_name').value = s.full_name || '';
                document.getElementById('national_id').value = s.national_id || '';
                document.getElementById('birth_date').value = s.birth_date || '';
                document.getElementById('gender').value = s.gender || 'male';
                document.getElementById('class_id').value = s.class_id || '';
                document.getElementById('status').value = s.status || 'active';
                document.getElementById('guardian_name').value = s.guardian_name || '';
                document.getElementById('guardian_relation').value = s.guardian_relation || 'father';
                document.getElementById('guardian_phone').value = s.guardian_phone || s.phone || '';
                document.getElementById('address').value = s.address || '';
                
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit" style="margin-left: 10px; color: var(--warning);"></i>تعديل بيانات الطالب';
                openModal('studentModal');
            } else {
                alert(data.message || 'خطأ في جلب البيانات');
            }
        })
        .catch(() => alert('خطأ في الاتصال'));
}

// حفظ الطالب (إضافة أو تعديل)
function saveStudent(e) {
    e.preventDefault();
    
    const form = document.getElementById('studentForm');
    const formData = new FormData(form);
    const id = document.getElementById('studentId').value;
    
    const url = id ? '/ERD/api/students/update.php' : '/ERD/api/students/add.php';
    
    document.getElementById('saveBtn').disabled = true;
    document.getElementById('saveBtn').innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...';
    
    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            closeModal('studentModal');
            window.location.href = 'students.php?success=' + encodeURIComponent(data.message);
        } else {
            alert(data.message || 'حدث خطأ');
        }
    })
    .catch(() => alert('خطأ في الاتصال'))
    .finally(() => {
        document.getElementById('saveBtn').disabled = false;
        document.getElementById('saveBtn').innerHTML = '<i class="fas fa-save"></i> حفظ';
    });
}

// حذف طالب
function deleteStudent(id, name) {
    if (!confirm('هل أنت متأكد من حذف الطالب: ' + name + '؟')) return;
    
    fetch('/ERD/api/students/delete.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                // إعادة تحميل الصفحة لتحديث العدادات
                window.location.href = 'students.php?success=' + encodeURIComponent('تم حذف الطالب بنجاح');
            } else {
                alert(data.message || 'حدث خطأ');
            }
        })
        .catch((err) => {
            console.error('Error:', err);
            alert('خطأ في الاتصال');
        });
}

// إشعار
function showNotification(type, message) {
    const div = document.createElement('div');
    div.className = 'alert alert-' + type;
    div.innerHTML = '<i class="fas fa-check-circle"></i> ' + message;
    div.style.cssText = 'position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999;';
    document.body.appendChild(div);
    setTimeout(() => div.remove(), 3000);
}

// إخفاء التنبيهات تلقائياً
setTimeout(() => {
    const alerts = document.querySelectorAll('#successAlert, #errorAlert');
    alerts.forEach(a => a.style.display = 'none');
}, 5000);
</script>

<?php require_once '../../includes/footer.php'; ?>
