<?php require_once '../includes/header.php'; ?>
<?php require_once '../includes/menu.php'; ?>
<?php require_once '../config/conexion.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre'] ?? '');
    $correo   = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirmar'] ?? '';
    $errores  = [];

    if (empty($nombre))   $errores[] = 'El nombre es obligatorio.';
    if (empty($correo))   $errores[] = 'El correo es obligatorio.';
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errores[] = 'El correo no es válido.';
    if (strlen($password) < 6) $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
    if ($password !== $confirm) $errores[] = 'Las contraseñas no coinciden.';

    if (empty($errores)) {
        $check = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ?");
        $check->bind_param('s', $correo);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $errores[] = 'El correo ya está registrado.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $id_rol = 2; // cliente
            $stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo, password, id_rol) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('sssi', $nombre, $correo, $hash, $id_rol);
            if ($stmt->execute()) {
                $_SESSION['success'] = '¡Registro exitoso! Ahora puedes ingresar.';
                header('Location: login.php');
                exit;
            } else {
                $errores[] = 'Error al registrar. Intenta nuevamente.';
            }
        }
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-person-plus fs-1" style="color:#ff6600;"></i>
                    <h3 class="fw-bold mt-2">Crear Cuenta</h3>
                    <p class="text-muted">Únete a Dinoco Sports</p>
                </div>
                <?php if (!empty($errores)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errores as $e): ?>
                                <li><?= htmlspecialchars($e) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nombre completo</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" placeholder="Juan Pérez" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Correo electrónico</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="correo" class="form-control" value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>" placeholder="correo@ejemplo.com" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Mínimo 6 caracteres" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Confirmar contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="confirmar" class="form-control" placeholder="Repite tu contraseña" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                        <i class="bi bi-person-check"></i> Registrarme
                    </button>
                </form>
                <hr>
                <p class="text-center mb-0">¿Ya tienes cuenta? <a href="login.php" style="color:#ff6600;">Inicia sesión</a></p>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
