<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<div class="sidebar">
    <h2>💧 AquaControl</h2>
    <a href="panel.php">🏠 Dashboard</a>
    <a href="clientes.php">👥 Clientes</a>
    <a href="agregar_cliente.php">➕ Nuevo Cliente</a>
    <a href="stock.php">📦 Stock</a>
    <a href="ver_historial.php">📜 Historial</a>
    <a href="logout.php" style="background: rgba(220, 53, 69, 0.2); margin-top: 40px;">🚪 Cerrar Sesión</a>
</div>