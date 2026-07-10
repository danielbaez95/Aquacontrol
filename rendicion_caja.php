<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit; }

include 'conexion.php';

// Seguridad: Solo el dueño ve rendiciones
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    die("Error: No tenés permisos de administrador para ver las cajas.");
}

// Definir fecha a auditar (por defecto HOY)
$fecha_filtro = isset($_GET['fecha']) ? $_GET['fecha'] : date('Y-m-d');

// CORRECCIÓN: Cambiado 'h.fecha_hora' por 'h.fecha' para que coincida con tu BD
$sql = "SELECT u.usuario, COUNT(h.id) as cantidad_pagos, 
               SUM(CAST(REPLACE(REPLACE(SUBSTRING_INDEX(SUBSTRING_INDEX(h.descripcion, 'pago de $', -1), '.', ''), ',', '.'), ' ', '') AS DECIMAL(10,2))) as total_recaudado
        FROM historial_movimientos h
        JOIN usuarios u ON h.usuario_id = u.id
        WHERE h.tipo_movimiento = 'Pago' 
          AND DATE(h.fecha) = '$fecha_filtro'
        GROUP BY u.id";

$rendiciones = $conexion->query($sql);

include "includes/header.php";
include "menu.php";
?>

<div class="contenido">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h1>💵 Rendición Diaria de Caja</h1>
        <form method="GET" action="rendicion_caja.php" style="display: flex; gap: 10px; align-items: center;">
            <label style="font-weight: bold;">Auditar Fecha:</label>
            <input type="date" name="fecha" value="<?php echo $fecha_filtro; ?>" style="padding: 8px; border: 1px solid #ccc; border-radius: 6px;">
            <button type="submit" style="background: #0d6efd; color: white; border: none; padding: 8px 15px; border-radius: 6px; font-weight: bold; cursor: pointer;">🔍 Filtrar</button>
        </form>
    </div>

    <div style="background: #e8f4fd; border-left: 4px solid #0d6efd; padding: 15px; border-radius: 6px; margin-bottom: 25px; color: #2b6cb0;">
        📊 Viendo la recaudación del día: <strong><?php echo date('d/m/Y', strtotime($fecha_filtro)); ?></strong>
    </div>

    <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); max-width: 800px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #edf2f7;">
                    <th style="padding: 15px;">👤 Empleado / Repartidor</th>
                    <th style="padding: 15px; text-align: center;">🧾 Cantidad de Cobros</th>
                    <th style="padding: 15px; text-align: right;">💰 Total a Entregar</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $gran_total = 0;
                if ($rendiciones && $rendiciones->num_rows > 0) {
                    while ($r = $rendiciones->fetch_assoc()) { 
                        $total_recaudado = !empty($r['total_recaudado']) ? $r['total_recaudado'] : 0;
                        $gran_total += $total_recaudado;
                        ?>
                        <tr style="border-bottom: 1px solid #eee; font-size: 16px;">
                            <td style="padding: 15px; font-weight: bold; color: #2d3748;"><?php echo htmlspecialchars($r['usuario']); ?></td>
                            <td style="padding: 15px; text-align: center;"><span style="background: #e2e8f0; padding: 4px 10px; border-radius: 20px; font-weight: bold; font-size: 14px;"><?php echo $r['cantidad_pagos']; ?> clientes</span></td>
                            <td style="padding: 15px; text-align: right; font-weight: bold; color: #28a745; font-size: 18px;">$<?php echo number_format($total_recaudado, 2, ',', '.'); ?></td>
                        </tr>
                    <?php } 
                } else { ?>
                    <tr>
                        <td colspan="3" style="padding: 20px; text-align: center; color: #999;">No se registraron cobros ni movimientos de dinero en este día.</td>
                    </tr>
                <?php } ?>
                
                <?php if ($gran_total > 0) { ?>
                    <tr style="background: #f8f9fa; font-weight: bold; font-size: 18px; border-top: 2px solid #ccc;">
                        <td style="padding: 15px; color: #333;">RECAUDACIÓN TOTAL GENERAL:</td>
                        <td style="padding: 15px;"></td>
                        <td style="padding: 15px; text-align: right; color: #0d6efd; font-size: 22px;">$<?php echo number_format($gran_total, 2, ',', '.'); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "includes/footer.php"; ?>