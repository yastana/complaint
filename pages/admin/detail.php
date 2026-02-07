<style>
    .detail-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        border: none;
        overflow: hidden;
    }
    
    .detail-header {
        background: linear-gradient(135deg, #198754 0%, #11998e 100%);
        padding: 30px;
        color: white;
    }

    .info-group label {
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 5px;
        font-size: 0.9rem;
    }
    
    .info-group p {
        font-size: 1.1rem;
        color: #212529;
        font-weight: 500;
    }

    .log-timeline {
        position: relative;
        padding-left: 30px;
        border-left: 2px solid #e9ecef;
    }
    
    .log-item {
        position: relative;
        margin-bottom: 30px;
    }
    
    .log-item::before {
        content: '';
        position: absolute;
        left: -36px;
        top: 0;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #198754;
        border: 3px solid #fff;
        box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.2);
    }
    
    .log-content {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 10px;
        border-left: 4px solid #FFD700;
    }

    .log-time {
        font-size: 0.85rem;
        color: #adb5bd;
        margin-bottom: 5px;
    }
</style>

<div class="row justify-content-center">
    <!-- Detail Column -->
    <div class="col-lg-8">
        <div class="card detail-card mb-4">
            <div class="detail-header d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1"><i class="fas fa-file-alt me-2"></i> รายละเอียดเรื่องร้องเรียน</h4>
                    <p class="mb-0 opacity-75">ID: <span id="view_id">...</span></p>
                </div>
                <div id="view_status_badge">
                    <!-- Status Badge -->
                </div>
            </div>
            <div class="card-body p-4">
                 
                 <div class="row mb-4">
                     <div class="col-md-6 info-group">
                         <label>ผู้แจ้ง</label>
                         <p id="view_reporter">...</p>
                     </div>
                     <div class="col-md-6 info-group">
                         <label>วันที่แจ้ง</label>
                         <p id="view_date">...</p>
                     </div>
                 </div>

                 <div class="info-group mb-4">
                     <label>หัวข้อเรื่อง</label>
                     <p id="view_topic">...</p>
                 </div>

                 <div class="info-group mb-4">
                     <label>สถานที่เกิดเหตุ</label>
                     <p id="view_location">...</p>
                 </div>

                 <div class="info-group mb-4">
                     <label>รายละเอียด</label>
                     <p id="view_detail" class="text-break">...</p>
                 </div>
                 
                 <div class="mb-4">
                     <label class="fw-bold text-secondary mb-2">รูปภาพประกอบ</label>
                     <div id="view_image_area"></div>
                 </div>

                 <hr class="my-4">

                 <h5 class="fw-bold text-dark mb-4"><i class="fas fa-history me-2 text-warning"></i> ประวัติการดำเนินการ</h5>
                 <div class="log-timeline" id="log_container">
                     <!-- Logs loaded via JS -->
                 </div>

            </div>
            <div class="card-footer bg-white p-4 text-center">
                <a href="?page=admin" class="btn btn-outline-secondary rounded-pill px-4 me-2">
                    <i class="fas fa-arrow-left me-2"></i> ย้อนกลับ
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    // Simple script to load details if ID is in URL, but we will likely load this page via include.
    // For now, let's assume we pass ID via GET or we use JS to load on `admin/view.php` click.
    // Actually, user requested "admin/detail.php".
    // I made this `pages/admin/detail.php`.
    // I need to add JS to fetch data.
    
    $(document).ready(function() {
        const urlParams = new URLSearchParams(window.location.search);
        const id = urlParams.get('id');
        
        if(id) {
            loadComplaintDetail(id);
        }
    });

    function loadComplaintDetail(id) {
        $.ajax({
            type: "post",
            url: "pages/admin/action.php",
            data: { 
                fn: "get_complaint_detail",
                complaint_id: id 
            },
            dataType: "json",
            success: function(res) {
                if(res.status === "success") {
                    let c = res.data;
                    $("#view_id").text(c.complaint_id);
                    $("#view_reporter").text(c.firstname + " " + c.lastname);
                    $("#view_date").text(c.created_at);
                    $("#view_topic").text(c.topic);
                    $("#view_location").text(c.location);
                    $("#view_detail").text(c.detail);
                    
                    // Status Badge
                    let badge = '';
                    if(c.status == 1) badge = '<span class="badge bg-warning text-dark px-3 py-2 rounded-pill">รอรับเรื่อง</span>';
                    else if(c.status == 2) badge = '<span class="badge bg-info text-white px-3 py-2 rounded-pill">กำลังดำเนินการ</span>';
                    else if(c.status == 3) badge = '<span class="badge bg-success px-3 py-2 rounded-pill">ดำเนินการเสร็จสิ้น</span>';
                    else badge = '<span class="badge bg-secondary px-3 py-2 rounded-pill">ยกเลิก</span>';
                    $("#view_status_badge").html(badge);

                    // Image
                    if(c.image) {
                        $("#view_image_area").html(`<img src="uploads/${c.image}" class="img-fluid rounded shadow-sm" style="max-height: 400px;">`);
                    } else {
                        $("#view_image_area").html('<p class="text-muted small">ไม่มีรูปภาพประกอบ</p>');
                    }

                    // Logs
                    let logHtml = "";
                    if(res.logs && res.logs.length > 0) {
                        res.logs.forEach(log => {
                            let oldS = getStatusText(log.old_status);
                            let newS = getStatusText(log.new_status);
                            
                            logHtml += `
                                <div class="log-item">
                                    <div class="log-time"><i class="far fa-clock me-1"></i> ${log.changed_at}</div>
                                    <div class="log-content">
                                        <strong>${log.admin_name || 'Admin'}</strong> เปลี่ยนสถานะจาก 
                                        <span class="text-muted">${oldS}</span> เป็น 
                                        <span class="text-success fw-bold">${newS}</span>
                                    </div>
                                </div>
                            `;
                        });
                    } else {
                        logHtml = '<p class="text-muted">ไม่พบประวัติการดำเนินการ</p>';
                    }
                    $("#log_container").html(logHtml);
                }
            }
        });
    }

    function getStatusText(s) {
        if(s==1) return "รอรับเรื่อง";
        if(s==2) return "กำลังดำเนินการ";
        if(s==3) return "เสร็จสิ้น";
        return "ยกเลิก";
    }
</script>
