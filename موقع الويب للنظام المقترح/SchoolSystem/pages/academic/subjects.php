<?php
/**
 * إدارة المواد الدراسية - ديناميكي
 * Subjects Management - Dynamic
 */
$pageTitle = 'المواد الدراسية';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// رسائل
$successMsg = $_GET['success'] ?? '';

// جلب المواد
$subjects = fetchAll("SELECT s.*, l.level_name 
                      FROM subjects s 
                      LEFT JOIN levels l ON s.level_id = l.id 
                      ORDER BY s.subject_name");
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
    <button class="btn btn-primary" onclick="openModal('subjectModal')">
        <i class="fas fa-plus"></i> إضافة مادة
    </button>
</div>

<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-book" style="margin-left: 10px; color: var(--primary);"></i>المواد الدراسية (<?php echo count($subjects); ?>)</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>الكود</th>
                <th>اسم المادة</th>
                <th>الصف</th>
                <th>الدرجة القصوى</th>
                <th>درجة النجاح</th>
                <th>الساعات الأسبوعية</th>
                <th style="width: 120px;">الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($subjects) > 0): ?>
                <?php foreach ($subjects as $subject): ?>
                <tr id="subject-row-<?php echo $subject['id']; ?>">
                    <td><code><?php echo htmlspecialchars($subject['subject_code'] ?? '-'); ?></code></td>
                    <td>
                        <strong><?php echo htmlspecialchars($subject['subject_name']); ?></strong>
                    </td>
                    <td>
                        <?php echo $subject['level_name'] ? htmlspecialchars($subject['level_name']) : '<span class="badge badge-info">كل الصفوف</span>'; ?>
                    </td>
                    <td><?php echo number_format($subject['max_score']); ?></td>
                    <td><?php echo number_format($subject['pass_score']); ?></td>
                    <td><?php echo $subject['weekly_hours']; ?> ساعات</td>
                    <td>
                        <div style="display: flex; gap: 5px;">
                            <button class="btn-icon sm btn-secondary" title="تعديل" 
                                    onclick="editSubject(<?php echo $subject['id']; ?>)">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-icon sm btn-secondary" style="color: var(--danger);" title="حذف"
                                    onclick="deleteSubject(<?php echo $subject['id']; ?>, '<?php echo htmlspecialchars(addslashes($subject['subject_name'])); ?>')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                        لا توجد مواد. نفذ ملف <code>sample_data.sql</code> لإضافة المواد.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- مودال إضافة مادة -->
<div class="modal-overlay" id="subjectModal">
    <div class="modal">
        <div class="modal-header">
            <h3 id="subjectModalTitle"><i class="fas fa-book" style="margin-left: 10px; color: var(--primary);"></i>إضافة مادة جديدة</h3>
            <button class="modal-close" onclick="closeModal('subjectModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="subjectForm" onsubmit="saveSubject(event)">
            <input type="hidden" name="id" id="subjectId" value="">
            <div class="modal-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label class="required">اسم المادة</label>
                        <input type="text" name="subject_name" id="s_subject_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>كود المادة</label>
                        <input type="text" name="subject_code" id="s_subject_code" class="form-control" placeholder="مثال: MATH">
                    </div>
                    <div class="form-group">
                        <label>الصف (اتركه فارغ لكل الصفوف)</label>
                        <select name="level_id" id="s_level_id" class="form-control">
                            <option value="">كل الصفوف</option>
                            <?php 
                            $levels = getLevels();
                            foreach ($levels as $level): ?>
                            <option value="<?php echo $level['id']; ?>"><?php echo htmlspecialchars($level['level_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>الساعات الأسبوعية</label>
                        <input type="number" name="weekly_hours" id="s_weekly_hours" class="form-control" value="2">
                    </div>
                    <div class="form-group">
                        <label>الدرجة القصوى</label>
                        <input type="number" name="max_score" id="s_max_score" class="form-control" value="100">
                    </div>
                    <div class="form-group">
                        <label>درجة النجاح</label>
                        <input type="number" name="pass_score" id="s_pass_score" class="form-control" value="50">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('subjectModal')">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { 
    document.getElementById(id).classList.remove('active'); 
    document.getElementById('subjectForm').reset();
    document.getElementById('subjectId').value = '';
}

function saveSubject(e) {
    e.preventDefault();
    const form = document.getElementById('subjectForm');
    const formData = new FormData(form);
    const id = document.getElementById('subjectId').value;
    const url = id ? '/ERD/api/subjects/update.php' : '/ERD/api/subjects/add.php';
    
    fetch(url, { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'subjects.php?success=' + encodeURIComponent(data.message);
            } else {
                alert(data.message || 'حدث خطأ');
            }
        });
}

function editSubject(id) {
    fetch('/ERD/api/subjects/get.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const s = data.data;
                document.getElementById('subjectId').value = s.id;
                document.getElementById('s_subject_name').value = s.subject_name || '';
                document.getElementById('s_subject_code').value = s.subject_code || '';
                document.getElementById('s_level_id').value = s.level_id || '';
                document.getElementById('s_weekly_hours').value = s.weekly_hours || 2;
                document.getElementById('s_max_score').value = s.max_score || 100;
                document.getElementById('s_pass_score').value = s.pass_score || 50;
                openModal('subjectModal');
            }
        });
}

function deleteSubject(id, name) {
    if (!confirm('هل أنت متأكد من حذف المادة: ' + name + '؟')) return;
    fetch('/ERD/api/subjects/delete.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'subjects.php?success=' + encodeURIComponent('تم حذف المادة بنجاح');
            } else {
                alert(data.message || 'حدث خطأ');
            }
        });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
