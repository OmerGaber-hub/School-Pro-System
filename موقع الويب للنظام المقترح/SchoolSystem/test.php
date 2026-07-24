<?php
/**
 * صفحة اختبار API
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';
?>
<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>اختبار API</title>
    <style>
        body { font-family: Arial; padding: 20px; direction: rtl; background: #1a1a2e; color: #eee; }
        .test-box { background: #16213e; padding: 20px; margin: 10px 0; border-radius: 10px; }
        .success { border-left: 4px solid #10b981; }
        .error { border-left: 4px solid #ef4444; }
        button { padding: 10px 20px; margin: 5px; cursor: pointer; border: none; border-radius: 5px; }
        .btn-primary { background: #667eea; color: white; }
        .btn-danger { background: #ef4444; color: white; }
        pre { background: #0f0f23; padding: 10px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>🧪 اختبار API</h1>
    
    <div class="test-box">
        <h3>1. اختبار قاعدة البيانات</h3>
        <?php
        $db = getDB();
        if ($db) {
            echo "<p class='success'>✅ متصل بقاعدة البيانات</p>";
        } else {
            echo "<p class='error'>❌ فشل الاتصال</p>";
        }
        ?>
    </div>
    
    <div class="test-box">
        <h3>2. عدد الطلاب</h3>
        <?php
        $count = getStudentsCount();
        echo "<p>العدد: <strong>$count</strong></p>";
        ?>
    </div>
    
    <div class="test-box">
        <h3>3. الفصول المتاحة</h3>
        <?php
        $classes = getClasses();
        if (count($classes) > 0) {
            echo "<ul>";
            foreach ($classes as $c) {
                echo "<li>ID: {$c['id']} - {$c['level_name']} - {$c['section']}</li>";
            }
            echo "</ul>";
        } else {
            echo "<p class='error'>❌ لا توجد فصول! نفذ update_levels.sql</p>";
        }
        ?>
    </div>
    
    <div class="test-box">
        <h3>4. اختبار إضافة طالب</h3>
        <button class="btn-primary" onclick="testAdd()">اختبار الإضافة</button>
        <div id="addResult"></div>
    </div>
    
    <div class="test-box">
        <h3>5. اختبار جلب طالب</h3>
        <input type="number" id="getStudentId" value="1" style="padding: 10px;">
        <button class="btn-primary" onclick="testGet()">جلب البيانات</button>
        <pre id="getResult"></pre>
    </div>
    
    <div class="test-box">
        <h3>6. اختبار تحديث طالب</h3>
        <input type="number" id="updateStudentId" value="1" style="padding: 10px;">
        <button class="btn-primary" onclick="testUpdate()">تحديث</button>
        <div id="updateResult"></div>
    </div>
    
    <div class="test-box">
        <h3>7. آخر الطلاب</h3>
        <?php
        $students = getRecentStudents(5);
        if (count($students) > 0) {
            echo "<table border='1' style='width:100%; border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>الكود</th><th>الاسم</th><th>الفصل</th></tr>";
            foreach ($students as $s) {
                echo "<tr><td>{$s['id']}</td><td>{$s['student_code']}</td><td>{$s['full_name']}</td><td>{$s['class_name']}</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p>لا يوجد طلاب</p>";
        }
        ?>
    </div>
    
    <script>
    function testAdd() {
        const formData = new FormData();
        formData.append('full_name', 'طالب اختبار ' + Date.now());
        formData.append('birth_date', '2010-01-01');
        formData.append('gender', 'male');
        formData.append('class_id', '1');
        formData.append('guardian_name', 'ولي أمر اختبار');
        formData.append('guardian_phone', '777000000');
        
        fetch('/ERD/api/students/add.php', {
            method: 'POST',
            body: formData
        })
        .then(r => r.text())
        .then(text => {
            console.log('Raw response:', text);
            try {
                const data = JSON.parse(text);
                document.getElementById('addResult').innerHTML = '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
            } catch(e) {
                document.getElementById('addResult').innerHTML = '<pre>Error: ' + text + '</pre>';
            }
        })
        .catch(err => {
            document.getElementById('addResult').innerHTML = '<pre>Error: ' + err + '</pre>';
        });
    }
    
    function testGet() {
        const id = document.getElementById('getStudentId').value;
        fetch('/ERD/api/students/get.php?id=' + id)
        .then(r => r.text())
        .then(text => {
            console.log('Raw response:', text);
            document.getElementById('getResult').textContent = text;
        });
    }
    
    function testUpdate() {
        const id = document.getElementById('updateStudentId').value;
        const formData = new FormData();
        formData.append('id', id);
        formData.append('full_name', 'اسم محدث ' + Date.now());
        formData.append('birth_date', '2010-01-01');
        formData.append('gender', 'male');
        formData.append('class_id', '1');
        formData.append('status', 'active');
        
        fetch('/ERD/api/students/update.php', {
            method: 'POST',
            body: formData
        })
        .then(r => r.text())
        .then(text => {
            console.log('Raw response:', text);
            document.getElementById('updateResult').innerHTML = '<pre>' + text + '</pre>';
        });
    }
    </script>
    
    <br><br>
    <a href="/ERD/pages/academic/students.php" style="color: #667eea;">← العودة لصفحة الطلاب</a>
</body>
</html>
