$(document).ready(function () {
    select_complaint();
});

function select_complaint() {
    $("#tbody_report").html('<tr><td colspan="6" class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x text-muted"></i></td></tr>');

    $.ajax({
        type: "post",
        url: "pages/report/action.php",
        data: { fn: "select_complaint" },
        dataType: "json",
        success: function (response) {
            if (response.status === "success") {
                let html = "";
                let index = 1;

                if (response.data.length === 0) {
                    $("#tbody_report").html('<tr><td colspan="6" class="text-center text-muted py-4">ไม่พบข้อมูลรายงาน</td></tr>');
                    return;
                }

                $.each(response.data, function (i, item) {
                    // Logic to determine status badge
                    let statusBadge = '<span class="status-badge status-pending">รอตรวจสอบ</span>';
                    // Adjust based on your actual status values
                    if (item.status_id == 1) statusBadge = '<span class="status-badge status-pending">รอตรวจสอบ</span>';
                    else if (item.status_id == 2) statusBadge = '<span class="status-badge status-progress">กำลังดำเนินการ</span>';
                    else if (item.status_id == 3) statusBadge = '<span class="status-badge status-completed">เสร็จสิ้น</span>';

                    // Image handling - Note: New schema didn't explicit image col, keeping check just in case or using placeholder
                    let img = item.image ? `<img src="uploads/${item.image}" class="rounded shadow-sm" style="width: 80px; height: 60px; object-fit: cover; cursor: pointer;" onclick="viewImage('${item.image}')">` : '<span class="text-muted"><i class="fas fa-image-slash"></i> ไม่มีรูป</span>';

                    html += `
                        <tr>
                            <td class="text-center fw-bold text-muted">${index++}</td>
                            <td>${img}</td>
                            <td class="fw-bold text-dark">${item.title || 'ไม่ระบุหัวข้อ'}</td>
                            <td class="text-secondary"><small>${item.description || '-'}</small></td>
                            <td class="text-center">${statusBadge}</td>
                            <td class="text-center text-muted small"><i class="far fa-clock me-1"></i> ${item.created_at || '-'}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="showTracking('${item.title}', ${item.status_id}, '${item.created_at}')">
                                    <i class="fas fa-search-location"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
                $("#tbody_report").html(html);
            } else {
                $("#tbody_report").html(`<tr><td colspan="7" class="text-center text-danger py-3">${response.message}</td></tr>`);
            }
        },
        error: function (xhr, status, error) {
            $("#tbody_report").html(`<tr><td colspan="7" class="text-center text-danger py-3">Connection Error: ${error}</td></tr>`);
        }
    });
}

function viewImage(imgSrc) {
    Swal.fire({
        imageUrl: `uploads/${imgSrc}`,
        imageAlt: 'Report Image',
        showConfirmButton: false,
        background: 'transparent',
        backdrop: 'rgba(0,0,0,0.8)'
    });
}

function showTracking(topic, status, date) {
    // Generate simulated timeline based on status
    // Status 1: Received
    // Status 2: Processing
    // Status 3: Completed

    let steps = [
        { status: 1, title: 'รับเรื่องร้องเรียน', desc: 'ระบบได้รับเรื่องร้องเรียนเรียบร้อยแล้ว' },
        { status: 2, title: 'ส่งต่อเจ้าหน้าที่', desc: 'เจ้าหน้าที่กำลังตรวจสอบและดำเนินการ' },
        { status: 3, title: 'ดำเนินการเสร็จสิ้น', desc: 'การดำเนินการแก้ไขปัญหาเสร็จสมบูรณ์' }
    ];

    let html = '';
    let currentFound = false;

    steps.forEach(step => {
        let activeClass = '';
        if (status >= step.status) {
            activeClass = 'active';
        }

        let dateDisplay = (status >= step.status && step.status == 1) ? date : '';
        // Simulate dates for other steps if active? For now, just show date on first step.

        html += `
            <div class="timeline-item ${activeClass}">
                <div class="timeline-date">${dateDisplay}</div>
                <div class="timeline-content">
                    <h6 class="fw-bold mb-1">${step.title}</h6>
                    <p class="text-muted small mb-0">${step.desc}</p>
                </div>
            </div>
        `;
    });

    $("#timeline_content").html(html);
    $("#trackingModal").modal("show");
}
