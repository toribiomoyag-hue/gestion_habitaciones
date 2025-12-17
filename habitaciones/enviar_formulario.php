<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Datos del formulario
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);
    $mensaje = trim($_POST['mensaje']);

    // Datos de conexión (los que tú usas en cPanel)
    $servername = "localhost";
    $username   = "rapijj2_ksanch";
    $password   = "945043275San$#";
    $dbname     = "rapijj2_habitlima";

    // Conexión correcta
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    // Verificar conexión
    if (!$conn) {
        die("❌ Error en la conexión: " . mysqli_connect_error());
    }

    // Insertar datos
    $sql = "INSERT INTO consulta (nombre, correo, telefono, direccion, mensaje)
            VALUES ('$nombre', '$correo', '$telefono', '$direccion', '$mensaje')";

    if (mysqli_query($conn, $sql)) {
        echo "<h3>✅ Datos guardados correctamente.</h3>";
         echo "<a href='index.php'>Volver</a>";
    } else {
        echo "<h3>❌ Error al guardar datos: " . mysqli_error($conn) . "</h3>";
    }

    mysqli_close($conn);
}
?>
