<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit; }
include 'conexion.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajustar_stock'])) {
    $cantidad = intval($_POST['cantidad']);
    $tipo_movimiento = $_POST['tipo_movimiento'];
    $detalle = $conexion->real_escape_string(trim($_POST['detalle']));

    if ($cantidad > 0) {
        if ($tipo_movimiento == 'ingreso') {
            $conexion->query("UPDATE stock SET cantidad = cantidad + $cantidad WHERE id = 1");
            $mensaje = "✅ Se sumaron $cantidad bidones al stock correctamente.";
        } else {
            $conexion->query("UPDATE stock SET cantidad = cantidad - $cantidad WHERE id = 1");
            $mensaje = "📉 Se descontaron $cantidad bidones del stock por ajuste.";
        }

        $usuario_act = $_SESSION['usuario'];
        $u_inf = $conexion->query("SELECT id FROM usuarios WHERE usuario='$usuario_act'");
        $u_id = ($u_inf && $u_inf->num_rows > 0) ? $u_inf->fetch_assoc()['id'] : 1;
        
        $desc_mov = "Ajuste manual (" . ($tipo_movimiento == 'ingreso' ? 'Ingreso' : 'Egreso') . "): $cantidad un. - Motivo: $detalle";
        $conexion->query("INSERT INTO historial_movimientos (cliente_id, usuario_id, tipo_movimiento, descripcion) VALUES (NULL, '$u_id', 'Stock', '$desc_mov')");
    }
}

// Obtener stock actual
$consulta_stock = $conexion->query("SELECT cantidad FROM stock WHERE id = 1");
$stock_actual = ($consulta_stock && $consulta_stock->num_rows > 0) ? $consulta_stock->fetch_assoc()['cantidad'] : 0;

// Obtener los últimos 10 movimientos de stock para la auditoría
$historial_stock = $conexion->query("SELECT h.fecha, h.descripcion, u.usuario FROM historial_movimientos h JOIN usuarios u ON h.usuario_id = u.id WHERE h.tipo_movimiento = 'Stock' OR h.descripcion LIKE '%descontados de stock%' ORDER BY h.id DESC LIMIT 10");

include "includes/header.php";
include "menu.php";
?>

<div class="contenido">
    <div class="topbar" style="margin-bottom: 25px;">
        <h1>📦 Control General y Auditoría de Stock</h1>
    </div>

    <?php if (!empty($mensaje)) { ?>
        <div style="background: #e6fffa; border: 1px solid #319795; padding: 12px; border-radius: 8px; margin-bottom: 25px; color: #234e52; font-weight: bold;"><?php echo $mensaje; ?></div>
    <?php } ?>

    <div style="display: flex; gap: 30px; flex-wrap: wrap; margin-bottom: 30px;">
        <div style="flex: 1; min-width: 280px; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center; height: fit-content;">
            <h3 style="margin: 0; color: #666; font-size: 15px; text-transform: uppercase;">🧴 Stock en Depósito</h3>
            <h1 style="font-size: 60px; color: #0d6efd; margin: 15px 0;"><?php echo $stock_actual; ?></h1>
        </div>

        <div style="flex: 2; min-width: 350px; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
            <h3 style="margin-top: 0; color: #333; margin-bottom: 15px;">🔄 Cargar Compras o Ajustes</h3>
            <form method="POST" action="stock.php" style="display: flex; gap: 10px; flex-wrap: wrap;">
                <input type="hidden" name="ajustar_stock" value="1">
                <select name="tipo_movimiento" style="padding: 10px; border: 1px solid #ccc; border-radius: 6px; flex: 1; min-width: 150px;">
                    <option value="ingreso">➕ Ingreso / Compra</option>
                    <option value="egreso">➖ Egreso / Rotura</option>
                </select>
                <input type="number" name="amount" name="cantidad" min="1" placeholder="Cant." required style="width: 80px; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                <input type="text" name="detalle" placeholder="Ej: Compra Proveedor" required style="padding: 10px; border: 1px solid #ccc; border-radius: 6px; flex: 1; min-width: 180px;">
                <button type="submit" style="background: #28a745; color: white; border: none; padding: 10px 20px; font-weight: bold; border-radius: 6px; cursor: pointer;">Guardar</button>
            </form>
        </div>
    </div>

    <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h3 style="margin-top: 0; margin-bottom: 15px; color: #4a5568;">🔍 Auditoría de Movimientos (Últimos movimientos)</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #edf2f7;">
                    <th style="padding: 12px; width: 160px;">📅 Fecha / Hora</th>
                    <th style="padding: 12px; width: 120px;">👤 Operador</th>
                    <th style="padding: 12px;">Detalle del Movimiento</th>
                </tr>
            </thead>
            <tbody>
                <?php if($historial_stock && $historial_stock->num_rows > 0){
                    while($h = $historial_stock->fetch_assoc()){ ?>
                        <tr style="border-bottom: 1px solid #eee; font-size: 14px;">
                            <td style="padding: 12px; color: #666;"><?php echo date('d/m H:i', strtotime($h['fecha'])); ?></td>
                            <td style="padding: 12px; font-weight: bold;"><?php echo htmlspecialchars($h['usuario']); ?></td>
                            <td style="padding: 12px; color: #2d3748;"><?php echo htmlspecialchars($h['descripcion']); ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr><td colspan="3" style="padding: 15px; text-align: center; color: #999;">Sin registros de stock aún.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "includes/footer.php"; ?>