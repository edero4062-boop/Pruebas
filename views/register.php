<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro Monivox</title>
<link rel="stylesheet" href="../css/mystyle.css">
<script src="../js/main.js"></script>
</head>
<body>
<h1>Registro</h1>
<form id="registerForm" action="../controllers/UserController.php?action=register" method="POST">
<label>Nombre completo:</label><input type="text" name="nombre" required><br>
<label>Email:</label><input type="email" name="email" required><br>
<label>Usuario:</label><input type="text" name="usuario" required><br>
<label>Contraseña:</label><input type="password" id="contrasena" name="contrasena" required><br>
<label>Confirmar contraseña:</label><input type="password" id="confirmar" name="confirmar" required><br>
<button type="submit">Registrarse</button>
</form>
<p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
</body>
<?php 
session_start();
if(isset($_SESSION['errors'])){
    echo '<div class="error-box">';
    foreach($_SESSION['errors'] as $e){
        echo "<p>$e</p>";
    }
    echo '</div>';
    unset($_SESSION['errors']);
}
?>

</html>
