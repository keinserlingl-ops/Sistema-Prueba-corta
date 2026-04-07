<?php

session_start();


if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="estilos.css">

</head>
<body>
    <div class="container dashboard-container">
        <h1>¡Bienvenido!</h1>
        
        <div class="user-info">
            <p><strong>Nombre:</strong> <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?></p>
            <p><strong>Usuario:</strong> <?php echo htmlspecialchars($_SESSION['usuario_username']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['usuario_email']); ?></p>
        </div>
        
        <a href="logout.php">
            <button class="logout-btn">Cerrar Sesión</button>
        </a>
        
        <div class="login-link" style="margin-top: 20px;">
            <a href="registro.php">¿Crear otra cuenta?</a>
        </div>
    </div>
</body>
</html>