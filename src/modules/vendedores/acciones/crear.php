<?php
session_start();
include '../../../includes/config.php';
include '../../../includes/models/Vendedor.php';

if($_POST){
    $database = new Database();
    $db = $database->getConnection();
    
    $vendedor = new Vendedor($db);
    
    // Verificar si el ID ya existe
    $vendedor->id = $_POST['id'];
    if($vendedor->idExiste()) {
        $_SESSION['error'] = "El ID " . $_POST['id'] . " ya está en uso. Por favor use otro ID.";
        header("Location: ../crear.php");
        exit();
    }
    
    // Setear valores
    $vendedor->id = $_POST['id'];
    $vendedor->vendedor = $_POST['vendedor'];
    $vendedor->direccion = $_POST['direccion'];
    $vendedor->fechaventa = $_POST['fechaventa'];
    
    // Crear vendedor
    if($vendedor->crear()){
        $_SESSION['success'] = "Vendedor creado exitosamente.";
    } else{
        $_SESSION['error'] = "No se pudo crear el vendedor.";
    }
    
    header("Location: ../index.php");
    exit();
} else {
    $_SESSION['error'] = "Método no permitido.";
    header("Location: ../index.php");
    exit();
}
?>