<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

include 'conexion.php';

$cliente_id = $_GET['id'] ?? null;

if (!$cliente_id) {
    header("Location: clientes.php");
    exit;
}

/* Guardar asignación */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $conexion->query("DELETE FROM cliente_dias WHERE cliente_id='$cliente_id'");

    if (isset($_POST['dias'])) {

        foreach ($_POST['dias'] as $dia_id) {

            $conexion->query("
                INSERT INTO cliente_dias (cliente_id, dia_id)
                VALUES ('$cliente_id','$dia_id')
            ");
        }
    }

    echo "<div style='padding:10px;background:lightgreen'>Días actualizados</div>";
}

/* Cliente */
$cliente = $conexion->query("
SELECT * FROM clientes WHERE id='$cliente_id'
")->fetch_assoc();

/* Días */
$dias = $conexion->query("SELECT * FROM dias");

/* Días asignados */
$asignados = [];

$res = $conexion->query("
SELECT dia_id FROM cliente_dias WHERE cliente_id='$cliente_id'
");

while ($row = $res->fetch_assoc()) {
    $asignados[] = $row['dia_id'];
}
?>

<h2>Asignar días a <?php echo $cliente['nombre']; ?></h2>

<form method="POST">

<?php while($dia = $dias->fetch_assoc()) { ?>

    <label>
        <input type="checkbox"
               name="dias[]"
               value="<?php echo $dia['id']; ?>"
               <?php if(in_array($dia['id'], $asignados)) echo "checked"; ?>>
        <?php echo $dia['nombre']; ?>
    </label>

    <br>

<?php } ?>

<br>

<button type="submit">
Guardar
</button>

</form>

<br>

<a href="clientes.php">Volver</a>