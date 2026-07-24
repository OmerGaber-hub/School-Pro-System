<?php
/**
 * لوحة تحكم ولي الأمر
 */
session_start();
if (!isset($_SESSION['parent_id'])) { header('Location: login.php'); exit; }
$pageTitle = 'لوحة تحكم ولي الأمر';
require_once '../../config/database.php';

// جلب الأبناء
$children = fetchAll("SELECT s.*, c.class_name, l.level_name 
                      FROM students s 
                      LEFT JOIN classes c ON s.class_id = c.id
                      LEFT JOIN levels l ON c.level_id = l.id
                      WHERE s.guardian_phone = ?", [$_SESSION['parent_phone']]);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - <?php echo $_SESSION['parent_name']; ?></title>
    <link rel="stylesheet" href="/ERD/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="app-container">
        <!-- هيدر بسيط -->
        <header class="header" style="left: 0; width: 100%;">
            <div class="header-right">
                <div class="page-title">
                    <h1>مرحباً، <?php echo htmlspecialchars($_SESSION['parent_name']); ?></h1>
                </div>
            </div>
            <div class="header-left">
                <a href="/ERD/api/parent/logout.php" class="btn btn-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i> خروج
                </a>
            </div>
        </header>
        
        <main class="content-area" style="margin-right: 0; padding: 100px 20px 20px;">
            <div class="grid-container" style="grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
                <?php foreach ($children as $child): 
                    // إحصائيات سريعة
                    $absences = fetchOne("SELECT COUNT(*) as c FROM student_attendance WHERE student_id = ? AND status = 'absent'", [$child['id']])['c'];
                    $unpaid = fetchOne("SELECT SUM(amount) as s FROM fees WHERE level_id = (SELECT level_id FROM classes WHERE id = ?)", [$child['class_id']])['s'] ?? 0;
                    $paid = fetchOne("SELECT SUM(amount) as s FROM payments WHERE student_id = ?", [$child['id']])['s'] ?? 0;
                    $balance = $unpaid - $paid;
                ?>
                <div class="card" style="background: var(--bg-card); padding: 25px; border-radius: 15px; border: 1px solid var(--border-color);">
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                        <div style="width: 60px; height: 60px; background: var(--bg-tertiary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: var(--primary);">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div>
                            <h3 style="margin: 0; font-size: 1.2rem;"><?php echo htmlspecialchars($child['full_name']); ?></h3>
                            <div style="color: var(--text-secondary); font-size: 0.9rem;">
                                <?php echo htmlspecialchars($child['level_name'] . ' - ' . $child['class_name']); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px;">
                        <div style="background: rgba(239, 68, 68, 0.1); padding: 10px; border-radius: 8px; text-align: center;">
                            <div style="font-size: 0.8rem; color: var(--danger);">الغياب</div>
                            <div style="font-weight: bold; font-size: 1.2rem; color: var(--danger);"><?php echo $absences; ?> يوم</div>
                        </div>
                        <div style="background: rgba(16, 185, 129, 0.1); padding: 10px; border-radius: 8px; text-align: center;">
                            <div style="font-size: 0.8rem; color: var(--success);">المتأخرات</div>
                            <div style="font-weight: bold; font-size: 1.2rem; color: var(--success);"><?php echo number_format($balance); ?></div>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 10px;">
                        <button class="btn btn-primary" onclick="alert('قريباً: عرض الدرجات التفصيلية')" style="flex: 1;">
                            <i class="fas fa-chart-line"></i> الدرجات
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (count($children) == 0): ?>
            <div style="text-align: center; padding: 50px; color: var(--text-muted);">
                <i class="fas fa-child" style="font-size: 3rem; margin-bottom: 15px;"></i>
                <p>لا يوجد أبناء مسجلين برقم الهاتف هذا</p>
            </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
