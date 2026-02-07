<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="sidebar">
    <div class="sidebar-header">
        <h2><i class="fas fa-shield-alt"></i> admin</h2>
    </div>
    <ul class="sidebar-menu">
        <li>
            <a href="dashboard.php" class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
                <i class="fas fa-chart-line"></i> <span>ภาพรวม (Dashboard)</span>
            </a>
        </li>
        <li>
            <a href="admin_bookings.php" class="<?= $current_page == 'admin_bookings.php' ? 'active' : '' ?>">
                <i class="fas fa-calendar-check"></i> <span>รายการจอง</span>
            </a>
        </li>
        <li>
            <a href="manage_places.php" class="<?= $current_page == 'manage_places.php' ? 'active' : '' ?>">
                <i class="fas fa-building"></i> <span>จัดการสถานที่</span>
            </a>
        </li>
        <li>
            <a href="manage_users.php" class="<?= $current_page == 'manage_users.php' ? 'active' : '' ?>">
                <i class="fas fa-users"></i> <span>จัดการผู้ใช้งาน</span>
            </a>
        </li>
        <li>
            <a href="reports.php" class="<?= $current_page == 'reports.php' ? 'active' : '' ?>">
                <i class="fas fa-file-alt"></i> <span>รายงานสรุป</span>
            </a>
        </li>
    </ul>
    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> <span>ออกจากระบบ</span>
        </a>
    </div>
</nav>
