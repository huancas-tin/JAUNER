<?php
include 'conexion.php';

$nombre = $_POST['nombre'];
$precio_compra = $_POST['precio_compra'];
$precio_venta = $_POST['precio_venta'];
$precio_mayor = $_POST['precio_mayor'];
$descripcion = $_POST['descripcion'];

$ganancia = $precio_venta - $precio_compra;
$foto_nombre = "";

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $carpeta_destino = "imagenes/";
    if (!file_exists($carpeta_destino)) {
        mkdir($carpeta_destino, 0777, true);
    }

    $foto_tmp = $_FILES['foto']['tmp_name'];
    $foto_ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    $tipos_permitidos = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (in_array($foto_ext, $tipos_permitidos)) {
        $foto_nombre = uniqid() . "." . $foto_ext;
        move_uploaded_file($foto_tmp, $carpeta_destino . $foto_nombre);
    } else {
        // Si no es una imagen válida, simplemente deja la imagen vacía o asigna una por defecto
        $foto_nombre = "";
    }
}

$conexion->query("INSERT INTO productos(nombre, precio_compra, precio_venta, precio_mayor, ganancia, foto, descripcion)
VALUES('$nombre', '$precio_compra', '$precio_venta', '$precio_mayor', '$ganancia', '$foto_nombre', '$descripcion')");


echo "Producto agregado correctamente";
exit;

