<?php
include 'conexion.php';

header('Content-Type: application/json');

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'ID no proporcionado']);
    exit;
}

$id = (int)$_GET['id'];

$resultado = $conexion->query("SELECT * FROM productos WHERE id = $id");

if ($producto = $resultado->fetch_assoc()) {
    echo json_encode($producto);
} else {
    echo json_encode(['error' => 'Producto no encontrado']);
}
?>
