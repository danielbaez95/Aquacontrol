<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit; }

include "conexion.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Tomamos el valor limpio sin puntos de miles que mande el navegador
    $nuevo_precio = floatval($_POST['precio_bidon']);
    
    $check = $conexion->query("SELECT id FROM configuracion LIMIT 1");
    if ($check && $check->num_rows > 0) {
        $conexion->query("UPDATE configuracion SET precio_bidon = $nuevo_precio");
    } else {
        $conexion->query("INSERT INTO configuracion (precio_bidon) VALUES ($nuevo_precio)");
    }
    $mensaje = "¡Precio del bidón actualizado correctamente!";
}

$config = $conexion->query("SELECT precio_bidon FROM configuracion LIMIT 1");
$precio_actual = ($config && $config->num_rows > 0) ? $config->fetch_assoc()['precio_bidon'] : 0;

include "includes/header.php";
include "menu.php";
?>

<div class="contenido">
    <div class="topbar">
        <h1>⚙️ Configuración del Sistema</h1>
    </div>

    <?php if (isset($mensaje)) { ?>
        <div style="background: #28a745; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold;">
            <?php echo $mensaje; ?>
        </div>
    <?php } ?>

    <div class="panel" style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); max-width: 500px;">
        <form method="POST" action="configuracion.php">
            <div style="margin-bottom: 20px;">
                <label style="display:block; font-weight:bold; margin-bottom:8px; color:#333;">Precio General del Bidón ($):</label>
                <!-- Tipo text con pattern numérico para evitar que el navegador limite los miles -->
                <input type="text" name="precio_bidon" value="<?php echo number_format($precio_actual, 0, '', ''); ?>" required placeholder="Ej: 12000" style="width: 100%; padding: 12px; font-size: 16px; border: 1px solid #ccc; border-radius: 8px;">
                <small style="color: #666; display: block; margin-top: 5px;">Ingresá el número redondo sin puntos ni comas (Ej: 12000).</small>
            </div>

            <button type="submit" style="background-color: #0d6efd; color: white; border: none; padding: 12px 25px; font-size: 16px; font-weight: bold; border-radius: 8px; cursor: pointer; width: 100%;">
                💾 Guardar Configuración
            </button>
        </form>
    </div>
</div>

<?php include "includes/footer.php"; ?>