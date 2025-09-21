<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "sistema_productos";

$conexion = new mysqli($host, $usuario, $contrasena, $base_datos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$condicion = "";
if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    $busqueda = $conexion->real_escape_string($_GET['buscar']);
    $condicion = "WHERE nombre LIKE '%$busqueda%' OR descripcion LIKE '%$busqueda%'";
}

$productos = $conexion->query("SELECT * FROM productos $condicion ORDER BY id DESC");
?>
