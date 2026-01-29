<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Acceso no autorizado");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel de Usuario</title>
<link rel="stylesheet" href="../css/mystyle.css">
</head>
<body>

<nav>
    <ul>
        <li><a href="home.php">Inicio</a></li>
        <li><a href="scan.php">Funcionalidad</a></li>
        <li><a href="history.php">Historial</a></li>
        <li><a href="/Monivox/controllers/UserController.php?action=logout">Cerrar sesión</a></li>

    </ul>
</nav>

<header>
    <h1>Panel de usuario</h1>
</header>

<main>
<section class="card">
    <h2>Información</h2>
    <p><strong>Usuario:</strong> <?= $_SESSION['usuario'] ?></p>
    <p><strong>ID:</strong> <?= $_SESSION['user_id'] ?></p>
</section>
</main>

<footer>© 2025 Ever</footer>

</body>
</html>
