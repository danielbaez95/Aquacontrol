<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'conexion.php';

$usuario_sidebar = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : '';
$rol_sidebar = 'empleado';

if (!empty($usuario_sidebar)) {
    $u_s_check = $conexion->query("SELECT rol FROM usuarios WHERE usuario='$usuario_sidebar'");
    if ($u_s_check && $u_s_check->num_rows > 0) { $rol_sidebar = $u_s_check->fetch_assoc()['rol']; }
}
?>
<div class="sidebar">
    <h2>💧 AquaControl</h2>
    <a href="mi_reparto.php" style="background: #28a745; color: white; font-weight: bold; margin-bottom: 15px; border-radius: 6px;">📲 MODO REPARTIDOR</a>
    
    <a href="panel.php">🏠 Dashboard</a>
    <a href="clientes.php">👥 Clientes / Rutas</a>
    <a href="agregar_cliente.php">➕ Nuevo Cliente</a>
    <a href="stock.php">📦 Stock</a>
    <a href="ver_historial.php">📜 Historial</a>
    
    <?php if ($rol_sidebar === 'admin') { ?>
        <a href="rendicion_caja.php">💵 Rendición de Caja</a>
        <a href="configuracion.php">⚙️ Configuración</a>
        <a href="usuarios.php">👥 Administrar Personal</a>
    <?php } ?>
    
    <a href="logout.php" style="background: rgba(220, 53, 69, 0.2); margin-top: 40px;">🚪 Cerrar Sesión</a>
</div>