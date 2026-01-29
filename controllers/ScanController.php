<?php
session_start();
require_once "../models/Scan.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../views/login.php");
    exit;
}

$scan = new Scan();
$action = $_GET['action'] ?? '';

if($action == "add" && $_SERVER['REQUEST_METHOD'] === 'POST'){
    $valor = $_POST['valor'];
    $tipo = $_POST['tipo'];
    $moneda = $_POST['moneda'];

    if($scan->addScan($_SESSION['user_id'],$valor,$tipo,$moneda)){
        header("Location: ../views/user/history.php");
    } else {
        echo "Error al guardar el escaneo";
    }
}
?>
