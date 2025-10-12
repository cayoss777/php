<?php
// Incluye el archivo 'conectar.php', donde normalmente se crea la conexión a la base de datos mediante PDO.
require 'conexionpdo.php';

// Inicia la sesión o reanuda una ya existente.
// Esto permite guardar y acceder a variables de sesión como $_SESSION["user_id"].
session_start();

// Verifica si el método de la solicitud HTTP es POST (es decir, si el formulario fue enviado).
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Obtiene el nombre de usuario enviado desde el formulario.
    $username = $_POST["username"];

    // Obtiene la contraseña enviada desde el formulario.
    $password = $_POST["password"];

    // Prepara una consulta SQL para buscar al usuario por su nombre de usuario.
    // Se usa un marcador (?) para evitar inyección SQL.
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");

    // Ejecuta la consulta sustituyendo el marcador (?) con el valor de $username.
    $stmt->execute([$username]);

    // Obtiene el resultado como un arreglo asociativo (clave => valor) con los datos del usuario.
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifica si se encontró un usuario y si la contraseña ingresada coincide con la almacenada (hash).
    if ($user && password_verify($password, $user["password"])) {

        // Guarda el ID del usuario en la sesión para identificarlo en otras páginas.
        $_SESSION["user_id"] = $user["id"];

        // Guarda el nombre de usuario en la sesión para mostrarlo luego o identificarlo.
        $_SESSION["username"] = $user["username"];

        // Redirige al usuario al panel principal (dashboard.php) después de iniciar sesión correctamente.
        header("Location: dashboard.php");

        // Detiene la ejecución del script después de la redirección.
        exit;

    } else {
        // Si las credenciales no coinciden, muestra un mensaje de error.
        echo "Usuario o contraseña incorrectos.";
    }
}
?>

<!-- Formulario HTML para el inicio de sesión -->
<form method="POST">
    <!-- Campo de texto para ingresar el nombre de usuario -->
    <input type="text" name="username" placeholder="Usuario" required><br>

    <!-- Campo de contraseña para ingresar la clave -->
    <input type="password" name="password" placeholder="Contraseña" required><br>

    <!-- Botón para enviar el formulario -->
    <button type="submit">Iniciar Sesión</button>
</form>
