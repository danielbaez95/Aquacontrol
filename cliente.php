<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include 'conexion.php';

if (!isset($_GET['id'])) {
    header("Location: clientes.php");
    exit;
}

$id = $_GET['id'];

$sql = "
SELECT *
FROM clientes
WHERE id = '$id'
";

$resultado = $conexion->query($sql);

$cliente = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Ficha del Cliente</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<?php include 'menu.php'; ?>
<div class="container mt-4">

<h1 class="mb-4">
👤 Ficha del Cliente
</h1>

<div class="card mb-4">

<div class="card-header">
    <h3><?php echo $cliente['nombre']; ?></h3>
</div>

<div class="card-body">

<p>
<strong>📞 Teléfono:</strong>
<?php echo $cliente['telefono']; ?>
</p>

<p>
<strong>📍 Dirección:</strong>
<?php echo $cliente['direccion']; ?>
</p>

<p>
<strong>💰 Debe dinero:</strong>
$<?php echo $cliente['deuda_dinero']; ?>
</p>

<p>
<strong>🧴 Debe envases:</strong>
<?php echo $cliente['deuda_envases']; ?>
</p>

<p>
<strong>📝 Notas:</strong>
<?php echo $cliente['notas']; ?>
</p>

</div>

</div>

<div class="card mb-4">

<div class="card-header">
    📅 Días asignados
</div>

<div class="card-body">

<?php

$dias = $conexion->query("
SELECT dias.nombre
FROM cliente_dias
INNER JOIN dias
ON cliente_dias.dia_id = dias.id
WHERE cliente_dias.cliente_id = '$id'
");

while($dia = $dias->fetch_assoc()) {

    echo "<span class='badge bg-primary me-2'>";
    echo $dia['nombre'];
    echo "</span>";
}
?>

</div>

</div>

<div class="card mb-4">

<div class="card-header">
    📜 Historial
</div>

<div class="card-body">

<?php

$historial = $conexion->query("
SELECT *
FROM historial_movimientos
WHERE cliente_id = '$id'
ORDER BY fecha DESC
");

while($mov = $historial->fetch_assoc()) {

    echo "<div class='border rounded p-2 mb-2'>";

    echo "<strong>";
    echo $mov['fecha'];
    echo "</strong>";

    echo " - ";

    echo $mov['tipo_movimiento'];

    echo "<br>";

    echo $mov['descripcion'];

    echo "</div>";
}
?>

</div>

</div>

<div class="d-grid gap-2">

<a
href="registrar_entrega.php?id=<?php echo $id; ?>"
class="btn btn-success">
🚚 Registrar Entrega
</a>

<a
href="registrar_pago.php?id=<?php echo $id; ?>"
class="btn btn-primary">
💰 Registrar Pago
</a>

<a
href="agregar_deuda.php?id=<?php echo $id; ?>"
class="btn btn-warning">
➕ Agregar Deuda
</a>

<a
href="clientes.php"
class="btn btn-secondary">
⬅ Volver
</a>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>