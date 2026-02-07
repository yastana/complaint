<?php
session_start();
require_once('../../login/connect.php');

// Check Admin Login (Optional: Add more secure checks)
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit();
}

if (isset($_POST['fn'])) {
    $fn = $_POST['fn'];

    // 1. Get List of Complaints
    if ($fn == 'get_complaint_list') {
        $sql = "SELECT c.*, u.firstname, u.lastname 
                FROM complaints c 
                LEFT JOIN users u ON c.user_id = u.user_id 
                ORDER BY c.created_at DESC";
        $result = $conn->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode(['status' => 'success', 'data' => $data]);
    }

    // 2. Get Statistics for Charts/Cards
    elseif ($fn == 'get_stats') {
        // Count by Status
        $stats = [
            'total' => 0,
            'pending' => 0,   // 1
            'process' => 0,   // 2
            'completed' => 0, // 3
            'cancelled' => 0  // 0
        ];

        $sql = "SELECT status_id, COUNT(*) as count FROM complaints GROUP BY status_id";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            $stats['total'] += $row['count'];
            if ($row['status_id'] == 1) $stats['pending'] = $row['count'];
            elseif ($row['status_id'] == 2) $stats['process'] = $row['count'];
            elseif ($row['status_id'] == 3) $stats['completed'] = $row['count'];
            elseif ($row['status_id'] == 0) $stats['cancelled'] = $row['count'];
        }

        // Monthly Data (Current Year)
        $monthly = array_fill(0, 12, 0); // [0,0,0,...]
        $year = date("Y");
        $sql_month = "SELECT MONTH(complaint_date) as month, COUNT(*) as count 
                      FROM complaints 
                      WHERE YEAR(complaint_date) = '$year' 
                      GROUP BY MONTH(complaint_date)";
        $res_month = $conn->query($sql_month);
        while ($row = $res_month->fetch_assoc()) {
            $monthly[$row['month'] - 1] = $row['count'];
        }

        echo json_encode(['status' => 'success', 'stats' => $stats, 'monthly' => $monthly]);
    }

    // 3. Update Complaint
    elseif ($fn == 'update_complaint') {
        $id = $_POST['complaint_id'];
        $title = $_POST['topic'];
        $location = $_POST['location'];
        $detail = $_POST['detail'];
        $status = $_POST['status'];

        $sql = "UPDATE complaints SET title=?, location=?, description=?, status_id=? WHERE complaint_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssii", $title, $location, $detail, $status, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => $conn->error]);
        }
    }

    // 4. Delete Complaint
    elseif ($fn == 'delete_complaint') {
        $id = $_POST['complaint_id'];
        
        // Optional: Delete image file
        $sql_img = "SELECT image FROM complaints WHERE complaint_id = ?";
        $stmt_img = $conn->prepare($sql_img);
        $stmt_img->bind_param("i", $id);
        $stmt_img->execute();
        $res_img = $stmt_img->get_result();
        if ($row = $res_img->fetch_assoc()) {
            if ($row['image'] && file_exists("../../uploads/" . $row['image'])) {
                unlink("../../uploads/" . $row['image']);
            }
        }

        $sql = "DELETE FROM complaints WHERE complaint_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => $conn->error]);
        }
    }
}
?>
