<?php
require_once __DIR__ . '/../login/connect.php';
require_once 'auth_admin.php';

// ดึงข้อมูล Statistics
try {
    // 1. จำนวนการจองทั้งหมด
    $stmt = $pdo->query("SELECT COUNT(*) FROM bookings");
    $total_bookings = $stmt->fetchColumn();

    // 2. การจองที่รออนุมัติ
    $stmt = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'");
    $pending_bookings = $stmt->fetchColumn();

    // 3. จำนวนสมาชิก
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
    $total_users = $stmt->fetchColumn();

    // 4. จำนวนสถานที่
    $stmt = $pdo->query("SELECT COUNT(*) FROM places");
    $total_places = $stmt->fetchColumn();

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ระบบจัดการหลังบ้าน</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <main class="main-content">
        <div class="header-title">
            <h1>ยินดีต้อนรับ, ผู้ดูแลระบบ</h1>
            <p style="color: #64748b;">ภาพรวมของระบบจองห้องประชุมและสถานที่</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= number_format($pending_bookings) ?></h3>
                    <p>รอการอนุมัติ</p>
                </div>
                <div class="stat-icon bg-orange">
                    <i class="fas fa-clock"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= number_format($total_bookings) ?></h3>
                    <p>การจองทั้งหมด</p>
                </div>
                <div class="stat-icon bg-blue">
                    <i class="fas fa-calendar-alt"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= number_format($total_places) ?></h3>
                    <p>สถานที่ทั้งหมด</p>
                </div>
                <div class="stat-icon bg-green">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <h3><?= number_format($total_users) ?></h3>
                    <p>สมาชิกในระบบ</p>
                </div>
                <div class="stat-icon bg-purple">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h3>⚙️ เมนูลัด (Quick Actions)</h3>
            <div class="action-grid">
                <a href="admin_bookings.php" class="action-card">
                    <i class="fas fa-check-circle"></i> อนุมัติการจอง
                </a>
                <a href="manage_places.php" class="action-card">
                    <i class="fas fa-plus-circle"></i> เพิ่มสถานที่ใหม่
                </a>
                <a href="manage_users.php" class="action-card">
                    <i class="fas fa-user-cog"></i> ตรวจสอบสิทธิ์ผู้ใช้
                </a>
                <a href="reports.php" class="action-card">
                    <i class="fas fa-print"></i> พิมพ์รายงาน
                </a>
            </div>
        </div>

    </main>

</body>
</html>