<?php
require_once __DIR__ . "/../login/connect.php";
require_once __DIR__ . "/auth_admin.php";

$success = "";
$error = "";

// เพิ่มสถานที่
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_place'])) {
    $place_name = trim($_POST['place_name'] ?? '');

    if ($place_name === '') {
        $error = "กรุณากรอกชื่อสถานที่";
    } else {
        $stmt = $pdo->prepare("INSERT INTO places (place_name) VALUES (?)");
        $stmt->execute([$place_name]);
        $success = "เพิ่มสถานที่สำเร็จ!";
    }
}

// ลบสถานที่
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];

    if ($delete_id > 0) {
        $stmt = $pdo->prepare("DELETE FROM places WHERE id = ?");
        $stmt->execute([$delete_id]);
        header("Location: manage_places.php");
        exit;
    }
}

// ดึงรายการสถานที่ทั้งหมด
$places = $pdo->query("SELECT * FROM places ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>จัดการสถานที่</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<main class="main-content">
    <div class="box">
        <div class="header-title">
            <h2>🏠 จัดการสถานที่</h2>
        </div>

        <?php if ($success): ?>
            <p style="color:var(--success);"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p style="color:var(--danger);"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post" style="display:flex; gap:10px;">
            <input type="text" name="place_name" required placeholder="เช่น สระว่ายน้ำ" style="padding:10px; border:1px solid #ccc; border-radius:6px; flex:1;">
            <button type="submit" name="add_place" class="btn btn-primary">เพิ่มสถานที่</button>
        </form>

        <hr style="margin:20px 0; border:0; border-top:1px solid #eee;">

        <h3>รายการสถานที่</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>ชื่อสถานที่</th>
                <th>จัดการ</th>
            </tr>

            <?php foreach ($places as $p): ?>
                <tr>
                    <td><?= (int)$p['id'] ?></td>
                    <td><?= htmlspecialchars($p['place_name']) ?></td>
                    <td>
                        <a class="btn btn-primary" href="place_edit.php?id=<?= (int)$p['id'] ?>">แก้ไข</a>
                        <a class="btn btn-danger"
                           href="manage_places.php?delete_id=<?= (int)$p['id'] ?>"
                           onclick="return confirm('คุณต้องการลบสถานที่นี้ใช่ไหม?');">
                           ลบ
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</main>

</body>
</html>