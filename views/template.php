<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=Acceso no autorizado");
    exit();
}

$view = $_GET['view'] ?? 'home';

// Rutas válidas
$routes = [
    "scan" => "user/partials/scan_content.php",
    "history" => "user/partials/history_content.php",
    "dashboard" => "user/partials/dashboard_content.php",
    "scanProcess" => "user/partials/scan_process_content.php",
];

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Monivox I.A</title>
    <link rel="stylesheet" href="../css/mystyle.css">
</head>
<body>

<nav>
    <ul>
        <li><a href="home.php">Inicio</a></li>
        <li><a href="template.php?view=scan">Funcionalidad</a></li>
        <li><a href="template.php?view=history">Historial de divisas</a></li>
        <li><a href="template.php?view=dashboard">Panel</a></li>
        <li><a href="../controllers/UserController.php?action=logout">Cerrar sesión</a></li>
    </ul>
</nav>

<main>
<?php
if (array_key_exists($view, $routes)) {
    include($routes[$view]);
} else {
    echo "<h2>Vista no encontrada.</h2>";
}
?>
</main>

<footer>
    © 2025 Ever — Todos los derechos reservados.
</footer>

</body>
</html>
