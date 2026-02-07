<?php
require __DIR__ . '/../login/connect.php';
session_start();

$sql = "SELECT 
            b.id,
            u.username AS user_name,
            p.place_name,
            b.booking_date,
            b.start_time,
            b.end_time,
            b.status
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN places p ON b.place_id = p.id
        ORDER BY b.booking_date DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>รายการจองทั้งหมด</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<main class="main-content">
    <div class="box">
        <div class="header-title">
            <h2>📋 รายการจองสถานที่</h2>
        </div>

        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <th>ชื่อผู้จอง</th>
                <th>สถานที่</th>
                <th>วัน</th>
                <th>เวลา</th>
                <th>สถานะ</th>
                <th>จัดการ</th>
            </tr>

            <?php foreach ($bookings as $b): ?>
            <tr>
                <td><?= htmlspecialchars($b['user_name']) ?></td>
                <td><?= htmlspecialchars($b['place_name']) ?></td>
                <td><?= $b['booking_date'] ?></td>
                <td><?= $b['start_time'] ?> - <?= $b['end_time'] ?></td>
                <td>
                     <?php
                        // Simple status coloring using inline style or add classes to style.css later
                        $color = 'black';
                        if($b['status'] == 'pending') $color = 'orange';
                        elseif($b['status'] == 'approved') $color = 'green';
                        elseif($b['status'] == 'rejected') $color = 'red';
                    ?>
                    <span style="color:<?= $color ?>; font-weight:bold;"><?= $b['status'] ?></span>
                </td>
                <td>
                    <?php if ($b['status'] === 'pending'): ?>
                        <a href="update_booking.php?id=<?= $b['id'] ?>&status=approved">
                            <button class="btn btn-success">อนุมัติ</button>
                        </a>
                        <a href="update_booking.php?id=<?= $b['id'] ?>&status=rejected">
                            <button class="btn btn-danger">ยกเลิก</button>
                        </a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</main>
</body>
</html>