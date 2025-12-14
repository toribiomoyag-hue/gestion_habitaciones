<?php
include "includes/connection.php"; // tu conexión

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // =============================
    // 1. DATOS DE LA RESERVA
    // =============================
    $room_id       = $_POST['room_no'];
    $check_in      = $_POST['check_in_date'];
    $check_out     = $_POST['check_out_date'];
    $total_price   = $_POST['total_price'];

    // =============================
    // 2. DATOS DEL CLIENTE
    // =============================
    $first_name  = $_POST['first_name'];
    $last_name   = $_POST['last_name'];
    $contact_no  = $_POST['contact_no'];
    $email       = $_POST['email'];
    $id_card_id  = $_POST['id_card_id'];
    $id_card_no  = $_POST['id_card_no'];
    $address     = $_POST['address'];

    // =============================
    // 3. MÉTODO DE PAGO
    // =============================
    $payment_method   = $_POST['payment_method'];
    $card_number      = $_POST['card_number'] ?? NULL;
    $card_exp         = $_POST['card_exp'] ?? NULL;
    $card_cvv         = $_POST['card_cvv'] ?? NULL;
    $phone_number     = $_POST['phone_number'] ?? NULL;
    $transaction_code = $_POST['transaction_code'] ?? NULL;

    // ===========================================
    // 4. INSERTAR RESERVACIÓN EN TABLA reservation
    // ===========================================
    $sql_res = "INSERT INTO reservation (room_id, check_in, check_out, total_price, payment_status)
                VALUES ('$room_id', '$check_in', '$check_out', '$total_price', 'Pagado')";

    if (!mysqli_query($connection, $sql_res)) {
        echo "Error al guardar reserva: " . mysqli_error($connection);
        exit;
    }

    // Obtener ID de la reserva recién creada
    $reservation_id = mysqli_insert_id($connection);

    // ===========================================
    // 5. INSERTAR CLIENTE EN customer_details
    // ===========================================
    $sql_customer = "INSERT INTO customer_details 
        (reservation_id, first_name, last_name, contact_no, email, id_card_type, id_card_no, address)
        VALUES
        ('$reservation_id', '$first_name', '$last_name', '$contact_no', '$email', '$id_card_id', '$id_card_no', '$address')";

    if (!mysqli_query($connection, $sql_customer)) {
        echo "Error al guardar cliente: " . mysqli_error($connection);
        exit;
    }

    // ===========================================
    // 6. INSERTAR PAGO EN payment_methods
    // ===========================================
    $sql_payment = "INSERT INTO payment_methods
        (reservation_id, payment_method, card_number, card_expiry, card_cvv, phone_number, transaction_code)
        VALUES
        ('$reservation_id', '$payment_method', '$card_number', '$card_exp', '$card_cvv', '$phone_number', '$transaction_code')";

    if (!mysqli_query($connection, $sql_payment)) {
        echo "Error al guardar método de pago: " . mysqli_error($connection);
        exit;
    }

    echo "success";
}
?>
