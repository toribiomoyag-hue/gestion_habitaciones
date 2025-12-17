<?php
// Datos de conexión
$host = "localhost";
$user = "rapijj2_ksanch";
$pass = "945043275San$#";
$db   = "rapijj2_reserva";

// Crear conexión
$connection = mysqli_connect($host, $user, $pass, $db);

// Verificar conexión
if (!$connection) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Si quieres, no mostramos mensaje de éxito para que no aparezca en la página
// echo "Conexión exitosa";
?>
