 <?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include 'conexion.php';

$dia_id = $_GET['dia'] ?? 1;

/* Clientes del día */
$sql = "
SELECT c.*
FROM clientes c
INNER JOIN cliente_dias cd ON c.id = cd.cliente_id
WHERE cd.dia_id = '$dia_id'
ORDER BY c.nombre
";

$resultado = $conexion->query($sql);

/* Nombre del día */
$dia = $conexion->query("
SELECT nombre FROM dias WHERE id='$dia_id'
")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
<meta charset="UTF-8">
<title>Reparto</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.card-reparto{
    margin-bottom:15px;
}

.btn-accion{
    width:100%;
    margin-top:8px;
    font-size:18px;
    padding:10px;
}
</style>

</head>

<body>

<div class="container mt-3">

<h2 class="text-center">
🚚 Reparto: <?php echo $dia['nombre']; ?>
</h2>

<div class="d-flex justify-content-between mb-3">

<a class="btn btn-outline-primary btn-sm" href="ver_dia.php?dia=1">L</a>
<a class="btn btn-outline-primary btn-sm" href="ver_dia.php?dia=2">M</a>
<a class="btn btn-outline-primary btn-sm" href="ver_dia.php?dia=3">X</a>
<a class="btn btn-outline-primary btn-sm" href="ver_dia.php?dia=4">J</a>
<a class="btn btn-outline-primary btn-sm" href="ver_dia.php?dia=5">V</a>
<a class="btn btn-outline-primary btn-sm" href="ver_dia.php?dia=6">S</a>
<a class="btn btn-outline-primary btn-sm" href="ver_dia.php?dia=7">D</a>

</div>

<?php while($cliente = $resultado->fetch_assoc()) { ?>

<div class="card card-reparto">

<div class="card-body">

<h5><?php echo $cliente['nombre']; ?></h5>

<p class="mb-1">📍 <?php echo $cliente['direccion']; ?></p>
<p class="mb-1">💰 $<?php echo $cliente['deuda_dinero']; ?></p>
<p class="mb-2">🧴 Envases: <?php echo $cliente['deuda_envases']; ?></p>

<a class="btn btn-primary btn-sm btn-accion"
href="cliente.php?id=<?php echo $cliente['id']; ?>">
Ver
</a>

<a class="btn btn-success btn-sm btn-accion"
href="registrar_entrega.php?id=<?php echo $cliente['id']; ?>">
Entregar
</a>

<a class="btn btn-danger btn-sm btn-accion"
href="entrega_rapida.php?id=<?php echo $cliente['id']; ?>">
⚡ Entregar rápido
</a>

<a class="btn btn-warning btn-sm btn-accion"
href="registrar_pago.php?id=<?php echo $cliente['id']; ?>">
Cobrar
</a>

</div>

</div>

<?php } ?>

</div>

</body>
</html>