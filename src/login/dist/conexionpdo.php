<?php
// Nombre del host de la base de datos.
// En un entorno con Docker Compose el servicio suele llamarse "db" (como está aquí).
// Otra opción en desarrollo local sería usar "localhost" o "127.0.0.1".
$host = "db";//Configurado en docker otra opción es  $host = "localhost";

// Nombre de la base de datos a la que nos conectaremos.
$dbname = "bduno";

// Usuario de la base de datos. Cambia este valor según tu configuración.
$username = "root";  // Cambia si es necesario

// Contraseña del usuario de la base de datos. Cambia este valor según tu configuración.
// En producción NUNCA dejes la contraseña vacía ni la incluyas en el código fuente.
$password = "root";  // Cambia si es necesario

try {
    // Crea una nueva instancia de PDO para conectarse a MySQL.
    // Se especifica el host, nombre de la base de datos y el conjunto de caracteres (utf8).
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    // Configura el modo de errores de PDO para que lance excepciones en caso de fallo.
    // Esto facilita el manejo de errores y evita fallos silenciosos.
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    // Si ocurre una excepción al intentar conectar, se detiene la ejecución
    // y se muestra un mensaje con la razón del error.
    // En producción es mejor registrar el error y mostrar un mensaje genérico al usuario.
    die("Error en la conexión: " . $e->getMessage());
}

