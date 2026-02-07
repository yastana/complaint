$(document).ready(function () {

    // File Upload UI Logic
    const uploadZone = document.getElementById('uploadZone');
    const imageInput = document.getElementById('imageInput');
    const previewArea = document.getElementById('previewArea');
    const imagePreview = document.getElementById('imagePreview');

    if (uploadZone) {
        uploadZone.addEventListener('click', () => imageInput.click());

        uploadZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadZone.classList.add('dragover');
        });

        uploadZone.addEventListener('dragleave', () => {
            uploadZone.classList.remove('dragover');
        });

        uploadZone.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadZone.classList.remove('dragover');
            if (e.dataTransfer.files.length) {
                imageInput.files = e.dataTransfer.files;
                showPreview(imageInput.files[0]);
            }
        });

        imageInput.addEventListener('change', () => {
            if (imageInput.files.length) {
                showPreview(imageInput.files[0]);
            }
        });
    }

    // Form Submission
    $("#complaintForm").on("submit", function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        Swal.fire({
            title: 'กำลังบันทึกข้อมูล...',
            text: 'กรุณารอสักครู่',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        $.ajax({
            type: "POST",
            url: "pages/complaint/action.php",
            data: formData,
            contentType: false,
            processData: false,
            dataType: "json",
            success: function (res) {
                if (res.status === "success") {
                    Swal.fire({
                        icon: 'success',
                        title: 'ส่งเรื่องร้องเรียนสำเร็จ!',
                        text: 'เราได้รับเรื่องของคุณแล้ว และจะรีบดำเนินการตรวจสอบ',
                        confirmButtonText: 'ตกลง',
                        confirmButtonColor: '#f5576c'
                    }).then(() => {
                        window.location.href = "?page=report"; // Redirect to tracking page
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'เกิดข้อผิดพลาด',
                        text: res.message
                    });
                }
            },
            error: function (xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'System Error',
                    text: 'Connection Failed: ' + error
                });
            }
        });
    });
});

function showPreview(file) {
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            $("#imagePreview").attr("src", e.target.result);
            $("#uploadZone").addClass("d-none");
            $("#previewArea").removeClass("d-none");
        }
        reader.readAsDataURL(file);
    }
}

function clearImage() {
    $("#imageInput").val("");
    $("#uploadZone").removeClass("d-none");
    $("#previewArea").addClass("d-none");
}
