<?php
/**
 * الرسوم الدراسية - ديناميكي
 * School Fees - Dynamic
 */
$pageTitle = 'الرسوم الدراسية';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// رسائل
$successMsg = $_GET['success'] ?? '';

// جلب أنواع الرسوم
$feeTypes = fetchAll("SELECT * FROM fee_types ORDER BY id");

// إذا لم توجد أنواع رسوم، استخدم بيانات افتراضية
if (count($feeTypes) == 0) {
    $feeTypes = [
        ['id' => 1, 'fee_name' => 'الرسوم الدراسية', 'default_amount' => 150000, 'is_mandatory' => 1],
        ['id' => 2, 'fee_name' => 'رسوم الكتب', 'default_amount' => 20000, 'is_mandatory' => 1],
        ['id' => 3, 'fee_name' => 'رسوم النقل', 'default_amount' => 30000, 'is_mandatory' => 0],
        ['id' => 4, 'fee_name' => 'رسوم الأنشطة', 'default_amount' => 10000, 'is_mandatory' => 0],
    ];
}

// إحصائيات
$totalFees = fetchOne("SELECT COALESCE(SUM(net_amount), 0) as total FROM student_fees")['total'] ?? 0;
$totalPaid = fetchOne("SELECT COALESCE(SUM(amount), 0) as total FROM payments")['total'] ?? 0;
$totalRemaining = $totalFees - $totalPaid;
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<!-- إحصائيات -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 25px;">
    <div class="stat-card money" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon"><i class="fas fa-file-invoice-dollar"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">إجمالي الرسوم</div>
                <div style="font-size: 1.5rem; font-weight: 700;"><?php echo number_format($totalFees); ?> ر.ي</div>
            </div>
        </div>
    </div>
    <div class="stat-card students" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">المحصّل</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--success);"><?php echo number_format($totalPaid); ?> ر.ي</div>
            </div>
        </div>
    </div>
    <div class="stat-card classes" style="padding: 15px;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div class="stat-icon"><i class="fas fa-exclamation-circle"></i></div>
            <div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);">المتبقي</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--danger);"><?php echo number_format($totalRemaining); ?> ر.ي</div>
            </div>
        </div>
    </div>
</div>

<div style="display: flex; justify-content: space-between; margin-bottom: 25px;">
    <button class="btn btn-primary" onclick="openModal('feeTypeModal')">
        <i class="fas fa-plus"></i> إضافة نوع رسوم
    </button>
</div>

<!-- أنواع الرسوم -->
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <?php foreach ($feeTypes as $fee): ?>
    <div class="table-container" style="padding: 25px;" id="fee-card-<?php echo $fee['id']; ?>">
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
            <h3><?php echo htmlspecialchars($fee['fee_name']); ?></h3>
            <?php if ($fee['is_mandatory']): ?>
            <span class="badge badge-danger">إلزامي</span>
            <?php else: ?>
            <span class="badge badge-info">اختياري</span>
            <?php endif; ?>
        </div>
        <div style="font-size: 2rem; font-weight: 700; color: var(--primary); margin-bottom: 15px;">
            <?php echo number_format($fee['default_amount']); ?>
            <span style="font-size: 1rem; color: var(--text-secondary);">ر.ي</span>
        </div>
        <div style="display: flex; gap: 10px;">
            <button class="btn btn-secondary btn-sm" style="flex: 1;" onclick="editFeeType(<?php echo $fee['id']; ?>)">
                <i class="fas fa-edit"></i> تعديل
            </button>
            <button class="btn-icon sm btn-secondary" style="color: var(--danger);" 
                    onclick="deleteFeeType(<?php echo $fee['id']; ?>, '<?php echo htmlspecialchars(addslashes($fee['fee_name'])); ?>')">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- رسوم الطلاب حسب الصف -->
<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-chart-bar" style="margin-left: 10px; color: var(--primary);"></i>إحصائيات الرسوم حسب الصف</h2>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>الصف</th>
                <th>عدد الطلاب</th>
                <th>إجمالي الرسوم</th>
                <th>المحصل</th>
                <th>المتبقي</th>
                <th>نسبة التحصيل</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $levelStats = fetchAll("SELECT l.level_name, 
                                    COUNT(DISTINCT s.id) as student_count,
                                    COALESCE(SUM(sf.net_amount), 0) as total_fees,
                                    COALESCE((SELECT SUM(p.amount) FROM payments p WHERE p.student_id IN (SELECT id FROM students WHERE class_id IN (SELECT id FROM classes WHERE level_id = l.id))), 0) as collected
                                    FROM levels l
                                    LEFT JOIN classes c ON c.level_id = l.id
                                    LEFT JOIN students s ON s.class_id = c.id AND s.status = 'active'
                                    LEFT JOIN student_fees sf ON sf.student_id = s.id
                                    GROUP BY l.id, l.level_name
                                    ORDER BY l.level_order
                                    LIMIT 10");
            
            if (count($levelStats) > 0):
                foreach ($levelStats as $stat): 
                    $remaining = $stat['total_fees'] - $stat['collected'];
                    $percentage = $stat['total_fees'] > 0 ? ($stat['collected'] / $stat['total_fees']) * 100 : 0;
            ?>
            <tr>
                <td><?php echo htmlspecialchars($stat['level_name']); ?></td>
                <td><?php echo number_format($stat['student_count']); ?> طالب</td>
                <td><?php echo number_format($stat['total_fees']); ?> ر.ي</td>
                <td style="color: var(--success);"><?php echo number_format($stat['collected']); ?></td>
                <td style="color: var(--danger);"><?php echo number_format($remaining); ?></td>
                <td>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="flex: 1; height: 8px; background: var(--bg-glass); border-radius: 10px;">
                            <div style="width: <?php echo min($percentage, 100); ?>%; height: 100%; background: var(--success); border-radius: 10px;"></div>
                        </div>
                        <span><?php echo number_format($percentage, 1); ?>%</span>
                    </div>
                </td>
            </tr>
            <?php endforeach; 
            else: ?>
            <tr>
                <td colspan="6" style="text-align: center; padding: 30px; color: var(--text-muted);">
                    لا توجد بيانات. أضف طلاب ورسوم أولاً.
                </td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- مودال إضافة/تعديل نوع رسوم -->
<div class="modal-overlay" id="feeTypeModal">
    <div class="modal">
        <div class="modal-header">
            <h3 id="feeTypeModalTitle"><i class="fas fa-file-invoice-dollar" style="margin-left: 10px; color: var(--primary);"></i>إضافة نوع رسوم</h3>
            <button class="modal-close" onclick="closeModal('feeTypeModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="feeTypeForm" onsubmit="saveFeeType(event)">
            <input type="hidden" name="id" id="feeTypeId" value="">
            <div class="modal-body">
                <div class="form-group">
                    <label class="required">اسم الرسوم</label>
                    <input type="text" name="fee_name" id="f_fee_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="required">المبلغ الافتراضي</label>
                    <input type="number" name="default_amount" id="f_default_amount" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_mandatory" id="f_is_mandatory" style="width: auto; margin-left: 10px;">
                        رسوم إلزامية
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('feeTypeModal')">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { 
    document.getElementById(id).classList.remove('active'); 
    document.getElementById('feeTypeForm').reset();
    document.getElementById('feeTypeId').value = '';
    document.getElementById('feeTypeModalTitle').innerHTML = '<i class="fas fa-file-invoice-dollar" style="margin-left: 10px; color: var(--primary);"></i>إضافة نوع رسوم';
}

function saveFeeType(e) {
    e.preventDefault();
    const form = document.getElementById('feeTypeForm');
    const formData = new FormData(form);
    formData.append('is_mandatory', document.getElementById('f_is_mandatory').checked ? 1 : 0);
    const id = document.getElementById('feeTypeId').value;
    const url = id ? '/ERD/api/fees/update.php' : '/ERD/api/fees/add.php';
    
    fetch(url, { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'fees.php?success=' + encodeURIComponent(data.message);
            } else {
                alert(data.message || 'حدث خطأ');
            }
        });
}

function editFeeType(id) {
    fetch('/ERD/api/fees/get.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                const f = data.data;
                document.getElementById('feeTypeId').value = f.id;
                document.getElementById('f_fee_name').value = f.fee_name;
                document.getElementById('f_default_amount').value = f.default_amount;
                document.getElementById('f_is_mandatory').checked = f.is_mandatory == 1;
                document.getElementById('feeTypeModalTitle').innerHTML = '<i class="fas fa-edit" style="margin-left: 10px; color: var(--warning);"></i>تعديل نوع رسوم';
                openModal('feeTypeModal');
            }
        });
}

function deleteFeeType(id, name) {
    if (!confirm('هل أنت متأكد من حذف: ' + name + '؟')) return;
    fetch('/ERD/api/fees/delete.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'fees.php?success=' + encodeURIComponent('تم الحذف بنجاح');
            } else {
                alert(data.message || 'حدث خطأ');
            }
        });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
