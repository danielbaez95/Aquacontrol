<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit; }

include 'conexion.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // 1. Primero borramos el historial de movimientos de este cliente para evitar errores de claves foráneas
    $conexion->query("DELETE FROM historial_movimientos WHERE cliente_id = '$id'");
    
    // 2. Borramos al cliente
    $conexion->query("DELETE FROM clientes WHERE id = '$id'");
}

header("Location: clientes.php");
exit;