<?php
include 'conexion.php';

// Encabezado para indicar que vamos a enviar JSON
header('Content-Type: application/json');

// Creamos el array que va a contener los productos
$productosArray = [];

// Recorremos los productos que ya cargaste en la conexión
if ($productos && $productos->num_rows > 0) {
    while ($p = $productos->fetch_assoc()) {
        $productosArray[] = [
            'id' => $p['id'],
            'nombre' => $p['nombre'],
            'precio_compra' => $p['precio_compra'],
            'precio_venta' => $p['precio_venta'],
            'precio_mayor' => $p['precio_mayor'],
            'ganancia' => $p['ganancia'],
            'descripcion' => $p['descripcion'],
            'foto' => $p['foto']
        ];
    }
}

// Devolvemos los productos en formato JSON
echo json_encode($productosArray);
?>
