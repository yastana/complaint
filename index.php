<?php
    session_set_cookie_params(0, '/');
    session_start();
    // Allow access if either user or admin is logged in
    if(!isset($_SESSION["user_id"]) && !isset($_SESSION["admin_id"])){
        header("location: login/login.php");
        exit();
    }
    $page = (!isset($_GET["page"])) ? 'home' : $_GET["page"] ;
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <?php include('master/head.php');?>
</head>

<body>
    <?php include('master/navbar.php');?>
    <div class="container" style="margin-top:20px;">
        <?php
        switch ($page) {
            case 'admin':
                if (!isset($_SESSION['admin_id'])) {
                    echo "<script>Swal.fire('Access Denied', 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้', 'error').then(() => { window.location.href = '?page=home'; });</script>";
                } else {
                    include 'pages/admin/view.php';
                }
                break;
            default:
                include 'pages/'.$page.'/view.php';
                break;
        }
        ?>
    </div>
</body>

</html>