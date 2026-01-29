<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../../views/login.php?error=Debes iniciar sesión");
        exit();
    }
}

function requireRole($role) {
    requireLogin();

    if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== $role) {
        header("Location: ../../views/login.php?error=Acceso no autorizado");
        exit();
    }
}
