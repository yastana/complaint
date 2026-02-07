<?php
// ตั้งค่าตัวแปรการเชื่อมต่อ
$servername = "localhost";
$username = "root";      // ปกติคือ root
$password = "";          // ปกติคือว่างไว้ถ้าใช้ XAMPP
$dbname = "complaint"; // ชื่อฐานข้อมูลของคุณ

// สร้างการเชื่อมต่อด้วย MySQLi
$conn = new mysqli($servername, $username, $password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("การเชื่อมต่อล้มเหลว: " . $conn->connect_error);
}

// สร้างการเชื่อมต่อด้วย PDO
try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("PDO Connection failed: " . $e->getMessage());
}

// ตั้งค่าให้รองรับภาษาไทย
?>
