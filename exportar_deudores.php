<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit; }

include 'conexion.php';

// Forzar la descarga del archivo como Excel con caracteres en UTF-8 para que tome bien los acentos
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Reporte_Deudores_AquaControl_" . date('Y-m-d') . ".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Consulta para traer solo a los clientes que deben plata
$resultado = $conexion->query("SELECT nombre, telefono, direccion, dias_reparto, deuda_dinero, deuda_envases FROM clientes WHERE deuda_dinero > 0 ORDER BY deuda_dinero DESC");

// Estilos básicos en HTML para que el Excel quede prolijo
?>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<style>
    .titulo { font-size: 18px; font-weight: bold; background-color: #0d6efd; color: white; text-align: center; }
    .header { background-color: #f2f2f2; font-weight: bold; border: 1px solid #ccc; text-align: left; }
    .datos { border: 1px solid #eee; }
    .monto { color: #dc3545; font-weight: bold; text-align: right; }
    .numero { text-align: center; }
</style>

<table>
    <tr>
        <th colspan="6" class="titulo">💧 AQUACONTROL - REPORTE DE CLIENTES DEUDORES (<?php echo date('d/m/Y'); ?>)</th>
    </tr>
    <tr>
        <th class="header" style="width: 200px;">Nombre del Cliente</th>
        <th class="header" style="width: 120px;">Teléfono</th>
        <th class="header" style="width: 250px;">Dirección</th>
        <th class="header" style="width: 150px;">Días de Reparto</th>
        <th class="header" style="width: 100px; text-align: center;">Envases</th>
        <th class="header" style="width: 120px; text-align: right;">Deuda ($)</th>
    </tr>

    <?php 
    $total_pesos = 0;
    $total_envases = 0;

    if ($resultado && $resultado->num_rows > 0) {
        while ($row = $resultado->fetch_assoc()) { 
            $total_pesos += $row['deuda_dinero'];
            $total_envases += $row['deuda_envases'];
            ?>
            <tr>
                <td class="datos"><?php echo htmlspecialchars($row['nombre']); ?></td>
                <td class="datos" class="numero"><?php echo htmlspecialchars($row['telefono']); ?></td>
                <td class="datos"><?php echo htmlspecialchars($row['direccion']); ?></td>
                <td class="datos"><?php echo htmlspecialchars($row['dias_reparto']); ?></td>
                <td class="datos" style="text-align: center;"><?php echo $row['deuda_envases']; ?></td>
                <!-- Formato simple para que Excel lo tome como número decimal directo -->
                <td class="datos" class="monto">$<?php echo number_format($row['deuda_dinero'], 2, ',', '.'); ?></td>
            </tr>
        <?php } ?>
        <!-- Fila de Totales -->
        <tr style="background-color: #e6fffa; font-weight: bold;">
            <td colspan="4" style="text-align: right; border: 1px solid #ccc;">TOTAL GENERAL DEUDA:</td>
            <td style="text-align: center; border: 1px solid #ccc; color: #2b6cb0;"><?php echo $total_envases; ?></td>
            <td style="text-align: right; border: 1px solid #ccc; color: #dc3545;">$<?php echo number_format($total_pesos, 2, ',', '.'); ?></td>
        </tr>
    <?php } else { ?>
        <tr>
            <td colspan="6" style="text-align: center; padding: 10px; color: #999;">¡Espectacular! No hay clientes con deuda de dinero actualmente.</td>
        </tr>
    <?php } ?>
</table>