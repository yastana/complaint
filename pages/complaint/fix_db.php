<?php
// Fix Database Script
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "complaint";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully\n";

// 1. Create Categories Table
$sql_cat_table = "CREATE TABLE IF NOT EXISTS categories (
    category_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;";

if ($conn->query($sql_cat_table) === TRUE) {
    echo "Table 'categories' checked/created.\n";
} else {
    echo "Error creating table 'categories': " . $conn->error . "\n";
}

// 2. Insert Categories
$categories = [
    1 => "ไฟฟ้า/ประปา",
    2 => "ความสะอาด/ขยะ",
    3 => "ถนน/ทางเท้า",
    4 => "ความปลอดภัย/จราจร",
    5 => "อื่นๆ"
];

foreach ($categories as $id => $name) {
    // Check if exists
    $check = $conn->query("SELECT * FROM categories WHERE category_id = $id");
    if ($check->num_rows == 0) {
        $insert = "INSERT INTO categories (category_id, category_name) VALUES ($id, '$name')";
        if ($conn->query($insert) === TRUE) {
            echo "Inserted category: $name\n";
        } else {
            echo "Error inserting $name: " . $conn->error . "\n";
        }
    } else {
        echo "Category $id exists.\n";
    }
}

// 3. Create Statuses Table (Just in case)
$sql_status_table = "CREATE TABLE IF NOT EXISTS statuses (
    status_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    status_name VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;";

if ($conn->query($sql_status_table) === TRUE) {
    echo "Table 'statuses' checked/created.\n";
} else {
    echo "Error creating table 'statuses': " . $conn->error . "\n";
}

// 4. Insert Statuses
$statuses = [
    1 => "รอการตรวจสอบ",
    2 => "กำลังดำเนินการ",
    3 => "ดำเนินการเสร็จสิ้น",
    4 => "ยกเลิก"
];

foreach ($statuses as $id => $name) {
    $check = $conn->query("SELECT * FROM statuses WHERE status_id = $id");
    if ($check->num_rows == 0) {
        $insert = "INSERT INTO statuses (status_id, status_name) VALUES ($id, '$name')";
        if ($conn->query($insert) === TRUE) {
            echo "Inserted status: $name\n";
        } else {
            echo "Error inserting $name: " . $conn->error . "\n";
        }
    } else {
        echo "Status $id exists.\n";
    }
}

$conn->close();
?>
