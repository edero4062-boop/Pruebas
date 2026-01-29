<?php
header("Content-Type: application/json");
include "../conexion.php";

$input = json_decode(file_get_contents("php://input"), true);

$idUsuario = $input["idUsuario"] ?? null;
$resultado = $input["resultado"] ?? null;

if (!$idUsuario || !$resultado) {
    echo json_encode([
        "success" => false,
        "message" => "Datos incompletos"
    ]);
    exit;
}

$fecha = date("Y-m-d H:i:s");

$query = $conexion->prepare("INSERT INTO escaneos (IdUsuario, Resultado, Fecha) VALUES (?, ?, ?)");
$query->bind_param("iss", $idUsuario, $resultado, $fecha);

if ($query->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Escaneo guardado correctamente"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error al guardar escaneo"
    ]);
}
?>5