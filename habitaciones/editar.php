<?php
$servername = "localhost";
$username   = "rapijj2_ksanch";
$password   = "945043275San$#";
$dbname     = "rapijj2_habitlima";

$conn = mysqli_connect($servername, $username, $password, $dbname);

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $mensaje = $_POST['mensaje'];

    $sql = "UPDATE consulta SET 
            nombre='$nombre',
            correo='$correo',
            telefono='$telefono',
            direccion='$direccion',
            mensaje='$mensaje'
            WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: mostrar_consultas.php?msg=editado");
    } else {
        echo "Error al actualizar.";
    }
}

$sql = "SELECT * FROM consulta WHERE id = $id";
$result = mysqli_query($conn, $sql);
$dato = mysqli_fetch_assoc($result);
?>

<h2>✏ Editar consulta</h2>

<form method="POST">
    Nombre: <input type="text" name="nombre" value="<?= $dato['nombre'] ?>"><br><br>
    Correo: <input type="email" name="correo" value="<?= $dato['correo'] ?>"><br><br>
    Teléfono: <input type="text" name="telefono" value="<?= $dato['telefono'] ?>"><br><br>
    Dirección: <input type="text" name="direccion" value="<?= $dato['direccion'] ?>"><br><br>
    Mensaje: <textarea name="mensaje"><?= $dato['mensaje'] ?></textarea><br><br>

    <button type="submit">Guardar cambios</button>
</form>

<a href="mostrar_consultas.php">⬅ Volver</a>
