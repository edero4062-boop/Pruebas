<?php
header("Content-Type: application/json");

// Conectar a la base de datos
$mysqli = new mysqli("localhost", "root", "", "monivox"); // 👈 Cambiado aquí
if ($mysqli->connect_errno) {
    echo json_encode(["success" => false, "message" => "Error de conexión: " . $mysqli->connect_error]);
    exit;
}

// Obtener datos JSON de la app
$data = json_decode(file_get_contents("php://input"));

if(isset($data->nombre, $data->email, $data->usuarioWeb, $data->contrasena)) {
    $nombre = $data->nombre;
    $email = $data->email;
    $usuarioWeb = $data->usuarioWeb;
    $contrasena = password_hash($data->contrasena, PASSWORD_DEFAULT);

    $stmt = $mysqli->prepare("INSERT INTO usuario (nombre, email, usuarioWeb, contrasena, rol, FechaRegistro) VALUES (?, ?, ?, ?, 'user', NOW())");
    $stmt->bind_param("ssss", $nombre, $email, $usuarioWeb, $contrasena);

    if($stmt->execute()){
        echo json_encode(["success" => true, "message" => "Usuario registrado"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error al registrar usuario"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Faltan datos"]);
}
?>
