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

// Obtener el historial reciente del cliente (Traemos el último movimiento para el recibo)
$historial = $conexion->query("SELECT h.*, u.usuario FROM historial_movimientos h 
                               LEFT JOIN usuarios u ON h.usuario_id = u.id 
                               WHERE h.cliente_id='$id' 
                               ORDER BY h.fecha DESC LIMIT 10");

// Guardamos el último movimiento por si hay que armar un recibo
$ultimo_movimiento = null;
if ($historial && $historial->num_rows > 0) {
    // Clonamos el resultado para no pisar el bucle de abajo
    $historial_copia = $conexion->query("SELECT * FROM historial_movimientos WHERE cliente_id='$id' ORDER BY fecha DESC LIMIT 1");
    $ultimo_movimiento = $historial_copia->fetch_assoc();
}

include "includes/header.php";
include "menu.php";

// Armar el mensaje automático para WhatsApp si el último movimiento es de hoy
$mensaje_whatsapp = "";
if ($ultimo_movimiento) {
    $fecha_mov = date('Y-m-d', strtotime($ultimo_movimiento['fecha']));
    $hoy = date('Y-m-d');
    
    // Si el movimiento fue hoy, preparamos el texto del recibo
    if ($fecha_mov === $hoy) {
        $texto_recibo = "¡Hola " . $cliente['nombre'] . "! 👋 Detalle de tu cuenta en *AquaControl* 💧:\n\n";
        $texto_recibo .= "📝 *Acción:* " . $ultimo_movimiento['tipo_movimiento'] . "\n";
        $texto_recibo .= "📊 *Detalle:* " . $ultimo_movimiento['descripcion'] . "\n\n";
        $texto_recibo .= "💰 *Saldo actual de dinero:* $" . number_format($cliente['deuda_dinero'], 2, ',', '.') . "\n";
        $texto_recibo .= "🧴 *Envases en tu poder:* " . $cliente['deuda_envases'] . "\n\n";
        $texto_recibo .= "¡Muchas gracias por elegirnos! 😊";
        
        // Cambiamos a rawurlencode para que procese mejor los espacios y saltos de línea (\n)
        $mensaje_whatsapp = rawurlencode($texto_recibo);
    }
}

// Limpiamos el número de celular del cliente para la API de WhatsApp
$num_whatsapp = preg_replace('/[^0-9]/', '', $cliente['telefono']); 
if(strlen($num_whatsapp) <= 10 && !empty($num_whatsapp)) { $num_whatsapp = "54" . $num_whatsapp; }
?>

<div class="contenido">
    
    <?php if (!empty($mensaje_whatsapp) && !empty($num_whatsapp)) { ?>
        <div style="background: #e6fffa; border: 1px solid #319795; padding: 15px; border-radius: 12px; margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 6px rgba(0,0,0,0.02);">
            <div>
                <h4 style="margin: 0; color: #234e52;">✨ ¡Operación registrada con éxito!</h4>
                <p style="margin: 5px 0 0 0; color: #2d3748; font-size: 14px;">Podés enviarle el comprobante digital al cliente ahora mismo.</p>
            </div>
            <a href="https://api.whatsapp.com/send?phone=<?php echo $num_whatsapp; ?>&text=<?php echo $mensaje_whatsapp; ?>" target="_blank" style="background: #25D366; color: white; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                💬 Enviar Recibo por WhatsApp
            </a>
        </div>
    <?php } ?>

    <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 25px;">
        <h1 style="color: #0d6efd; margin: 0; font-size: 32px;">👤 <?php echo htmlspecialchars($cliente['nombre']); ?></h1>
        
        <div style="margin-top: 15px; display: flex; gap: 20px; align-items: center; color: #555; flex-wrap: wrap;">
            <div>📞 <strong>Teléfono:</strong> <?php echo htmlspecialchars($cliente['telefono']); ?></div>
            
            <?php if(!empty($cliente['telefono'])) { ?>
                <a href="https://api.whatsapp.com/send?phone=<?php echo $num_whatsapp; ?>" target="_blank" style="background: #25D366; color: white; padding: 6px 14px; border-radius: 20px; text-decoration: none; font-weight: bold; font-size: 13px; display: inline-flex; align-items: center; gap: 5px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    💬 WhatsApp
                </a>
            <?php } ?>
            
            <div>📍 <strong>Dirección:</strong> <?php echo htmlspecialchars($cliente['direccion']); ?></div>
            <div>📅 <strong>Días de Visita:</strong> <span style="background: #edf2f7; padding: 4px 10px; border-radius: 6px; font-weight: bold; color: #2d3748;"><?php echo !empty($cliente['dias_reparto']) ? htmlspecialchars($cliente['dias_reparto']) : 'No asignados'; ?></span></div>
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

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 30px;">
        <a href="registrar_entrega.php?id=<?php echo $id; ?>" style="background: #0d6efd; color: white; text-align: center; padding: 15px; border-radius: 10px; font-weight: bold; text-decoration: none;">🚚 Registrar Entrega</a>
        <a href="registrar_pago.php?id=<?php echo $id; ?>" style="background: #0d6efd; color: white; text-align: center; padding: 15px; border-radius: 10px; font-weight: bold; text-decoration: none;">💵 Registrar Pago</a>
        <a href="agregar_deuda.php?id=<?php echo $id; ?>" style="background: #0d6efd; color: white; text-align: center; padding: 15px; border-radius: 10px; font-weight: bold; text-decoration: none;">➕ Agregar Deuda</a>
        <a href="asignar_dias.php?id=<?php echo $id; ?>" style="background: #4a5568; color: white; text-align: center; padding: 15px; border-radius: 10px; font-weight: bold; text-decoration: none;">📅 Días de Reparto</a> 
        <a href="editar_cliente.php?id=<?php echo $id; ?>" style="background: #ffc107; color: #333; text-align: center; padding: 15px; border-radius: 10px; font-weight: bold; text-decoration: none;">✏️ Editar Datos</a>
    </div>

    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 25px;">
        <h3 style="margin-top: 0; color: #333;">📝 Notas / Observaciones</h3>
        <p style="color: #666; margin: 0;"><?php echo !empty($cliente['notas']) ? nl2br(htmlspecialchars($cliente['notas'])) : 'Sin anotaciones particulares.'; ?></p>
    </div>

    <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 25px;">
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
                <p style="color: #999; margin: 0;">Este cliente no registra ningún movement en el sistema todavía.</p>
            <?php } ?>
        </div>
    </div>

    <div style="margin-top: 25px; display: flex; justify-content: space-between; align-items: center;">
        <a href="clientes.php" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold;">⬅ Volver a Clientes</a>
        <a href="eliminar_cliente.php?id=<?php echo $id; ?>" onclick="return confirm('⚠️ ¿Estás completamente seguro de eliminar a este cliente? Se borrará todo su historial permanentemente.');" style="background: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold;">🗑️ Eliminar Cliente</a>
    </div>
</div>

<?php include "includes/footer.php"; ?>