<?php
// Incluye el archivo 'conectar.php', donde normalmente se crea la conexión a la base de datos mediante PDO.
require 'includes/config.php';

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
        //header("Location: dashboard.php");
        //header("Location: dist/indexl.html");
        //header("Location: dashboard.php");
        //header('Location: dashboard/index.php');
     header('Location: admin/index.php');
        exit();
    } else {
        $error = "Credenciales incorrectas";
    }
}
?>
   

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AdminLTE 4 | Iniciar Sesión</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
    <div class="login-logo">
        <a href="#"><b>Admin</b>LTE</a>
    </div>
    
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Inicia sesión para comenzar</p>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="login.php" method="post">
                <div class="input-group mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Usuario" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary btn-block">Iniciar Sesión</button>
                    </div>
                </div>
            </form>

            <p class="mb-1 mt-3 text-center">
                <small>Usuario: <strong>admin</strong> / Contraseña: <strong>admin123</strong></small>
            </p>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
</body>
</html>