<?php
// يعيد بيانات الجدول وسجلات التجربة من مجلد data بصيغة JSON
require __DIR__ . '/security.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=300');

$allowed = ['comparison', 'logs'];          // الأسماء المسموحة فقط
$name = $_GET['name'] ?? '';

if (!in_array($name, $allowed, true)) {
    http_response_code(404);
    echo json_encode(['error' => 'not found']);
    exit;
}
readfile(__DIR__ . "/data/$name.json");
