<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<table class="table table-striped">
   <thead>
    <th> Id</th>
    <th> Vendedor</th>
    <th> Dirección</th>
    <th> Fecha Venta</th>
    <th> Acción</th>
   </thead>
   <tbody>
    <?php
    include "conex.php";
     $sql="select * from vendedor";
     $con_sql=mysqli_query($conexion,$sql);
      while ($rows=mysqli_fetch_array($con_sql)) {
       echo '
         <tr>
          <td class="table-info">'.$rows['id'].'</td>
          <td>'.$rows['vendedor'].'</td>
          <td class="table-secondary">'.$rows['direccion'].'</td>
          <td>'.$rows['fechaventa'].'</td>
          <td><a class="btn btn-danger btn-xs" href="conexion_mostrar.php?eli_id='.$rows['id'].'">Eliminar</td>
          <td><a class="btn btn-info btn-xs"  href="conexion_detalle.php?det_id='.$rows['id'].'">Detalle</td>
         </tr>
       ';
      }
    ?>
   </tbody>
  </table>
