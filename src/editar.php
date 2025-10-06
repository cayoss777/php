<?php
include 'conex.php';

// Verificar si hay un id en la URL
if (isset($_GET['edi_id'])) {
    $id = $_GET['edi_id'];
    $sql = "SELECT * FROM vendedor WHERE id='$id'";
    $resultado = mysqli_query($conexion, $sql);
    $row = mysqli_fetch_assoc($resultado);
}
?>

<form method="post" action="actualizar.php">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    
    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?php echo $row['vendedor']; ?>" required>
    
    <label>Dirección:</label>
    <input type="text" name="direccion" value="<?php echo $row['direccion']; ?>" required>
    
    <label>Fecha Venta:</label>
    <input type="date" name="fecha" value="<?php echo $row['fechaventa']; ?>" required>

    <button type="submit">Actualizar</button>
</form>
