<?php
// scan_content.php
?>
<section class="card">
  <h2>📸 Escanear Billetes</h2>
  <p>Sube una foto del billete para simular el escaneo.</p>

  <form action="template.php?view=scanProcess" method="POST" enctype="multipart/form-data">

    <label>Subir imagen del billete:</label><br>
    <input type="file" name="foto" accept="image/*" required><br><br>
    <button type="submit">Escanear</button>
  </form>
</section>
