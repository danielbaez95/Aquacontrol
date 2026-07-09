<?php

if ($_SERVER['HTTP_HOST'] == 'localhost') {

    $host = "localhost";
    $usuario = "root";
    $password = "";
    $bd = "repartos_db";

} else {

    $host = "sql311.infinityfree.com";
    $usuario = "if0_42051926";
    $password = "N9xVNfjEh8bh";
    $bd = "if0_42051926_repartosagua";

}

$conexion = new mysqli($host, $usuario, $password, $bd);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");
?>