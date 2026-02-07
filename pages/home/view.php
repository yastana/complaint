<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "complaint");
$conn->set_charset("utf8");

// Initial Counts
$count_users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'] ?? 0;
$count_complaints = $conn->query("SELECT COUNT(*) as total FROM complaints")->fetch_assoc()['total'] ?? 0;
$count_pending = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE status_id = 1")->fetch_assoc()['total'] ?? 0;
$count_completed = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE status_id = 3")->fetch_assoc()['total'] ?? 0;
$count_processing = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE status_id = 2")->fetch_assoc()['total'] ?? 0;

// Fetch Recent Complaints
$recent_complaints = $conn->query("SELECT * FROM complaints ORDER BY created_at DESC LIMIT 5");

// Fetch Data for Chart
$chart_sql = "SELECT status_id, COUNT(*) as count FROM complaints GROUP BY status_id";
$chart_result = $conn->query($chart_sql);
$chart_data = [0, 0, 0, 0]; // Index 0 unused, 1=Pending, 2=In Progress, 3=Done
while($row = $chart_result->fetch_assoc()) {
    $sid = $row['status_id'];
    $chart_data[$sid] = $row['count'];
}

?>

<style>
    :root {
        /* Green & Gold Theme */
        --color-primary: #198754;  /* Green */
        --color-secondary: #1a1a1a;
        --color-success: #198754;
        --color-info: #0dcaf0;
        --color-warning: #FFD700; /* Gold */
        --color-danger: #dc3545;
        --bg-light: #f8f9fc;
        --card-radius: 20px;
        --gold-accent: #D4AF37;
    }

    body {
        font-family: 'Sarabun', sans-serif;
     /*   background-color: var(--bg-light); */
    }

    /* Hero Section */
    .hero-banner {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); /* Green Gradient */
        border-radius: var(--card-radius);
        padding: 40px;
        color: white;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(25, 135, 84, 0.25);
    }
    .hero-banner::after {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 300px;
        height: 300px;
        background: linear-gradient(45deg, #FFD700, #FDB931);
        opacity: 0.15;
        border-radius: 50%;
    }
    .hero-content h2 {
        font-weight: 700;
        margin-bottom: 10px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .hero-content p {
        font-size: 1.1rem;
        opacity: 0.9;
        max-width: 600px;
    }

    /* Stat Cards Redesigned */
    .metric-card {
        background: #fff;
        border-radius: var(--card-radius);
        padding: 25px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        box-shadow: 0 5px 20px rgba(0,0,0,0.03);
        border: 1px solid rgba(0,0,0,0.02);
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .metric-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08);
    }

    .metric-info h3 {
        font-size: 2.2rem;
        font-weight: 800;
        margin: 0;
        background: -webkit-linear-gradient(45deg, #333, #666);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .metric-info p {
        color: #858796;
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 0;
        letter-spacing: 0.5px;
    }

    .metric-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        opacity: 0.9;
    }

    /* Colors */
    .border-l-primary { border-left: 4px solid var(--color-primary); }
    .text-primary-custom { color: var(--color-primary); }
    .bg-icon-primary { background: rgba(25, 135, 84, 0.1); color: var(--color-primary); }

    .border-l-success { border-left: 4px solid #D4AF37; } /* Gold Accent for Completed */
    .bg-icon-success { background: rgba(212, 175, 55, 0.1); color: #D4AF37; }

    .border-l-warning { border-left: 4px solid #ffc107; }
    .bg-icon-warning { background: rgba(255, 193, 7, 0.1); color: #ffc107; }

    .border-l-info { border-left: 4px solid var(--color-info); }
    .bg-icon-info { background: rgba(13, 202, 240, 0.1); color: var(--color-info); }


    /* Content Sections */
    .content-box {
        background: #fff;
        border-radius: var(--card-radius);
        box-shadow: 0 5px 20px rgba(0,0,0,0.03);
        padding: 25px;
        height: 100%;
        border: 1px solid rgba(0,0,0,0.02);
    }
    .content-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .content-title {
        font-weight: 700;
        font-size: 1.2rem;
        color: var(--color-primary); /* Green Title */
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Table Styling */
    .custom-table th {
        background-color: #f8f9fc;
        color: #858796;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        border: none;
        padding: 12px 15px;
    }
    .custom-table td {
        vertical-align: middle;
        padding: 15px;
        border-bottom: 1px solid #f1f3f9;
        font-size: 0.95rem;
        color: #5a5c69;
    }
    .custom-table tr:hover {
        background-color: #fcfcfd;
    }
    .table-responsive::-webkit-scrollbar {
        height: 6px;
    }
    .table-responsive::-webkit-scrollbar-thumb {
        background: #ddd;
        border-radius: 10px;
    }

    /* Badges */
    .badge-pill {
        padding: 6px 15px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .badge-waiting { background-color: #fff3cd; color: #856404; }
    .badge-doing { background-color: #cce5ff; color: #004085; }
    .badge-done { background-color: #d1e7dd; color: #0f5132; } /* Green Badge */

</style>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="row">
    <div class="col-12">
        <div class="hero-banner">
            <div class="hero-content">
                <h2><i class="fas fa-bullhorn me-2"></i> ระบบจัดการเรื่องร้องเรียน</h2>
                <p>ยินดีต้อนรับเข้าสู่ระบบบริหารจัดการข้อมูล ยกระดับคุณภาพชีวิตในหมู่บ้านของเรา</p>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <!-- User Count -->
    <div class="col-xl-3 col-md-6">
        <div class="metric-card border-l-primary">
            <div class="metric-info">
                <p>ผู้ใช้งาน</p>
                <h3 class="counter" data-target="<?php echo $count_users; ?>">0</h3>
            </div>
            <div class="metric-icon bg-icon-primary">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <!-- Total Complaints -->
    <div class="col-xl-3 col-md-6">
        <div class="metric-card border-l-info">
            <div class="metric-info">
                <p>เรื่องทั้งหมด</p>
                <h3 class="counter" data-target="<?php echo $count_complaints; ?>">0</h3>
            </div>
            <div class="metric-icon bg-icon-info">
                <i class="fas fa-file-alt"></i>
            </div>
        </div>
    </div>

    <!-- Processing -->
    <div class="col-xl-3 col-md-6">
        <div class="metric-card border-l-warning">
            <div class="metric-info">
                <p>กำลังดำเนินการ</p>
                <h3 class="counter" data-target="<?php echo $count_processing; ?>">0</h3>
            </div>
            <div class="metric-icon bg-icon-warning">
                <i class="fas fa-tools"></i>
            </div>
        </div>
    </div>

    <!-- Completed -->
    <div class="col-xl-3 col-md-6">
        <div class="metric-card border-l-success">
            <div class="metric-info">
                <p>เสร็จสิ้น</p>
                <h3 class="counter" data-target="<?php echo $count_completed; ?>">0</h3>
            </div>
            <div class="metric-icon bg-icon-success">
                <i class="fas fa-check-double"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Area -->
<div class="row g-4">
    <!-- Recent Complaints Table -->
    <div class="col-lg-8">
        <div class="content-box">
            <div class="content-header">
                <div class="content-title">
                    <i class="fas fa-list-ul"></i> การแจ้งเตือนล่าสุด
                </div>
                <a href="?page=report" class="btn btn-sm btn-outline-success rounded-pill px-4 fw-bold">ดูทั้งหมด</a>
            </div>
            <div class="table-responsive">
                <table class="table custom-table mb-0">
                    <thead>
                        <tr>
                            <th>หัวข้อเรื่อง</th>
                            <th>วันที่แจ้ง</th>
                            <th>สถานะ</th>
                        </tr>
                    </thead>
                    <tbody>
                         <?php if($recent_complaints->num_rows > 0): ?>
                            <?php while($row = $recent_complaints->fetch_assoc()): ?>
                                <?php 
                                    $badge = '<span class="badge badge-pill bg-secondary">Unknown</span>';
                                    if($row['status_id'] == 1) $badge = '<span class="badge badge-pill badge-waiting">รอตรวจสอบ</span>';
                                    else if($row['status_id'] == 2) $badge = '<span class="badge badge-pill badge-doing">กำลังดำเนินการ</span>';
                                    else if($row['status_id'] == 3) $badge = '<span class="badge badge-pill badge-done">เสร็จสิ้น</span>';
                                ?>
                            <tr>
                                <td class="fw-bold"><?php echo htmlspecialchars($row['title']); ?></td>
                                <td class="text-muted"><i class="far fa-clock me-1"></i> <?php echo date("d/m/Y", strtotime($row['created_at'])); ?></td>
                                <td><?php echo $badge; ?></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center py-4 text-muted">ยังไม่มีข้อมูลการร้องเรียน</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="col-lg-4">
        <div class="content-box">
            <div class="content-header">
                <div class="content-title">
                    <i class="fas fa-chart-pie"></i> ภาพรวมสถานะ
                </div>
            </div>
            <div class="d-flex justify-content-center align-items-center" style="height: 300px;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Counter Animation
    const counters = document.querySelectorAll('.counter');
    counters.forEach(counter => {
        counter.innerText = '0';
        const updateCounter = () => {
            const target = +counter.getAttribute('data-target');
            const c = +counter.innerText;
            const increment = target / 50; 

            if(c < target) {
                counter.innerText = `${Math.ceil(c + increment)}`;
                setTimeout(updateCounter, 20);
            } else {
                counter.innerText = target;
            }
        };
        updateCounter();
    });

    // 2. Chart.js Config
    const ctx = document.getElementById('statusChart').getContext('2d');
    const myChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['รอตรวจสอบ', 'กำลังดำเนินการ', 'เสร็จสิ้น'],
            datasets: [{
                label: 'จำนวนเรื่อง',
                data: [
                    <?php echo $chart_data[1] ?? 0; ?>, 
                    <?php echo $chart_data[2] ?? 0; ?>, 
                    <?php echo $chart_data[3] ?? 0; ?>
                ],
                backgroundColor: [
                    '#FFD700', // Gold for Pending
                    '#0dcaf0', // Blue/Cyan for Progress
                    '#198754'  // Green for Completed
                ],
                borderWidth: 5,
                borderColor: '#ffffff',
                hoverOffset: 10
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        font: { family: 'Sarabun' }
                    }
                }
            },
            cutout: '75%',
            animation: {
                animateScale: true,
                animateRotate: true
            }
        }
    });
</script>
