<?php
include 'db.php';

if (!isset($_GET['id'])) { die("ID inválido."); }
$id = intval($_GET['id']);

$result = mysqli_query($connection, "SELECT * FROM reservation WHERE reservation_id = $id");
$data = mysqli_fetch_assoc($result);

if (!$data) { die("Reserva no encontrada."); }

if (isset($_POST['guardar'])) {

    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $phone      = $_POST['phone'];
    $email      = $_POST['email'];

    $update = "UPDATE reservation SET 
               first_name='$first_name',
               last_name='$last_name',
               phone='$phone',
               email='$email'
               WHERE reservation_id=$id";

    if (mysqli_query($connection, $update)) {
        header("Location: panel_reservas.php?editado=1");
        exit;
    } else {
        echo "Error al editar.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Reserva</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h3>✏ Editar Reserva</h3>
<a href="lista_reservas.php" class="btn btn-secondary mb-3">⬅ Volver</a>

<form method="POST" class="col-md-6">

    <label>Nombres</label>
    <input type="text" name="first_name" class="form-control" value="<?= $data['first_name'] ?>" required>

    <label>Apellidos</label>
    <input type="text" name="last_name" class="form-control" value="<?= $data['last_name'] ?>" required>

    <label>Teléfono</label>
    <input type="text" name="phone" class="form-control" value="<?= $data['phone'] ?>" required>

    <label>Email</label>
    <input type="email" name="email" class="form-control" value="<?= $data['email'] ?>" required>

    <button class="btn btn-primary mt-3" name="guardar">Guardar Cambios</button>

</form>

</body>
</html>
