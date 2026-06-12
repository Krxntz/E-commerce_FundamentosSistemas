<?php
require_once '../includes/header.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header('Location: ../auth/login.php'); exit;
}
require_once '../config/conexion.php';

$msg = ''; $msg_type = 'success';
$upload_dir = '../assets/uploads/';
if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

function subirImagen($file, $upload_dir) {
    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $permitidos = ['jpg','jpeg','png','webp','gif'];
    if (!in_array($ext, $permitidos)) return null;
    $nuevo = uniqid('moto_') . '.' . $ext;
    if (move_uploaded_file($file['tmp_name'], $upload_dir . $nuevo)) return $nuevo;
    return null;
}

// CREATE
if (isset($_POST['accion']) && $_POST['accion'] === 'crear') {
    $nombre      = trim($_POST['nombre'] ?? '');
    $id_marca    = (int)$_POST['id_marca'];
    $modelo      = trim($_POST['modelo'] ?? '');
    $cilindrada  = trim($_POST['cilindrada'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio      = (float)$_POST['precio'];
    $stock       = (int)$_POST['stock'];
    $id_categoria= (int)$_POST['id_categoria'];
    $imagen      = '';

    if (!empty($_FILES['imagen']['name'])) {
        $imagen = subirImagen($_FILES['imagen'], $upload_dir) ?? '';
    }

    if ($nombre === '' || $precio <= 0) {
        $msg = 'Nombre y precio son obligatorios.'; $msg_type = 'danger';
    } else {
        $stmt = $conn->prepare("INSERT INTO productos (nombre,id_marca,modelo,cilindrada,descripcion,precio,stock,imagen,id_categoria) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('sisssdiis', $nombre,$id_marca,$modelo,$cilindrada,$descripcion,$precio,$stock,$imagen,$id_categoria);
        if ($stmt->execute()) $msg = 'Producto creado correctamente.';
        else { $msg = 'Error al crear: ' . $conn->error; $msg_type = 'danger'; }
    }
}

// UPDATE
if (isset($_POST['accion']) && $_POST['accion'] === 'editar') {
    $id          = (int)$_POST['id_producto'];
    $nombre      = trim($_POST['nombre'] ?? '');
    $id_marca    = (int)$_POST['id_marca'];
    $modelo      = trim($_POST['modelo'] ?? '');
    $cilindrada  = trim($_POST['cilindrada'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio      = (float)$_POST['precio'];
    $stock       = (int)$_POST['stock'];
    $id_categoria= (int)$_POST['id_categoria'];
    $imagen_actual = $_POST['imagen_actual'] ?? '';

    if (!empty($_FILES['imagen']['name'])) {
        $nueva = subirImagen($_FILES['imagen'], $upload_dir);
        if ($nueva) $imagen_actual = $nueva;
    }

    if ($nombre === '' || $precio <= 0) {
        $msg = 'Nombre y precio son obligatorios.'; $msg_type = 'danger';
    } else {
        $stmt = $conn->prepare("UPDATE productos SET nombre=?,id_marca=?,modelo=?,cilindrada=?,descripcion=?,precio=?,stock=?,imagen=?,id_categoria=? WHERE id_producto=?");
        $stmt->bind_param('sisssdisii', $nombre,$id_marca,$modelo,$cilindrada,$descripcion,$precio,$stock,$imagen_actual,$id_categoria,$id);
        if ($stmt->execute()) $msg = 'Producto actualizado correctamente.';
        else { $msg = 'Error al actualizar.'; $msg_type = 'danger'; }
    }
}

// DELETE
if (isset($_GET['eliminar'])) {
    $id = (int)$_GET['eliminar'];
    $conn->query("DELETE FROM productos WHERE id_producto = $id");
    $msg = 'Producto eliminado.';
}

$productos  = $conn->query("SELECT p.*, m.nombre AS marca_nombre, c.nombre AS cat_nombre FROM productos p LEFT JOIN marcas m ON p.id_marca = m.id_marca LEFT JOIN categorias c ON p.id_categoria = c.id_categoria ORDER BY p.id_producto DESC");
$marcas     = $conn->query("SELECT * FROM marcas ORDER BY nombre");
$categorias = $conn->query("SELECT * FROM categorias ORDER BY nombre");

$editar = null;
$marcas_arr = []; $cats_arr = [];
$marcas_res = $conn->query("SELECT * FROM marcas ORDER BY nombre");
while ($r = $marcas_res->fetch_assoc()) $marcas_arr[] = $r;
$cats_res = $conn->query("SELECT * FROM categorias ORDER BY nombre");
while ($r = $cats_res->fetch_assoc()) $cats_arr[] = $r;

if (isset($_GET['editar'])) {
    $eid = (int)$_GET['editar'];
    $editar = $conn->query("SELECT * FROM productos WHERE id_producto = $eid")->fetch_assoc();
}
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 px-0 sidebar d-none d-md-block">
            <?php include '../includes/sidebar_admin.php'; ?>
        </div>
        <div class="col-md-10 py-4 px-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0"><i class="bi bi-bicycle" style="color:#ff6600;"></i> Gestión de Productos</h4>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProducto"
                    <?= $editar ? '' : '' ?>>
                    <i class="bi bi-plus-circle"></i> Nuevo Producto
                </button>
            </div>

            <?php if ($msg): ?>
                <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show">
                    <?= htmlspecialchars($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Table -->
            <div class="card p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr><th>#</th><th>Imagen</th><th>Nombre</th><th>Marca</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Acciones</th></tr>
                        </thead>
                        <tbody>
                        <?php while ($p = $productos->fetch_assoc()):
                            $img = $p['imagen'] ? '../assets/uploads/' . htmlspecialchars($p['imagen']) : 'https://placehold.co/60x40/1a1a2e/ff6600?text=Moto';
                        ?>
                        <tr>
                            <td><?= $p['id_producto'] ?></td>
                            <td><img src="<?= $img ?>" style="height:45px;width:70px;object-fit:cover;border-radius:6px;"
                                     onerror="this.src='https://placehold.co/70x45/1a1a2e/ff6600?text=Moto'"></td>
                            <td class="fw-semibold"><?= htmlspecialchars($p['nombre']) ?></td>
                            <td><?= htmlspecialchars($p['marca_nombre'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($p['cat_nombre'] ?? '-') ?></td>
                            <td>S/ <?= number_format($p['precio'], 2) ?></td>
                            <td>
                                <span class="badge bg-<?= $p['stock'] > 0 ? 'success' : 'danger' ?>"><?= $p['stock'] ?></span>
                            </td>
                            <td>
                                <a href="?editar=<?= $p['id_producto'] ?>" class="btn btn-sm btn-warning me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="?eliminar=<?= $p['id_producto'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('¿Eliminar este producto?')">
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

<!-- Modal Crear / Editar -->
<div class="modal fade <?= $editar ? 'show' : '' ?>" id="modalProducto" tabindex="-1" <?= $editar ? 'style="display:block;"' : '' ?>>
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <?= $editar ? '<i class="bi bi-pencil"></i> Editar Producto' : '<i class="bi bi-plus-circle"></i> Nuevo Producto' ?>
                </h5>
                <a href="productos.php" class="btn-close"></a>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="accion" value="<?= $editar ? 'editar' : 'crear' ?>">
                <?php if ($editar): ?>
                    <input type="hidden" name="id_producto" value="<?= $editar['id_producto'] ?>">
                    <input type="hidden" name="imagen_actual" value="<?= htmlspecialchars($editar['imagen'] ?? '') ?>">
                <?php endif; ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Nombre del producto *</label>
                            <input type="text" name="nombre" class="form-control"
                                   value="<?= htmlspecialchars($editar['nombre'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Modelo</label>
                            <input type="text" name="modelo" class="form-control"
                                   value="<?= htmlspecialchars($editar['modelo'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Marca</label>
                            <select name="id_marca" class="form-select">
                                <option value="0">-- Seleccionar --</option>
                                <?php foreach ($marcas_arr as $m): ?>
                                    <option value="<?= $m['id_marca'] ?>" <?= ($editar && $editar['id_marca'] == $m['id_marca']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($m['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Categoría</label>
                            <select name="id_categoria" class="form-select">
                                <option value="0">-- Seleccionar --</option>
                                <?php foreach ($cats_arr as $c): ?>
                                    <option value="<?= $c['id_categoria'] ?>" <?= ($editar && $editar['id_categoria'] == $c['id_categoria']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($c['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Cilindrada</label>
                            <input type="text" name="cilindrada" class="form-control"
                                   value="<?= htmlspecialchars($editar['cilindrada'] ?? '') ?>"
                                   placeholder="Ej: 150cc">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Precio (S/) *</label>
                            <input type="number" name="precio" step="0.01" min="0" class="form-control"
                                   value="<?= $editar['precio'] ?? '' ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Stock *</label>
                            <input type="number" name="stock" min="0" class="form-control"
                                   value="<?= $editar['stock'] ?? 0 ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Imagen</label>
                            <input type="file" name="imagen" class="form-control" accept="image/*">
                            <?php if ($editar && $editar['imagen']): ?>
                                <small class="text-muted">Actual: <?= htmlspecialchars($editar['imagen']) ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3"
                                      placeholder="Descripción del producto..."><?= htmlspecialchars($editar['descripcion'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="productos.php" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-<?= $editar ? 'pencil' : 'plus-circle' ?>"></i>
                        <?= $editar ? 'Actualizar' : 'Crear Producto' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php if ($editar): ?>
<div class="modal-backdrop fade show"></div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
