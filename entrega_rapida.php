 <?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include 'conexion.php';

$id = $_GET['id'];
$entregados = 1; // rápido: 1 bidón por defecto

/* actualizar deuda envases */
$conexion->query("
UPDATE clientes
SET deuda_envases = deuda_envases + $entregados
WHERE id='$id'
");

/* stock */
$conexion->query("
UPDATE stock
SET cantidad = cantidad - $entregados
WHERE producto='Bidones llenos'
");

$conexion->query("
UPDATE stock
SET cantidad = cantidad + 0
WHERE producto='Bidones vacíos'
");

/* usuario */
$usuario = $_SESSION['usuario'];

$u = $conexion->query("
SELECT id FROM usuarios WHERE usuario='$usuario'
");

$usuario_id = $u->fetch_assoc()['id'];

/* historial */
$conexion->query("
INSERT INTO historial_movimientos
(cliente_id, usuario_id, tipo_movimiento, descripcion)
VALUES
('$id','$usuario_id','Entrega rápida','Entrega rápida de 1 bidón')
");

header("Location: ver_dia.php?dia=1");
exit;
?>