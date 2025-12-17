<?php
$servername = "localhost";
$username   = "rapijj2_ksanch";
$password   = "945043275San$#";
$dbname     = "rapijj2_habitlima";

$conn = mysqli_connect($servername, $username, $password, $dbname);

$id = $_GET['id'];

$sql = "SELECT * FROM consulta WHERE id = $id";
$result = mysqli_query($conn, $sql);
$dato = mysqli_fetch_assoc($result);
?>

<h2>📄 Detalle de consulta</h2>
<p><strong>Nombre:</strong> <?= $dato['nombre'] ?></p>
<p><strong>Correo:</strong> <?= $dato['correo'] ?></p>
<p><strong>Teléfono:</strong> <?= $dato['telefono'] ?></p>
<p><strong>Dirección:</strong> <?= $dato['direccion'] ?></p>
<p><strong>Mensaje:</strong> <?= $dato['mensaje'] ?></p>
<p><strong>Fecha:</strong> <?= $dato['fecha_registro'] ?></p>

<a href="mostrar_consultas.php">⬅ Volver</a>
