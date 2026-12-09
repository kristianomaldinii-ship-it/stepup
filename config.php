<?php
declare(strict_types=1);

session_start();

$dbHost = '127.0.0.1';
$dbName = 'stepup_store';
$dbUser = 'root';
$dbPass = '';
$adminInviteCode = 'admin stepup2026';

try {
    $pdo = new PDO("mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    http_response_code(503);
    exit('Database is not ready. Open setup.php once, then refresh this page.');
}

function rp($number): string {
    return 'Rp ' . number_format((float) $number, 0, ',', '.');
}

function h($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void {
    header('Location: ' . $path);
    exit;
}
