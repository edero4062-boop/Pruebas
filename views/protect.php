<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

// Si quieres proteger según rol:
function requireRole($role){
    if($_SESSION['rol'] !== $role){
        header("Location: login.php");
        exit;
    }
}
?>
