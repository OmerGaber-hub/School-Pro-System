<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../../config/database.php';
try { execute("UPDATE notifications SET is_read = 1"); } catch (Exception $e) {}
echo json_encode(['success' => true]);
