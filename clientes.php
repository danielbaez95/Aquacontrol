<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include 'conexion.php';

$busqueda = '';

if (isset($_GET['buscar'])) {
    $busqueda = $_GET['buscar'];
}

$sql = "
SELECT *
FROM clientes
WHERE nombre LIKE '%$busqueda%'
ORDER BY nombre
";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Clientes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
    <?php include 'menu.php'; ?>

<div class="container mt-4">

<h1 class="mb-4">
👥 Clientes
</h1>

<form method="GET" class="row g-2 mb-4">

<div class="col-md-10">
    <input
    type="text"
    name="buscar"
    class="form-control"
    placeholder="Buscar cliente..."
    value="<?php echo $busqueda; ?>">
</div>

<div class="col-md-2">
    <button type="submit" class="btn btn-primary w-100">
        Buscar
    </button>
</div>

</form>

<table class="table table-bordered table-striped table-hover">

<tr>

<th>ID</th>
<th>Nombre</th>
<th>Teléfono</th>
<th>Dirección</th>
<th>Debe Dinero</th>
<th>Debe Envases</th>
<th>Acciones</th>

</tr>

<?php while($cliente = $resultado->fetch_assoc()) { ?>

<tr>

<td><?php echo $cliente['id']; ?></td>

<td><?php echo $cliente['nombre']; ?></td>

<td><?php echo $cliente['telefono']; ?></td>

<td><?php echo $cliente['direccion']; ?></td>

<td>$<?php echo $cliente['deuda_dinero']; ?></td>

<td><?php echo $cliente['deuda_envases']; ?></td>

<td>

<a
class="btn btn-sm btn-primary"
href="cliente.php?id=<?php echo $cliente['id']; ?>">
Ver
</a>

<a
class="btn btn-sm btn-warning"
href="editar_cliente.php?id=<?php echo $cliente['id']; ?>">
Editar
</a>

<a
class="btn btn-sm btn-danger"
href="eliminar_cliente.php?id=<?php echo $cliente['id']; ?>"
onclick="return confirm('¿Eliminar cliente?')">
Eliminar
</a>

</td>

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