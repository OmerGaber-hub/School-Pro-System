<?php
/**
 * الإشعارات - ديناميكي
 * Notifications - Dynamic
 */
$pageTitle = 'الإشعارات';
require_once '../../config/database.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$successMsg = $_GET['success'] ?? '';

// جلب الإشعارات
$notifications = fetchAll("SELECT * FROM notifications ORDER BY created_at DESC LIMIT 50");

// تم إزالة البيانات الوهمية
if (count($notifications) == 0) {
    $notifications = [];
}

$icons = ['warning' => 'exclamation-triangle', 'info' => 'info-circle', 'success' => 'check-circle', 'error' => 'times-circle'];
$colors = ['warning' => '#f59e0b', 'info' => '#3b82f6', 'success' => '#10b981', 'error' => '#ef4444'];

function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) return 'الآن';
    if ($diff < 3600) return 'منذ ' . floor($diff/60) . ' دقيقة';
    if ($diff < 86400) return 'منذ ' . floor($diff/3600) . ' ساعة';
    if ($diff < 604800) return 'منذ ' . floor($diff/86400) . ' يوم';
    return date('Y/m/d', $time);
}
?>

<?php if ($successMsg): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMsg); ?></div>
<?php endif; ?>

<div style="display: flex; justify-content: space-between; margin-bottom: 25px;">
    <div style="display: flex; gap: 10px;">
        <button class="btn btn-primary" onclick="openModal('notificationModal')">
            <i class="fas fa-plus"></i> إضافة إشعار
        </button>
        <button class="btn btn-secondary" onclick="window.location.href='sms.php'">
            <i class="fas fa-sms"></i> إرسال SMS
        </button>
    </div>
    <button class="btn btn-secondary" onclick="markAllRead()">
        <i class="fas fa-check-double"></i> تعليم الكل كمقروء
    </button>
</div>

<div class="table-container">
    <div class="table-header">
        <h2><i class="fas fa-bell" style="margin-left: 10px; color: var(--warning);"></i>جميع الإشعارات</h2>
    </div>
    <div style="padding: 0;">
        <?php foreach ($notifications as $n): 
            $type = $n['type'] ?? 'info';
            $isRead = $n['is_read'] ?? 0;
        ?>
        <div id="notif-<?php echo $n['id']; ?>" 
             style="display: flex; gap: 15px; padding: 20px 25px; border-bottom: 1px solid var(--border-color); 
                    background: <?php echo !$isRead ? 'rgba(102, 126, 234, 0.05)' : 'transparent'; ?>; cursor: pointer;"
             onclick="markAsRead(<?php echo $n['id']; ?>)"
             onmouseover="this.style.background='var(--bg-glass)'" 
             onmouseout="this.style.background='<?php echo !$isRead ? 'rgba(102, 126, 234, 0.05)' : 'transparent'; ?>'">
            <div style="width: 45px; height: 45px; background: <?php echo $colors[$type]; ?>20; 
                        border-radius: 50%; display: flex; align-items: center; justify-content: center; 
                        color: <?php echo $colors[$type]; ?>; flex-shrink: 0;">
                <i class="fas fa-<?php echo $icons[$type]; ?>"></i>
            </div>
            <div style="flex: 1;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                    <strong><?php echo htmlspecialchars($n['title']); ?></strong>
                    <span style="color: var(--text-muted); font-size: 0.85rem;">
                        <?php echo timeAgo($n['created_at']); ?>
                    </span>
                </div>
                <p style="color: var(--text-secondary); margin: 0;"><?php echo htmlspecialchars($n['message']); ?></p>
            </div>
            <?php if (!$isRead): ?>
            <div style="width: 10px; height: 10px; background: var(--primary); border-radius: 50%; flex-shrink: 0;"></div>
            <?php endif; ?>
            <button class="btn-icon sm btn-secondary" style="color: var(--danger);" onclick="event.stopPropagation(); deleteNotification(<?php echo $n['id']; ?>)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
        <?php endforeach; ?>
        
        <?php if (count($notifications) == 0): ?>
        <div style="text-align: center; padding: 50px; color: var(--text-muted);">
            <i class="fas fa-bell-slash" style="font-size: 3rem; margin-bottom: 15px; opacity: 0.5;"></i>
            <p>لا توجد إشعارات</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- مودال إضافة إشعار -->
<div class="modal-overlay" id="notificationModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-bell" style="margin-left: 10px; color: var(--warning);"></i>إضافة إشعار</h3>
            <button class="modal-close" onclick="closeModal('notificationModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="notificationForm" onsubmit="saveNotification(event)">
            <div class="modal-body">
                <div class="form-group">
                    <label class="required">العنوان</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="required">الرسالة</label>
                    <textarea name="message" class="form-control" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label>النوع</label>
                    <select name="type" class="form-control">
                        <option value="info">معلومات</option>
                        <option value="success">نجاح</option>
                        <option value="warning">تحذير</option>
                        <option value="error">خطأ</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ</button>
                <button type="button" class="btn btn-secondary" onclick="closeModal('notificationModal')">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('active'); }
function closeModal(id) { document.getElementById(id).classList.remove('active'); }

function saveNotification(e) {
    e.preventDefault();
    const form = document.getElementById('notificationForm');
    const formData = new FormData(form);
    
    fetch('/ERD/api/notifications/add.php', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = 'index.php?success=' + encodeURIComponent(data.message);
            } else { alert(data.message); }
        });
}

function markAsRead(id) {
    fetch('/ERD/api/notifications/read.php?id=' + id);
    const el = document.querySelector('#notif-' + id + ' div:last-of-type');
    if (el && el.style.background) el.remove();
}

function markAllRead() {
    fetch('/ERD/api/notifications/read-all.php')
        .then(() => location.reload());
}

function deleteNotification(id) {
    if (!confirm('هل أنت متأكد من الحذف؟')) return;
    fetch('/ERD/api/notifications/delete.php?id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.getElementById('notif-' + id).remove();
            }
        });
}
</script>

<?php require_once '../../includes/footer.php'; ?>
