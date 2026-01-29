<?php
session_start();

// Si NO hay sesión → mandar al login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Acceso no autorizado");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Monivox I.A</title>
<link rel="stylesheet" href="../css/mystyle.css">
</head>

<body>

<!-- NAV -->
<nav>
    <ul>
        <li><a href="home.php">Inicio</a></li>
        <li><a href="template.php?view=scan">Funcionalidad</a></li>
        <li><a href="template.php?view=history">Historial de divisas</a></li>
        <li><a href="template.php?view=dashboard">Panel</a></li>
        <li><a href="/Monivox/controllers/UserController.php?action=logout">Cerrar sesión</a></li>

</nav>

<!-- HEADER -->
<header>
    <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?> 👋</h1>
    <h2>Monivox I.A — Identificador para personas con discapacidad visual</h2>
</header>

<!-- MAIN -->
<main>

<section>
    <h2>¿Qué es Monivox?</h2>
    <p>
        Monivox es una herramienta diseñada para ayudar a personas con discapacidad visual
        a reconocer billetes mediante inteligencia artificial.
    </p>
</section>

<section>
    <h2>Opciones rápidas</h2>
    <ul class="quick-options">
        <li>📷 <a href="template.php?view=scan">Escanear billete</a></li>
        <li>📜 <a href="template.php?view=history">Ver historial</a></li>
        <li>⚙ <a href="template.php?view=dashboard">Panel del usuario</a></li>

    </ul>
</section>

</main>

<!-- FOOTER -->
<footer>
    © 2025 Ever — Todos los derechos reservados.
</footer>

</body>
</html>
