<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['usuario'])) { $_SESSION['usuario'] = 'admin'; }

include 'conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id === 0) { die("Error: ID inválido."); }

// Obtener datos del cliente
$consulta = $conexion->query("SELECT * FROM clientes WHERE id='$id'");
if (!$consulta || $consulta->num_rows == 0) { die("Error: Cliente no encontrado."); }
$cliente = $consulta->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Procesar el monto aceptando el punto manual (Ej: "47.904" -> 47904)
    $monto_crudo = $_POST['monto_abonado'];
    $monto_limpio = str_replace('.', '', $monto_crudo);
    $monto_limpio = str_replace(',', '.', $monto_limpio);
    $monto_abonado = floatval($monto_limpio);

    if ($monto_abonado > 0) {
        // Restar de la deuda del cliente
        $conexion->query("UPDATE clientes SET deuda_dinero = deuda_dinero - $monto_abonado WHERE id='$id'");

        // Registrar en el historial
        $usuario = $_SESSION['usuario'];
        $u = $conexion->query("SELECT id FROM usuarios WHERE usuario='$usuario'");
        $usuario_id = ($u && $u->num_rows > 0) ? $u->fetch_assoc()['id'] : 1;

        $descripcion = "Registró un pago de $" . number_format($monto_abonado, 2, ',', '.') . ".";
        $conexion->query("INSERT INTO historial_movimientos (cliente_id, usuario_id, tipo_movimiento, descripcion) VALUES ('$id', '$usuario_id', 'Pago', '$descripcion')");
    }

    header("Location: cliente.php?id=" . $id);
    exit;
}

include "includes/header.php";
include "menu.php";
?>

<div class="contenido">
    <div class="topbar">
        <h1>💵 Registrar Pago</h1>
    </div>

    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 25px; display: flex; gap: 30px;">
        <div>👤 <strong>Cliente:</strong> <?php echo htmlspecialchars($cliente['nombre']); ?></div>
        <div>💰 <strong>Deuda Actual:</strong> <span style="color: #dc3545; font-weight: bold;">$<?php echo number_format($cliente['deuda_dinero'], 2, ',', '.'); ?></span></div>
    </div>

    <div class="panel" style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); max-width: 500px;">
        <form method="POST" action="registrar_pago.php?id=<?php echo $id; ?>">
            
            <div style="margin-bottom: 25px;">
                <label style="display:block; font-weight:bold; margin-bottom:8px; color:#333;">Monto abonado ($):</label>
                <input type="text" name="monto_abonado" required placeholder="Ej: 47.904" style="width: 100%; padding: 12px; font-size: 18px; font-weight: bold; border: 1px solid #ccc; border-radius: 8px; color: #2b6cb0;">
                <small style="color: #666; display: block; margin-top: 5px;">Podés usar puntos para separar los miles de forma manual.</small>
            </div>

            <div style="display: flex; gap: 15px;">
                <button type="submit" style="background-color: #28a745; color: white; border: none; padding: 12px 25px; font-size: 16px; font-weight: bold; border-radius: 8px; cursor: pointer; flex: 1;">
                    💵 Confirmar Pago
                </button>
                <a href="cliente.php?id=<?php echo $id; ?>" style="background-color: #6c757d; color: white; padding: 12px 25px; font-size: 16px; text-decoration: none; border-radius: 8px; text-align: center; font-weight: bold;">
                    ⬅ Volver
                </a>
            </div>
        </form>
    </div>
</div>

<?php include "includes/footer.php"; ?>