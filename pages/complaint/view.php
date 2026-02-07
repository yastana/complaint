<style>
    .complaint-card {
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        overflow: hidden;
        border: none;
    }
    
    .complaint-header {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); /* Green Gradient */
        padding: 40px;
        color: white;
        text-align: center;
        position: relative;
    }

    .complaint-header h2 {
        font-weight: 800;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .form-container {
        padding: 40px;
    }

    .form-label {
        font-weight: 600;
        color: #555;
        margin-bottom: 8px;
    }

    .form-control {
        border-radius: 12px;
        padding: 15px;
        border: 2px solid #f1f3f9;
        background-color: #fcfcfd;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: #198754;
        box-shadow: 0 0 0 4px rgba(25, 135, 84, 0.1);
        background-color: #fff;
    }

    .upload-zone {
        border: 2px dashed #e3e6f0;
        border-radius: 15px;
        padding: 30px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        background: #f8f9fc;
    }

    .upload-zone:hover, .upload-zone.dragover {
        border-color: #198754;
        background: #d4edda;
    }

    .btn-submit {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        border: none;
        color: white;
        padding: 15px 40px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        box-shadow: 0 5px 15px rgba(25, 135, 84, 0.3);
        transition: transform 0.3s;
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(25, 135, 84, 0.4);
        color: white;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="pages/complaint/view.js"></script>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card complaint-card">
            <div class="complaint-header">
                <h2><i class="fas fa-bullhorn me-2"></i> แจ้งเรื่องร้องเรียน</h2>
                <p class="mb-0 opacity-75">กรุณากรอกรายละเอียดปัญหาของท่าน เพื่อให้เราดำเนินการแก้ไข</p>
            </div>
            
            <div class="form-container">
                <form id="complaintForm" enctype="multipart/form-data">
                    <input type="hidden" name="fn" value="insert_complaint">
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">ประเภทชำรุด</label>
                            <select name="category_id" class="form-select form-control" required>
                                <option value="" selected disabled>เลือกประเภท...</option>
                                <option value="1">ไฟฟ้า/ประปา</option>
                                <option value="2">ความสะอาด/ขยะ</option>
                                <option value="3">ถนน/ทางเท้า</option>
                                <option value="4">ความปลอดภัย/จราจร</option>
                                <option value="5">อื่นๆ</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label">วันที่เกิดเหตุ</label>
                            <input type="date" name="complaint_date" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">สถานที่เกิดเหตุ</label>
                        <input type="text" name="location" class="form-control" placeholder="ระบุจุดที่เกิดเหตุให้ชัดเจน เช่น หน้าตึก A ชั้น 2" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">หัวข้อเรื่อง</label>
                        <input type="text" name="topic" class="form-control" placeholder="เช่น ท่อน้ำประปาแตก, ไฟทางเดินดับ" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">รายละเอียด</label>
                        <textarea name="detail" class="form-control" rows="5" placeholder="ระบุรายละเอียดเพิ่มเติม..." required></textarea>
                    </div>

                    <div class="mb-5">
                        <label class="form-label">รูปภาพประกอบ (ถ้ามี)</label>
                        <div class="upload-zone" id="uploadZone">
                            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                            <p class="mb-1 fw-bold text-secondary">คลิกเพื่ออัปโหลด หรือลากไฟล์มาวางที่นี่</p>
                            <small class="text-muted">รองรับไฟล์ JPG, PNG, GIF</small>
                            <input type="file" name="image" id="imageInput" class="d-none" accept="image/*">
                        </div>
                        <div id="previewArea" class="mt-3 text-center d-none">
                            <img id="imagePreview" src="" class="rounded shadow-sm" style="max-height: 200px; max-width: 100%;">
                            <button type="button" class="btn btn-sm btn-outline-danger mt-2 d-block mx-auto rounded-pill" onclick="clearImage()">
                                <i class="fas fa-trash me-1"></i> ลบรูปภาพ
                            </button>
                        </div>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-submit w-100">
                            <i class="fas fa-paper-plane me-2"></i> ส่งเรื่องร้องเรียน
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
