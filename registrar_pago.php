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
    $monto_pago = floatval($_POST['monto_pago']);

    if ($monto_pago > 0) {
        $conexion->query("UPDATE clientes SET deuda_dinero = deuda_dinero - $monto_pago WHERE id='$id'");

        $usuario = $_SESSION['usuario'];
        $u = $conexion->query("SELECT id FROM usuarios WHERE usuario='$usuario'");
        $usuario_id = ($u && $u->num_rows > 0) ? $u->fetch_assoc()['id'] : 1;

        $descripcion = "Registró un pago de $" . number_format($monto_pago, 2, ',', '.');
        $conexion->query("INSERT INTO historial_movimientos (cliente_id, usuario_id, tipo_movimiento, descripcion) VALUES ('$id', '$usuario_id', 'Pago', '$descripcion')");
    }

    header("Location: cliente.php?id=" . $id);
    exit;
}

include "includes/header.php";
?>

<div class="contenido-pagina">
    <div class="ficha">
        <div class="encabezado-cliente">
            <h1>💵 Registrar Pago</h1>
            <div class="info">
                <div>👤 Cliente: <strong><?php echo htmlspecialchars($cliente['nombre']); ?></strong></div>
                <div>💰 Deuda Actual: <strong style="color: #dc3545;">$<?php echo number_format($cliente['deuda_dinero'], 2, ',', '.'); ?></strong></div>
            </div>
        </div>

        <div class="panel" style="background: white; padding: 25px; border-radius: 8px; margin-top: 20px;">
            <form method="POST" action="registrar_pago.php?id=<?php echo $id; ?>">
                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-weight:bold; margin-bottom:8px;">Monto abonado ($):</label>
                    <input type="number" name="monto_pago" min="0.01" step="0.01" required style="width: 100%; padding: 12px; font-size: 16px; border: 1px solid #ccc; border-radius: 6px;">
                </div>

                <div style="margin-top: 30px; display: flex; gap: 15px;">
                    <button type="submit" style="background-color: #28a745; color: white; border: none; padding: 12px 25px; font-size: 16px; font-weight: bold; border-radius: 6px; cursor: pointer; flex: 1;">
                        💵 Confirmar Pago
                    </button>
                    <a href="cliente.php?id=<?php echo $id; ?>" style="background-color: #6c757d; color: white; padding: 12px 25px; font-size: 16px; text-decoration: none; border-radius: 6px; text-align: center;">
                        ⬅ Volver
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>