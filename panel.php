<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit; }
include 'conexion.php';

$mes_actual = date('m');
$anio_actual = date('Y');
$mensaje_gasto = "";

// PROCESAR NUEVO GASTO DEL NEGOCIO
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cargar_gasto'])) {
    $monto_gasto = floatval($_POST['monto_gasto']);
    $motivo = $conexion->real_escape_string(trim($_POST['motivo_gasto']));
    $fecha_gasto = date('Y-m-d');
    
    $user_act = $_SESSION['usuario'];
    $u_chk = $conexion->query("SELECT id FROM usuarios WHERE usuario='$user_act'");
    $u_id = ($u_chk && $u_chk->num_rows > 0) ? $u_chk->fetch_assoc()['id'] : 1;

    if ($monto_gasto > 0 && !empty($motivo)) {
        $conexion->query("INSERT INTO gastos (monto, motivo, fecha, usuario_id) VALUES ($monto_gasto, '$motivo', '$fecha_gasto', $u_id)");
        $mensaje_gasto = "✅ Gasto de $$monto_gasto registrado correctamente.";
    }
}

// 1. Contadores Rápidos
$total_clientes = $conexion->query("SELECT COUNT(*) as total FROM clientes")->fetch_assoc()['total'];
$total_deuda = $conexion->query("SELECT SUM(deuda_dinero) as total FROM clientes")->fetch_assoc()['total'];
$stock_disp = $conexion->query("SELECT cantidad FROM stock WHERE id = 1")->fetch_assoc()['cantidad'];

// 2. FINANZAS REALES DEL MES ACTUAL
// Sumar cobros reales en calle en el mes
$sql_ingresos = "SELECT SUM(CAST(REPLACE(REPLACE(SUBSTRING_INDEX(SUBSTRING_INDEX(descripcion, 'pago de $', -1), '.', ''), ',', '.'), ' ', '') AS DECIMAL(10,2))) as total 
                 FROM historial_movimientos 
                 WHERE tipo_movimiento = 'Pago' AND MONTH(fecha) = '$mes_actual' AND YEAR(fecha) = '$anio_actual'";
$ingresos_mes = floatval($conexion->query($sql_ingresos)->fetch_assoc()['total']);

// Sumar gastos en el mes
$gastos_mes = floatval($conexion->query("SELECT SUM(monto) as total FROM gastos WHERE MONTH(fecha) = '$mes_actual' AND YEAR(fecha) = '$anio_actual'") Brown->fetch_assoc()['total']);

$balance_neto = $ingresos_mes - $gastos_mes;

include "includes/header.php";
include "menu.php";
?>

<div class="contenido">
    <div class="topbar" style="margin-bottom: 25px;">
        <h1>🏠 Panel de Control Financiero</h1>
    </div>

    <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 25px;">
        <div style="flex: 1; min-width: 180px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.03); text-align: center;">
            <h5 style="margin:0; color:#666;">👥 Clientes</h5>
            <h3 style="margin:5px 0 0 0; color: #0d6efd;"><?php echo $total_clientes; ?></h3>
        </div>
        <div style="flex: 1; min-width: 180px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.03); text-align: center;">
            <h5 style="margin:0; color:#666;">📉 Capital en Calle</h5>
            <h3 style="margin:5px 0 0 0; color: #dc3545;">$<?php echo number_format($total_deuda, 0, ',', '.'); ?></h3>
        </div>
        <div style="flex: 1; min-width: 180px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.03); text-align: center;">
            <h5 style="margin:0; color:#666;">🧴 Envases Depósito</h5>
            <h3 style="margin:5px 0 0 0; color: #28a745;"><?php echo $stock_disp; ?> un.</h3>
        </div>
    </div>

    <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 30px;">
        <h3 style="margin-top: 0; color: #2d3748; margin-bottom: 20px;">📊 Balance Económico del Mes</h3>
        <div style="display: flex; gap: 20px; flex-wrap: wrap; text-align: center;">
            <div style="flex: 1; background: #f0fff4; border: 1px solid #c6f6d5; padding: 15px; border-radius: 8px;">
                <span style="color: #2f855a; font-weight: bold; font-size: 14px;">➕ Cobrado en Calle</span>
                <h2 style="margin: 5px 0 0 0; color: #22543d;">$<?php echo number_format($ingresos_mes, 2, ',', '.'); ?></h2>
            </div>
            <div style="flex: 1; background: #fff5f5; border: 1px solid #fed7d7; padding: 15px; border-radius: 8px;">
                <span style="color: #c53030; font-weight: bold; font-size: 14px;">➖ Gastos del Mes</span>
                <h2 style="margin: 5px 0 0 0; color: #742a2a;">$<?php echo number_format($gastos_mes, 2, ',', '.'); ?></h2>
            </div>
            <div style="flex: 1; background: #ebf8ff; border: 1px solid #bee3f8; padding: 15px; border-radius: 8px;">
                <span style="color: #2b6cb0; font-weight: bold; font-size: 14px;">🏁 Ganancia Neta Real</span>
                <h2 style="margin: 5px 0 0 0; color: <?php echo $balance_neto >= 0 ? '#2b6cb0' : '#c53030'; ?>;">$<?php echo number_format($balance_neto, 2, ',', '.'); ?></h2>
            </div>
        </div>
    </div>

    <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); max-width: 500px;">
        <h3 style="margin-top: 0; color: #333; margin-bottom: 15px;">💸 Registrar Gasto Operativo</h3>
        <?php if(!empty($mensaje_gasto)) { echo "<p style='color:green; font-weight:bold;'>$mensaje_gasto</p>"; } ?>
        <form method="POST" action="panel.php" style="display: flex; flex-direction: column; gap: 12px;">
            <input type="hidden" name="cargar_gasto" value="1">
            <input type="number" step="0.01" name="monto_gasto" placeholder="Monto ($) Ej: 15000" required style="padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
            <input type="text" name="motivo_gasto" placeholder="Motivo (Ej: Nafta Camión, Luz depósito)" required style="padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
            <button type="submit" style="background: #e53e3e; color: white; border: none; padding: 12px; font-weight: bold; border-radius: 6px; cursor: pointer;">💾 Guardar Gasto</button>
        </form>
    </div>
</div>

<?php include "includes/footer.php"; ?>