<?php
include 'conexion.php';

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$precio_compra = $_POST['precio_compra'];
$precio_venta = $_POST['precio_venta'];
$precio_mayor = $_POST['precio_mayor'];
$descripcion = $_POST['descripcion'];
$ganancia = $precio_venta - $precio_compra;

// Obtener la foto actual
$consulta = $conexion->query("SELECT foto FROM productos WHERE id = $id");
$foto_actual = $consulta->fetch_assoc()['foto'];

// Subida de nueva foto
$foto_nombre = $foto_actual;
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $carpeta_destino = "imagenes/";
    if (!file_exists($carpeta_destino)) {
        mkdir($carpeta_destino, 0777, true);
    }

    if (!empty($foto_actual) && file_exists("imagenes/$foto_actual")) {
        unlink("imagenes/$foto_actual");
    }

    $foto_tmp = $_FILES['foto']['tmp_name'];
    $foto_nombre = uniqid() . "_" . basename($_FILES['foto']['name']);
    move_uploaded_file($foto_tmp, $carpeta_destino . $foto_nombre);
}

$conexion->query("UPDATE productos 
    SET nombre='$nombre', 
        precio_compra='$precio_compra', 
        precio_venta='$precio_venta', 
        precio_mayor='$precio_mayor',
        ganancia='$ganancia',
        descripcion = '$descripcion',
        foto='$foto_nombre'
    WHERE id=$id");

echo "Producto actualizado correctamente";
exit;
