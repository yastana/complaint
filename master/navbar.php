<style>
    .navbar-custom {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        box-shadow: 0 4px 12px rgba(25, 135, 84, 0.15);
    }
    .navbar-brand img {
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
    }
    .nav-link.active {
        color: #FFD700 !important; /* Gold for active link */
        font-weight: 700;
        position: relative;
    }
    .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: 5px;
        left: 0;
        width: 100%;
        height: 2px;
        background-color: #FFD700;
        border-radius: 2px;
    }
</style>

<nav class="navbar navbar-expand-sm navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="javascript:void(0)">
            <!-- โลโก้ -->
            <img src="image/logo.png" height="40px">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mynavbar">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page == 'home') ? 'active' : '';?>" href="?page=home"><i class="fas fa-home me-1"></i> หน้าหลัก</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page == 'user') ? 'active' : '';?>" href="?page=user"><i class="fas fa-users me-1"></i> ผู้ร้องเรียน</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page == 'complaint') ? 'active' : '';?>" href="?page=complaint"><i class="fas fa-bullhorn me-1"></i> แจ้งเรื่องร้องเรียน</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($page == 'report') ? 'active' : '';?>" href="?page=report"><i class="fas fa-file-alt me-1"></i> รายงานและติดตาม</a>
                </li>
                <?php if(isset($_SESSION['admin_id']) || (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin')): ?>
                <li class="nav-item">
                    <a class="nav-link" href="admin/dashboard.php" target="_blank"><i class="fas fa-shield-alt me-1"></i> ระบบหลังบ้าน (Dashboard)</a>
                </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a href="login/logout.php" class="btn btn-outline-light rounded-pill px-4 shadow-sm" style="transition: all 0.3s; border: 2px solid rgba(255,255,255,0.8);">
                        <i class="fas fa-sign-out-alt me-2"></i> ออกจากระบบ
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>