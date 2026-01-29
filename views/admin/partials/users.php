<?php
require_once __DIR__ . '/../../../models/Database.php';
$db = new Database();
$conn = $db->getConnection();

// obtener usuarios
$stmt = $conn->prepare("SELECT IdUsuario, nombre, email, usuarioWeb, rol, FechaRegistro FROM usuario ORDER BY IdUsuario DESC");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<section class="card">
  <h2>Usuarios</h2>

  <?php if (count($users) === 0): ?>
    <p>No hay usuarios registrados.</p>
  <?php else: ?>
    <table class="tabla" style="width:100%">
      <thead>
        <tr><th>ID</th><th>Usuario</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Fecha</th><th>Acciones</th></tr>
      </thead>
      <tbody>
      <?php foreach($users as $u): ?>
        <tr>
          <td><?= htmlspecialchars($u['IdUsuario']) ?></td>
          <td><?= htmlspecialchars($u['usuarioWeb']) ?></td>
          <td><?= htmlspecialchars($u['nombre']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><?= htmlspecialchars($u['rol']) ?></td>
          <td><?= htmlspecialchars($u['FechaRegistro']) ?></td>
          <td>
    <?php if($u['rol'] !== 'admin'): ?>
        <a href="/Monivox/controllers/AdminController.php?action=delete_user&id=<?= $u['IdUsuario'] ?>" onclick="return confirm('Eliminar usuario <?= htmlspecialchars($u['usuarioWeb']) ?>?')">Eliminar</a>
        |
        <a href="/Monivox/controllers/AdminController.php?action=promote_user&id=<?= $u['IdUsuario'] ?>" onclick="return confirm('Promover a admin a <?= htmlspecialchars($u['usuarioWeb']) ?>?')">Promover</a>
    <?php else: ?>
        <em>admin</em>
    <?php endif; ?>
</td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>
