<?php
// Datos de conexión
$servername = "localhost";
$username   = "rapijj2_ksanch";
$password   = "945043275San$#";
$dbname     = "rapijj2_habitlima";

// Conexión
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Verificar conexión
if (!$conn) {
    die("❌ Error de conexión: " . mysqli_connect_error());
}

// Consulta
$sql = "SELECT * FROM consulta ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultas</title>

    <style>
        table {
            width: 70%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 10px;
        }
        th {
            background-color: #eee;
        }
        .btn {
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 5px;
            color: white;
            font-size: 14px;
        }
        .editar { background: #007bff; }
        .eliminar { background: #dc3545; }
        .ver { background: #28a745; }
    </style>
</head>
<body>

<center><h2>📋 Consultas registradas</h2></center>

<center><table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Dirección</th>
            <th>Mensaje</th>
            <th>Fecha</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($fila = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $fila['id'] ?></td>
                    <td><?= $fila['nombre'] ?></td>
                    <td><?= $fila['correo'] ?></td>
                    <td><?= $fila['telefono'] ?></td>
                    <td><?= $fila['direccion'] ?></td>
                    <td style="white-space: normal; word-wrap: break-word; max-width: 210px;">
    <?= $fila['mensaje'] ?>
</td>

                    <td><?= $fila['fecha_registro'] ?></td>
                    
<td><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <a class="btn-icon ver" href="ver.php?id=<?= $fila['id'] ?>" title="Ver"><i class="fa fa-eye"></i></a>
    <a class="btn-icon editar" href="editar.php?id=<?= $fila['id'] ?>" title="Editar"><i class="fa fa-edit"></i></a>
    <a class="btn-icon eliminar" href="eliminar.php?id=<?= $fila['id'] ?>" title="Eliminar" onclick="return confirm('¿Eliminar este registro?');"><i class="fa fa-trash"></i></a>
</td>
</tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8">No hay registros.</td></tr>
        <?php endif; ?>
        <style>.btn-icon {
    padding: 8px 10px;
    border-radius: 6px;
    margin-right: 5px;
    text-decoration: none;
    display: inline-block;
    color: #fff;
    font-size: 16px;
}
td a.btn-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    vertical-align: middle;
}td {
    white-space: nowrap;
}



.btn-icon i {
    pointer-events: none;
}

/* Colores de cada acción */
.btn-icon.ver {
    background-color: #17a2b8; /* celeste */
}

.btn-icon.editar {
    background-color: #ffc107; /* amarillo */
    color: #000;
}

.btn-icon.eliminar {
    background-color: #dc3545; /* rojo */
}

/* Hover */
.btn-icon:hover {
    opacity: 0.8;
}
</style>
    </tbody>
</table></center>

</body>
</html>

<?php
mysqli_close($conn);
?>
