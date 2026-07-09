<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include 'conexion.php';

$id = $_GET['id'];

$sql = "SELECT * FROM clientes WHERE id='$id'";
$resultado = $conexion->query($sql);

$cliente = $resultado->fetch_assoc();

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $deuda_dinero = $_POST['deuda_dinero'];
    $deuda_envases = $_POST['deuda_envases'];
    $notas = $_POST['notas'];

    $update = "
    UPDATE clientes
    SET
        nombre='$nombre',
        telefono='$telefono',
        direccion='$direccion',
        deuda_dinero='$deuda_dinero',
        deuda_envases='$deuda_envases',
        notas='$notas'
    WHERE id='$id'
    ";

    if ($conexion->query($update)) {

        $mensaje = "Cliente actualizado correctamente";

        $resultado = $conexion->query("
        SELECT *
        FROM clientes
        WHERE id='$id'
        ");

        $cliente = $resultado->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Editar Cliente</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
<?php include 'includes/menu.php'; ?>
<div class="container mt-4">

<h1>✏️ Editar Cliente</h1>

<?php if($mensaje != '') { ?>

<div class="alert alert-success">
    <?php echo $mensaje; ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-3">
<label>Nombre</label>
<input
type="text"
name="nombre"
class="form-control"
value="<?php echo $cliente['nombre']; ?>">
</div>

<div class="mb-3">
<label>Teléfono</label>
<input
type="text"
name="telefono"
class="form-control"
value="<?php echo $cliente['telefono']; ?>">
</div>

<div class="mb-3">
<label>Dirección</label>
<input
type="text"
name="direccion"
class="form-control"
value="<?php echo $cliente['direccion']; ?>">
</div>

<div class="mb-3">
<label>Debe dinero</label>
<input
type="number"
step="0.01"
name="deuda_dinero"
class="form-control"
value="<?php echo $cliente['deuda_dinero']; ?>">
</div>

<div class="mb-3">
<label>Debe envases</label>
<input
type="number"
name="deuda_envases"
class="form-control"
value="<?php echo $cliente['deuda_envases']; ?>">
</div>

<div class="mb-3">
<label>Notas</label>
<textarea
name="notas"
class="form-control"><?php echo $cliente['notas']; ?></textarea>
</div>

<button type="submit" class="btn btn-warning">
Actualizar Cliente
</button>

<a href="clientes.php" class="btn btn-secondary">
Volver
</a>

</form>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>