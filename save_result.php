<?php
// save_result.php — حفظ نتيجة اختبار (JSON) في MySQL عند توفرها.
// يرد دائماً JSON، ولا يكسر الصفحة إن لم تتوفر قاعدة البيانات.
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/includes/functions.php';

$input = json_decode(file_get_contents('php://input'), true) ?: [];
$section = (string) ($input['section_id'] ?? '');
$score = (int) ($input['score'] ?? 0);
$total = (int) ($input['total'] ?? 0);

if ($section === '' || $total <= 0) {
    echo json_encode(['saved' => false, 'error' => 'invalid input'], JSON_UNESCAPED_UNICODE);
    exit;
}

$saved = save_quiz_result($section, $score, $total);
echo json_encode(['saved' => $saved, 'db' => db_available()], JSON_UNESCAPED_UNICODE);
