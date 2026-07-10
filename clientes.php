<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit; }

include 'conexion.php';

// PROCESAR ACTUALIZACIÓN RÁPIDA DE ORDEN DE HOJA DE RUTA
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['guardar_orden'])) {
    $cli_id = intval($_POST['cliente_id']);
    $n_orden = intval($_POST['num_orden']);
    $conexion->query("UPDATE clientes SET orden = $n_orden WHERE id = $cli_id");
    
    // Redirigir al mismo filtro para refrescar sin problemas
    $red_dia = isset($_GET['dia']) ? "?dia=" . $_GET['dia'] : "";
    header("Location: clientes.php" . $red_dia);
    exit;
}

$dia_filtro = isset($_GET['dia']) ? $_GET['dia'] : '';

// NUEVO: Ordena primero por 'orden' numérico y secundario por abecedario
if (!empty($dia_filtro)) {
    $dia_filtro_escaped = $conexion->real_escape_string($dia_filtro);
    $sql = "SELECT * FROM clientes WHERE dias_reparto LIKE '%$dia_filtro_escaped%' ORDER BY orden ASC, nombre ASC";
} else {
    $sql = "SELECT * FROM clientes ORDER BY orden ASC, nombre ASC";
}
$resultado = $conexion->query($sql);

include "includes/header.php";
include "menu.php";
?>

<div class="contenido">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 10px;">
        <h1 style="margin: 0;">👥 Gestión de Clientes y Hoja de Ruta</h1>
        <div style="display: flex; gap: 10px;">
            <a href="exportar_deudores.php" style="background: #198754; color: white; padding: 12px 20px; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 15px;">📊 Exportar Deudores</a>
            <a href="agregar_cliente.php" style="background: #0d6efd; color: white; padding: 12px 20px; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 15px;">➕ Nuevo Cliente</a>
        </div>
    </div>

    <!-- Filtros por Día -->
    <div style="background: white; padding: 15px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); margin-bottom: 25px; display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
        <strong>📅 Hoja de Ruta:</strong>
        <a href="clientes.php" style="padding: 6px 12px; border-radius: 6px; text-decoration: none; background: <?php echo empty($dia_filtro) ? '#0d6efd; color:white;' : '#edf2f7; color:#333;'; ?> font-weight: bold; font-size: 13px;">Todos</a>
        <?php 
        $dias_semana = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
        foreach ($dias_semana as $d) {
            $activo = ($dia_filtro === $d);
            echo "<a href='clientes.php?dia=$d' style='padding: 6px 12px; border-radius: 6px; text-decoration: none; background: ".($activo ? '#0d6efd; color:white;' : '#edf2f7; color:#333;')."; font-weight: bold; font-size: 13px;'>$d</a>";
        }
        ?>
    </div>

    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #edf2f7;">
                    <th style="padding: 12px; width: 90px; text-align: center;">📍 Secuencia</th>
                    <th style="padding: 12px;">Nombre</th>
                    <th style="padding: 12px;">Dirección</th>
                    <th style="padding: 12px;">Días de Visita</th>
                    <th style="padding: 12px; text-align: right;">Deuda ($)</th>
                    <th style="padding: 12px; text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $resultado->fetch_assoc()) { ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        
                        <!-- Columna para definir la secuencia cuadra por cuadra -->
                        <td style="padding: 12px; text-align: center;">
                            <form method="POST" action="clientes.php<?php echo !empty($dia_filtro) ? '?dia='.$dia_filtro : ''; ?>" style="display:flex; align-items:center; gap:2px;">
                                <input type="hidden" name="guardar_orden" value="1">
                                <input type="hidden" name="cliente_id" value="<?php echo $row['id']; ?>">
                                <input type="number" name="num_orden" value="<?php echo $row['orden']; ?>" style="width: 45px; padding: 4px; text-align: center; font-weight: bold; border: 1px solid #ccc; border-radius: 4px;">
                                <button type="submit" style="background: #6c757d; color: white; border: none; padding: 5px; border-radius: 4px; cursor: pointer; font-size: 10px;">💾</button>
                            </form>
                        </td>

                        <td style="padding: 12px; font-weight: bold;"><?php echo htmlspecialchars($row['nombre']); ?></td>
                        <td style="padding: 12px; color: #555;"><?php echo htmlspecialchars($row['direccion']); ?></td>
                        <td style="padding: 12px;"><span style="background: #e2e8f0; padding: 3px 8px; border-radius: 4px; font-size: 12px; font-weight: boldStream;"><?php echo htmlspecialchars($row['dias_reparto']); ?></span></td>
                        <td style="padding: 12px; text-align: right; font-weight: bold; color: <?php echo $row['deuda_dinero'] > 0 ? '#dc3545' : '#28a745'; ?>;">
                            $<?php echo number_format($row['deuda_dinero'], 2, ',', '.'); ?>
                        </td>
                        <td style="padding: 12px; text-align: center;">
                            <a href="cliente.php?id=<?php echo $row['id']; ?>" style="background: #0d6efd; color: white; padding: 6px 12px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 13px;">👁️ Ver Ficha</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "includes/footer.php"; ?>