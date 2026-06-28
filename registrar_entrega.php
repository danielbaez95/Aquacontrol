<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include 'conexion.php';

$id = $_GET['id'];

$consulta = $conexion->query("
SELECT *
FROM clientes
WHERE id='$id'
");

$cliente = $consulta->fetch_assoc();

$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $entregados = intval($_POST['entregados']);
    $devueltos = intval($_POST['devueltos']);

    $saldoEnvases = $entregados - $devueltos;

    $conexion->query("
    UPDATE clientes
    SET deuda_envases = deuda_envases + $saldoEnvases
    WHERE id='$id'
    ");

    $conexion->query("
    UPDATE stock
    SET cantidad = cantidad - $entregados
    WHERE producto='Bidones llenos'
    ");

    $conexion->query("
    UPDATE stock
    SET cantidad = cantidad + $devueltos
    WHERE producto='Bidones vacíos'
    ");

    $usuario = $_SESSION['usuario'];

    $u = $conexion->query("
    SELECT id
    FROM usuarios
    WHERE usuario='$usuario'
    ");

    $usuarioData = $u->fetch_assoc();

    $usuario_id = $usuarioData['id'];

    $descripcion =
    "Entregó $entregados bidones y recibió $devueltos envases";

    $conexion->query("
    INSERT INTO historial_movimientos
    (
        cliente_id,
        usuario_id,
        tipo_movimiento,
        descripcion
    )
    VALUES
    (
        '$id',
        '$usuario_id',
        'Entrega',
        '$descripcion'
    )
    ");

    $mensaje = "Entrega registrada correctamente";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Registrar Entrega</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>
<?php include 'menu.php'; ?>
<div class="container mt-4">

<h1>🚚 Registrar Entrega</h1>

<h3><?php echo $cliente['nombre']; ?></h3>

<?php if($mensaje != '') { ?>

<div class="alert alert-success">
    <?php echo $mensaje; ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-3">
<label>Bidones entregados</label>
<input
type="number"
name="entregados"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Envases devueltos</label>
<input
type="number"
name="devueltos"
class="form-control"
required>
</div>

<button type="submit" class="btn btn-success">
Registrar Entrega
</button>

<a href="cliente.php?id=<?php echo $id; ?>" class="btn btn-secondary">
Volver
</a>

</form>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>