<?php
require_once __DIR__ . '/db.php';

$statusLabels = [
    'pending'   => 'รอดำเนินการ',
    'confirmed' => 'ยืนยันแล้ว',
    'completed' => 'เสร็จสิ้น',
    'cancelled' => 'ยกเลิก',
];

$rows = $pdo->query("
    SELECT a.appointment_id, u.full_name, p.pet_name, s.service_name,
           a.start_date, a.days, a.total_price, a.status
    FROM appointments a
    JOIN users u    ON u.user_id    = a.user_id
    JOIN pets p     ON p.pet_id     = a.pet_id
    JOIN services s ON s.service_id = a.service_id
    ORDER BY a.appointment_id DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>รายการนัดหมาย - PetCare Booking</title>
  <style>
    body { font-family: Tahoma, sans-serif; max-width: 900px; margin: 32px auto; padding: 0 16px; color: #111; }
    h1 { font-size: 20px; border-bottom: 1.5px solid #000; padding-bottom: 8px; }
    nav { margin-bottom: 16px; }
    nav a { margin-right: 12px; color: #111; font-size: 14px; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 14px; }
    th, td { border: 1px solid #333; padding: 8px; text-align: left; }
    th { background: #f2f2f2; }
    .num { text-align: right; }
    .center { text-align: center; }
  </style>
</head>
<body>
  <nav>
    <a href="booking-form.php">จองนัดหมาย</a>
    <a href="appointments.php"><strong>รายการนัดหมาย</strong></a>
  </nav>

  <h1>รายการนัดหมายทั้งหมด</h1>

  <table>
    <thead>
      <tr>
        <th class="center">รหัส</th>
        <th>ลูกค้า</th>
        <th>สัตว์เลี้ยง</th>
        <th>บริการ</th>
        <th class="center">วันที่เริ่ม</th>
        <th class="center">จำนวนวัน/ครั้ง</th>
        <th class="num">ราคารวม (บาท)</th>
        <th class="center">สถานะ</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="8" class="center">ยังไม่มีรายการนัดหมาย</td></tr>
      <?php else: ?>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td class="center"><?= (int) $r['appointment_id'] ?></td>
            <td><?= htmlspecialchars($r['full_name']) ?></td>
            <td><?= htmlspecialchars($r['pet_name']) ?></td>
            <td><?= htmlspecialchars($r['service_name']) ?></td>
            <td class="center"><?= htmlspecialchars($r['start_date']) ?></td>
            <td class="center"><?= (int) $r['days'] ?></td>
            <td class="num"><?= number_format((float) $r['total_price'], 2) ?></td>
            <td class="center"><?= htmlspecialchars($statusLabels[$r['status']] ?? $r['status']) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>
