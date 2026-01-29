<?php
require_once __DIR__ . "/Database.php";


class User {

    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();   // <-- ESTA ES LA CORRECTA
    }

    // Verifica existencia
    public function exists($usuarioWeb){
        $stmt = $this->conn->prepare("SELECT IdUsuario FROM usuario WHERE usuarioWeb = ?");
        $stmt->execute([$usuarioWeb]);
        return $stmt->fetch();
    }

    // Registro
    public function register($nombre, $email, $usuarioWeb, $contrasena){
        $passHash = password_hash($contrasena, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare(
            "INSERT INTO usuario(nombre, email, usuarioWeb, contrasena)
             VALUES (?, ?, ?, ?)"
        );

        return $stmt->execute([$nombre, $email, $usuarioWeb, $passHash]);
    }

    // LOGIN
    public function login($usuarioWeb, $contrasena){
        $stmt = $this->conn->prepare("SELECT * FROM usuario WHERE usuarioWeb = ?");
        $stmt->execute([$usuarioWeb]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($contrasena, $user['contrasena'])) {
            return $user;
        }
        return false;
    }
}
