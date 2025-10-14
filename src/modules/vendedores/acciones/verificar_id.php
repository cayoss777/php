<?php
include '../../../includes/config.php';
include '../../../includes/models/Vendedor.php';

if(isset($_POST['id'])) {
    $database = new Database();
    $db = $database->getConnection();
    
    $vendedor = new Vendedor($db);
    $vendedor->id = $_POST['id'];
    
    header('Content-Type: application/json');
    echo json_encode(['existe' => $vendedor->idExiste()]);
    exit();
}
?>