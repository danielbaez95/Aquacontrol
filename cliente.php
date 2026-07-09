<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include "conexion.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id === 0) { die("Error: ID inválido."); }

// Obtener datos del cliente
$consulta = $conexion->query("SELECT * FROM clientes WHERE id='$id'");
if (!$consulta || $consulta->num_rows == 0) { die("Error: Cliente no encontrado."); }
$cliente = $consulta->fetch_assoc();

// Obtener el historial reciente del cliente
$historial = $conexion->query("SELECT h.*, u.usuario FROM historial_movimientos h 
                               LEFT JOIN usuarios u ON h.usuario_id = u.id 
                               WHERE h.cliente_id='$id' 
                               ORDER BY h.fecha DESC LIMIT 10");

include "includes/header.php";
include "menu.php";
?>

<div class="contenido">
    <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 25px;">
        <h1 style="color: #0d6efd; margin: 0; font-size: 32px;">👤 <?php echo htmlspecialchars($cliente['nombre']); ?></h1>
        <div style="margin-top: 10px; display: flex; gap: 20px; color: #555;">
            <div>📞 <strong>Teléfono:</strong> <?php echo htmlspecialchars($cliente['telefono']); ?></div>
            <div>📍 <strong>Dirección:</strong> <?php echo htmlspecialchars($cliente['direccion']); ?></div>
        </div>
    </div>

    <div class="tarjetas-cliente" style="display: flex; gap: 20px; margin-bottom: 25px;">
        <div class="tarjeta-cliente" style="flex: 1; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center;">
            <h4 style="margin: 0; color: #666;">💰 Deuda de dinero</h4>
            <h2 style="margin: 10px 0 0 0; font-size: 36px; color: #0d6efd;">$<?php echo number_format($cliente['deuda_dinero'], 2, ',', '.'); ?></h2>
        </div>
        <div class="tarjeta-cliente" style="flex: 1; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center;">
            <h4 style="margin: 0; color: #666;">🧴 Envases adeudados</h4>
            <h2 style="margin: 10px 0 0 0; font-size: 36px; color: #0d6efd;"><?php echo $cliente['deuda_envases']; ?></h2>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 30px;">
        <a href="registrar_entrega.php?id=<?php echo $id; ?>" style="background: #0d6efd; color: white; text-align: center; padding: 15px; border-radius: 10px; font-weight: bold; text-decoration: none;">🚚 Registrar Entrega</a>
        <a href="registrar_pago.php?id=<?php echo $id; ?>" style="background: #0d6efd; color: white; text-align: center; padding: 15px; border-radius: 10px; font-weight: bold; text-decoration: none;">💵 Registrar Pago</a>
        <a href="agregar_deuda.php?id=<?php echo $id; ?>" style="background: #0d6efd; color: white; text-align: center; padding: 15px; border-radius: 10px; font-weight: bold; text-decoration: none;">➕ Agregar Deuda</a>
    </div>

    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 25px;">
        <h3 style="margin-top: 0; color: #333;">📝 Notas / Observaciones</h3>
        <p style="color: #666; margin: 0;"><?php echo !empty($cliente['notas']) ? nl2br(htmlspecialchars($cliente['notas'])) : 'Sin anotaciones particulares.'; ?></p>
    </div>

    <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <h3 style="margin-top: 0; margin-bottom: 20px; color: #333;">📜 Historial Reciente</h3>
        <div style="display: flex; flex-direction: column; gap: 12px;">
            <?php if ($historial && $historial->num_rows > 0) {
                while ($mov = $historial->fetch_assoc()) { ?>
                    <div style="padding: 12px; border-bottom: 1px solid #eee; font-size: 14px;">
                        <span style="color: #999; font-weight: bold;"><?php echo $mov['fecha']; ?></span> | 
                        <span style="background: #e2e8f0; padding: 3px 8px; border-radius: 4px; font-weight: bold; color: #4a5568; font-size: 12px;"><?php echo $mov['tipo_movimiento']; ?></span> 
                        <p style="margin: 5px 0 0 0; color: #333; font-size: 15px;"><?php echo htmlspecialchars($mov['descripcion']); ?></p>
                    </div>
                <?php }
            } else { ?>
                <p style="color: #999; margin: 0;">Este cliente no registra ningún movimiento en el sistema todavía.</p>
            <?php } ?>
        </div>
    </div>

    <div style="margin-top: 25px;">
        <a href="clientes.php" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; display: inline-block; font-weight: bold;">⬅ Volver a Clientes</a>
    </div>
</div>

<?php include "includes/footer.php"; ?>