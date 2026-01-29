<?php
header("Content-Type: application/json");
require_once "../models/Database.php";
require_once "../models/User.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Método no permitido"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

$usuarioWeb = trim($data['usuarioWeb'] ?? '');
$contrasena = trim($data['contrasena'] ?? '');

$user = new User();
$u = $user->login($usuarioWeb, $contrasena);

if ($u) {
    echo json_encode([
        "success" => true,
        "IdUsuario" => $u['IdUsuario'],
        "usuarioWeb" => $u['usuarioWeb'],
        "rol" => $u['rol']
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Credenciales incorrectas"]);
}