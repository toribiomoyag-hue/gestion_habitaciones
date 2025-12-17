<?php
// ============================
//  CONEXIÓN A LA BASE DE DATOS
// ============================
$connection = mysqli_connect(
    "localhost",
    "rapijj2_ksanch",
    "945043275San$#",
    "rapijj2_reserva"
);

if (!$connection) {
    die("Error de conexión: " . mysqli_connect_error());
}

// ============================
//  VALIDAR DATOS DEL FORMULARIO
// ============================
if (!isset($_POST["payment_method"])) {
    die("Error: No se envió método de pago.");
}

$method = $_POST["payment_method"];

$card_number      = $_POST["card_number"]      ?? NULL;
$card_exp         = $_POST["card_exp"]         ?? NULL;
$card_cvv         = $_POST["card_cvv"]         ?? NULL;
$phone_number     = $_POST["phone_number"]     ?? NULL;
$transaction_code = $_POST["transaction_code"] ?? NULL;

// ============================
//  QUERY CORRECTA
// ============================
$query = "INSERT INTO payment_methods
(payment_method, card_number, card_exp, card_cvv, phone_number, transaction_code)
VALUES (?, ?, ?, ?, ?, ?)";

// ============================
//  PREPARAR STATEMENT
// ============================
$stmt = mysqli_prepare($connection, $query);

if (!$stmt) {
    die("Error al preparar sentencia: " . mysqli_error($connection));
}

// ============================
//  PASAR PARÁMETROS
// ============================
mysqli_stmt_bind_param(
    $stmt,
    "ssssss",
    $method,
    $card_number,
    $card_exp,
    $card_cvv,
    $phone_number,
    $transaction_code
);

// ============================
//  EJECUTAR
// ============================
if (mysqli_stmt_execute($stmt)) {
    echo "<h3 style='color:green;'>Método de pago guardado correctamente.</h3>";
    echo "<a href='pagos.php'>Volver</a>";
} else {
    echo "Error al ejecutar: " . mysqli_error($connection);
}

?>
