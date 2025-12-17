<?php
include 'db.php';

if (!isset($_GET['id'])) { die("ID inválido."); }

$id = intval($_GET['id']);

$query = "DELETE FROM reservation WHERE reservation_id = $id";

if (mysqli_query($connection, $query)) {
    header("Location: lista_reservas.php?eliminado=1");
    exit;
} else {
    echo "Error al eliminar.";
}
?>
