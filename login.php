<?php
session_start();
include 'conexion.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {

        $fila = $resultado->fetch_assoc();

        if ($password == $fila['password']) {

            $_SESSION['usuario'] = $fila['usuario'];
            $_SESSION['rol'] = $fila['rol'];

            header("Location: panel.php");
            exit;

        } else {

            $error = "Contraseña incorrecta";

        }

    } else {

        $error = "Usuario inexistente";

    }

}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AquaControl</title>

<link rel="stylesheet" href="css/login.css">

</head>

<body>

<div class="login">

    <h1>💧 AquaControl</h1>

    <h3>Sistema de Gestión de Repartos</h3>

    <?php
    if($error!=""){
        echo "<div class='error'>$error</div>";
    }
    ?>

    <form method="POST">

        <input
        type="text"
        name="usuario"
        placeholder="Usuario"
        required>

        <input
        type="password"
        name="password"
        placeholder="Contraseña"
        required>

        <button>

            Ingresar

        </button>

    </form>

    <p class="pie">

        AquaControl v2.0

    </p>

</div>

</body>

</html>