<?php
/**
 * includes/functions.php — دوال مساعدة
 * قراءة الأقسام والخطط والأسئلة من قاعدة البيانات عند توفرها،
 * وإلا من البيانات المضمّنة في includes/data.php.
 */

require_once __DIR__ . '/../config/database.php';

function fallback_data(): array
{
    static $data = null;
    if ($data === null) {
        $data = require __DIR__ . '/data.php';
    }
    return $data;
}

function get_terms(): array
{
    return fallback_data()['terms'];
}

function get_sections(): array
{
    $pdo = get_pdo();
    if ($pdo !== null) {
        try {
            $rows = $pdo->query('SELECT id, number, title, subtitle, content FROM sections ORDER BY number')->fetchAll();
            if ($rows) {
                return $rows;
            }
        } catch (PDOException $e) {
            error_log('sections query failed: ' . $e->getMessage());
        }
    }
    return fallback_data()['sections'];
}

function get_plans(): array
{
    $pdo = get_pdo();
    if ($pdo !== null) {
        try {
            $rows = $pdo->query('SELECT code, vcpu, ram_gb, nvme_gb, bandwidth_tb, price_monthly, best_for, scores_json FROM plans ORDER BY price_monthly')->fetchAll();
            if ($rows) {
                foreach ($rows as &$r) {
                    $r['vcpu'] = (int) $r['vcpu'];
                    $r['ram_gb'] = (int) $r['ram_gb'];
                    $r['nvme_gb'] = (int) $r['nvme_gb'];
                    $r['bandwidth_tb'] = (int) $r['bandwidth_tb'];
                    $r['price_monthly'] = (float) $r['price_monthly'];
                    $r['scores'] = json_decode($r['scores_json'] ?? '{}', true) ?: [];
                }
                return $rows;
            }
        } catch (PDOException $e) {
            error_log('plans query failed: ' . $e->getMessage());
        }
    }
    return fallback_data()['plans'];
}

function get_quizzes(): array
{
    $pdo = get_pdo();
    if ($pdo !== null) {
        try {
            $rows = $pdo->query('SELECT section_id, question, options_json, correct, explanation FROM quiz_questions ORDER BY id')->fetchAll();
            if ($rows) {
                foreach ($rows as &$r) {
                    $r['options'] = json_decode($r['options_json'] ?? '[]', true) ?: [];
                    $r['correct'] = (int) $r['correct'];
                }
                return $rows;
            }
        } catch (PDOException $e) {
            error_log('quiz query failed: ' . $e->getMessage());
        }
    }
    return fallback_data()['quizzes'];
}

function quizzes_by_section(array $quizzes): array
{
    $out = [];
    foreach ($quizzes as $q) {
        $out[$q['section_id']][] = $q;
    }
    return $out;
}

/** حفظ نتيجة اختبار في MySQL عند توفرها؛ يعيد true عند النجاح و false عند عدم توفر DB. */
function save_quiz_result(string $sectionId, int $score, int $total): bool
{
    $pdo = get_pdo();
    if ($pdo === null) {
        return false;
    }
    try {
        $stmt = $pdo->prepare('INSERT INTO quiz_results (section_id, score, total, created_at) VALUES (?, ?, ?, NOW())');
        return $stmt->execute([$sectionId, $score, $total]);
    } catch (PDOException $e) {
        error_log('save_quiz_result failed: ' . $e->getMessage());
        return false;
    }
}

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
