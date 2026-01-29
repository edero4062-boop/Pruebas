<?php
header('Content-Type: application/json');
require_once '../models/Database.php';

$conn = (new Database())->connect();

// Obtener datos JSON de la app
$data = json_decode(file_get_contents("php://input"), true);
$usuarioWeb = $data['usuarioWeb'] ?? '';
$contrasena = $data['contrasena'] ?? ''; // coincide con el nombre enviado desde Android

// Buscar usuario en la base de datos
$stmt = $conn->prepare("SELECT * FROM usuario WHERE usuarioWeb = :usuarioWeb");
$stmt->bindParam(':usuarioWeb', $usuarioWeb);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($contrasena, $user['contrasena'])) {
    // Login exitoso
    echo json_encode([
        "success" => true,
        "message" => "Login exitoso",
        "user" => [
            "id_usuario" => $user['IdUsuario'],
            "nombre" => $user['nombre'],
            "rol" => $user['rol']
        ]
    ]);
} else {
    // Login fallido
    echo json_encode([
        "success" => false,
        "message" => "Credenciales inválidas",
        "user" => null
    ]);
}
?>
