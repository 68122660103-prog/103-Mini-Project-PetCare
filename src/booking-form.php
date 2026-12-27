<?php
require_once __DIR__ . '/db.php';

$error = '';
$success = '';

// ดึงข้อมูลสัตว์เลี้ยงและบริการที่เปิดใช้งาน
$pets = $pdo->query("
    SELECT p.pet_id, p.pet_name, p.species, u.user_id, u.full_name
    FROM pets p
    JOIN users u ON u.user_id = p.user_id
    ORDER BY p.pet_id ASC
")->fetchAll();

$services = $pdo->query("
    SELECT service_id, service_name, price_per_unit, unit_type
    FROM services
    WHERE is_active = 1
    ORDER BY service_id ASC
")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $petId     = (int) ($_POST['pet_id'] ?? 0);
    $serviceId = (int) ($_POST['service_id'] ?? 0);
    $startDate = trim($_POST['start_date'] ?? '');
    $daysInput = (int) ($_POST['days'] ?? 1);

    // หาเจ้าของสัตว์เลี้ยง
    $petStmt = $pdo->prepare("SELECT user_id FROM pets WHERE pet_id = ?");
    $petStmt->execute([$petId]);
    $pet = $petStmt->fetch();

    // หาบริการและราคา
    $svcStmt = $pdo->prepare("SELECT price_per_unit, unit_type FROM services WHERE service_id = ? AND is_active = 1");
    $svcStmt->execute([$serviceId]);
    $service = $svcStmt->fetch();

    if (!$pet || !$service || $startDate === '') {
        $error = 'กรุณากรอกข้อมูลให้ครบถ้วน';
    } else {
        $calc = calculateBookingTotal(
            $startDate,
            $service['unit_type'],
            (float) $service['price_per_unit'],
            $daysInput
        );

        if (!$calc['ok']) {
            $error = $calc['error'];
        } else {
            $ins = $pdo->prepare("
                INSERT INTO appointments (user_id, pet_id, service_id, start_date, days, total_price, status)
                VALUES (?, ?, ?, ?, ?, ?, 'pending')
            ");
            $ins->execute([
                (int) $pet['user_id'],
                $petId,
                $serviceId,
                $startDate,
                $calc['days'],
                $calc['total_price'],
            ]);
            $success = 'บันทึกการนัดหมายสำเร็จ ราคารวม ' . number_format($calc['total_price'], 2) . ' บาท (' . $calc['days'] . ' วัน/ครั้ง)';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>จองนัดหมาย - PetCare Booking</title>
  <style>
    body { font-family: Tahoma, sans-serif; max-width: 680px; margin: 32px auto; padding: 0 16px; color: #111; }
    h1 { font-size: 20px; border-bottom: 1.5px solid #000; padding-bottom: 8px; }
    label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; }
    select, input { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; border: 1px solid #333; }
    button { margin-top: 16px; padding: 10px 18px; background: #111; color: #fff; border: none; cursor: pointer; }
    .msg-ok { padding: 10px; border: 1px solid #1b5e20; background: #edf7ed; margin: 12px 0; }
    .msg-err { padding: 10px; border: 1px solid #b71c1c; background: #fdecea; margin: 12px 0; }
    nav { margin-bottom: 16px; }
    nav a { margin-right: 12px; color: #111; font-size: 14px; }
    small { color: #555; }
  </style>
</head>
<body>
  <nav>
    <a href="booking-form.php"><strong>จองนัดหมาย</strong></a>
    <a href="appointments.php">รายการนัดหมาย</a>
  </nav>

  <h1>จองนัดหมายฝากเลี้ยงและอาบน้ำตัดขนสัตว์เลี้ยง</h1>

  <?php if ($success): ?><div class="msg-ok"><?= htmlspecialchars($success) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="msg-err"><?= htmlspecialchars($error) ?></div><?php endif; ?>

  <form method="post">
    <label for="pet_id">เลือกสัตว์เลี้ยง</label>
    <select name="pet_id" id="pet_id" required>
      <?php foreach ($pets as $p): ?>
        <option value="<?= (int) $p['pet_id'] ?>">
          <?= htmlspecialchars($p['pet_name']) ?> (<?= htmlspecialchars($p['species']) ?>) - เจ้าของ: <?= htmlspecialchars($p['full_name']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label for="service_id">เลือกบริการ</label>
    <select name="service_id" id="service_id" required>
      <?php foreach ($services as $s): ?>
        <option value="<?= (int) $s['service_id'] ?>">
          <?= htmlspecialchars($s['service_name']) ?> — <?= number_format((float) $s['price_per_unit'], 2) ?> บาท /
          <?= $s['unit_type'] === 'per_time' ? 'ครั้ง' : 'วัน' ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label for="start_date">วันที่เริ่มต้นนัดหมาย</label>
    <input type="date" name="start_date" id="start_date" value="<?= date('Y-m-d') ?>" required>

    <label for="days">จำนวนวัน <small>(บริการแบบรายครั้ง ระบบคิดเป็น 1 อัตโนมัติ)</small></label>
    <input type="number" name="days" id="days" value="1" min="1" required>

    <button type="submit">บันทึกการนัดหมาย</button>
  </form>
</body>
</html>
