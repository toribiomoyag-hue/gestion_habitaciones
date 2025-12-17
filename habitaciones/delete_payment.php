<?php
// CONEXIÓN
$connection = mysqli_connect(
    "localhost",
    "rapijj2_ksanch",
    "945043275San$#",
    "rapijj2_reserva"
);

if (!$connection) {
    die("Error de conexión: " . mysqli_connect_error());
}

if (!isset($_GET['id'])) {
    die("ID no proporcionado");
}

$id = intval($_GET['id']);

// BORRAR
$query = "DELETE FROM payment_methods WHERE payment_id = $id";

if (mysqli_query($connection, $query)) {
    echo "<script>alert('Registro eliminado'); window.location='pagos.php';</script>";
} else {
    echo "Error al eliminar: " . mysqli_error($connection);
}
?>
