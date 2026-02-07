<?php
    include('../../php/config.php');

    $fn = $_POST['fn'] ?? "";

    switch ($fn) {
        case "select_complaint": select_complaint($conn); break;
        // Add other cases like delete/update if needed later
        default:
            echo json_encode(["status" => "error", "message" => "Invalid function"]);
        break;
    }

    $conn->close();

    function select_complaint($conn) {
        session_start();
        $user_id = $_SESSION['user_id'] ?? 0;

        // If user is admin (role check), maybe show all? 
        // For now, let's strictly follow "what WE filled" -> show own complaints.
        // Or if you want to show all for testing if user_id is missing:
        
        if ($user_id != 0) {
            $sql = "SELECT * FROM complaints WHERE user_id = ? ORDER BY created_at DESC";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            // Fallback for guests or testing (or empty result)
             $sql = "SELECT * FROM complaints ORDER BY created_at DESC";
             $result = $conn->query($sql);
        }

        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        echo json_encode(["status" => "success", "data" => $data]);
    }
?>
