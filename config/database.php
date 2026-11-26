<?php
/**
 * config/database.php — اتصال PDO بـ MySQL
 * يقرأ بيانات الاتصال من متغيرات البيئة أو من ملف .env في جذر المشروع.
 * إن لم تتوفر بيانات الاتصال أو فشل الاتصال، يعيد null
 * ويعمل الموقع بالبيانات المضمّنة في includes/data.php دون أن ينكسر.
 */

function load_env(string $path): void
{
    if (!is_file($path)) {
        return;
    }
    foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        [$key, $value] = array_pad(explode('=', $line, 2), 2, '');
        $key = trim($key);
        $value = trim(trim($value), "\"'");
        if ($key !== '' && getenv($key) === false) {
            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
    }
}

function db_env(string $key, string $default = ''): string
{
    $v = getenv($key);
    return $v === false ? $default : (string) $v;
}

function get_pdo(): ?PDO
{
    static $pdo = null;
    static $tried = false;
    if ($tried) {
        return $pdo;
    }
    $tried = true;

    load_env(__DIR__ . '/../.env');

    $host = db_env('DB_HOST', '');
    $name = db_env('DB_NAME', '');
    $user = db_env('DB_USER', '');
    $pass = db_env('DB_PASS', '');

    if ($host === '' || $name === '' || $user === '') {
        return null; // لا بيانات اتصال: العمل بالبيانات المضمّنة
    }

    try {
        $pdo = new PDO(
            "mysql:host={$host};dbname={$name};charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    } catch (PDOException $e) {
        error_log('DB connection failed: ' . $e->getMessage());
        $pdo = null;
    }
    return $pdo;
}

function db_available(): bool
{
    return get_pdo() !== null;
}
