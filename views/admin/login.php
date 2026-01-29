<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login Admin - Monivox</title>
    <link rel="stylesheet" href="../../css/mystyle.css">
</head>
<body>

<h2>Panel Administrador</h2>

<form action="../../controllers/AdminController.php?action=login" method="POST">
    <label>Usuario:</label>
    <input type="text" name="usuario" required>

    <label>Contraseña:</label>
    <input type="password" name="password" required>

    <button type="submit">Ingresar</button>
</form>

</body>
</html>
