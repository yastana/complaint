<?php
require_once __DIR__ . "/../login/connect.php";
require_once __DIR__ . "/auth_admin.php";

// สรุปยอดรวม
$totalBookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$totalUsers    = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalPlaces   = $pdo->query("SELECT COUNT(*) FROM places")->fetchColumn();

// ดึงรายการจองล่าสุด
$sql = "SELECT b.id, b.booking_date, b.start_time, b.end_time, b.status,
               u.username,
               p.place_name
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN places p ON b.place_id = p.id
        ORDER BY b.id DESC
        LIMIT 50";

$bookings = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>รายงานการจอง</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<main class="main-content">
    <div class="box" style="max-width: 100%;">
        <div class="header-title">
            <h2>📊 รายงานการจอง (Admin)</h2>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= (int)$totalBookings ?></h3>
                    <p>จำนวนการจองทั้งหมด</p>
                </div>
                <div class="stat-icon bg-blue">
                    <i class="fas fa-calendar-alt"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= (int)$totalUsers ?></h3>
                    <p>จำนวนผู้ใช้ทั้งหมด</p>
                </div>
                <div class="stat-icon bg-purple">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= (int)$totalPlaces ?></h3>
                    <p>จำนวนสถานที่ทั้งหมด</p>
                </div>
                <div class="stat-icon bg-green">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
            </div>
        </div>

        <h3>📌 รายการจองล่าสุด 50 รายการ</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>ผู้จอง</th>
                <th>สถานที่</th>
                <th>วันที่</th>
                <th>เวลา</th>
                <th>สถานะ</th>
            </tr>

            <?php foreach ($bookings as $b): ?>
                <tr>
                    <td><?= (int)$b['id'] ?></td>
                    <td><?= htmlspecialchars($b['username']) ?></td>
                    <td><?= htmlspecialchars($b['place_name']) ?></td>
                    <td><?= htmlspecialchars($b['booking_date']) ?></td>
                    <td><?= htmlspecialchars($b['start_time']) ?> - <?= htmlspecialchars($b['end_time']) ?></td>
                    <td>
                        <?php
                            $status = $b['status'] ?? 'pending';
                            $class = $status;
                            if (!in_array($class, ['pending','approved','rejected'])) $class = 'pending';
                        ?>
                        <span class="badge <?= $class ?>">
                            <?= htmlspecialchars($status) ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</main>
</body>
</html>