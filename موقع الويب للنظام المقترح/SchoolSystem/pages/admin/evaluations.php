<?php
/**
 * تقييم الموظفين - ديناميكي
 * Employee Evaluations - Dynamic
 */
$pageTitle = 'تقييم الموظفين';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$successMsg = $_GET['success'] ?? '';

// جلب التقييمات
$evaluations = fetchAll("SELECT ev.*, 
                          COALESCE(e.full_name, t.full_name) as employee_name,
                          CASE WHEN ev.employee_id IS NOT NULL THEN 'employee' ELSE 'teacher' END as emp_type
                          FROM evaluations ev
                          LEFT JOIN employees e ON ev.employee_id = e.id
                          LEFT JOIN teachers t ON ev.teacher_id = t.id
                          ORDER BY ev.created_at DESC LIMIT 50");

// جلب الموظفين والمعلمين للنموذج
$employees = fetchAll("SELECT id, full_name FROM employees WHERE status = 'active' ORDER BY full_name");
$teachers = fetchAll("SELECT id, full_name FROM teachers WHERE status = 'active' ORDER BY full_name");

function getGrade($score) {
    if ($score >= 90) return ['grade' => 'ممتاز', 'class' => 'success'];
    if ($score >= 80) return ['grade' => 'جيد جداً', 'class' => 'info'];
    if ($score >= 70) return ['grade' => 'جيد', 'class' => 'warning'];
    if ($score >= 60) return ['grade' => 'مقبول', 'class' => 'secondary'];
    return ['grade' => 'ضعيف', 'class' => 'danger'];
}
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<div style="display: flex; justify-content: space-between; margin-bottom: 25px;">
    <button class="btn btn-primary" onclick="openModal('evaluationModal')">
        <i class="fas fa-plus"></i> إضافة تقييم
    </button>
    <select class="form-control" style="width: auto;" onchange="location.href='?period='+this.value">
        <option>الفصل الأول 2026</option>
        <option>الفصل الثاني 2026</option>
    </select>
</div>

<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-star" style="margin-left: 10px; color: var(--warning);"></i>تقييمات الموظفين والمعلمين</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>الموظف/المعلم</th>
                <th>الفترة</th>
                <th>الأداء</th>
                <th>الحضور</th>
                <th>السلوك</th>
                <th>المجموع</th>
                <th>التقدير</th>
                <th>إجراء</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($evaluations as $e): 
                $total = (($e['performance_score'] ?? 0) + ($e['attendance_score'] ?? 0) + ($e['behavior_score'] ?? 0)) / 3;
                $gradeInfo = getGrade($total);
            ?>
            <tr id="eval-row-<?php echo $e['id']; ?>">
                <td><?php echo htmlspecialchars($e['employee_name'] ?? 'غير محدد'); ?></td>
                <td><?php echo htmlspecialchars($e['evaluation_period'] ?? ''); ?></td>
                <td>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 60px; height: 6px; background: var(--bg-glass); border-radius: 10px;">
                            <div style="width: <?php echo $e['performance_score'] ?? 0; ?>%; height: 100%; background: var(--primary); border-radius: 10px;"></div>
                        </div>
                        <span><?php echo $e['performance_score'] ?? 0; ?>%</span>
                    </div>
                </td>
                <td>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 60px; height: 6px; background: var(--bg-glass); border-radius: 10px;">
                            <div style="width: <?php echo $e['attendance_score'] ?? 0; ?>%; height: 100%; background: var(--success); border-radius: 10px;"></div>
                        </div>
                        <span><?php echo $e['attendance_score'] ?? 0; ?>%</span>
                    </div>
                </td>
                <td>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 60px; height: 6px; background: var(--bg-glass); border-radius: 10px;">
                            <div style="width: <?php echo $e['behavior_score'] ?? 0; ?>%; height: 100%; background: var(--secondary); border-radius: 10px;"></div>
                        </div>
                        <span><?php echo $e['behavior_score'] ?? 0; ?>%</span>
                    </div>
                </td>
                <td><strong><?php echo number_format($total, 1); ?>%</strong></td>
                <td><span class="badge badge-<?php echo $gradeInfo['class']; ?>"><?php echo $gradeInfo['grade']; ?></span></td>
                <td>
                    <button class="btn-icon sm btn-secondary" style="color: var(--danger);" onclick="deleteEvaluation(<?php echo $e['id']; ?>)">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (count($evaluations) == 0): ?>
            <tr><td colspan="8" style="text-align: center; padding: 40px; color: var(--text-muted);">
                <i class="fas fa-star" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5; display: block;"></i>
                لا توجد تقييمات
            </td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- مودال إضافة تقييم -->
<div class="modal-overlay" id="evaluationModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-star" style="margin-left: 10px; color: var(--warning);"></i>إضافة تقييم</h3>
            <button class="modal-close" onclick="closeModal('evaluationModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="evaluationForm" onsubmit="saveEvaluation(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label>نوع الموظف</label>
                    <select id="empType" class="form-control" onchange="toggleEmployeeSelect()">
                        <option value="employee">موظف</option>
                        <option value="teacher">معلم</option>
                    </select>
                </div>
                <div class="form-group" id="employeeSelect">
                    <label class="required">الموظف</label>
                    <select name="employee_id" class="form-control">
                        <option value="">-- اختر --</option>
                        <?php foreach ($employees as $e): ?>
                        <option value="<?php echo $e['id']; ?>"><?php echo htmlspecialchars($e['full_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group" id="teacherSelect" style="display: none;">
                    <label class="required">المعلم</label>
                    <select name="teacher_id" class="form-control">
                        <option value="">-- اختر --</option>
                        <?php foreach ($teachers as $t): ?>
                        <option value="<?php echo $t['id']; ?>"><?php echo htmlspecialchars($t['full_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>الفترة</label>
                    <input type="text" name="evaluation_period" class="form-control" value="الفصل الأول 2026">
                </div>
                <div class="form-group">
                    <label class="required">الأداء الوظيفي (0-100)</label>
                    <input type="number" name="performance_score" class="form-control" min="0" max="100" required>
                </div>
                <div class="form-group">
                    <label class="required">الحضور والانتظام (0-100)</label>
                    <input type="number" name="attendance_score" class="form-control" min="0" max="100" required>
                </div>
                <div class="form-group">
                    <label class="required">السلوك والتعامل (0-100)</label>
                    <input type="number" name="behavior_score" class="form-control" min="0" max="100" required>
                </div>
                <div class="form-group">
                    <label>ملاحظات</label>
                    <textarea name="notes" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('evaluationModal')">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

function toggleEmployeeSelect() {
    const type = document.getElementById('empType').value;
    document.getElementById('employeeSelect').style.display = type === 'employee' ? 'block' : 'none';
    document.getElementById('teacherSelect').style.display = type === 'teacher' ? 'block' : 'none';
}

function saveEvaluation(e) {
    e.preventDefault();
    const form = document.getElementById('evaluationForm');
    const formData = new FormData(form);
    formData.append('emp_type', document.getElementById('empType').value);
    
    fetch('/ERD/api/evaluations/add.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) location.href = 'evaluations.php?success=' + encodeURIComponent(data.message);
            else alert(data.message);
        });
}

function deleteEvaluation(id) {
    if (!confirm('هل أنت متأكد من الحذف؟')) return;
    fetch('/ERD/api/evaluations/delete.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) document.getElementById('eval-row-' + id).remove();
            else alert(data.message);
        });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
