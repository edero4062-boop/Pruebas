<?php
// scan_process_content.php
// procesar el archivo subido (simulación)
if (!isset($_FILES['foto'])) {
    echo "<section class='card'><p>No enviaste ninguna imagen. <a href='template.php?view=scan'>Volver</a></p></section>";
    return;
}

$nombreFoto = $_FILES['foto']['name'] ?? 'imagen.jpg';
$fakeResult = "Billete detectado: 100 pesos (simulación)";

// aquí también podrías insertar en tabla `escaneos` si quieres
?>
<section class="card">
  <h2>Resultado del escaneo</h2>
  <p><strong>Imagen recibida:</strong> <?= htmlspecialchars($nombreFoto) ?></p>
  <p><strong>Resultado:</strong> <?= htmlspecialchars($fakeResult) ?></p>
  <a href="template.php?view=scan">Escanear otro</a>
</section>
