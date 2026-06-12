<?php
require_once '../includes/header.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header('Location: ../auth/login.php'); exit;
}
require_once '../config/conexion.php';

$msg = ''; $msg_type = 'success';

// CREATE
if (isset($_POST['accion']) && $_POST['accion'] === 'crear') {
    $nombre = trim($_POST['nombre'] ?? '');
    if ($nombre === '') { $msg = 'El nombre es obligatorio.'; $msg_type = 'danger'; }
    else {
        $stmt = $conn->prepare("INSERT INTO marcas (nombre) VALUES (?)");
        $stmt->bind_param('s', $nombre);
        if ($stmt->execute()) $msg = 'Marca creada correctamente.';
        else $msg = 'Error: ' . $conn->error; $msg_type = ($msg === 'Marca creada correctamente.') ? 'success' : 'danger';
    }
}

// UPDATE
if (isset($_POST['accion']) && $_POST['accion'] === 'editar') {
    $id = (int)$_POST['id_marca'];
    $nombre = trim($_POST['nombre'] ?? '');
    if ($nombre === '') { $msg = 'El nombre es obligatorio.'; $msg_type = 'danger'; }
    else {
        $stmt = $conn->prepare("UPDATE marcas SET nombre = ? WHERE id_marca = ?");
        $stmt->bind_param('si', $nombre, $id);
        if ($stmt->execute()) $msg = 'Marca actualizada correctamente.';
        else { $msg = 'Error al actualizar.'; $msg_type = 'danger'; }
    }
}

// DELETE
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $check = $conn->query("SELECT COUNT(*) AS c FROM productos WHERE id_marca = $id")->fetch_assoc()['c'];
    if ($check > 0) { $msg = 'No se puede eliminar: tiene productos asociados.'; $msg_type = 'danger'; }
    else {
        $conn->query("DELETE FROM marcas WHERE id_marca = $id");
        $msg = 'Marca eliminada.';
    }
}

$marcas = $conn->query("SELECT * FROM marcas ORDER BY nombre");
$editar = null;
if (isset($_GET['editar'])) {
    $eid = (int)$_GET['editar'];
    $editar = $conn->query("SELECT * FROM marcas WHERE id_marca = $eid")->fetch_assoc();
}
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 px-0 sidebar d-none d-md-block">
            <?php include '../includes/sidebar_admin.php'; ?>
        </div>
        <div class="col-md-10 py-4 px-4">
            <h4 class="fw-bold mb-4"><i class="bi bi-tag" style="color:#ff6600;"></i> Gestión de Marcas</h4>

            <?php if ($msg): ?>
                <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show">
                    <?= htmlspecialchars($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <!-- Form -->
                <div class="col-md-4">
                    <div class="card p-4">
                        <h6 class="fw-bold mb-3"><?= $editar ? 'Editar Marca' : 'Nueva Marca' ?></h6>
                        <form method="POST">
                            <input type="hidden" name="accion" value="<?= $editar ? 'editar' : 'crear' ?>">
                            <?php if ($editar): ?>
                                <input type="hidden" name="id_marca" value="<?= $editar['id_marca'] ?>">
                            <?php endif; ?>
                            <div class="mb-3">
                                <label class="form-label">Nombre de la marca</label>
                                <input type="text" name="nombre" class="form-control"
                                       value="<?= htmlspecialchars($editar['nombre'] ?? '') ?>"
                                       placeholder="Ej: Honda, Yamaha" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-<?= $editar ? 'pencil' : 'plus-circle' ?>"></i>
                                <?= $editar ? 'Actualizar' : 'Crear Marca' ?>
                            </button>
                            <?php if ($editar): ?>
                                <a href="marcas.php" class="btn btn-outline-secondary w-100 mt-2">Cancelar</a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
                <!-- Table -->
                <div class="col-md-8">
                    <div class="card p-3">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr><th>#</th><th>Nombre</th><th>Productos</th><th>Acciones</th></tr>
                                </thead>
                                <tbody>
                                <?php while ($m = $marcas->fetch_assoc()):
                                    $cnt = $conn->query("SELECT COUNT(*) AS c FROM productos WHERE id_marca = {$m['id_marca']}")->fetch_assoc()['c'];
                                ?>
                                <tr>
                                    <td><?= $m['id_marca'] ?></td>
                                    <td><?= htmlspecialchars($m['nombre']) ?></td>
                                    <td><span class="badge bg-secondary"><?= $cnt ?></span></td>
                                    <td>
                                        <a href="?editar=<?= $m['id_marca'] ?>" class="btn btn-sm btn-warning me-1">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <a href="?eliminar=<?= $m['id_marca'] ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('¿Eliminar esta marca?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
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
    </div>
</div>
<?php require_once '../includes/footer.php'; ?>
