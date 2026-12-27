<?php
// db.php - เชื่อมต่อฐานข้อมูล MariaDB บน XAMPP ด้วย PDO
$host = '127.0.0.1';
$db   = 'petcare_db';
$user = 'root';
$pass = ''; // ค่าเริ่มต้น XAMPP เป็นค่าว่าง

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('เชื่อมต่อฐานข้อมูลไม่สำเร็จ: ' . htmlspecialchars($e->getMessage()));
}

/**
 * คำนวณราคารวมการนัดหมาย (ตรงกับ White Box Testing ใน OOAD บทที่ 3)
 */
function calculateBookingTotal(string $startDate, string $unitType, float $pricePerUnit, int $days): array
{
    if ($startDate < date('Y-m-d')) {
        return ['ok' => false, 'error' => 'ห้ามจองวันย้อนหลัง'];
    }
    if ($unitType === 'per_time') {
        $days = 1;
    } else {
        $days = max(1, $days);
    }
    return [
        'ok'          => true,
        'days'        => $days,
        'total_price' => $pricePerUnit * $days,
    ];
}
