 <?php
require "conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST["usuario"]);
    $password = password_hash($_POST["contrasena"], PASSWORD_DEFAULT);
    $nombre = trim($_POST["nombre"]);
    $apellido = trim($_POST["apellido"]);
    $correo = trim($_POST["correo"]);
    $telefono = trim($_POST["telefono"]);

    $sql = "INSERT INTO usuarios (usuario, contrasena, nombre, apellido, correo, telefono) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $usuario, $password, $nombre, $apellido, $correo, $telefono);

    if ($stmt->execute()) {
        $mensaje = "Registro exitoso. <a href='index.php'>Inicia sesión</a>";
    } else {
        $error = "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Registro - Deportes</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .register-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
            width: 400px;
            text-align: center;
        }

        .register-container h2 {
            color: #1e3c72;
            margin-bottom: 25px;
        }

        .register-container input[type="text"],
        .register-container input[type="password"],
        .register-container input[type="email"],
        .register-container input[type="tel"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }

        .register-container input[type="submit"] {
            background-color: #1e3c72;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            width: 100%;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }

        .register-container input[type="submit"]:hover {
            background-color: #2a5298;
        }

        .register-container a {
            display: block;
            margin-top: 15px;
            text-decoration: none;
            color: #1e3c72;
        }

        .register-container a:hover {
            text-decoration: underline;
        }

        .error-message {
            color: #ff4c4c;
            margin-bottom: 10px;
        }

        .success-message {
            color: #28a745;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2>Registro de Usuario</h2>
        <?php 
        if (!empty($error)) echo "<p class='error-message'>$error</p>"; 
        if (!empty($mensaje)) echo "<p class='success-message'>$mensaje</p>"; 
        ?>
        <form method="post">
            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="text" name="apellido" placeholder="Apellido" required>
            <input type="email" name="correo" placeholder="Correo electrónico" required>
            <input type="tel" name="telefono" placeholder="Número de teléfono" required>
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="contrasena" placeholder="Contraseña" required>
            <input type="submit" value="Registrarse">
        </form>
        <a href="index.php">Volver al login</a>
    </div>
</body>
</html>