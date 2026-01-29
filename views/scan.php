<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Funcionalidad Monivox</title>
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

<header><h1>Funcionamiento de la app</h1></header>

<main>
  <section>
    <h2>Reconocimiento de dinero</h2>
    <p>Apunta la cámara hacia el billete o moneda y el sistema lo identificará...</p>
  </section>
  <section id="como-funciona">
    <h3>¿Cómo funciona?</h3>
    <ol>
      <li>Apunta la cámara</li>
      <li>Presiona escanear o usa comando de voz</li>
      <li>Escucha el valor detectado</li>
    </ol>
  </section>
</main>
</body>
</html>
