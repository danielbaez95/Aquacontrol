<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['usuario'])) { $_SESSION['usuario'] = 'admin'; }

include 'conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id === 0) { die("Error: ID inválido."); }

$consulta = $conexion->query("SELECT * FROM clientes WHERE id='$id'");
if (!$consulta || $consulta->num_rows == 0) { die("Error: Cliente no encontrado."); }
$cliente = $consulta->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $monto_deuda = floatval($_POST['monto_deuda']);
    $concepto = $conexion->real_escape_string($_POST['concepto']);

    if ($monto_deuda > 0) {
        // SUMAMOS la nueva deuda al cliente
        $conexion->query("UPDATE clientes SET deuda_dinero = deuda_dinero + $monto_deuda WHERE id='$id'");

        $usuario = $_SESSION['usuario'];
        $u = $conexion->query("SELECT id FROM usuarios WHERE usuario='$usuario'");
        $usuario_id = ($u && $u->num_rows > 0) ? $u->fetch_assoc()['id'] : 1;

        $descripcion = "Deuda manual de $" . number_format($monto_deuda, 2, ',', '.') . " - Concepto: " . $concepto;
        $conexion->query("INSERT INTO historial_movimientos (cliente_id, usuario_id, tipo_movimiento, descripcion) VALUES ('$id', '$usuario_id', 'Deuda', '$descripcion')");
    }

    header("Location: cliente.php?id=" . $id);
    exit;
}

include "includes/header.php";
include "menu.php"; // Tu barra lateral azul original
?>

<div class="contenido">
    <div class="topbar">
        <h1>➕ Agregar Deuda Manual</h1>
    </div>

    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 25px; display: flex; gap: 30px;">
        <div>👤 <strong>Cliente:</strong> <?php echo htmlspecialchars($cliente['nombre']); ?></div>
        <div>💰 <strong>Saldo Actual:</strong> <span style="color: #0d6efd; font-weight: bold;">$<?php echo number_format($cliente['deuda_dinero'], 2, ',', '.'); ?></span></div>
    </div>

    <div class="panel" style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
        <form method="POST" action="agregar_deuda.php?id=<?php echo $id; ?>">
            <div style="margin-bottom: 20px;">
                <label style="display:block; font-weight:bold; margin-bottom:8px; color:#333;">Monto a recargar ($):</label>
                <input type="number" name="monto_deuda" min="0.01" step="0.01" required placeholder="Ej: 3500" style="width: 100%; padding: 12px; font-size: 16px; border: 1px solid #ccc; border-radius: 8px;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display:block; font-weight:bold; margin-bottom:8px; color:#333;">Concepto / Motivo:</label>
                <input type="text" name="concepto" required placeholder="Ej: Venta de dispenser, service, etc." style="width: 100%; padding: 12px; font-size: 16px; border: 1px solid #ccc; border-radius: 8px;">
            </div>

            <div style="display: flex; gap: 15px;">
                <button type="submit" style="background-color: #0d6efd; color: white; border: none; padding: 12px 25px; font-size: 16px; font-weight: bold; border-radius: 8px; cursor: pointer; flex: 1;">
                    ➕ Aplicar Deuda
                </button>
                <a href="cliente.php?id=<?php echo $id; ?>" style="background-color: #6c757d; color: white; padding: 12px 25px; font-size: 16px; text-decoration: none; border-radius: 8px; text-align: center; font-weight: bold;">
                    ⬅ Volver
                </a>
            </div>
        </form>
    </div>
</div>

<?php include "includes/footer.php"; ?>