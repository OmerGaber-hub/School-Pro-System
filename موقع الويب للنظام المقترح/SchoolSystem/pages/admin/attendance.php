<?php
/**
 * حضور الموظفين
 */
$pageTitle = 'حضور الموظفين';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$attendance = [
    ['name' => 'أ. محمد الصنعاني', 'check_in' => '07:45', 'check_out' => '14:30', 'status' => 'present'],
    ['name' => 'أ. فاطمة المقطري', 'check_in' => '07:55', 'check_out' => '14:25', 'status' => 'present'],
    ['name' => 'علي محمد الحاج', 'check_in' => '08:15', 'check_out' => '--', 'status' => 'late'],
    ['name' => 'سعيد أحمد الشامي', 'check_in' => '--', 'check_out' => '--', 'status' => 'absent'],
];
?>

<div style="display: flex; justify-content: space-between; margin-bottom: 25px;">
    <div style="display: flex; gap: 10px; align-items: center;">
        <input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" style="width: auto;">
        <select class="form-control" style="width: auto;">
            <option>الكل</option>
            <option>المعلمين</option>
            <option>الموظفين</option>
        </select>
    </div>
    <div style="display: flex; gap: 20px; align-items: center;">
        <span><i class="fas fa-circle" style="color: var(--success);"></i> حاضر: <strong>35</strong></span>
        <span><i class="fas fa-circle" style="color: var(--warning);"></i> متأخر: <strong>3</strong></span>
        <span><i class="fas fa-circle" style="color: var(--danger);"></i> غائب: <strong>1</strong></span>
    </div>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>الموظف</th>
                <th>وقت الحضور</th>
                <th>وقت الانصراف</th>
                <th>الحالة</th>
                <th>ملاحظات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($attendance as $a): 
                $statusClass = $a['status'] === 'present' ? 'success' : ($a['status'] === 'late' ? 'warning' : 'danger');
                $statusText = $a['status'] === 'present' ? 'حاضر' : ($a['status'] === 'late' ? 'متأخر' : 'غائب');
            ?>
            <tr>
                <td><?php echo $a['name']; ?></td>
                <td dir="ltr"><?php echo $a['check_in']; ?></td>
                <td dir="ltr"><?php echo $a['check_out']; ?></td>
                <td><span class="badge badge-<?php echo $statusClass; ?>"><?php echo $statusText; ?></span></td>
                <td><input type="text" class="form-control" style="padding: 5px;" placeholder="ملاحظات"></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once '../../includes/footer.php'; ?>
