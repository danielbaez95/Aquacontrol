<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit; }

include 'conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id === 0) { die("Error: ID inválido."); }

// Obtener datos del cliente
$consulta = $conexion->query("SELECT * FROM clientes WHERE id='$id'");
if (!$consulta || $consulta->num_rows == 0) { die("Error: Cliente no encontrado."); }
$cliente = $consulta->fetch_assoc();

// Procesar el formulario cuando se guarde
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Si seleccionó días, los une con una coma (Ej: "Lunes, Jueves"), sino queda vacío
    $dias_elegidos = isset($_POST['dias']) ? implode(", ", $_POST['dias']) : '';
    
    $conexion->query("UPDATE clientes SET dias_reparto = '$dias_elegidos' WHERE id='$id'");
    
    header("Location: cliente.php?id=" . $id);
    exit;
}

// Convertimos los días que ya tiene guardados en un array para marcarlos en los casilleros
$dias_actuales = explode(", ", $cliente['dias_reparto']);

include "includes/header.php";
include "menu.php";
?>

<div class="contenido">
    <div class="topbar">
        <h1>📅 Asignar Días de Reparto</h1>
    </div>

    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 25px;">
        <h3>Cliente: <span style="color: #0d6efd;"><?php echo htmlspecialchars($cliente['nombre']); ?></span></h3>
    </div>

    <div class="panel" style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); max-width: 500px;">
        <form method="POST" action="asignar_dias.php?id=<?php echo $id; ?>">
            <label style="display:block; font-weight:bold; margin-bottom:15px; color:#333; font-size:16px;">Seleccioná los días de visita:</label>
            
            <?php
            $semana = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
            foreach ($semana as $dia) {
                // Si el día está en el casillero del cliente, lo dejamos marcado (checked)
                $marcado = in_array($dia, $dias_actuales) ? 'checked' : '';
                ?>
                <div style="margin-bottom: 12px; display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" name="dias[]" value="<?php echo $dia; ?>" <?php echo $marcado; ?> style="width: 20px; height: 20px; cursor: pointer;">
                    <label style="font-size: 16px; cursor: pointer; user-select: none;"><?php echo $dia; ?></label>
                </div>
            <?php } ?>

            <div style="display: flex; gap: 15px; margin-top: 30px;">
                <button type="submit" style="background-color: #0d6efd; color: white; border: none; padding: 12px 25px; font-size: 16px; font-weight: bold; border-radius: 8px; cursor: pointer; flex: 1;">
                    💾 Guardar Días
                </button>
                <a href="cliente.php?id=<?php echo $id; ?>" style="background-color: #6c757d; color: white; padding: 12px 25px; font-size: 16px; text-decoration: none; border-radius: 8px; text-align: center; font-weight: bold;">
                    ⬅ Volver
                </a>
            </div>
        </form>
    </div>
</div>

<?php include "includes/footer.php"; ?>