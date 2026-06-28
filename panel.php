<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include 'conexion.php';

/* Cantidad de clientes */
$resClientes = $conexion->query("
SELECT COUNT(*) AS total
FROM clientes
");
$totalClientes = $resClientes->fetch_assoc();

/* Total deuda dinero */
$resDinero = $conexion->query("
SELECT SUM(deuda_dinero) AS total
FROM clientes
");
$totalDinero = $resDinero->fetch_assoc();

/* Total envases */
$resEnvases = $conexion->query("
SELECT SUM(deuda_envases) AS total
FROM clientes
");
$totalEnvases = $resEnvases->fetch_assoc();

/* Stock lleno */
$resLlenos = $conexion->query("
SELECT cantidad
FROM stock
WHERE producto='Bidones llenos'
");
$llenos = $resLlenos->fetch_assoc();

/* Stock vacíos */
$resVacios = $conexion->query("
SELECT cantidad
FROM stock
WHERE producto='Bidones vacíos'
");
$vacios = $resVacios->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Sistema de Reparto de Bidones</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">

<h1 class="text-center mb-4">
🚚 Sistema de Reparto de Bidones
</h1>

<div class="alert alert-primary">
    Bienvenido <strong><?php echo $_SESSION['usuario']; ?></strong>
    | Rol: <strong><?php echo $_SESSION['rol']; ?></strong>
</div>

<div class="row mb-4">

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5>Clientes</h5>
                <h2><?php echo $totalClientes['total']; ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5>Deuda Total</h5>
                <h2>$<?php echo $totalDinero['total'] ?? 0; ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5>Envases</h5>
                <h2><?php echo $totalEnvases['total'] ?? 0; ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5>Stock Llenos</h5>
                <h2><?php echo $llenos['cantidad']; ?></h2>
            </div>
        </div>
    </div>

</div>

<div class="d-grid gap-2">

<a href="clientes.php" class="btn btn-primary">
👥 Ver Clientes
</a>

<a href="agregar_cliente.php" class="btn btn-success">
➕ Agregar Cliente
</a>

<a href="asignar_dias.php" class="btn btn-warning">
📅 Asignar Días
</a>

<a href="stock.php" class="btn btn-info">
📦 Control de Stock
</a>

<a href="historial.php" class="btn btn-secondary">
📝 Registrar Movimiento
</a>

<a href="ver_historial.php" class="btn btn-dark">
📜 Ver Historial
</a>

<a href="logout.php" class="btn btn-danger">
🚪 Cerrar Sesión
</a>

</div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>