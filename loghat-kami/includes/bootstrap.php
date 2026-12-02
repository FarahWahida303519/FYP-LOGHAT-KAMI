<?php
declare(strict_types=1);

ini_set('display_errors','0');
date_default_timezone_set('Asia/Kuala_Lumpur');
ini_set('session.use_strict_mode', '1');
session_name('LOGHATCOMMUNITY');
$cookie = [
    'path' => implode('/', array_map('rawurlencode', explode('/', rtrim(rawurldecode(dirname($_SERVER['SCRIPT_NAME'])), '/')))).'/',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true, 'samesite' => 'Lax',
];
session_set_cookie_params($cookie);
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

if (in_array($_GET['lang'] ?? null, ['en', 'ms'], true)) {
    $_COOKIE['lk_language'] = $_GET['lang'];
    setcookie('lk_language', $_GET['lang'], ['expires' => time()+31536000] + $cookie);
}

function language(): string {
    return ($_COOKIE['lk_language'] ?? '') === 'ms' ? 'ms' : 'en';
}
function messages(): array {
    static $catalog;
    if (language() === 'en') return [];
    return $catalog ??= json_decode(file_get_contents(__DIR__.'/ms.json'), true, 512, JSON_THROW_ON_ERROR);
}
function translate(string $text): string { return messages()[$text] ?? $text; }
function escape(string $text): string { return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function tr(string $text): string { return escape(translate($text)); }
function requireMember(bool $expert = false): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: '.($expert ? 'expert-login.php' : 'account.php#login'));
        exit;
    }
    if ($expert && empty($_SESSION['expert_id'])) {
        header('Location: expert-login.php');
        exit;
    }
}

class RequestError extends RuntimeException {}
function reject(string $message, int $status = 422): void { throw new RequestError($message, $status); }

function database(): PDO {
    static $pdo;
    if (!$pdo) {
        $file = __DIR__.'/database.local.php';
        if (!is_file($file)) reject('The database is unavailable. Please try again shortly.', 503);
        $settings = require $file;
        $pdo = new PDO($settings['dsn'], $settings['user'], $settings['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
            $pdo->exec('PRAGMA foreign_keys=ON');
            $pdo->exec('PRAGMA busy_timeout=5000');
        }
    }
    return $pdo;
}
function query(string $sql, array $params = []): PDOStatement {
    $stmt = database()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}
function textField(array $data, string $key, int $max, bool $required = true): string {
    $value = $data[$key] ?? '';
    if (!is_string($value)) reject('Please check the details you entered.');
    $value = trim($value);
    if (($required && $value === '') || mb_strlen($value) > $max) reject('Please check the details you entered.');
    return $value;
}
function member(): int {
    if (empty($_SESSION['user_id'])) reject('Please log in to continue.', 401);
    return (int) $_SESSION['user_id'];
}
function expertId(): int {
    $id = query("SELECT x.expert_id FROM LANGUAGE_EXPERT x JOIN USER_ACCOUNT u ON u.user_id=x.user_id
        WHERE x.user_id=? AND u.role='expert' AND x.eligibility_verified=1", [member()])->fetchColumn();
    if (!$id) reject('Use an assigned expert account.', 403);
    return (int) $id;
}

// Password changes invalidate older authenticated sessions on their next request.
if(!empty($_SESSION['user_id']) && PHP_SAPI!=='cli'){
    $sessionVersion=query('SELECT auth_version FROM USER_ACCOUNT WHERE user_id=?',[$_SESSION['user_id']])->fetchColumn();
    if(!$sessionVersion || (int)$sessionVersion!==(int)($_SESSION['auth_version'] ?? 1)){
        $_SESSION=['csrf'=>bin2hex(random_bytes(32))];session_regenerate_id(true);
    }
}
