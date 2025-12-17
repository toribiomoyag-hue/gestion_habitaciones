<?php
// =====================================
// CONEXIÓN DIRECTA
// =====================================
$connection = mysqli_connect(
    "localhost",
    "rapijj2_ksanch",
    "945043275San$#",
    "rapijj2_reserva"
);

if (!$connection) {
    die("Error de conexión: " . mysqli_connect_error());
}

// =====================================
// CONSULTA A LA TABLA payment_methods
// =====================================
$query = "SELECT * FROM payment_methods ORDER BY payment_id DESC";
$result = mysqli_query($connection, $query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Métodos de Pago</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            box-shadow: 0px 2px 10px rgba(0,0,0,0.1);
            margin-top: 20px;
        }

        th {
            background: #0066cc;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f1f1f1;
        }

        .btn {
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }

        .view { background: #28a745; }   /* Verde */
        .edit { background: #ffc107; color: black; }  /* Amarillo */
        .delete { background: #dc3545; } /* Rojo */

        .top-btn {
            background: #007bff;
            padding: 10px 15px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
        }

    </style>
</head>

<body>

<h2>Lista de Métodos de Pago</h2>

<a href="index.php" class="top-btn">⟵ Volver</a>

<table>
    <tr>
        <th>ID</th>
        <th>Método</th>
        <th>Número Tarjeta</th>
        <th>Exp</th>
        <th>Teléfono</th>
        <th>Código Transacción</th>
        <th>Fecha</th>
        <th>Acciones</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['payment_id']; ?></td>
            <td><?= $row['payment_method']; ?></td>
            <td><?= $row['card_number'] ?: '-'; ?></td>
            <td><?= $row['card_exp'] ?: '-'; ?></td>
            <td><?= $row['phone_number'] ?: '-'; ?></td>
            <td><?= $row['transaction_code'] ?: '-'; ?></td>
            <td><?= $row['created_at']; ?></td>

            <td style="display:flex; gap:5px;">

    <!-- BOTÓN VER -->
    <a class="btn view" 
       href="view_payment.php?id=<?= $row['payment_id']; ?>" 
       title="Ver detalles">
        👁 Ver
    </a>

    <!-- BOTÓN EDITAR -->
    <a class="btn edit" 
       href="edit_payment.php?id=<?= $row['payment_id']; ?>" 
       title="Editar registro">
        ✏️ Editar
    </a>

    <!-- BOTÓN ELIMINAR -->
    <a class="btn delete" 
       href="delete_payment.php?id=<?= $row['payment_id']; ?>"
       onclick="return confirm('¿Seguro que deseas eliminar este registro?');"
       title="Eliminar registro">
        🗑 Eliminar
    </a>

</td>

        </tr>
    <?php } ?>

</table>

</body>
</html>
