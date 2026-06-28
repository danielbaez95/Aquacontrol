<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include 'conexion.php';

$id = $_GET['id'];

$cliente = $conexion->query("
SELECT *
FROM clientes
WHERE id='$id'
")->fetch_assoc();

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $monto = floatval($_POST['monto']);

    $conexion->query("
    UPDATE clientes
    SET deuda_dinero = deuda_dinero + $monto
    WHERE id='$id'
    ");

    $usuario = $_SESSION['usuario'];

    $u = $conexion->query("
    SELECT id
    FROM usuarios
    WHERE usuario='$usuario'
    ");

    $usuario_id = $u->fetch_assoc()['id'];

    $descripcion = "Se agregó deuda por $$monto";

    $conexion->query("
    INSERT INTO historial_movimientos
    (cliente_id, usuario_id, tipo_movimiento, descripcion)
    VALUES
    ('$id','$usuario_id','Deuda','$descripcion')
    ");

    $mensaje = "Deuda agregada correctamente";

    $cliente = $conexion->query("
    SELECT *
    FROM clientes
    WHERE id='$id'
    ")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Agregar Deuda</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
    <?php include 'menu.php'; ?>

<div class="container mt-4">

<h1>➕ Agregar Deuda</h1>

<h3><?php echo $cliente['nombre']; ?></h3>

<div class="alert alert-warning">
Deuda actual: $<?php echo $cliente['deuda_dinero']; ?>
</div>

<?php if($mensaje != '') { ?>
<div class="alert alert-success">
<?php echo $mensaje; ?>
</div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label>Monto</label>
<input
type="number"
step="0.01"
name="monto"
class="form-control"
required>
</div>

<button type="submit" class="btn btn-warning">
Agregar Deuda
</button>

<a href="cliente.php?id=<?php echo $id; ?>" class="btn btn-secondary">
Volver
</a>

</form>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>