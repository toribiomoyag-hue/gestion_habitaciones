<?php
include 'db.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=reservas_habitlima.xls");

$query = "SELECT * FROM reservation ORDER BY reservation_id DESC";
$result = mysqli_query($connection, $query);

echo "<table border='1'>";
echo "<tr>
        <th>ID</th>
        <th>Tipo Hab.</th>
        <th>Hab.</th>
        <th>Nombres</th>
        <th>Apellidos</th>
        <th>Teléfono</th>
        <th>Email</th>
        <th>Check In</th>
        <th>Check Out</th>
        <th>Adultos</th>
        <th>Niños</th>
        <th>Nota</th>
        <th>Total</th>
        <th>Fecha Registro</th>
      </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    foreach ($row as $value) {
        echo "<td>{$value}</td>";
    }
    echo "</tr>";
}

echo "</table>";
