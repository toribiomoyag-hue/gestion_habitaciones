<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pagos</title>

    <!-- BOOTSTRAP -->
    <link rel="stylesheet" 
          href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <style>
        .payment-box {
            background: #aaf1b6ff;
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        
        }
    </style>
</head>

<body>

<div class="container">
    <div class="payment-box">

    <h2 class="text-center">Seleccione método de pago</h2>

    <form action="save_payment.php" method="POST">

        <div class="form-group">
            <label>Método de pago</label>
            <select class="form-control"
                    id="payment_method"
                    name="payment_method"
                    onchange="showPaymentFields()"
                    required>
                <option disabled selected>Seleccione un método</option>
                <option value="tarjeta">Tarjeta crédito / débito</option>
                <option value="efectivo">Efectivo</option>
                <option value="transferencia">Transferencia bancaria</option>
                <option value="yape">Yape</option>
                <option value="plin">Plin</option>
            </select>
        </div>

        <!-- TARJETA -->
        <div id="card_fields" class="form-group" style="display:none;">
            <label>Número de tarjeta</label>
            <input type="text" class="form-control" name="card_number">
        </div>

        <div id="card_expiry" class="form-group" style="display:none;">
            <label>Fecha expiración (MM/AA)</label>
            <input type="text" class="form-control" name="card_exp">
        </div>

        <div id="card_cvv" class="form-group" style="display:none;">
            <label>CVV</label>
            <input type="text" class="form-control" name="card_cvv">
        </div>

        <!-- YAPE / PLIN -->
        <div id="phone_fields" class="form-group" style="display:none;">
            <label>Número celular</label>
            <input type="text" class="form-control" name="phone_number">
        </div>

        <!-- TRANSFERENCIA -->
        <div id="transfer_fields" class="form-group" style="display:none;">
            <label>Código de operación</label>
            <input type="text" class="form-control" name="transaction_code">
        </div>

    <button type="submit" class="">
    Guardar Método de Pago
</button>


    </form>

    </div>
</div>

<script src="payment_script.js"></script>

</body>
</html>
