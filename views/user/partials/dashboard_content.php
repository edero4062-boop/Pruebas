<?php
// dashboard_content.php
// aquí puedes requerir helpers/auth.php si quieres
// session_start(); // NO: ya inició en template.php
?>
<section class="card">
  <h2>Panel del Usuario</h2>
  <p>Este es tu dashboard con acciones rápidas.</p>

  <ul class="quick-options">
    <li>📷 <a href="template.php?view=scan">Escanear billete</a></li>
    <li>📜 <a href="template.php?view=history">Ver historial</a></li>
    <li>⚙ <a href="template.php?view=dashboard">Preferencias</a></li>
  </ul>
</section>
