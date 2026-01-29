<?php
require_once "../protect.php";
requireRole("admin");
?>
<!DOCTYPE html>
<html>
<head>
    <nav>
    <ul class="menu">
        <li><a href="dashboard.php">🏠 Inicio</a></li>
        <li><a href="scan.php">📸 Escanear billetes</a></li>
        <li><a href="historial.php">📂 Historial</a></li>
        <li><a href="../../controllers/UserController.php?action=logout">🚪 Cerrar sesión</a></li>
    </ul>
</nav>

<style>
.menu {
    list-style: none;
    padding: 0;
    background: #0A4A8A;
    display: flex;
    gap: 20px;
    padding: 15px;
}
.menu li a {
    color: white;
    text-decoration: none;
    font-weight: bold;
}
.menu li a:hover {
    text-decoration: underline;
}
</style>

    <meta charset="utf-8">
    <title>Panel Administrador</title>
</head>
<body>

<h1>Panel de Administración</h1>
<p>Bienvenido Admin: <?php echo $_SESSION['usuario']; ?></p>

<ul>
    <li>Gestionar usuarios</li>
    <li>Ver reportes</li>
    <li>Control del sistema</li>
</ul>

<a href="../../controllers/UserController.php?action=logout">Cerrar sesión</a>

</body>
</html>
