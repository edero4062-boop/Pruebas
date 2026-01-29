<?php
session_start();
require_once __DIR__ . '/../models/Database.php';

class AdminController {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function login() {
        $usuario = $_POST['usuario'] ?? '';
        $pass = $_POST['password'] ?? '';

        $stmt = $this->conn->prepare("SELECT * FROM usuario WHERE usuarioWeb = :usuario AND rol = 'admin'");
        $stmt->bindParam(':usuario', $usuario);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($pass, $user['contrasena'])) {
            $_SESSION['user_id'] = $user['IdUsuario'];
            $_SESSION['usuario'] = $user['usuarioWeb'];
            $_SESSION['rol'] = $user['rol'];
            header("Location: ../views/admin/admin_template.php");
            exit();
        } else {
            header("Location: ../views/admin/login.php?error=1");
            exit();
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        header("Location: ../views/admin/login.php");
        exit();
    }

    public function deleteUser($id) {
    $stmt = $this->conn->prepare("DELETE FROM usuario WHERE IdUsuario = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    header("Location: ../views/admin/admin_template.php");
    exit();
}

public function promoteUser($id) {
    $stmt = $this->conn->prepare("UPDATE usuario SET rol = 'admin' WHERE IdUsuario = :id");
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    header("Location: ../views/admin/admin_template.php");
    exit();
}

}

// Acción
$action = $_GET['action'] ?? '';
$controller = new AdminController();

switch ($action) {
    case 'login':
        $controller->login();
        break;
    case 'logout':
        $controller->logout();
        break;
    case 'delete_user':
        $id = $_GET['id'] ?? 0;
        $controller->deleteUser($id);
        break;
    case 'promote_user':
        $id = $_GET['id'] ?? 0;
        $controller->promoteUser($id);
        break;
    default:
        header("Location: ../views/admin/login.php");
        exit();
}
