<?php
session_start();
include 'conexion.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $usuario = $conexion->real_escape_string(trim($_POST['usuario']));
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM usuarios WHERE usuario='$usuario'";
    $resultado = $conexion->query($sql);

    if ($resultado && $resultado->num_rows > 0) {

        $fila = $resultado->fetch_assoc();
        
        // CORRECCIÓN: Detectar si el campo en la BD se llama 'contrasena' o 'password'
        $clave_bd = isset($fila['contrasena']) ? $fila['contrasena'] : (isset($fila['password']) ? $fila['password'] : '');

        // VALIDACIÓN DOBLE INTELIGENTE:
        // 1. Intenta verificar si la clave está encriptada de forma segura
        // 2. Si falla, compara en texto plano para las claves viejas
        if (password_verify($password, $clave_bd) || $password == $clave_bd) {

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
    if($error != ""){
        echo "<div class='error' style='background: #fff5f5; border: 1px solid #e53e3e; color: #e53e3e; padding: 10px; border-radius: 6px; margin-bottom: 15px; font-weight: bold; text-align: center; font-size: 14px;'>$error</div>";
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

        <button type="submit">
            Ingresar
        </button>

    </form>

    <p class="pie">
        © 2026 AquaControl - Sistema de Gestión de Repartos
    </p>

</div>

</body>

</html>