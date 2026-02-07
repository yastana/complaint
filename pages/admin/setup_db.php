<?php
include('../../php/config.php');

// 1. Create status_logs table
$sql_create_logs = "CREATE TABLE IF NOT EXISTS status_logs (
    log_id INT(11) AUTO_INCREMENT PRIMARY KEY,
    complaint_id INT(11) NOT NULL,
    old_status INT(2) NOT NULL,
    new_status INT(2) NOT NULL,
    changed_by INT(11) NOT NULL,
    changed_at DATETIME DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_create_logs) === TRUE) {
    echo "Table 'status_logs' created successfully.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

// 2. Add role column to users if not exists
// Check if column exists first
$sql_check_col = "SHOW COLUMNS FROM users LIKE 'role'";
$result = $conn->query($sql_check_col);

if ($result->num_rows == 0) {
    $sql_add_role = "ALTER TABLE users ADD COLUMN role ENUM('admin', 'user') DEFAULT 'user'";
    if ($conn->query($sql_add_role) === TRUE) {
        echo "Column 'role' added to 'users' table.<br>";
        
        // Update user_id 1 to admin for demo
        $conn->query("UPDATE users SET role = 'admin' WHERE user_id = 1");
        echo "User ID 1 promoted to Admin.<br>";
    } else {
        echo "Error adding column: " . $conn->error . "<br>";
    }
} else {
    echo "Column 'role' already exists.<br>";
}

echo "Database setup completed.";
?>
