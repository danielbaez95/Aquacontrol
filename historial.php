<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include 'conexion.php';

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $cliente_id = $_POST['cliente_id'];
    $tipo = $_POST['tipo'];
    $descripcion = $_POST['descripcion'];

    $usuario = $_SESSION['usuario'];

    $consultaUsuario = $conexion->query("
    SELECT id
    FROM usuarios
    WHERE usuario='$usuario'
    ");

    $datosUsuario = $consultaUsuario->fetch_assoc();

    $usuario_id = $datosUsuario['id'];

    $sql = "
    INSERT INTO historial_movimientos
    (cliente_id, usuario_id, tipo_movimiento, descripcion)
    VALUES
    ('$cliente_id','$usuario_id','$tipo','$descripcion')
    ";

    $conexion->query($sql);

    $mensaje = "Movimiento registrado correctamente";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Registrar Movimiento</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
<?php include 'includes/menu.php'; ?>
<div class="container mt-4">

<h1>📝 Registrar Movimiento</h1>

<?php if($mensaje != '') { ?>
<div class="alert alert-success">
<?php echo $mensaje; ?>
</div>
<?php } ?>

<form method="POST">

<div class="mb-3">

<label>Cliente</label>

<select name="cliente_id" class="form-select">

<?php

$clientes = $conexion->query("
SELECT *
FROM clientes
ORDER BY nombre
");

while($cliente = $clientes->fetch_assoc()) {

echo "<option value='{$cliente['id']}'>
{$cliente['nombre']}
</option>";

}
?>

</select>

</div>

<div class="mb-3">

<label>Tipo</label>

<select name="tipo" class="form-select">

<option>Pago</option>
<option>Entrega</option>
<option>Devolución</option>
<option>Otro</option>

</select>

</div>

<div class="mb-3">

<label>Descripción</label>

<textarea
name="descripcion"
class="form-control"
required></textarea>

</div>

<button type="submit" class="btn btn-success">
Guardar Movimiento
</button>

<a href="panel.php" class="btn btn-secondary">
Volver
</a>

</form>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>