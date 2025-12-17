<?php
require 'database.php';

if (!isset($_GET['id'])) {
    die("ID de pago no especificado.");
}

$payment_id = $_GET['id'];

$sql = "SELECT * FROM payments WHERE payment_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $payment_id);
$stmt->execute();
$result = $stmt->get_result();
$payment = $result->fetch_assoc();

if (!$payment) {
    die("Pago no encontrado.");
}

// Guardar edición
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $client_name = $_POST['client_name'];
    $amount      = $_POST['amount'];
    $method      = $_POST['method'];

    $update = "UPDATE payments SET client_name=?, amount=?, payment_method=? WHERE payment_id=?";
    $stmt2 = $conn->prepare($update);
    $stmt2->bind_param("sdsi", $client_name, $amount, $method, $payment_id);

    if ($stmt2->execute()) {
        header("Location: view_invoice.php?id=" . $payment_id);
        exit;
    } else {
        echo "Error al guardar cambios.";
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Factura</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .container { width: 500px; margin: auto; padding: 20px; border: 1px solid #ccc; }
        .row { margin-bottom: 15px; }
        label { display: block; font-weight: bold; }
        input, select { width: 100%; padding: 8px; }
        .btn { background: #3F51B5; padding: 8px 12px; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Editar Factura</h2>

    <form method="POST">
        <div class="row">
            <label>Cliente</label>
            <input type="text" name="client_name" value="<?= $payment['client_name']; ?>" required>
        </div>

        <div class="row">
            <label>Monto</label>
            <input type="number" step="0.01" name="amount" value="<?= $payment['amount']; ?>" required>
        </div>

        <div class="row">
            <label>Método de pago</label>
            <select name="method">
                <option value="tarjeta" <?= $payment['payment_method'] === 'tarjeta' ? 'selected' : ''; ?>>Tarjeta</option>
                <option value="yape" <?= $payment['payment_method'] === 'yape' ? 'selected' : ''; ?>>Yape</option>
                <option value="plin" <?= $payment['payment_method'] === 'plin' ? 'selected' : ''; ?>>Plin</option>
            </select>
        </div>

        <button class="btn" type="submit">Guardar</button>
        <a class="btn" href="view_invoice.php?id=<?= $payment['payment_id']; ?>">Cancelar</a>
    </form>
</div>

</body>
</html>
