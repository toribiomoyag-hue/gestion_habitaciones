<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("ID inválido.");
}

$id = intval($_GET['id']);

$query = "SELECT reservation.*, room_type.room_type 
          FROM reservation 
          INNER JOIN room_type ON reservation.room_type_id = room_type.room_type_id
          WHERE reservation_id = $id";

$result = mysqli_query($connection, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Reserva no encontrada.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Reserva</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h3>📄 Detalle de la Reserva</h3>
<a href="lista_reservas.php" class="btn btn-secondary mb-3">⬅ Volver</a>

<table class="table table-bordered">
    <?php foreach ($data as $campo => $valor): ?>
        <tr>
            <th><?= strtoupper($campo) ?></th>
            <td><?= $valor ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
