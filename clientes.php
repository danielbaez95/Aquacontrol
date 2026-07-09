<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include "conexion.php";

// Buscar clientes si se usa el buscador
$buscar = isset($_GET['buscar']) ? $conexion->real_escape_string($_GET['buscar']) : '';
if (!empty($buscar)) {
    $resultado = $conexion->query("SELECT * FROM clientes WHERE nombre LIKE '%$buscar%' OR telefono LIKE '%$buscar%' ORDER BY nombre ASC");
} else {
    $resultado = $conexion->query("SELECT * FROM clientes ORDER BY nombre ASC");
}

// Contadores rápidos para la parte superior de la tabla
$cant_clientes = $conexion->query("SELECT COUNT(*) as total FROM clientes")->fetch_assoc()['total'];
$deuda_total = $conexion->query("SELECT SUM(deuda_dinero) as total FROM clientes")->fetch_assoc()['total'];
$envases_total = $conexion->query("SELECT SUM(deuda_envases) as total FROM clientes")->fetch_assoc()['total'];

include "includes/header.php";
include "menu.php"; // Barra lateral azul de la raíz
?>

<div class="contenido">
    <div class="topbar">
        <h1>👥 Gestión de Clientes</h1>
        <div style="display: flex; gap: 10px;">
            <a href="agregar_cliente.php" class="btn" style="background-color: #0d6efd; color: white; padding: 10px 20px; text-decoration: none; border-radius: 8px; font-weight: bold;">➕ Nuevo Cliente</a>
        </div>
    </div>

    <div class="tarjetas-cliente" style="display: flex; gap: 15px; margin-bottom: 25px; flex-wrap: wrap;">
        <div class="tarjeta-cliente" style="flex: 1; min-width: 150px; background: white; padding: 15px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
            <h4 style="margin:0; color:#666; font-size:14px;">👥 Clientes</h4>
            <h2 style="margin:5px 0 0 0; color:#0d6efd;"><?php echo $cant_clientes; ?></h2>
        </div>
        <div class="tarjeta-cliente" style="flex: 1; min-width: 150px; background: white; padding: 15px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
            <h4 style="margin:0; color:#666; font-size:14px;">💰 Deuda Total</h4>
            <h2 style="margin:5px 0 0 0; color:#0d6efd;">$<?php echo number_format($deuda_total, 2, ',', '.'); ?></h2>
        </div>
        <div class="tarjeta-cliente" style="flex: 1; min-width: 150px; background: white; padding: 15px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
            <h4 style="margin:0; color:#666; font-size:14px;">🧴 Envases</h4>
            <h2 style="margin:5px 0 0 0; color:#0d6efd;"><?php echo $envases_total; ?></h2>
        </div>
    </div>

    <div style="background: white; padding: 15px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 20px;">
        <form method="GET" action="clientes.php" style="display: flex; gap: 10px;">
            <input type="text" name="buscar" value="<?php echo htmlspecialchars($buscar); ?>" placeholder="🔍 Buscar por nombre o teléfono..." style="flex: 1; padding: 12px; border: 1px solid #ccc; border-radius: 8px; font-size: 15px;">
            <button type="submit" style="background: #0d6efd; color: white; border: none; padding: 0 25px; border-radius: 8px; font-weight: bold; cursor: pointer;">Buscar</button>
            <?php if (!empty($buscar)) { ?>
                <a href="clientes.php" style="background: #6c757d; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none;">Limpiar</a>
            <?php } ?>
        </form>
    </div>

    <div style="background: white; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead style="background: #0d6efd; color: white;">
                <tr>
                    <th style="padding: 15px;">ID</th>
                    <th style="padding: 15px;">Cliente</th>
                    <th style="padding: 15px;">Teléfono</th>
                    <th style="padding: 15px;">Dirección</th>
                    <th style="padding: 15px;">Dinero</th>
                    <th style="padding: 15px;">Envases</th>
                    <th style="padding: 15px; text-align: center;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($resultado->num_rows > 0) {
                    while ($row = $resultado->fetch_assoc()) { 
                        $color_dinero = $row['deuda_dinero'] > 0 ? '#dc3545' : '#28a745';
                        $color_envases = $row['deuda_envases'] > 0 ? '#ffc107' : '#666';
                ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px; color: #777;"><?php echo $row['id']; ?></td>
                        <td style="padding: 15px; font-weight: bold;"><?php echo htmlspecialchars($row['nombre']); ?></td>
                        <td style="padding: 15px; color: #555;"><?php echo htmlspecialchars($row['telefono']); ?></td>
                        <td style="padding: 15px; color: #555;"><?php echo htmlspecialchars($row['direccion']); ?></td>
                        <td style="padding: 15px; font-weight: bold; color: <?php echo $color_dinero; ?>;">$<?php echo number_format($row['deuda_dinero'], 2, ',', '.'); ?></td>
                        <td style="padding: 15px; font-weight: bold; color: <?php echo $color_envases; ?>;"><?php echo $row['deuda_envases']; ?></td>
                        <td style="padding: 15px; text-align: center; display: flex; gap: 8px; justify-content: center;">
                            <a href="cliente.php?id=<?php echo $row['id']; ?>" style="background: #0d6efd; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px;">👁️ Ver Ficha</a>
                        </td>
                    </tr>
                <?php } 
                } else { ?>
                    <tr>
                        <td colspan="7" style="padding: 30px; text-align: center; color: #999;">No se encontraron clientes registrados.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "includes/footer.php"; ?>