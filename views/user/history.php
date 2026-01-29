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
<title>Historial</title>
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
    <h1>Historial de identificaciones</h1>
</header>

<main>

<section class="card">
    <h2>Mis registros</h2>

    <table>
        <tr>
            <th>Fecha</th>
            <th>Resultado</th>
            <th>Imagen</th>
        </tr>

        <tr>
            <td>Ejemplo</td>
            <td>$100 MXN</td>
            <td>imagen.jpg</td>
        </tr>
    </table>
</section>

</main>

<footer>© 2025 Ever</footer>

</body>
</html>
