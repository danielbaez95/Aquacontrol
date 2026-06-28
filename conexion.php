<?php

$host = "sql311.infinityfree.com";
$usuario = "if0_42051926";
$password = "N9xVNfjEh8bh";
$bd = "if0_42051926_repartosagua";

$conexion = new mysqli($host, $usuario, $password, $bd);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>