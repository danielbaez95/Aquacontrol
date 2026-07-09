<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['usuario'])) { $_SESSION['usuario'] = 'admin'; }

include 'conexion.php';

$resultado = $conexion->query("SELECT * FROM stock");

include "includes/header.php";
?>

<div class="contenido-pagina">
    <div class="ficha">
        <div class="encabezado-cliente">
            <h1>📦 Control de Stock</h1>
            <p style="color: #666; margin: 0;">Estado actual de los envases y productos en depósito.</p>
        </div>

        <div class="tarjetas-cliente" style="margin-top: 20px; display: flex; gap: 20px;">
            <?php while($item = $resultado->fetch_assoc()) { 
                $color = (strpos(strtolower($item['producto']), 'llenos') !== false) ? '#007bff' : '#28a745';
            ?>
                <div class="tarjeta-cliente" style="flex: 1; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); border-top: 4px solid <?php echo $color; ?>;">
                    <h4 style="margin: 0; color: #555; text-transform: uppercase; font-size: 14px;"><?php echo htmlspecialchars($item['producto']); ?></h4>
                    <h2 style="margin: 10px 0 0 0; color: <?php echo $color; ?>; font-size: 32px;"><?php echo $item['cantidad']; ?> <small style="font-size:16px; color:#999;">unidades</small></h2>
                </div>
            <?php } ?>
        </div>

        <div class="panel" style="margin-top: 25px;">
            <a href="panel.php" class="btn" style="background-color: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">
                ⬅ Volver al Inicio
            </a>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>