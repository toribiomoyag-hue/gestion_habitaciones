<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Datos del formulario
    $nombre      = $_POST['nombre'];
    $correo      = $_POST['correo'];
    $telefono    = $_POST['telefono'];
    $motivo      = $_POST['motivo'];
    $fecha       = $_POST['fecha'];
    $hora_h      = $_POST['hora_h'];
    $hora_m      = $_POST['hora_m'];
    $hora_ampm   = $_POST['hora_ampm'];
    $hora        = "$hora_h:$hora_m $hora_ampm";
    $otro_motivo = $_POST['otro_motivo']; 

    // Datos de conexión
    $servername = "localhost";
    $username   = "rapijj2_ksanch";
    $password   = "945043275San$#";
    $dbname     = "rapijj2_reserva";

    // Conexión
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if (!$conn) {
        die("❌ Error en la conexión: " . mysqli_connect_error());
    }

    // Insertar datos
    $sql = "INSERT INTO reservas (nombre, correo, telefono, motivo, fecha, hora, otro_motivo)
            VALUES ('$nombre', '$correo', '$telefono', '$motivo', '$fecha', '$hora', '$otro_motivo')";

    if (mysqli_query($conn, $sql)) {
        echo "<h3>✅ Datos guardados correctamente.</h3>";
        echo "<a href='index.php'>Volver</a>";
    } else {
        echo "<h3>❌ Error al guardar datos: " . mysqli_error($conn) . "</h3>";
    }

    mysqli_close($conn);
}
?>
