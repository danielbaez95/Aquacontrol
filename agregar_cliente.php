<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['usuario'])) { $_SESSION['usuario'] = 'admin'; }

include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $telefono = $conexion->real_escape_string($_POST['telefono']);
    $direccion = $conexion->real_escape_string($_POST['direccion']);
    $notas = $conexion->real_escape_string($_POST['notas']);

    $sql = "INSERT INTO clientes (nombre, telefono, direccion, notas, deuda_dinero, deuda_envases) 
            VALUES ('$nombre', '$telefono', '$direccion', '$notas', 0.00, 0)";
    
    if ($conexion->query($sql)) {
        header("Location: clientes.php");
        exit;
    } else {
        die("Error al agregar cliente: " . $conexion->error);
    }
}

include "includes/header.php"; // Carga la barra azul directamente
?>

<div class="contenido-pagina">
    <div class="ficha">
        <div class="encabezado-cliente">
            <h1>👤 Nuevo Cliente</h1>
        </div>

        <div class="panel" style="background: white; padding: 25px; border-radius: 8px; margin-top: 20px;">
            <form method="POST" action="agregar_cliente.php">
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-weight:bold; margin-bottom:5px;">Nombre Completo:</label>
                    <input type="text" name="nombre" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-weight:bold; margin-bottom:5px;">Teléfono:</label>
                    <input type="text" name="telefono" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-weight:bold; margin-bottom:5px;">Dirección:</label>
                    <input type="text" name="direccion" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;">
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-weight:bold; margin-bottom:5px;">Notas / Observaciones:</label>
                    <textarea name="notas" rows="3" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:6px;"></textarea>
                </div>

                <div style="display: flex; gap: 15px;">
                    <button type="submit" style="background-color: #007bff; color: white; border: none; padding: 12px 25px; font-weight: bold; border-radius: 6px; cursor: pointer; flex: 1;">
                        💾 Guardar Cliente
                    </button>
                    <a href="clientes.php" style="background-color: #6c757d; color: white; padding: 12px 25px; text-decoration: none; border-radius: 6px; text-align: center;">
                        ⬅ Volver
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>