<?php
require_once __DIR__ . '/../../../models/Database.php';
$db = new Database();
$conn = $db->getConnection();

$countUsers = $conn->query("SELECT COUNT(*) AS c FROM usuario")->fetch(PDO::FETCH_ASSOC)['c'] ?? 0;
$countScans = $conn->query("SELECT COUNT(*) AS c FROM escaneos")->fetch(PDO::FETCH_ASSOC)['c'] ?? 0;
?>
<section class="card">
  <h2>Resumen General</h2>
  <p>Usuarios registrados: <strong><?= $countUsers ?></strong></p>
  <p>Escaneos realizados: <strong><?= $countScans ?></strong></p>
</section>
