<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) session_start();

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $host = 'localhost';
        $dbname = 'community_basket_shop';
        $user = 'root';
        $pass = '';
        $pdo = new PDO(
            "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }
    return $pdo;
}
function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
function money($value): string {
    return number_format((float)$value, 2) . ' บาท';
}
function cart_count(): int {
    return array_sum($_SESSION['cart'] ?? []);
}
function status_th(string $status): string {
    $map = [
        'pending' => 'รอตรวจสอบ',
        'confirmed' => 'ยืนยันคำสั่งซื้อแล้ว',
        'preparing' => 'กำลังเตรียมสินค้า',
        'shipped' => 'จัดส่งแล้ว',
        'delivered' => 'ได้รับสินค้าแล้ว',
        'cancelled' => 'ยกเลิกคำสั่งซื้อ'
    ];
    return $map[$status] ?? $status;
}
function require_admin(): void {
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}
