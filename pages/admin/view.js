let complaintsData = [];

$(document).ready(function () {
    loadCharts();
    loadComplaintList();
    setInterval(loadComplaintList, 5000); // Auto update every 5 seconds

    // Handle Edit/Manage Submit
    $("#manageComplaintForm").submit(function (e) {
        e.preventDefault();

        $.ajax({
            type: "post",
            url: "pages/admin/action.php",
            data: {
                fn: "update_complaint",
                complaint_id: $("#edit_complaint_id").val(),
                topic: $("#edit_topic").val(),
                location: $("#edit_location").val(),
                detail: $("#edit_detail").val(),
                status: $("#edit_status").val()
            },
            dataType: "json",
            success: function (res) {
                if (res.status === "success") {
                    Swal.fire({
                        icon: 'success',
                        title: 'บันทึกสำเร็จ',
                        text: 'ข้อมูลถูกอัปเดตเรียบร้อยแล้ว',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    $("#manageComplaintModal").modal("hide");
                    loadComplaintList(); // Reload table
                    loadCharts(); // Reload stats
                } else {
                    Swal.fire('Error', res.message, 'error');
                }
            }
        });
    });
});

// ... (Existing Charts Logic) ...

function loadComplaintList() {
    $.ajax({
        type: "post",
        url: "pages/admin/action.php",
        data: { fn: "get_complaint_list" },
        dataType: "json",
        success: function (res) {
            if (res.status === "success") {
                complaintsData = res.data; // Store for edit
                let html = "";
                res.data.forEach((item, index) => {
                    let statusBadge = "";
                    if (item.status_id == 1) statusBadge = '<span class="badge rounded-pill bg-warning text-dark">รอตรวจสอบ</span>';
                    else if (item.status_id == 2) statusBadge = '<span class="badge rounded-pill bg-info text-white">กำลังดำเนินการ</span>';
                    else if (item.status_id == 3) statusBadge = '<span class="badge rounded-pill bg-success">เสร็จสิ้น</span>';
                    else statusBadge = '<span class="badge rounded-pill bg-secondary">ยกเลิก</span>';

                    let imgShow = item.image ? `<img src="uploads/${item.image}" class="rounded" width="50" height="50" style="object-fit:cover; cursor:pointer;" onclick="window.open(this.src)">` : '<span class="text-muted small">ไม่มีรูป</span>';

                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${imgShow}</td>
                            <td><div class="fw-bold text-dark">${item.title}</div></td>
                            <td>${item.firstname} ${item.lastname}</td>
                            <td>${item.complaint_date}</td>
                            <td class="text-center">${statusBadge}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-light text-primary shadow-sm rounded-circle me-1" onclick="openManageModal(${index})" title="แก้ไข/จัดการ">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-light text-danger shadow-sm rounded-circle" onclick="deleteComplaint(${item.complaint_id})" title="ลบข้อมูล">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });

                if (html === "") html = '<tr><td colspan="7" class="text-center py-4 text-muted">ไม่พบข้อมูล</td></tr>';
                $("#complaintTableBody").html(html);
            }
        }
    });
}

function openManageModal(index) {
    let item = complaintsData[index];
    $("#edit_complaint_id").val(item.complaint_id);
    $("#edit_topic").val(item.title);
    $("#edit_location").val(item.location);
    $("#edit_detail").val(item.description);
    $("#edit_status").val(item.status_id);

    var myModal = new bootstrap.Modal(document.getElementById('manageComplaintModal'));
    myModal.show();
}

function deleteComplaint(id) {
    Swal.fire({
        title: 'ยืนยันการลบ?',
        text: "คุณต้องการลบข้อมูลเรื่องร้องเรียนนี้ใช่หรือไม่? การกระทำนี้ไม่สามารถย้อนกลับได้",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'ลบข้อมูล',
        cancelButtonText: 'ยกเลิก'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: "post",
                url: "pages/admin/action.php",
                data: {
                    fn: "delete_complaint",
                    complaint_id: id
                },
                dataType: "json",
                success: function (res) {
                    if (res.status === "success") {
                        Swal.fire(
                            'ลบสำเร็จ!',
                            'ข้อมูลถูกลบเรียบร้อยแล้ว.',
                            'success'
                        );
                        loadComplaintList();
                        loadCharts();
                    } else {
                        Swal.fire('Error', res.message, 'error');
                    }
                }
            });
        }
    });
}

function loadCharts() {
    $.ajax({
        type: "post",
        url: "pages/admin/action.php",
        data: { fn: "get_stats" },
        dataType: "json",
        success: function (res) {
            if (res.status === "success") {
                // Update Cards
                animateValue("stat_total", 0, res.stats.total || 0, 1000);
                animateValue("stat_pending", 0, res.stats.pending || 0, 1000);
                animateValue("stat_process", 0, res.stats.process || 0, 1000);
                animateValue("stat_completed", 0, res.stats.completed || 0, 1000);

                // Render Charts
                initMonthlyChart(res.monthly);
                initStatusChart(res.stats);
            }
        }
    });
}

function animateValue(id, start, end, duration) {
    let obj = document.getElementById(id);
    if (!obj) return;
    let range = end - start;
    let minTimer = 50;
    let stepTime = Math.abs(Math.floor(duration / range));
    stepTime = Math.max(stepTime, minTimer);
    let startTime = new Date().getTime();
    let endTime = startTime + duration;
    let timer;

    function run() {
        let now = new Date().getTime();
        let remaining = Math.max((endTime - now) / duration, 0);
        let value = Math.round(end - (remaining * range));
        obj.innerHTML = value;
        if (value == end) {
            clearInterval(timer);
        }
    }

    timer = setInterval(run, stepTime);
    run();
}

function initMonthlyChart(data) {
    const ctx = document.getElementById('monthlyChart').getContext('2d');

    // Destroy existing if any
    if (Chart.getChart("monthlyChart")) {
        Chart.getChart("monthlyChart").destroy();
    }

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'],
            datasets: [{
                label: 'จำนวนเรื่องร้องเรียน',
                data: data, // Array of 12 numbers
                backgroundColor: '#198754', // Green for chart
                borderRadius: 5,
                barPercentage: 0.6
            }]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [2, 2] } },
                x: { grid: { display: false } }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
}

function initStatusChart(stats) {
    const ctx = document.getElementById('statusChart').getContext('2d');

    if (Chart.getChart("statusChart")) {
        Chart.getChart("statusChart").destroy();
    }

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['รอตรวจสอบ', 'กำลังดำเนินการ', 'เสร็จสิ้น'],
            datasets: [{
                data: [stats.pending, stats.process, stats.completed],
                backgroundColor: ['#FFD700', '#0dcaf0', '#198754'], // Gold, Info, Green
                hoverOffset: 4
            }]
        },
        options: {
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
}