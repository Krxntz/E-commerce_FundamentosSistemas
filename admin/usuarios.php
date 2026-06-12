<?php
require_once '../includes/header.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header('Location: ../auth/login.php'); exit;
}
require_once '../config/conexion.php';

$msg = ''; $msg_type = 'success';

if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    if ($id === (int)$_SESSION['id_usuario']) {
        $msg = 'No puedes eliminar tu propio usuario.'; $msg_type = 'danger';
    } else {
        $conn->query("DELETE FROM usuarios WHERE id_usuario = $id");
        $msg = 'Usuario eliminado.';
    }
}

if (isset($_POST['accion']) && $_POST['accion'] === 'cambiar_rol') {
    $id  = (int)$_POST['id_usuario'];
    $rol = (int)$_POST['id_rol'];
    $conn->query("UPDATE usuarios SET id_rol = $rol WHERE id_usuario = $id");
    $msg = 'Rol actualizado.';
}

$usuarios = $conn->query("SELECT u.*, r.nombre AS rol_nombre FROM usuarios u JOIN roles r ON u.id_rol = r.id_rol ORDER BY u.id_usuario DESC");
$roles    = $conn->query("SELECT * FROM roles");
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 px-0 sidebar d-none d-md-block">
            <?php include '../includes/sidebar_admin.php'; ?>
        </div>
        <div class="col-md-10 py-4 px-4">
            <h4 class="fw-bold mb-4"><i class="bi bi-people" style="color:#ff6600;"></i> Gestión de Usuarios</h4>

            <?php if ($msg): ?>
                <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show">
                    <?= htmlspecialchars($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr><th>#</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Cambiar Rol</th><th>Acción</th></tr>
                        </thead>
                        <tbody>
                        <?php while ($u = $usuarios->fetch_assoc()): ?>
                        <tr>
                            <td><?= $u['id_usuario'] ?></td>
                            <td><?= htmlspecialchars($u['nombre']) ?></td>
                            <td><?= htmlspecialchars($u['correo']) ?></td>
                            <td>
                                <span class="badge <?= $u['id_rol'] == 1 ? 'badge-admin' : 'bg-secondary' ?>" style="<?= $u['id_rol'] == 1 ? 'background:#ff6600' : '' ?>">
                                    <?= htmlspecialchars($u['rol_nombre']) ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" class="d-flex gap-2 align-items-center">
                                    <input type="hidden" name="accion" value="cambiar_rol">
                                    <input type="hidden" name="id_usuario" value="<?= $u['id_usuario'] ?>">
                                    <select name="id_rol" class="form-select form-select-sm" style="width:130px;">
                                        <?php
                                        $roles_tmp = $conn->query("SELECT * FROM roles");
                                        while ($r = $roles_tmp->fetch_assoc()):
                                        ?>
                                        <option value="<?= $r['id_rol'] ?>" <?= $r['id_rol'] == $u['id_rol'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($r['nombre']) ?>
                                        </option>
                                        <?php endwhile; ?>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-check2"></i>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <?php if ($u['id_usuario'] != $_SESSION['id_usuario']): ?>
                                <a href="?eliminar=<?= $u['id_usuario'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('¿Eliminar este usuario?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                                <?php else: ?>
                                <span class="text-muted small">(tú)</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
