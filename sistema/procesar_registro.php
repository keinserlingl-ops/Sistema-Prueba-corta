<?php


session_start();
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registro.php');
    exit();
}


$nombre = trim($_POST['nombre'] ?? '');
$apellido = trim($_POST['apellido'] ?? '');
$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirmPassword'] ?? '';


$errores = [];

if (empty($nombre)) {
    $errores[] = "El nombre es requerido";
} elseif (strlen($nombre) < 2) {
    $errores[] = "El nombre debe tener al menos 2 caracteres";
}

if (empty($apellido)) {
    $errores[] = "El apellido es requerido";
} elseif (strlen($apellido) < 2) {
    $errores[] = "El apellido debe tener al menos 2 caracteres";
}

if (empty($username)) {
    $errores[] = "El nombre de usuario es requerido";
} elseif (strlen($username) < 3) {
    $errores[] = "El nombre de usuario debe tener al menos 3 caracteres";
} else {
    
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errores[] = "El nombre de usuario ya está en uso";
    }
    $stmt->close();
}

if (empty($email)) {
    $errores[] = "El correo electrónico es requerido";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "Ingrese un correo electrónico válido";
} else {
   
    $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errores[] = "El correo electrónico ya está registrado";
    }
    $stmt->close();
}

if (empty($password)) {
    $errores[] = "La contraseña es requerida";
} elseif (strlen($password) < 6) {
    $errores[] = "La contraseña debe tener al menos 6 caracteres";
}

if ($password !== $confirmPassword) {
    $errores[] = "Las contraseñas no coinciden";
}


if (!empty($errores)) {
    $_SESSION['error_registro'] = implode("<br>", $errores);
    header('Location: registro.php');
    exit();
}


$password_encriptada = password_hash($password, PASSWORD_DEFAULT);


$sql = "INSERT INTO usuarios (nombre, apellido, username, email, password, fecha_registro) 
        VALUES (?, ?, ?, ?, ?, NOW())";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("sssss", $nombre, $apellido, $username, $email, $password_encriptada);

if ($stmt->execute()) {
    $_SESSION['exito_login'] = "¡Registro exitoso! Ahora puedes iniciar sesión.";
    header('Location: login.php');
} else {
    $_SESSION['error_registro'] = "Error al registrar: " . $conexion->error;
    header('Location: registro.php');
}

$stmt->close();
$conexion->close();
exit();
?>