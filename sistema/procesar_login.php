<?php


session_start();
require_once 'conexion.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}


$loginUsuario = trim($_POST['loginUsuario'] ?? '');
$password = $_POST['loginPassword'] ?? '';
$remember = isset($_POST['remember']);


if (empty($loginUsuario)) {
    $_SESSION['error_login'] = "Ingrese su usuario o correo electrónico";
    header('Location: login.php');
    exit();
}

if (empty($password)) {
    $_SESSION['error_login'] = "Ingrese su contraseña";
    header('Location: login.php');
    exit();
}


$sql = "SELECT id, nombre, apellido, username, email, password FROM usuarios 
        WHERE username = ? OR email = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ss", $loginUsuario, $loginUsuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    $_SESSION['error_login'] = "Usuario o contraseña incorrectos";
    header('Location: login.php');
    exit();
}

$usuario = $resultado->fetch_assoc();

if (!password_verify($password, $usuario['password'])) {
    $_SESSION['error_login'] = "Usuario o contraseña incorrectos";
    header('Location: login.php');
    exit();
}


$_SESSION['usuario_id'] = $usuario['id'];
$_SESSION['usuario_nombre'] = $usuario['nombre'];
$_SESSION['usuario_username'] = $usuario['username'];
$_SESSION['usuario_email'] = $usuario['email'];

$updateSql = "UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?";
$updateStmt = $conexion->prepare($updateSql);
$updateStmt->bind_param("i", $usuario['id']);
$updateStmt->execute();
$updateStmt->close();

if ($remember) {
    setcookie('user_id', $usuario['id'], time() + (86400 * 30), "/");
    setcookie('user_username', $usuario['username'], time() + (86400 * 30), "/");
}

header('Location: dashboard.php');
exit();

$stmt->close();
$conexion->close();
?>