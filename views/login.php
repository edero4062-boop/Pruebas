<?php
session_start();
// ACTIVAR ERRORES (solo para desarrollo)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login Monivox</title>
<link rel="stylesheet" href="../css/mystyle.css">
</head>
<body>

<h1>Iniciar sesión</h1>

<form action="../controllers/UserController.php?action=login" method="POST">


    <label for="usuarioWeb">Usuario:</label>
    <input type="text" id="usuarioWeb" name="usuarioWeb" required><br>

    <label for="contrasena">Contraseña:</label>
    <input type="password" id="contrasena" name="contrasena" required><br>

    <button type="submit">Entrar</button>
</form>

<p>¿No tienes cuenta? <a href="register.php">Registrarse</a></p>

</body>
</html>
