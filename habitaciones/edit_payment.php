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

// ID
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

// SI ENVÍA FORMULARIO
if ($_POST) {

    $method = $_POST["payment_method"];
    $card_number = $_POST["card_number"] ?? NULL;
    $card_exp = $_POST["card_exp"] ?? NULL;
    $card_cvv = $_POST["card_cvv"] ?? NULL;
    $phone = $_POST["phone_number"] ?? NULL;
    $code = $_POST["transaction_code"] ?? NULL;

    $update = "UPDATE payment_methods 
               SET payment_method='$method',
                   card_number='$card_number',
                   card_exp='$card_exp',
                   card_cvv='$card_cvv',
                   phone_number='$phone',
                   transaction_code='$code'
               WHERE payment_id=$id";

    if (mysqli_query($connection, $update)) {
        echo "<script>alert('Actualizado correctamente'); window.location='pagos.php';</script>";
    } else {
        echo "Error: " . mysqli_error($connection);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Método de Pago</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; padding: 20px; }
        form {
            background: white; padding: 20px; width: 400px;
            margin: auto; border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        input, select {
            width: 100%; padding: 8px; margin: 8px 0;
            border-radius: 5px; border: 1px solid #ccc;
        }
        button {
            background: #28a745; color: white; padding: 10px 15px;
            border: none; border-radius: 5px;
        }
    </style>
</head>
<body>

<h2 style="text-align: center;">Editar Método de Pago</h2>

<form method="POST">

    <label>Método de pago</label>
    <select name="payment_method" required>
        <option <?= $data['payment_method']=="tarjeta"?"selected":"" ?>>tarjeta</option>
        <option <?= $data['payment_method']=="yape"?"selected":"" ?>>yape</option>
        <option <?= $data['payment_method']=="plin"?"selected":"" ?>>plin</option>
    </select>

    <label>Número de Tarjeta</label>
    <input type="text" name="card_number" value="<?= $data['card_number']; ?>">

    <label>Expiración</label>
    <input type="text" name="card_exp" value="<?= $data['card_exp']; ?>">

    <label>CVV</label>
    <input type="text" name="card_cvv" value="<?= $data['card_cvv']; ?>">

    <label>Teléfono</label>
    <input type="text" name="phone_number" value="<?= $data['phone_number']; ?>">

    <label>Código de Transacción</label>
    <input type="text" name="transaction_code" value="<?= $data['transaction_code']; ?>">

    <button type="submit">Actualizar</button>
</form>

</body>
</html>
