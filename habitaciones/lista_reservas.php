<?php
include 'db.php';

// Obtener tipos de habitación para el filtro
$tipos = mysqli_query($connection, "SELECT * FROM room_type");

$where = " WHERE 1=1 ";

// FILTRO POR TIPO
if (!empty($_GET['tipo'])) {
    $tipo = intval($_GET['tipo']);
    $where .= " AND reservation.room_type_id = $tipo ";
}

// BUSCADOR
if (!empty($_GET['buscar'])) {
    $buscar = mysqli_real_escape_string($connection, $_GET['buscar']);
    $where .= " AND (first_name LIKE '%$buscar%' 
                 OR last_name LIKE '%$buscar%'
                 OR phone LIKE '%$buscar%'
                 OR email LIKE '%$buscar%')";
}

$query = "SELECT reservation.*, room_type.room_type 
          FROM reservation 
          INNER JOIN room_type ON reservation.room_type_id = room_type.room_type_id
          $where
          ORDER BY reservation_id DESC";

$result = mysqli_query($connection, $query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Panel de Reservas - HabitLima</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
.btn-icon { padding: 6px 10px; border-radius: 5px; }
.btn-ver { background: #17a2b8; color: white; }
.btn-editar { background: #ffc107; color: black; }
.btn-eliminar { background: #dc3545; color: white; }
</style>
</head>
<body class="p-4">

<h2 class="mb-4">📋 Panel de Gestión de Reservas</h2>

<!-- FILTROS -->
<form method="GET" class="mb-4 row">

    <div class="col-md-3">
        <label><b>Filtrar por tipo</b></label>
        <select name="tipo" class="form-control">
            <option value="">Todos</option>
            <?php while ($t = mysqli_fetch_assoc($tipos)): ?>
                <option value="<?= $t['room_type_id'] ?>" 
                    <?= (isset($_GET['tipo']) && $_GET['tipo'] == $t['room_type_id']) ? 'selected':'' ?>>
                    <?= $t['room_type'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-3">
        <label><b>Buscar</b></label>
        <input type="text" name="buscar" class="form-control"
               placeholder="Nombre, email, teléfono"
               value="<?= $_GET['buscar'] ?? '' ?>">
    </div>

    <div class="col-md-2 mt-4">
        <button class="btn btn-primary w-100">Aplicar</button>
    </div>

    <div class="col-md-2 mt-4">
        <a href="export_excel.php" class="btn btn-success w-100">📥 Exportar Excel</a>
    </div>

</form>

<!-- TABLA -->
<table class="table table-bordered table-striped">
<thead class="thead-dark">
<tr>
    <th>ID</th>
    <th>Tipo Hab.</th>
    <th>Hab.</th>
    <th>Nombres</th>
    <th>Teléfono</th>
    <th>Ingreso</th>
    <th>Salida</th>
    <th>Total</th>
    <th>Acciones</th>
</tr>
</thead>
<tbody>

<?php while ($row = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= $row['reservation_id'] ?></td>
    <td><?= $row['room_type'] ?></td>
    <td><?= $row['room_id'] ?></td>
    <td><?= $row['first_name'].' '.$row['last_name'] ?></td>
    <td><?= $row['phone'] ?></td>
    <td><?= $row['check_in'] ?></td>
    <td><?= $row['check_out'] ?></td>
    <td>S/ <?= number_format($row['total'], 2) ?></td>

    <td>
        <a class="btn-icon btn-ver" href="ver_reserva.php?id=<?= $row['reservation_id'] ?>">
            <i class="fa fa-eye"></i>
        </a>
        <a class="btn-icon btn-editar" href="editar_reserva.php?id=<?= $row['reservation_id'] ?>">
            <i class="fa fa-edit"></i>
        </a>
        <a class="btn-icon btn-eliminar"
           href="eliminar_reserva.php?id=<?= $row['reservation_id'] ?>"
           onclick="return confirm('¿Eliminar esta reserva?');">
            <i class="fa fa-trash"></i>
        </a>
    </td>
</tr>
<?php endwhile; ?>

</tbody>
</table>

</body>
</html>
