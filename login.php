 <?php
session_start();
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    $sql = "
    SELECT * FROM usuarios
    WHERE usuario='$usuario'
    AND password='$password'
    ";

    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {

        $datos = $resultado->fetch_assoc();

        $_SESSION['usuario'] = $datos['usuario'];
        $_SESSION['rol'] = $datos['rol'];

        header('Location: panel.php');
        exit;

    } else {

        echo "Usuario o contraseña incorrectos";
    }
}
?>

<h2>Login</h2>

<form method="POST">

<input type="text"
name="usuario"
placeholder="Usuario"
required>

<br><br>

<input type="password"
name="password"
placeholder="Contraseña"
required>

<br><br>

<button type="submit">
Ingresar
</button>

</form>