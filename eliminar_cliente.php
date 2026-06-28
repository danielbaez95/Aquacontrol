 <?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
include 'conexion.php';

$id = $_GET['id'];

$conexion->query("
DELETE FROM cliente_dias
WHERE cliente_id = '$id'
");

$conexion->query("
DELETE FROM historial_movimientos
WHERE cliente_id = '$id'
");

$conexion->query("
DELETE FROM clientes
WHERE id = '$id'
");

echo "Cliente eliminado correctamente";
?>

<br><br>

<a href="clientes.php">
Volver a clientes
</a>