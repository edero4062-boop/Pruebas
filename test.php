<?php
// Incluimos Database y User
require_once __DIR__ . "/models/Database.php";
require_once __DIR__ . "/models/User.php";

// Comprobar si la clase Database existe
if(class_exists('Database')) {
    echo "La clase Database existe ✔<br>";
} else {
    echo "La clase Database NO existe ❌<br>";
}

// Crear objeto User
$user = new User();
var_dump($user); // Muestra el objeto y la conexión
