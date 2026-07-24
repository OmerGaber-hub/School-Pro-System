<?php
/**
 * سجل النشاطات - System Logs
 */
$pageTitle = 'سجل النشاطات';
require_once '../../config/database.php';
require_once '../../config/permissions.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

// التحقق من الصلاحية
requirePermission('manage_settings');

// الفلترة
$user = $_GET['user'] ?? '';
$date = $_GET['date'] ?? '';

$sql = "SELECT l.*, u.full_name, u.username 
        FROM activity_log l
        LEFT JOIN users u ON l.user_id = u.id
        WHERE 1=1";

$params = [];
if ($user) {
    $sql .= " AND (u.username LIKE ? OR u.full_name LIKE ?)";
    $params[] = "%$user%";
    $params[] = "%$user%";
}
if ($date) {
    $sql .= " AND DATE(l.created_at) = ?";
    $params[] = $date;
}

$sql .= " ORDER BY l.created_at DESC LIMIT 100";
$logs = fetchAll($sql, $params);
?>

<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-history" style="margin-left: 10px; color: var(--info);"></i>سجل النشاطات</h2>
        <form method="GET" style="display: flex; gap: 10px;">
            <input type="text" name="user" class="form-control" placeholder="اسم المستخدم" value="<?php echo htmlspecialchars($user); ?>" style="width: 150px;">
            <input type="date" name="date" class="form-control" value="<?php echo htmlspecialchars($date); ?>">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
        </form>
    </div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>التوقيت</th>
                <th>المستخدم</th>
                <th>الإجراء</th>
                <th>الجدول / السجل</th>
                <th>التفاصيل</th>
                <th>IP</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $log): ?>
            <tr>
                <td style="direction: ltr;"><?php echo date('Y/m/d H:i:s', strtotime($log['created_at'])); ?></td>
                <td>
                    <?php if ($log['username']): ?>
                        <?php echo htmlspecialchars($log['full_name']); ?>
                        <small style="display: block; color: var(--text-muted);">@<?php echo htmlspecialchars($log['username']); ?></small>
                    <?php else: ?>
                        <span class="badge badge-secondary">نظام</span>
                    <?php endif; ?>
                </td>
                <td><span class="badge badge-info"><?php echo htmlspecialchars($log['action']); ?></span></td>
                <td>
                    <?php if ($log['table_name']): ?>
                        <code><?php echo $log['table_name']; ?></code>
                        <?php if ($log['record_id']): ?> #<?php echo $log['record_id']; ?><?php endif; ?>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($log['new_values']): ?>
                    <button class="btn-icon sm btn-secondary" onclick='showDetails(<?php echo json_encode($log); ?>)'>
                        <i class="fas fa-eye"></i>
                    </button>
                    <?php endif; ?>
                </td>
                <td><small><?php echo $log['ip_address']; ?></small></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal for details -->
<div class="modal-overlay" id="logModal">
    <div class="modal">
        <div class="modal-header">
            <h3>تفاصيل العملية</h3>
            <button class="modal-close" onclick="document.getElementById('logModal').classList.remove('active')"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div>
                    <h4>القيم القديمة</h4>
                    <pre id="oldValues" style="background: #2d3748; padding: 10px; border-radius: 5px; overflow: auto; max-height: 200px; direction: ltr;"></pre>
                </div>
                <div>
                    <h4>القيم الجديدة</h4>
                    <pre id="newValues" style="background: #2d3748; padding: 10px; border-radius: 5px; overflow: auto; max-height: 200px; direction: ltr;"></pre>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showDetails(log) {
    document.getElementById('oldValues').textContent = log.old_values ? JSON.stringify(JSON.parse(log.old_values), null, 2) : '-';
    document.getElementById('newValues').textContent = log.new_values ? JSON.stringify(JSON.parse(log.new_values), null, 2) : '-';
    document.getElementById('logModal').classList.add('active');
}
</script>

<?php require_once '../../includes/footer.php'; ?>
