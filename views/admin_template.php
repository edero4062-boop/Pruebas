<?php
// admin_template.php

// Conexión a la base de datos
$mysqli = new mysqli("localhost", "tu_usuario", "tu_contrasena", "monivox");
if ($mysqli->connect_errno) {
    die("Error de conexión: " . $mysqli->connect_error);
}

// Manejo de acciones (Eliminar o Promover)
if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    if ($_GET['action'] === 'delete') {
        $mysqli->query("DELETE FROM usuario WHERE IdUsuario = $id AND rol != 'admin'");
    } elseif ($_GET['action'] === 'promote') {
        $mysqli->query("UPDATE usuario SET rol = 'admin' WHERE IdUsuario = $id AND rol != 'admin'");
    }
    header("Location: admin_template.php?view=users");
    exit;
}

// Obtener todos los usuarios ordenados por fecha
$query = "SELECT IdUsuario, usuarioWeb, nombre, email, rol, FechaRegistro, IdIdioma, preferencias FROM usuario ORDER BY FechaRegistro DESC";
$result = $mysqli->query($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrador - Monivox</title>
    <link rel="stylesheet" href="estilos.css"> <!-- tu CSS -->
</head>
<body>
    <header>
        <nav>
            <a href="?view=home">Inicio</a>
            <a href="?view=users">Usuarios</a>
            <a href="?view=history">Historial global</a>
            <a href="?view=config">Configuración</a>
            <a href="?view=logout">Salir</a>
        </nav>
    </header>

    <main>
        <h1>Panel administrador — admin</h1>

        <section>
            <h2>Usuarios</h2>
            <table border="1" cellpadding="8" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Origen</th> <!-- Nueva columna -->
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['IdUsuario'] ?></td>
                            <td><?= htmlspecialchars($row['usuarioWeb']) ?></td>
                            <td><?= htmlspecialchars($row['nombre']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= $row['rol'] ?></td>
                            <td>
                                <?php 
                                    // Determina origen: si no tiene IdIdioma ni preferencias => Web, si no => App
                                    echo (empty($row['IdIdioma']) && empty($row['preferencias'])) ? "Web" : "App";
                                ?>
                            </td>
                            <td><?= $row['FechaRegistro'] ?></td>
                            <td>
                                <?php if ($row['rol'] !== 'admin'): ?>
                                    <a href="?view=users&action=delete&id=<?= $row['IdUsuario'] ?>">Eliminar</a> |
                                    <a href="?view=users&action=promote&id=<?= $row['IdUsuario'] ?>">Promover</a>
                                <?php else: ?>
                                    admin
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
