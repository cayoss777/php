<?php
include "conex.php";

$sql = "SELECT * FROM vendedor";
$con_sql = mysqli_query($conexion, $sql);

while ($rows = mysqli_fetch_assoc($con_sql)) {
    echo $rows['id'].
         $rows['vendedor']. 
         $rows['direccion']. 
         $rows['fechaventa'];
}
?>
