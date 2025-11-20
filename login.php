<?php
session_start();

// Si ya hay sesión iniciada, no dejamos volver al login
if (isset($_SESSION['usuario'])) {
    header("Location: bienvenida.php");
    exit();
}

// Array de usuarios válidos
$usuarios = [
    "admin" => "1234",
    "usuario" => "abcd"
];

// Lógica del formulario
$mensajeError = "";

// Si se envió el formulario...
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    // Validación dentro del mismo archivo
    if (isset($usuarios[$usuario]) && $usuarios[$usuario] === $password) {
        $_SESSION['usuario'] = $usuario;
        header("Location: bienvenida.php");
        exit();
    } else {
        $mensajeError = "❌ Usuario o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pantalla de Login</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="container">
    <h2>Iniciar sesión</h2>

    <?php if ($mensajeError != "") echo "<p style='color:red;'>$mensajeError</p>"; ?>

    <form method="POST">
        <input type="text" name="usuario" placeholder="Nombre de usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>

        <button type="submit">Entrar</button>
    </form>
</div>

</body>
</html>
