<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Iniciar Sesión</h1>
        
        <?php
       
        session_start();
        
   
        if (isset($_SESSION['error_login'])) {
            echo '<div class="error-alert" style="display: block;">';
            echo htmlspecialchars($_SESSION['error_login']);
            echo '</div>';
            unset($_SESSION['error_login']);
        }
        
        
        if (isset($_SESSION['exito_login'])) {
            echo '<div class="success-message" style="display: block;">';
            echo htmlspecialchars($_SESSION['exito_login']);
            echo '</div>';
            unset($_SESSION['exito_login']);
        }
        ?>
        
        <form method="POST" action="procesar_login.php">
            <div class="form-group">
                <label for="loginUsuario">Usuario o Correo *</label>
                <input type="text" id="loginUsuario" name="loginUsuario" required>
            </div>

            <div class="form-group">
                <label for="loginPassword">Contraseña *</label>
                <input type="password" id="loginPassword" name="loginPassword" required>
            </div>

            <div class="remember-group">
                <div>
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Recordarme</label>
                </div>
                <a href="#" class="forgot-password">¿Olvidaste tu contraseña?</a>
            </div>

            <button type="submit">Ingresar</button>
        </form>

        <div class="register-link">
            ¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a>
        </div>
    </div>
</body>
</html>