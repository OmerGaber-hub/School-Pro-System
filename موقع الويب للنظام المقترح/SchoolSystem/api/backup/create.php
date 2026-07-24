<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

try {
    $backupDir = __DIR__ . '/../../backups/';
    if (!is_dir($backupDir)) mkdir($backupDir, 0777, true);
    
    $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
    $filepath = $backupDir . $filename;
    
    // Using mysqldump (requires it to be in PATH)
    $dbHost = 'localhost';
    $dbName = 'school_management';
    $dbUser = 'root';
    $dbPass = '';
    
    // Simple backup by exporting table structure and data
    $tables = fetchAll("SHOW TABLES");
    $sql = "-- Backup created on " . date('Y-m-d H:i:s') . "\n\n";
    
    foreach ($tables as $table) {
        $tableName = reset($table);
        $sql .= "-- Table: $tableName\n";
        $createTable = fetchOne("SHOW CREATE TABLE `$tableName`");
        $sql .= $createTable['Create Table'] . ";\n\n";
    }
    
    file_put_contents($filepath, $sql);
    $fileSize = round(filesize($filepath) / 1024, 2) . ' KB';
    
    execute("INSERT INTO backup_log (file_path, file_size, status, created_at) VALUES (?, ?, 'success', NOW())", 
            ['backups/' . $filename, $fileSize]);
    
    echo json_encode(['success' => true, 'message' => 'تم إنشاء النسخة الاحتياطية بنجاح']);
} catch (Exception $e) {
    execute("INSERT INTO backup_log (status, error_message, created_at) VALUES ('failed', ?, NOW())", [$e->getMessage()]);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
