<?php
session_set_cookie_params(0, '/');
session_start();
include("./connect.php");

// If already logged in, redirect to appropriate page
if(isset($_SESSION["admin_id"])){
  header("Location: ../admin/dashboard.php");
  exit();
}
if(isset($_SESSION["user_id"])){
  header("Location: ../index.php");
  exit();
}

$error_msg = "";

if(isset($_POST["submit"])){
    $username = $_POST["username"];
    $password = $_POST["password"];
    $role = $_POST["role"]; // 'user' or 'admin'
    
    if ($role == 'admin') {
        // ====== ADMIN LOGIN ======
        // 1. Try 'admins' table
        $sql = "SELECT * FROM admins WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            // Check Password (Support both Hash and Plain text for Dev)
            $checkPass = password_verify($password, $row['password']);
            if (!$checkPass && $password === $row['password']) $checkPass = true; // Fallback

            if ($checkPass) {
                $_SESSION["admin_id"] = $row["admin_id"];
                $_SESSION["user_type"] = "admin"; 
                $_SESSION["username"] = $row["username"]; 
                session_write_close();
                $success_login = true;
                $redirect_url = "../admin/dashboard.php"; // Redirect to Admin Dashboard
            } else {
                $error_msg = "รหัสผ่านผู้ดูแลระบบไม่ถูกต้อง";
            }
        } else {
            // Optional: Try users table with role='admin' if admins table fails or is empty
             $error_msg = "ไม่พบบัญชีผู้ดูแลระบบ";
        }

    } else {
        // ====== USER LOGIN ======
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
             // Check Password (Support both Hash and Plain text for Dev)
             $checkPass = false;
             // Some DBs have password field, some might differ, assuming 'password' based on previous context
             if (isset($row['password'])) {
                 if (password_verify($password, $row['password'])) $checkPass = true;
                 if ($password === $row['password']) $checkPass = true;
             }

            if ($checkPass) {
                $_SESSION["user_id"] = $row["user_id"];
                $_SESSION["user_type"] = "user";
                $_SESSION["username"] = $row["username"];
                // Optional: Store fields for display
                if(isset($row['firstname'])) $_SESSION['fullname'] = $row['firstname'] . ' ' . $row['lastname'];
                
                session_write_close();
                $success_login = true;
                $redirect_url = "../index.php"; // Redirect to User Frontend
            } else {
                $error_msg = "รหัสผ่านไม่ถูกต้อง";
            }
        } else {
            $error_msg = "ไม่พบชื่อผู้ใช้นี้ในระบบ";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>เข้าสู่ระบบ - ระบบรับเรื่องร้องเรียน</title>
<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&family=Sarabun:wght@300;400;500;600&display=swap" rel="stylesheet">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    :root {
        /* Professional Green Palette */
        --primary-color: #198754;      /* Bootstrap Success Green */
        --primary-dark: #146c43;       /* Darker Green */
        --primary-light: #d1e7dd;      /* Light Green Background */
        --accent-gold: #FFD700;        /* Gold for highlights */
        --text-color: #333;
        --bg-gradient: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Sarabun', 'Prompt', sans-serif;
        background: var(--bg-gradient);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        /* Professional Nature Background */
        background-image: url('https://images.unsplash.com/photo-1518173946687-a4c8892bbd9f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
        background-size: cover;
        background-position: center;
        position: relative;
    }

    body::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(20, 50, 30, 0.6); /* Slightly darker/more transparent overlay for better contrast */
        backdrop-filter: blur(4px);
        z-index: 0;
    }

    .login-container {
        position: relative;
        z-index: 1;
        background: rgba(255, 255, 255, 0.98);
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        width: 100%;
        max-width: 450px;
        padding: 2.5rem;
        overflow: hidden;
        animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .login-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    /* Updated Avatar with Gold Accent */
    .avatar-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #198754 0%, #146c43 100%);
        border: 4px solid var(--accent-gold); /* Gold Border */
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        color: var(--accent-gold); /* Gold Icon */
        font-size: 35px;
        box-shadow: 0 5px 15px rgba(25, 135, 84, 0.4);
    }
    
    .login-header h2 {
        color: var(--primary-dark);
        font-weight: 700;
        font-size: 1.8rem;
        margin-bottom: 0.5rem;
    }

    .login-header p {
        color: #666;
        font-size: 0.95rem;
    }

    /* Role Switcher */
    .role-switcher {
        display: flex;
        background: #f1f3f5;
        border-radius: 50px;
        padding: 5px;
        margin-bottom: 25px;
        position: relative;
        border: 1px solid #e9ecef;
    }

    .role-option {
        flex: 1;
        text-align: center;
        padding: 10px;
        cursor: pointer;
        z-index: 2;
        font-weight: 600;
        color: #6c757d;
        transition: color 0.3s;
        border-radius: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .role-option.active {
        color: var(--accent-gold); /* Gold text for active role */
        text-shadow: 0 1px 2px rgba(0,0,0,0.2);
    }

    .role-bg {
        position: absolute;
        top: 5px;
        left: 5px;
        width: calc(50% - 5px);
        height: calc(100% - 10px);
        background: var(--primary-color);
        border-radius: 50px;
        transition: transform 0.3s cubic-bezier(0.4, 0.0, 0.2, 1);
        z-index: 1;
        box-shadow: 0 4px 10px rgba(25, 135, 84, 0.3);
        border: 2px solid var(--accent-gold); /* Gold border for the slider */
    }
    
    .input-group {
        margin-bottom: 1.25rem;
        position: relative;
    }

    .form-control {
        width: 100%;
        padding: 14px 16px 14px 50px;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s;
        font-family: 'Sarabun', sans-serif;
        background-color: #f8f9fa;
    }

    .form-control:focus {
        border-color: var(--accent-gold); /* Gold border on focus */
        background-color: #fff;
        outline: none;
        box-shadow: 0 0 0 4px rgba(255, 215, 0, 0.2); /* Gold Glow */
    }

    .input-icon {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #adb5bd;
        font-size: 1.1rem;
        transition: color 0.3s;
    }

    .form-control:focus + .input-icon {
        color: var(--primary-color); /* Keep Icon Green to link back to theme */
    }

    .btn-login {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #198754 0%, #146c43 100%);
        color: var(--accent-gold); /* Gold Login Text */
        border: 1px solid var(--accent-gold); /* Subtle gold border */
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 8px 15px rgba(20, 108, 67, 0.2);
    }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 25px rgba(20, 108, 67, 0.4);
        background: linear-gradient(135deg, #1eba70 0%, #198754 100%);
        color: #fff; /* White text on hover for contrast */
        border-color: #fff;
    }

    .btn-login:active {
        transform: translateY(1px);
    }

    .footer-links {
        margin-top: 1.5rem;
        text-align: center;
        font-size: 0.9rem;
    }

    .footer-links a {
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
        transition: 0.2s;
    }

    .footer-links a:hover {
        color: var(--primary-dark);
        text-decoration: underline;
    }

</style>
</head>
<body>

<div class="login-container">
    <div class="login-header">
        <div class="avatar-icon">
            <i class="fas fa-user"></i>
        </div>
        <h2>เข้าสู่ระบบ</h2>
        <p>ระบบรับเรื่องร้องเรียน (Complaint System)</p>
    </div>

    <!-- Hidden Radio Inputs for Role to handle selection logic -->
    <form action="" method="POST" id="loginForm">
        
        <!-- Custom Role Switcher UI -->
        <div class="role-switcher">
            <div class="role-bg" id="roleBg"></div>
            <div class="role-option active" id="btnUser" onclick="selectRole('user')">
                <i class="fas fa-user"></i> ประชาชน
            </div>
            <div class="role-option" id="btnAdmin" onclick="selectRole('admin')">
                <i class="fas fa-user-shield"></i> เจ้าหน้าที่
            </div>
        </div>

        <!-- Hidden Input to store selected role -->
        <input type="hidden" name="role" id="roleInput" value="user">

        <div class="input-group">
            <input type="text" name="username" class="form-control" placeholder="ชื่อผู้ใช้ (Username)" required>
            <i class="fas fa-user input-icon"></i>
        </div>

        <div class="input-group">
            <input type="password" name="password" class="form-control" placeholder="รหัสผ่าน (Password)" required>
            <i class="fas fa-lock input-icon"></i>
        </div>

        <button type="submit" name="submit" class="btn-login">
            เข้าสู่ระบบ <i class="fas fa-arrow-right ms-2"></i>
        </button>
    </form>

    <div class="footer-links">
        <a href="../index.php"><i class="fas fa-angle-left"></i> กลับสู่หน้าหลัก</a>
    </div>
</div>

<script>
    function selectRole(role) {
        const bg = document.getElementById('roleBg');
        const btnUser = document.getElementById('btnUser');
        const btnAdmin = document.getElementById('btnAdmin');
        const roleInput = document.getElementById('roleInput');

        if (role === 'admin') {
            bg.style.transform = 'translateX(100%)';
            btnAdmin.classList.add('active');
            btnUser.classList.remove('active');
            roleInput.value = 'admin';
        } else {
            bg.style.transform = 'translateX(0)';
            btnUser.classList.add('active');
            btnAdmin.classList.remove('active');
            roleInput.value = 'user';
        }
    }
</script>

<?php if(!empty($error_msg)): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'เข้าสู่ระบบไม่สำเร็จ',
        text: '<?php echo $error_msg; ?>',
        confirmButtonColor: '#198754',
        confirmButtonText: 'ตกลง'
    });
</script>
<?php endif; ?>

<?php if(isset($success_login) && $success_login): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'เข้าสู่ระบบสำเร็จ',
        text: 'กำลังพาท่านเข้าสู่ระบบ...',
        timer: 1500,
        showConfirmButton: false
    }).then(() => {
        window.location.href = "<?php echo $redirect_url; ?>";
    });
</script>
<?php endif; ?>

</body>
</html>

