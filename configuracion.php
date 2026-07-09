<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include "conexion.php";

$mensaje = "";

if(isset($_POST["guardar"])){

    $empresa = $_POST["empresa"];
    $telefono = $_POST["telefono"];
    $precio = $_POST["precio"];

    $conexion->query("
    UPDATE configuracion
    SET

    empresa='$empresa',
    telefono='$telefono',
    precio_bidon='$precio'

    WHERE id=1
    ");

    $mensaje="Configuración actualizada correctamente.";
}

$config = $conexion->query("
SELECT *
FROM configuracion
WHERE id=1
");

$datos = $config->fetch_assoc();

include "includes/header.php";
include "includes/menu.php";
?>

<div class="contenido-pagina">

<h1>⚙ Configuración del Sistema</h1>

<br>

<?php if($mensaje!=""){ ?>

<div class="alert alert-success">

<?php echo $mensaje; ?>

</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label>Empresa</label>

<input
type="text"
name="empresa"
class="form-control"

value="<?php echo $datos['empresa']; ?>">

</div>

<div class="mb-3">

<label>Teléfono</label>

<input
type="text"
name="telefono"
class="form-control"

value="<?php echo $datos['telefono']; ?>">

</div>

<div class="mb-3">

<label>Precio del Bidón</label>

<input
type="number"
step="0.01"

name="precio"

class="form-control"

value="<?php echo $datos['precio_bidon']; ?>">

</div>

<br>

<button
class="btn btn-success"

name="guardar">

💾 Guardar Configuración

</button>

<a
href="panel.php"

class="btn btn-secondary">

Volver

</a>

</form>

</div>

<?php include "includes/footer.php"; ?>