<?php

require_once '../config/conexion.php';

$token = $_GET['token'] ?? $_POST['token'] ?? '';

if (empty($token)) {
    die("Token inválido.");
}

$stmt = $conn->prepare("
    SELECT *
    FROM password_resets
    WHERE token = ?
    AND usado = 0
    AND fecha_expiracion > NOW()
");

$stmt->bind_param("s", $token);
$stmt->execute();

$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    die("El enlace es inválido o ha expirado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $password = trim($_POST['password']);
    $confirmar = trim($_POST['confirmar']);

    if ($password !== $confirmar) {
        $error = "Las contraseñas no coinciden.";
    } else {

        $hash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $stmt = $conn->prepare("
            UPDATE usuarios
            SET password = ?
            WHERE id_usuario = ?
        ");

        $stmt->bind_param(
            "si",
            $hash,
            $data['usuario_id']
        );

        $stmt->execute();

        $stmt = $conn->prepare("
            UPDATE password_resets
            SET usado = 1
            WHERE token = ?
        ");

        $stmt->bind_param(
            "s",
            $token
        );

        $stmt->execute();

        header("Location: login.php?reset=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">

<title>Restablecer contraseña</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-body p-4">

                    <h2 class="mb-4 text-center">
                        Nueva contraseña
                    </h2>

                    <?php if(isset($error)): ?>

                        <div class="alert alert-danger">
                            <?= $error ?>
                        </div>

                    <?php endif; ?>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="token"
                            value="<?= htmlspecialchars($token) ?>">

                        <div class="mb-3">

                            <label class="form-label">
                                Nueva contraseña
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Confirmar contraseña
                            </label>

                            <input
                                type="password"
                                name="confirmar"
                                class="form-control"
                                required>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-success w-100">

                            Cambiar contraseña

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
