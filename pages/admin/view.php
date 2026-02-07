<style>
    .dashboard-container {
        padding: 20px 0;
    }
    .summary-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08); /* Smoother shadow */
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        overflow: hidden;
        margin-bottom: 20px;
        position: relative;
    }
    .summary-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }
    
    /* Green & Gold Gradients for Cards */
    .bg-gradient-total {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); /* Green */
    }
    .bg-gradient-pending {
        background: linear-gradient(135deg, #FFD700 0%, #FDB931 100%); /* Gold */
        color: #fff; /* Ensure text is white */
    }
    .bg-gradient-process {
        background: linear-gradient(135deg, #0dcaf0 0%, #0099cc 100%); /* Cyan/Info */
    }
    .bg-gradient-completed {
        background: linear-gradient(135deg, #198754 0%, #0f5132 100%); /* Darker Green */
    }

    .card-icon-bg {
        position: absolute;
        right: -10px;
        bottom: -10px;
        font-size: 6rem;
        opacity: 0.15;
        transform: rotate(-15deg);
        filter: drop-shadow(2px 4px 6px rgba(0,0,0,0.1));
    }
    
    .chart-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        height: 100%;
        border: 1px solid rgba(0,0,0,0.02);
    }
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        border-bottom: 1px solid #f0f0f0;
        padding-bottom: 15px;
    }
    .chart-title {
        font-weight: 800;
        color: #198754; /* Green Title */
        margin: 0;
        font-size: 1.25rem;
        letter-spacing: -0.5px;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="pages/admin/view.js"></script>

<script>
    // Redirect to new Admin Dashboard
    window.location.href = "admin/dashboard.php";
</script>

<div class="dashboard-container">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold text-dark"><i class="fas fa-chart-pie me-2 text-success"></i> สรุปภาพรวมรายงาน</h2>
            <p class="text-muted">สถิติและข้อมูลการร้องเรียนประจำเดือน</p>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-4">
        <!-- Total -->
        <div class="col-xl-3 col-md-6">
            <div class="card summary-card bg-gradient-total text-white h-100">
                <div class="card-body position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-uppercase fw-bold opacity-75">เรื่องร้องเรียนทั้งหมด</div>
                            <div class="h1 fw-bold mb-0" id="stat_total">...</div>
                        </div>
                        <i class="fas fa-calendar-check fa-2x opacity-50"></i>
                    </div>
                    <i class="fas fa-folder-open card-icon-bg"></i>
                </div>
            </div>
        </div>
        <!-- Pending -->
        <div class="col-xl-3 col-md-6">
            <div class="card summary-card bg-gradient-pending text-white h-100">
                <div class="card-body position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-uppercase fw-bold opacity-75">รอการตรวจสอบ</div>
                            <div class="h1 fw-bold mb-0" id="stat_pending">...</div>
                        </div>
                        <i class="fas fa-clock fa-2x opacity-50"></i>
                    </div>
                    <i class="fas fa-hourglass-half card-icon-bg"></i>
                </div>
            </div>
        </div>
        <!-- Processing -->
        <div class="col-xl-3 col-md-6">
            <div class="card summary-card bg-gradient-process text-white h-100">
                <div class="card-body position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-uppercase fw-bold opacity-75">กำลังดำเนินการ</div>
                            <div class="h1 fw-bold mb-0" id="stat_process">...</div>
                        </div>
                        <i class="fas fa-tools fa-2x opacity-50"></i>
                    </div>
                    <i class="fas fa-cogs card-icon-bg"></i>
                </div>
            </div>
        </div>
        <!-- Completed -->
        <div class="col-xl-3 col-md-6">
            <div class="card summary-card bg-gradient-completed text-white h-100">
                <div class="card-body position-relative">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small text-uppercase fw-bold opacity-75">แก้ไขเสร็จสิ้น</div>
                            <div class="h1 fw-bold mb-0" id="stat_completed">...</div>
                        </div>
                        <i class="fas fa-check-circle fa-2x opacity-50"></i>
                    </div>
                    <i class="fas fa-flag-checkered card-icon-bg"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <!-- Monthly Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="chart-card">
                <div class="chart-header">
                    <h5 class="chart-title">สถิติการร้องเรียนรายเดือน (ปี 2024)</h5>
                    <button class="btn btn-sm btn-light rounded-circle shadow-sm" onclick="loadCharts()"><i class="fas fa-sync-alt"></i></button>
                </div>
                <div class="chart-area" style="height: 350px;">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Status Pie Chart -->
        <div class="col-xl-4 col-lg-5">
            <div class="chart-card">
                <div class="chart-header">
                    <h5 class="chart-title">สัดส่วนสถานะการดำเนินงาน</h5>
                </div>
                <div class="chart-area" style="height: 350px; position: relative;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

   
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Manage Complaint Modal -->
<div class="modal fade" id="manageComplaintModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); border-radius: 20px 20px 0 0;">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i> จัดการข้อมูลร้องเรียน</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form id="manageComplaintForm">
                    <input type="hidden" id="edit_complaint_id">
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">หัวข้อเรื่อง</label>
                        <input type="text" class="form-control" id="edit_topic" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">สถานที่เกิดเหตุ</label>
                        <input type="text" class="form-control" id="edit_location" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">รายละเอียด</label>
                        <textarea class="form-control" id="edit_detail" rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary">สถานะการดำเนินงาน</label>
                        <select class="form-select" id="edit_status" required>
                            <option value="1">รอการตรวจสอบ (Pending)</option>
                            <option value="2">กำลังดำเนินการ (In Progress)</option>
                            <option value="3">แก้ไขเสร็จสิ้น (Completed)</option>
                            <option value="0">ยกเลิก (Cancelled)</option>
                        </select>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success rounded-pill py-2 fw-bold" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); border: none;">
                            <i class="fas fa-save me-2"></i> บันทึกข้อมูล
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
