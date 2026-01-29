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
<title>Procesando…</title>
<link rel="stylesheet" href="../css/mystyle.css">
</head>
<body>

<nav>
    <ul>
        <li><a href="home.php">Inicio</a></li>
        <li><a href="scan.php">Funcionalidad</a></li>
        <li><a href="history.php">Historial</a></li>
        <li><a href="../controllers/UserController.php?action=logout">Cerrar sesión</a></li>
    </ul>
</nav>

<header>
    <h1>Procesando imagen…</h1>
</header>

<main>
<section class="card">
    <p>Aquí va la lógica para enviar la imagen a IA y obtener el resultado.</p>
</section>
</main>

</body>
</html>
