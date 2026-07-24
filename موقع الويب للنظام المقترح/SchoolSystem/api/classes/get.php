<?php
/**
 * API - جلب الفصول/الشُعب حسب الصف
 */
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';

$levelId = $_GET['level_id'] ?? null;

if (!$levelId) {
    echo json_encode([]);
    exit;
}

$classes = getClasses($levelId);
echo json_encode($classes);
