<?php
// history_content.php
require_once __DIR__ . '/../../../models/Database.php';

$db = new Database();
$conn = $db->getConnection();

// traer escaneos del usuario
$stmt = $conn->prepare("SELECT * FROM escaneos WHERE IdUsuario = :uid ORDER BY fecha DESC");
$stmt->bindParam(':uid', $_SESSION['user_id']);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<section class="card">
  <h2>📜 Historial de escaneos</h2>

  <?php if (count($rows) === 0): ?>
    <p>Aún no has escaneado ningún billete.</p>
  <?php else: ?>
    <table class="tabla">
      <thead>
        <tr><th>Valor</th><th>Tipo</th><th>Moneda</th><th>Fecha</th></tr>
      </thead>
      <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['valor']) ?></td>
          <td><?= htmlspecialchars($r['tipo']) ?></td>
          <td><?= htmlspecialchars($r['moneda']) ?></td>
          <td><?= htmlspecialchars($r['fecha']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</section>
