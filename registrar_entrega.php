<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['usuario'])) { $_SESSION['usuario'] = 'admin'; }

include 'conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id === 0) { die("Error: ID de cliente inválido."); }

$consulta = $conexion->query("SELECT * FROM clientes WHERE id='$id'");
if (!$consulta || $consulta->num_rows == 0) { die("Error: Cliente no encontrado."); }
$cliente = $consulta->fetch_assoc();

$config = $conexion->query("SELECT * FROM configuracion LIMIT 1");
$configuracion = $config->fetch_assoc();
$precioBidon = floatval($configuracion['precio_bidon']);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $entregados = intval($_POST['entregados']);
    $devueltos = intval($_POST['devueltos']);
    
    $totalEntrega = $entregados * $precioBidon;
    $saldoEnvases = $entregados - $devueltos;

    $conexion->query("UPDATE clientes SET deuda_envases = deuda_envases + $saldoEnvases, deuda_dinero = deuda_dinero + $totalEntrega WHERE id='$id'");
    $conexion->query("UPDATE stock SET cantidad = cantidad - $entregados WHERE producto='Bidones llenos'");
    $conexion->query("UPDATE stock SET cantidad = cantidad + $devueltos WHERE producto='Bidones vacíos'");

    $usuario = $_SESSION['usuario'];
    $u = $conexion->query("SELECT id FROM usuarios WHERE usuario='$usuario'");
    $usuario_id = ($u && $u->num_rows > 0) ? $u->fetch_assoc()['id'] : 1;

    $descripcion = "Entregó $entregados bidones ($" . number_format($totalEntrega, 2, ',', '.') . ") y recibió $devueltos envases.";
    $conexion->query("INSERT INTO historial_movimientos (cliente_id, usuario_id, tipo_movimiento, descripcion) VALUES ('$id', '$usuario_id', 'Entrega', '$descripcion')");

    header("Location: cliente.php?id=" . $id);
    exit;
}

include "includes/header.php"; 
?>

<div class="contenido-pagina">
    <div class="ficha">
        <div class="encabezado-cliente">
            <h1>🚚 Registrar Entrega</h1>
            <div class="info">
                <div>👤 Cliente: <strong><?php echo htmlspecialchars($cliente['nombre']); ?></strong></div>
                <div>💰 Precio Bidón: <strong>$<?php echo number_format($precioBidon, 2, ',', '.'); ?></strong></div>
            </div>
        </div>

        <div class="panel" style="background: white; padding: 25px; border-radius: 8px; margin-top: 20px;">
            <form method="POST" action="registrar_entrega.php?id=<?php echo $id; ?>">
                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-weight:bold; margin-bottom:8px;">Bidones Entregados:</label>
                    <input type="number" name="entregados" min="0" value="0" required style="width: 100%; padding: 12px; font-size: 16px; border: 1px solid #ccc; border-radius: 6px;">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-weight:bold; margin-bottom:8px;">Envases Devueltos (Vacíos):</label>
                    <input type="number" name="devueltos" min="0" value="0" required style="width: 100%; padding: 12px; font-size: 16px; border: 1px solid #ccc; border-radius: 6px;">
                </div>

                <div style="margin-top: 30px; display: flex; gap: 15px;">
                    <button type="submit" style="background-color: #007bff; color: white; border: none; padding: 12px 25px; font-size: 16px; font-weight: bold; border-radius: 6px; cursor: pointer; flex: 1;">
                        💾 Confirmar Entrega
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