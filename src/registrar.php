<?php
// Incluye el archivo 'conexionpdo.php', donde se establece la conexión a la base de datos usando PDO.
require 'config/database.php';

// Verifica si el formulario fue enviado mediante el método POST.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Obtiene el valor del campo "username" enviado desde el formulario.
    $username = $_POST["username"];

    // Obtiene la contraseña enviada desde el formulario y la encripta con el algoritmo BCRYPT.
    // Esto genera un hash seguro que se almacena en la base de datos en lugar de la contraseña en texto plano.
    $password = password_hash($_POST["password"], PASSWORD_BCRYPT);

    // Prepara una sentencia SQL para insertar un nuevo usuario en la tabla 'users'.
    // Se utilizan marcadores (?) para evitar inyección SQL.
    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");

    // Ejecuta la sentencia SQL pasando los valores de $username y $password en el orden correspondiente.
    if ($stmt->execute([$username, $password])) {
        // Si la ejecución fue exitosa, muestra un mensaje de confirmación con un enlace al login.
        echo "Usuario registrado correctamente. <a href='login.php'>Iniciar sesión</a>";
    } else {
        // Si algo falla durante la ejecución, muestra un mensaje de error genérico.
        echo "Error al registrar usuario.";
    }
}
?>

<!-- Formulario HTML para registrar un nuevo usuario -->
<form method="POST">
    <!-- Campo de texto para ingresar el nombre de usuario -->
    <input type="text" name="username" placeholder="Usuario" required><br>

    <!-- Campo de contraseña, que será encriptada antes de guardarse -->
    <input type="password" name="password" placeholder="Contraseña" required><br>

    <!-- Botón que envía el formulario al mismo archivo para procesar el registro -->
    <button type="submit">Registrar</button>
</form>
