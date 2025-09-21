<?php
include 'conexion.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Eliminar foto asociada
    $consulta = $conexion->query("SELECT foto FROM productos WHERE id = $id");
    if ($consulta && $fila = $consulta->fetch_assoc()) {
        $foto = $fila['foto'];
        if (!empty($foto) && file_exists("imagenes/$foto")) {
            unlink("imagenes/$foto"); // Elimina la imagen del servidor
        }
    }

    // Eliminar producto
    $conexion->query("DELETE FROM productos WHERE id = $id");

    echo "Producto eliminado correctamente"; // <<--- Respondemos un texto simple
} else {
    echo "ID no proporcionado";
}
?>
