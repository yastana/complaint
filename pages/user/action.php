<?php

    include('../../php/config.php');

    $fn = $_POST['fn'] ?? "";

    switch ($fn) {

        case "select_user": select_user($conn); break;
        case "insert_user": insert_user($conn); break;
        case "update_user": update_user($conn); break;
        case "get_user":    get_user($conn);    break;
        case "delete_user": delete_user($conn); break;

        default:
            echo json_encode([
                "status" => "error",
                "message" => "Invalid function"
            ]);
        break;
    }

    $conn->close();

    //================ ฟังก์ชันดึงข้อมูล ===========================

    function select_user($conn) {

        $sql = "SELECT * FROM users ORDER BY user_id DESC";
        $result = $conn->query($sql);

        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }

        echo json_encode([
            "status" => "success",
            "data" => $users
        ]);
    }

    //================== ฟังก์ชันเพิ่มข้อมูล ===========================

    function insert_user($conn) {
        //บันทึกข้อมูล
        $sql = "INSERT INTO users (username, password, fullname, email, phone, role)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssss",
            $_POST['username'],
            $_POST['password'],
            $_POST['fullname'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['role']
        );

        $stmt->execute();

        echo json_encode(["status" => "success"]);
    }

    //=================== ฟังก์ชันแก้ไขข้อมูล ==========================

    function update_user($conn) {
        $sql = "UPDATE users
                SET username=?, password=?, fullname=?, email=?, phone=?, role=?
                WHERE user_id=?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssssssi",
            $_POST['username'],
            $_POST['password'],
            $_POST['fullname'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['role'],
            $_POST['user_id']
        );

        $stmt->execute();

        echo json_encode(["status" => "success"]);
    }

    //================== ฟังก์ชันดึง user มาแก้ไข ==================
    function get_user($conn) {
        $sql = "SELECT * FROM users WHERE user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $_POST['user_id']);
        $stmt->execute();

        $result = $stmt->get_result();
        echo json_encode([
            "status" => "success",
            "data" => $result->fetch_assoc()
        ]);
    }

    //=================== ฟังก์ชันลบข้อมูล =============================

    function delete_user($conn) {
        $sql = "DELETE FROM users WHERE user_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $_POST['user_id']);

        if ($stmt->execute()) {
            echo json_encode([
                "status" => "success"
            ]);
        } else {
            echo json_encode([
                "status" => "error",
                "message" => "ไม่สามารถลบข้อมูลได้"
            ]);
        }
    }



