<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include 'conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id === 0) { die("Error: ID inválido."); }

// 1. Obtener datos del cliente
$consulta = $conexion->query("SELECT * FROM clientes WHERE id='$id'");
if (!$consulta || $consulta->num_rows == 0) { die("Error: Cliente no encontrado."); }
$cliente = $consulta->fetch_assoc();

// 2. Obtener el precio del bidón desde la tabla de configuración
$config = $conexion->query("SELECT precio_bidon FROM configuracion LIMIT 1");
$precio_bidon = ($config && $config->num_rows > 0) ? intval($config->fetch_assoc()['precio_bidon']) : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entregados = intval($_POST['envases_entregados']);
    $devueltos = intval($_POST['envases_devueltos']);
    
    // Procesar el monto total aceptando el punto manual (Ej: "36.000" -> 36000)
    $monto_crudo = $_POST['monto_total'];
    $monto_limpio = str_replace('.', '', $monto_crudo);
    $monto_limpio = str_replace(',', '.', $monto_limpio);
    $monto_total = floatval($monto_limpio);

    if ($entregados >= 0) {
        // Calcular el balance de envases
        $balance_envases = $entregados - $devueltos;

        // A) Actualizar datos del cliente (Suma deuda de dinero y balance de envases)
        $conexion->query("UPDATE clientes SET 
            deuda_dinero = deuda_dinero + $monto_total, 
            deuda_envases = deuda_envases + $balance_envases 
            WHERE id='$id'");

        // B) AUTOMATIZACIÓN: Restar los bidones entregados del stock global en depósito
        if ($entregados > 0) {
            $conexion->query("UPDATE stock SET cantidad = cantidad - $entregados WHERE id = 1");
        }

        // Registrar en el historial
        $usuario = $_SESSION['usuario'];
        $u = $conexion->query("SELECT id FROM usuarios WHERE usuario='$usuario'");
        $usuario_id = ($u && $u->num_rows > 0) ? $u->fetch_assoc()['id'] : 1;

        $descripcion = "Entregó $entregados bidones (descontados de stock), devolvió $devueltos. Monto: $" . number_format($monto_total, 2, ',', '.') . ".";
        $conexion->query("INSERT INTO historial_movimientos (cliente_id, usuario_id, tipo_movimiento, descripcion) VALUES ('$id', '$usuario_id', 'Entrega', '$descripcion')");
    }

    header("Location: cliente.php?id=" . $id);
    exit;
}

include "includes/header.php";
include "menu.php";
?>

<div class="contenido">
    <div class="topbar">
        <h1>🚚 Registrar Entrega / Reparto</h1>
    </div>

    <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 25px; display: flex; gap: 30px; flex-wrap: wrap;">
        <div>👤 <strong>Cliente:</strong> <?php echo htmlspecialchars($cliente['nombre']); ?></div>
        <div>💰 <strong>Deuda actual:</strong> <span style="color: #0d6efd; font-weight: bold;">$<?php echo number_format($cliente['deuda_dinero'], 2, ',', '.'); ?></span></div>
        <div>🧴 <strong>Envases en su poder:</strong> <span style="color: #28a745; font-weight: bold;"><?php echo $cliente['deuda_envases']; ?></span></div>
        <div style="margin-left: auto; background: #e3fafc; color: #0b7285; padding: 4px 12px; border-radius: 6px; font-weight: bold;">💵 Precio Bidón Configurado: $<?php echo number_format($precio_bidon, 0, ',', '.'); ?></div>
    </div>

    <div class="panel" style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); max-width: 500px;">
        <form method="POST" action="registrar_entrega.php?id=<?php echo $id; ?>">
            
            <div style="margin-bottom: 20px; display: flex; gap: 15px;">
                <div style="flex: 1;">
                    <label style="display:block; font-weight:bold; margin-bottom:8px; color:#333;">🧴 Entregados:</label>
                    <input type="number" id="envases_entregados" name="envases_entregados" min="0" value="0" required oninput="calcularTotal();" style="width: 100%; padding: 12px; font-size: 16px; border: 1px solid #ccc; border-radius: 8px;">
                </div>
                <div style="flex: 1;">
                    <label style="display:block; font-weight:bold; margin-bottom:8px; color:#333;">🔄 Devueltos:</label>
                    <input type="number" name="envases_devueltos" min="0" value="0" required style="width: 100%; padding: 12px; font-size: 16px; border: 1px solid #ccc; border-radius: 8px;">
                </div>
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display:block; font-weight:bold; margin-bottom:8px; color:#333;">💰 Monto Total de la Entrega ($):</label>
                <input type="text" id="monto_total" name="monto_total" required placeholder="Ej: 36.000" style="width: 100%; padding: 12px; font-size: 18px; font-weight: bold; border: 1px solid #ccc; border-radius: 8px; color: #2b6cb0; background: #f7fafc;">
                <small style="color: #666; display: block; margin-top: 5px;">Se calcula automáticamente, pero podés modificar el número y usar puntos si es necesario.</small>
            </div>

            <div style="display: flex; gap: 15px;">
                <button type="submit" style="background-color: #0d6efd; color: white; border: none; padding: 12px 25px; font-size: 16px; font-weight: bold; border-radius: 8px; cursor: pointer; flex: 1;">
                    🚚 Confirmar Entrega
                </button>
                <a href="cliente.php?id=<?php echo $id; ?>" style="background-color: #6c757d; color: white; padding: 12px 25px; font-size: 16px; text-decoration: none; border-radius: 8px; text-align: center; font-weight: bold;">
                    ⬅ Volver
                </a>
            </div>
        </form>
    </div>
</div>

<script>
const precioBidon = <?php echo $precio_bidon; ?>;

function calcularTotal() {
    const cantidad = parseInt(document.getElementById('envases_entregados').value) || 0;
    const total = cantidad * precioBidon;
    
    // Formateamos el resultado con los puntos de miles para que sea cómodo visualmente
    document.getElementById('monto_total').value = total.toLocaleString('es-AR');
}
</script>

<?php include "includes/footer.php"; ?>