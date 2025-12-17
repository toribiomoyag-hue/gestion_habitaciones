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

// VALIDAR ID
if (!isset($_GET['id'])) {
    die("ID no proporcionado");
}

$id = intval($_GET['id']);

// CONSULTA
$query = "SELECT * FROM payment_methods WHERE payment_id = $id";
$result = mysqli_query($connection, $query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Registro no encontrado");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ver Método de Pago</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; padding: 20px; }
        .box {
            background: white; padding: 20px; width: 400px;
            margin: auto; border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        h2 { text-align: center; }
        p { font-size: 16px; }
        a { text-decoration: none; color: white; background: #007bff; padding: 8px 15px; border-radius: 5px; }
    </style>
</head>
<body>

<div class="box">
    <h2>Detalle del Pago</h2>

    <p><strong>ID:</strong> <?= $data['payment_id']; ?></p>
    <p><strong>Método:</strong> <?= $data['payment_method']; ?></p>
    <p><strong>Tarjeta:</strong> <?= $data['card_number'] ?: '-'; ?></p>
    <p><strong>Expiración:</strong> <?= $data['card_exp'] ?: '-'; ?></p>
    <p><strong>CVV:</strong> <?= $data['card_cvv'] ?: '-'; ?></p>
    <p><strong>Teléfono:</strong> <?= $data['phone_number'] ?: '-'; ?></p>
    <p><strong>Código Tx:</strong> <?= $data['transaction_code'] ?: '-'; ?></p>
    <p><strong>Fecha:</strong> <?= $data['created_at']; ?></p>

    <a href="pagos.php">Volver</a>
</div>

</body>
</html>
