<?php

session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include 'conexion.php';

$sql = "
SELECT
h.fecha,
c.nombre AS cliente,
u.usuario,
h.tipo_movimiento,
h.descripcion
FROM historial_movimientos h
JOIN clientes c ON h.cliente_id = c.id
JOIN usuarios u ON h.usuario_id = u.id
ORDER BY h.fecha DESC
";

$resultado = $conexion->query($sql);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Historial</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
<?php include 'includes/menu.php'; ?>
<div class="container mt-4">

<h1>📜 Historial General</h1>

<table class="table table-bordered table-striped table-hover">

<tr>
<th>Fecha</th>
<th>Cliente</th>
<th>Usuario</th>
<th>Tipo</th>
<th>Descripción</th>
</tr>

<?php while($fila = $resultado->fetch_assoc()) { ?>

<tr>

<td><?php echo $fila['fecha']; ?></td>

<td><?php echo $fila['cliente']; ?></td>

<td><?php echo $fila['usuario']; ?></td>

<td><?php echo $fila['tipo_movimiento']; ?></td>

<td><?php echo $fila['descripcion']; ?></td>

</tr>

<?php } ?>

</table>

<a href="panel.php" class="btn btn-secondary">
⬅ Volver al Panel
</a>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>