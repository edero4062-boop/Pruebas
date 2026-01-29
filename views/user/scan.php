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
<title>Escanear Billete</title>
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
    <h1>Escaneo de billetes</h1>
</header>

<main>

<section class="card">
    <h2>Subir o capturar imagen</h2>
    <form action="scanProcess.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="image" accept="image/*" required><br><br>
        <button class="btn" type="submit">Procesar imagen</button>
    </form>
</section>

</main>

<footer>© 2025 Ever</footer>

</body>
</html>
