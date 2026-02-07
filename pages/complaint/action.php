<?php

    include('../../php/config.php');

    $fn = $_POST['fn'] ?? "";
    switch ($fn) {
        case "insert_complaint":
            insert_complaint($conn);
            break;
        default:
            echo json_encode(["status" => "error", "message" => "Invalid function"]);
            break;
    }

    function insert_complaint($conn) {
        // Validate inputs
        if (empty($_POST['topic']) || empty($_POST['detail'])) {
            echo json_encode(["status" => "error", "message" => "กรุณากรอกหัวข้อและรายละเอียด"]);
            return;
        }
        $title = $_POST['topic']; 
        $description = $_POST['detail']; 
        $category_id = $_POST['category_id'] ?? 1; // Default to 1 if missing
        $status_id = 1; // 1 = Pending
        $location = $_POST['location'] ?? "-";
        $complaint_date = $_POST['complaint_date'] ?? date('Y-m-d');
        
        // Handle Image Upload
        $imageName = ""; // Default empty if no image
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['image']['name'];
            $filetype = pathinfo($filename, PATHINFO_EXTENSION);
            
            if (in_array(strtolower($filetype), $allowed)) {
                $newName = uniqid() . "." . $filetype;
                $target = "../../uploads/" . $newName; 
                
                if (!file_exists("../../uploads")) {
                    mkdir("../../uploads", 0777, true);
                }

                if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $imageName = $newName;
                } else {
                    echo json_encode(["status" => "error", "message" => "อัปโหลดรูปภาพไม่สำเร็จ"]);
                    return;
                }
            } else {
                echo json_encode(["status" => "error", "message" => "รองรับเฉพาะไฟล์รูปภาพ (JPG, PNG, GIF)"]);
                return;
            }
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $user_id = $_SESSION['user_id'] ?? 0;

        if ($user_id == 0) {
            echo json_encode(["status" => "error", "message" => "Session expired or invalid user. Please login again."]);
            return;
        }

        // Updated SQL to include all fields
        $sql = "INSERT INTO complaints (user_id, category_id, status_id, title, description, location, complaint_date, image)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            echo json_encode([
                "status" => "error",
                "message" => "Prepare failed: " . $conn->error
            ]);
            return;
        }

        // Types: i (int), i (int), i (int), s (string), s (string), s (string), s (string), s (string)
        $stmt->bind_param("iiisssss", $user_id, $category_id, $status_id, $title, $description, $location, $complaint_date, $imageName);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error", "message" => "บันทึกข้อมูลไม่สำเร็จ: " . $conn->error]);
        }
    }
?>
