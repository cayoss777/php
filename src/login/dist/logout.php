<?php
// Inicia la sesión actual o reanuda una existente
session_start();

// Destruye toda la información registrada de la sesión actual
session_destroy();

// Redirige al usuario a la página de inicio de sesión (login.php)
header("Location: login.php");

// Finaliza la ejecución del script para asegurar que no se ejecute nada después
exit;
?>
