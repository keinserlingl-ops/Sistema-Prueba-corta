<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Crear Cuenta</h1>
        
        <?php
    
        session_start();
    
        if (isset($_SESSION['error_registro'])) {
            echo '<div class="error-alert" style="display: block;">';
            echo htmlspecialchars($_SESSION['error_registro']);
            echo '</div>';
            unset($_SESSION['error_registro']);
        }
        
        // Mostrar mensaje de éxito si existe
        if (isset($_SESSION['exito_registro'])) {
            echo '<div class="success-message" style="display: block;">';
            echo htmlspecialchars($_SESSION['exito_registro']);
            echo '</div>';
            unset($_SESSION['exito_registro']);
        }
        ?>
        
        <form method="POST" action="procesar_registro.php">
            <div class="form-group">
                <label for="nombre">Nombre *</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>

            <div class="form-group">
                <label for="apellido">Apellido *</label>
                <input type="text" id="apellido" name="apellido" required>
            </div>

            <div class="form-group">
                <label for="username">Nombre de usuario *</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="email">Correo electrónico *</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña *</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="confirmPassword">Confirmar contraseña *</label>
                <input type="password" id="confirmPassword" name="confirmPassword" required>
            </div>

            <button type="submit">Registrarse</button>
        </form>

        <div class="login-link">
            ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
        </div>
    </div>
</body>
</html>