<?php
session_start();
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$correo   = trim($_POST['correo'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($correo) || empty($password)) {
    $_SESSION['error'] = 'Todos los campos son obligatorios.';
    header('Location: login.php');
    exit;
}

$stmt = $conn->prepare("SELECT u.*, r.nombre AS rol_nombre FROM usuarios u JOIN roles r ON u.id_rol = r.id_rol WHERE u.correo = ?");
$stmt->bind_param('s', $correo);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if (!$usuario || !password_verify($password, $usuario['password'])) {
    $_SESSION['error'] = 'Correo o contraseña incorrectos.';
    header('Location: login.php');
    exit;
}

$_SESSION['id_usuario'] = $usuario['id_usuario'];
$_SESSION['nombre']     = $usuario['nombre'];
$_SESSION['correo']     = $usuario['correo'];
$_SESSION['id_rol']     = $usuario['id_rol'];
$_SESSION['rol_nombre'] = $usuario['rol_nombre'];

if ($usuario['id_rol'] == 1) {
    header('Location: ../admin/dashboard.php');
} else {
    header('Location: ../cliente/catalogo.php');
}
exit;
