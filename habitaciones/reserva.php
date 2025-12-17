<?php
include_once 'db.php';

// Obtener tipos de habitación
$query = "SELECT * FROM room_type";
$result = mysqli_query($connection, $query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>HABITLIMA | Alquiler de habitaciones</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicons -->
    <link href="img/habitlima.png" rel="icon">
    <link href="img/habitlima.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,700|Raleway:100,200,300,400,500,600,700,800,900" rel="stylesheet">

    <!-- Vendor CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="vendor/slick/slick.css" rel="stylesheet">
    <link href="vendor/slick/slick-theme.css" rel="stylesheet">
    <link href="vendor/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet">

    <!-- Main CSS -->
    <link href="css/hover-style.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="p-4">

<header id="header">
    <a href="index.php" class="logo"><img src="img/habitlima.png" alt="logo"></a>
    <div class="phone">
        <a href="https://wa.me/51934567890" target="_blank" class="btn btn-success">
            <i class="fa fa-whatsapp"></i> WhatsApp
        </a>
        <span style="margin-left:10px;">+51 934 567 890</span>
    </div>
    <div class="mobile-menu-btn"><i class="fa fa-bars"></i></div>
    <nav class="main-menu top-menu">
        <ul>
            <li><a href="index.php">Hogar</a></li>
            <li><a href="about.html">Sobre Nosotros</a></li>
            <li><a href="room.html">Apartamentos</a></li>
            <li><a href="amenities.html">Comodidades</a></li>
            <li class="active"><a href="reserva.php">Reserva</a></li>
            <li><a href="contact.php">Contactenos</a></li>
            <li><a href="https://rapiprogramacionwebjj.net.pe/d4/login.php">Login</a></li>
        </ul>
    </nav>
</header>

<div class="container">
    <h2>Formulario de Reserva</h2>
    <form action="procesar_reserva.php" method="POST">

        <div class="form-group">
            <label>Tipo de Habitación</label>
            <select class="form-control" name="room_type_id" id="room_type" required>
                <option value="">Selecciona</option>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <option value="<?= $row['room_type_id']; ?>" data-precio="<?= $row['price']; ?>">
                        <?= $row['room_type']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Habitación</label>
            <select name="room_id" id="room_id" class="form-control" required>
    <option value="">Selecciona habitación</option>
</select>

        </div>

        <div class="form-group">
            <label>Nombres</label>
            <input type="text" name="first_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Apellidos</label>
            <input type="text" name="last_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Teléfono</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Check In</label>
            <div class="input-group date" id="check_in" data-target-input="nearest">
                <input type="text" name="check_in" class="form-control datetimepicker-input" data-target="#check_in" required />
                <div class="input-group-append" data-target="#check_in" data-toggle="datetimepicker">
                    <span class="input-group-text">📅</span>
                </div>
            </div>
        </div>
        <div class="form-group">
            <label>Check Out</label>
            <div class="input-group date" id="check_out" data-target-input="nearest">
                <input type="text" name="check_out" class="form-control datetimepicker-input" data-target="#check_out" required />
                <div class="input-group-append" data-target="#check_out" data-toggle="datetimepicker">
                    <span class="input-group-text">📅</span>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>Adultos</label>
            <input type="number" name="adult" class="form-control" required min="1">
        </div>
        <div class="form-group">
            <label>Niños</label>
            <input type="number" name="children" class="form-control" required min="0">
        </div>

        <div class="form-group">
            <label>Nota especial</label>
            <input type="text" name="special_request" class="form-control">
        </div>

        <div class="alert alert-info">
            <p><strong>Días:</strong> <span id="dias">0</span></p>
            <p><strong>Precio por día:</strong> S/ <span id="precio_dia">0</span></p>
            <p><strong>Total:</strong> S/ <span id="total">0</span></p>
           <button class="btn btn-success"><a href="https://rapiprogramacionwebjj.net.pe/gk/pagos.php">Método de pago</a></button> 
        </div>

        <button type="submit" class="btn btn-success">Reservar</button>
    </form>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/tempusdominus-bootstrap-4/5.39.0/js/tempusdominus-bootstrap-4.min.js"></script>

<script>
$(document).ready(function() {
    $('#check_in').datetimepicker({ format: 'YYYY-MM-DD' });
    $('#check_out').datetimepicker({ format: 'YYYY-MM-DD' });

    // Cuando cambia el tipo de habitación
    $('#room_type').on('change', function() {
        let typeId = $(this).val();
        fetchRooms(typeId);
        updatePrice();  // Actualiza precio por día
    });

    // --- Cargar habitaciones según tipo ---
    function fetchRooms(typeId) {
        if (!typeId) {
            $('#room_id').html('<option value="">Selecciona habitación</option>');
            $('#precio_dia').text(0);
            $('#total').text(0);
            return;
        }

        $.ajax({
            url: "fetch_rooms.php",
            type: "GET",
            data: { room_type_id: typeId },
            success: function(data) {
                $("#room_id").html(data); // SE CORRIGE: se llena room_id
                updatePrice();
            }
        });
    }

    // --- Actualizar precio por tipo ---
    function updatePrice() {
        let price = $("#room_type option:selected").data("precio") || 0;
        $("#precio_dia").text(price);
        calculateTotal();
    }

    // --- Calcular total ---
    function calculateTotal() {
        let start = $("#check_in input").val();
        let end = $("#check_out input").val();
        let pricePerDay = parseFloat($("#room_type option:selected").data("precio")) || 0;

        if (start && end) {
            let s = moment(start);
            let e = moment(end);
            let days = e.diff(s, 'days');
            if (days < 1) days = 1;

            $("#dias").text(days);
            $("#total").text(days * pricePerDay);
        }
    }

    // Detectar cambios de fecha
    $("#check_in").on("change.datetimepicker", calculateTotal);
    $("#check_out").on("change.datetimepicker", calculateTotal);

});
</script>
</body>
</html>
