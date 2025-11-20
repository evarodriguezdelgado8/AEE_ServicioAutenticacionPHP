<?php
// Inicia sesión para acceder o destruir datos
session_start();

// Si el usuario NO está autenticado, lo mandamos a permisos.php
if (!isset($_SESSION['usuario'])) {
    header("Location: permisos.php");
    exit();
}

// Si llega el parámetro logout, destruimos la sesión y volvemos al login
if (isset($_GET['logout'])) {
    session_unset();     // Borra todas las variables de sesión
    session_destroy();   // Elimina la sesión
    header("Location: login.php"); // Redirige al login
    exit();
}

// Obtenemos la hora actual
$hora = date("H:i:s");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenida</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="container">
    <h1>Bienvenid@ <?php echo htmlspecialchars($_SESSION['usuario']); ?> 🎉</h1>
    <p>Hora actual: <?php echo $hora; ?></p>

    <!-- Enlace que activa el cierre utilizando ?logout=true -->
    <a href="bienvenida.php?logout=true">Cerrar sesión</a>
</div>

</body>
</html>
