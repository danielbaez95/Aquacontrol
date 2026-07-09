<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="panel.php">🚚 Repartos</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="panel.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="clientes.php">Clientes</a></li>
                <li class="nav-item"><a class="nav-link" href="agregar_cliente.php">Agregar</a></li>
                <li class="nav-item"><a class="nav-link" href="stock.php">Stock</a></li>
                <li class="nav-item"><a class="nav-link" href="historial.php">Movimiento</a></li>
                <li class="nav-item"><a class="nav-link" href="ver_historial.php">Historial</a></li>
            </ul>
            <span class="navbar-text text-white me-3">
                👤 <?php echo isset($_SESSION['usuario']) ? $_SESSION['usuario'] : 'admin'; ?>
            </span>
            <a href="logout.php" class="btn btn-danger btn-sm">Salir</a>
        </div>
    </div>
</nav>