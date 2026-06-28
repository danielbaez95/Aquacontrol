<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = $_POST['id'];
    $cantidad = $_POST['cantidad'];

    $sql = "
    UPDATE stock
    SET cantidad = '$cantidad'
    WHERE id = '$id'
    ";

    $conexion->query($sql);
}

$stock = $conexion->query("SELECT * FROM stock");
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Control de Stock</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
<?php include 'menu.php'; ?>
<div class="container mt-4">

<h1 class="mb-4">
📦 Control de Stock
</h1>

<table class="table table-bordered table-striped">

<tr>

<th>Producto</th>
<th>Cantidad</th>
<th>Actualizar</th>

</tr>

<?php while($fila = $stock->fetch_assoc()) { ?>

<tr>

<td>
<?php echo $fila['producto']; ?>
</td>

<td>
<?php echo $fila['cantidad']; ?>
</td>

<td>

<form method="POST" class="d-flex gap-2">

<input
type="hidden"
name="id"
value="<?php echo $fila['id']; ?>">

<input
type="number"
name="cantidad"
value="<?php echo $fila['cantidad']; ?>"
class="form-control">

<button
type="submit"
class="btn btn-success">
Guardar
</button>

</form>

</td>

</tr>

<?php } ?>

</table>

<a
href="panel.php"
class="btn btn-secondary">
⬅ Volver al Panel
</a>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>