<?php
$servername = "localhost";
$username   = "rapijj2_ksanch";
$password   = "945043275San$#";
$dbname     = "rapijj2_habitlima";

$conn = mysqli_connect($servername, $username, $password, $dbname);

$id = $_GET['id'];

$sql = "DELETE FROM consulta WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: mostrar_consultas.php?msg=eliminado");
} else {
    echo "Error al eliminar.";
}

mysqli_close($conn);
?>
