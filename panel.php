<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include "conexion.php";

// Consultas dinámicas para los indicadores del Dashboard
$cant_clientes = $conexion->query("SELECT COUNT(*) as total FROM clientes")->fetch_assoc()['total'];
$deuda_total = $conexion->query("SELECT SUM(deuda_dinero) as total FROM clientes")->fetch_assoc()['total'];
$envases_total = $conexion->query("SELECT SUM(deuda_envases) as total FROM clientes")->fetch_assoc()['total'];
$stock_llenos = $conexion->query("SELECT cantidad FROM stock WHERE producto='Bidones llenos'")->fetch_assoc()['cantidad'] ?? 0;
$stock_vacios = $conexion->query("SELECT cantidad FROM stock WHERE producto='Bidones vacíos'")->fetch_assoc()['cantidad'] ?? 0;

include "includes/header.php"; // Abre el HTML y carga tus archivos CSS
include "menu.php";            // Dibuja la barra azul lateral (.sidebar)
?>

<div class="contenido">
    <div class="topbar">
        <h1>👋 Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?></h1>
        <span style="color: #666; font-weight: bold;">Repartidor</span>
    </div>

    <div class="tarjetas-cliente" style="display: flex; gap: 15px; flex-wrap: wrap;">
        <div class="tarjeta-cliente" style="flex: 1; min-width: 180px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
            <h4 style="margin:0; color:#666;">👥 Clientes</h4>
            <h2 style="margin:10px 0 0 0; font-size:32px; color:#0d6efd;"><?php echo $cant_clientes; ?></h2>
        </div>
        <div class="tarjeta-cliente" style="flex: 1; min-width: 180px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
            <h4 style="margin:0; color:#666;">💰 Dinero adeudado</h4>
            <h2 style="margin:10px 0 0 0; font-size:32px; color:#0d6efd;">$<?php echo number_format($deuda_total, 2, ',', '.'); ?></h2>
        </div>
        <div class="tarjeta-cliente" style="flex: 1; min-width: 180px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
            <h4 style="margin:0; color:#666;">🧴 Envases adeudados</h4>
            <h2 style="margin:10px 0 0 0; font-size:32px; color:#0d6efd;"><?php echo $envases_total; ?></h2>
        </div>
        <div class="tarjeta-cliente" style="flex: 1; min-width: 180px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top: 4px solid #007bff;">
            <h4 style="margin:0; color:#666;">📦 Stock Llenos</h4>
            <h2 style="margin:10px 0 0 0; font-size:32px; color:#007bff;"><?php echo $stock_llenos; ?></h2>
        </div>
        <div class="tarjeta-cliente" style="flex: 1; min-width: 180px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top: 4px solid #28a745;">
            <h4 style="margin:0; color:#666;">♻️ Stock Vacíos</h4>
            <h2 style="margin:10px 0 0 0; font-size:32px; color:#28a745;"><?php echo $stock_vacios; ?></h2>
        </div>
    </div>

    <div class="acciones-cliente" style="margin-top: 40px; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
        <a class="boton-grande" href="clientes.php" style="text-align: center; text-decoration: none; background:#0d6efd; color:white; padding:15px; border-radius:10px; font-weight:bold;">👥 Gestionar Clientes</a>
        <a class="boton-grande" href="agregar_cliente.php" style="text-align: center; text-decoration: none; background:#0d6efd; color:white; padding:15px; border-radius:10px; font-weight:bold;">➕ Nuevo Cliente</a>
        <a class="boton-grande" href="stock.php" style="text-align: center; text-decoration: none; background:#0d6efd; color:white; padding:15px; border-radius:10px; font-weight:bold;">📦 Depósito / Stock</a>
        <a class="boton-grande" href="ver_historial.php" style="text-align: center; text-decoration: none; background:#0d6efd; color:white; padding:15px; border-radius:10px; font-weight:bold;">📝 Historial General</a>
    </div>
</div>

<?php include "includes/footer.php"; ?>