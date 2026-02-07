<?php
    session_set_cookie_params(0, '/');
    session_start();
    if(!isset($_SESSION["user_id"])){
        header("location: login.php");
        exit();
    }
    $page = (!isset($_GET["page"])) ? 'home' : $_GET["page"] ;
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <?php include('../master/head.php');?>
</head>

<body>
    <?php include('navbar.php');?>
    <div class="container" style="margin-top:20px;">
        <?php 
            switch($page){
                case 'home':
                    include '../pages/home/view.php';
                    break;
                case 'user':
                    include '../pages/user/view.php';
                    break; 
                case 'admin':
                    include '../pages/admin/view.php';
                    break;
                case 'report':
                    include '../pages/report/view.php';
                    break;
                case 'complaint':
                    // Check if file exists, else show placeholder or create it next
                    if(file_exists('../pages/complaint/view.php')){
                        include '../pages/complaint/view.php';
                    } else {
                        echo "<div class='alert alert-info text-center'><h3><i class='fas fa-tools'></i> อยู่ระหว่างการปรับปรุง... (แบบฟอร์มแจ้งเรื่อง)</h3></div>";
                    }
                    break;
                default:
                    include '../pages/home/view.php';
            }
        ?>
    </div>
</body>

</html>
