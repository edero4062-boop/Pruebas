<?php
// views/admin/admin_template.php
session_start();

// protección: solo admins
if (!isset($_SESSION['user_id']) || ($_SESSION['rol'] ?? '') !== 'admin') {
    header("Location: ../login.php?error=Acceso no autorizado");
    exit();
}

$view = $_GET['view'] ?? 'dashboard';
$routes = [
    'dashboard' => __DIR__ . '/partials/dashboard.php',
    'users'     => __DIR__ . '/partials/users.php',
    'reports'   => __DIR__ . '/partials/reports.php',
    'settings'  => __DIR__ . '/partials/settings.php',
];

if (!array_key_exists($view, $routes)) {
    $view = 'dashboard';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Admin - Monivox</title>
  <link rel="stylesheet" href="../../css/mystyle.css">
</head>
<body>
<nav id="main-nav">
  <ul class="nav">
    <li><a href="admin_template.php?view=dashboard">Inicio</a></li>
    <li><a href="admin_template.php?view=users">Usuarios</a></li>
    <li><a href="admin_template.php?view=reports">Historial global</a></li>
    <li><a href="admin_template.php?view=settings">Configuración</a></li>
    <li><a href="/Monivox/controllers/AdminController.php?action=logout">Salir</a></li>

  </ul>
</nav>

<header class="header">
  <h1>Panel administrador — <?= htmlspecialchars($_SESSION['usuario']) ?></h1>
</header>

<main class="contenido">
  <?php include $routes[$view]; ?>
</main>

<footer class="footer">
  <p>© 2025 Ever — Admin</p>
</footer>
</body>
</html>
