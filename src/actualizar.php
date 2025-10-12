<?php
include 'conex.php';

if (isset($_POST['id'])) {
    $id        = $_POST['id'];
    $nombre    = $_POST['nombre'];
    $direccion = $_POST['direccion'];
    $fecha     = $_POST['fecha'];

    $sql = "UPDATE vendedor 
            SET vendedor='$nombre', direccion='$direccion', fechaventa='$fecha' 
            WHERE id='$id'";

    if (mysqli_query($conexion, $sql)) {
        // Redirigir al listado
        header("Location: leer.php");
        exit();
    } else {
        echo "Error al actualizar: " . mysqli_error($conexion);
    }
}


?>
