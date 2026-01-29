<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once __DIR__ . "/../models/Database.php";
require_once __DIR__ . "/../models/User.php";

// Inicializamos variables
$errors = [];
$action = $_GET['action'] ?? '';
$user = new User();

/* ===========================
   REGISTRO
=========================== */
if ($action === "register" && $_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recoger datos del formulario
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $usuarioWeb = trim($_POST['usuario'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    // Validaciones
    if (empty($nombre) || empty($email) || empty($usuarioWeb) || empty($contrasena) || empty($confirmar)) {
        $errors[] = "Todos los campos son obligatorios.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "El correo electrónico no es válido.";
    }

    if (strlen($contrasena) < 6) {
        $errors[] = "La contraseña debe tener al menos 6 caracteres.";
    }

    if (!preg_match('/[0-9]/', $contrasena)) {
        $errors[] = "La contraseña debe contener al menos un número.";
    }

    if ($contrasena !== $confirmar) {
        $errors[] = "Las contraseñas no coinciden.";
    }

    if ($user->exists($usuarioWeb)) {
        $errors[] = "El usuario ya existe, elige otro.";
    }

    // Si hay errores, regresamos
    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        header("Location: ../views/register.php");
        exit();
    }

    // Intentamos registrar
    try {
        if ($user->register($nombre, $email, $usuarioWeb, $contrasena)) {
            header("Location: ../views/login.php?registro=ok");
            exit();
        } else {
            $_SESSION['errors'] = ["Error al registrar el usuario."];
            header("Location: ../views/register.php");
            exit();
        }
    } catch (PDOException $e) {
        $_SESSION['errors'] = ["Excepción: " . $e->getMessage()];
        header("Location: ../views/register.php");
        exit();
    }
}


/* ===========================
   LOGIN
=========================== */
if ($action === "login" && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuarioWeb = trim($_POST['usuarioWeb'] ?? '');
    $contrasena = $_POST['contrasena'] ?? '';

    if (empty($usuarioWeb) || empty($contrasena)) {
        $_SESSION['errors'] = ["Debes llenar todos los campos."];
        header("Location: ../views/login.php");
        exit();
    }

    try {
        $u = $user->login($usuarioWeb, $contrasena);

        if ($u) {
            $_SESSION['user_id'] = $u['IdUsuario'];
            $_SESSION['usuario'] = $u['usuarioWeb'];
            $_SESSION['rol'] = $u['rol'] ?? 'user';

            // 🔥 Redirección correcta a home.php
            header("Location: ../views/home.php");
            exit();
        } else {
            $_SESSION['errors'] = ["Usuario o contraseña incorrectos"];
            header("Location: ../views/login.php");
            exit();
        }

    } catch (PDOException $e) {
        $_SESSION['errors'] = ["Excepción: " . $e->getMessage()];
        header("Location: ../views/login.php");
        exit();
    }
}


/* ===========================
   LOGOUT
=========================== */
if ($action === "logout") {
    session_destroy();
    header("Location: ../views/home.php");

    exit();
}
