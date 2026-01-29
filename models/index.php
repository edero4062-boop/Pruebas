<?php
session_start();
if(isset($_SESSION['user_id'])){
    header("Location: views/user/dashboard.php");
    exit;
} else {
    header("Location: views/login.php");
    exit;
}
?>
