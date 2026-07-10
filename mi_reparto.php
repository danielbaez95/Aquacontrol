<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit; }
include 'conexion.php';

// Obtener el día actual en español
$dias_esp = ['Sunday'=>'Domingo','Monday'=>'Lunes','Tuesday'=>'Martes','Wednesday'=>'Miércoles','Thursday'=>'Jueves','Friday'=>'Viernes','Saturday'=>'Sábado'];
$dia_hoy = $dias_esp[date('l')];

// Permitir cambiar de día si quieren adelantar recorrido
$dia_filtro = isset($_GET['dia']) ? $_GET['dia'] : $dia_hoy;

$sql = "SELECT * FROM clientes WHERE dias_reparto LIKE '%$dia_filtro%' ORDER BY orden ASC, nombre ASC";
$resultado = $conexion->query($sql);

include "includes/header.php";
include "menu.php";
?>

<div class="contenido" style="padding: 10px; max-width: 600px; margin: 0 auto;">
    <div style="background: #0d6efd; color: white; padding: 20px; border-radius: 12px; margin-bottom: 20px; text-align: center;">
        <h2 style="margin: 0; font-size: 20px;">📱 Modo Repartidor</h2>
        <p style="margin: 5px 0 0 0; opacity: 0.9;">Hoja de Ruta para el <strong><?php echo $dia_filtro; ?></strong></p>
    </div>

    <div style="display: flex; gap: 5px; overflow-x: auto; padding-bottom: 10px; margin-bottom: 15px; white-space: nowrap;">
        <?php 
        $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
        foreach ($dias as $d) {
            $es_hoy = ($dia_filtro === $d);
            echo "<a href='mi_reparto.php?dia=$d' style='padding: 8px 14px; border-radius: 20px; text-decoration: none; font-weight: bold; font-size: 13px; background: ".($es_hoy ? '#319795; color: white;' : '#edf2f7; color: #333;')."'>$d</a>";
        }
        ?>
    </div>

    <div style="display: flex; flex-direction: column; gap: 15px;">
        <?php if ($resultado && $resultado->num_rows > 0) {
            while ($c = $resultado->fetch_assoc()) { ?>
                <div style="background: white; border-radius: 12px; padding: 15px; box-shadow: 0 3px 6px rgba(0,0,0,0.05); border-left: 5px solid #0d6efd;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 8px;">
                        <span style="background: #e2e8f0; color: #4a5568; padding: 2px 8px; border-radius: 6px; font-weight: bold; font-size: 12px;">📍 Orden #<?php echo $c['orden']; ?></span>
                        <span style="color: #dc3545; font-weight: bold; font-size: 14px;">Debe: $<?php echo number_format($c['deuda_dinero'], 0, ',', '.'); ?></span>
                    </div>
                    
                    <h3 style="margin: 0 0 5px 0; font-size: 18px; color: #1a202c;"><?php echo htmlspecialchars($c['nombre']); ?></h3>
                    <p style="margin: 0 0 12px 0; color: #4a5568; font-size: 14px;">🏠 <?php echo htmlspecialchars($c['direccion']); ?></p>

                    <div style="display: flex; gap: 10px;">
                        <a href="registrar_entrega.php?id=<?php echo $c['id']; ?>" style="flex: 2; background: #28a745; color: white; text-align: center; padding: 12px; border-radius: 8px; font-weight: bold; text-decoration: none; font-size: 14px;">🚚 Dejar Bidones</a>
                        <a href="registrar_pago.php?id=<?php echo $c['id']; ?>" style="flex: 1.5; background: #ffc107; color: #333; text-align: center; padding: 12px; border-radius: 8px; font-weight: bold; text-decoration: none; font-size: 14px;">💵 Cobrar</a>
                        <?php if(!empty($c['telefono'])) { ?>
                            <a href="https://wa.me/54<?php echo preg_replace('/[^0-9]/', '', $c['telefono']); ?>" target="_blank" style="background: #25D366; color: white; width: 44px; display: flex; align-items: center; justify-content: center; border-radius: 8px; text-decoration: none; font-size: 18px;">💬</a>
                        <?php } ?>
                    </div>
                </div>
            <?php } 
        } else { ?>
            <div style="text-align: center; padding: 30px; color: #999; background: white; border-radius: 12px;">No hay clientes agendados para este día.</div>
        <?php } ?>
    </div>
</div>

<?php include "includes/footer.php"; ?>