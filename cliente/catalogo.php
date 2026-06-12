<?php require_once '../includes/header.php'; ?>
<?php require_once '../includes/menu.php'; ?>
<?php require_once '../config/conexion.php'; ?>

<?php
$filtro_marca    = (int)($_GET['marca'] ?? 0);
$filtro_cat      = (int)($_GET['categoria'] ?? 0);
$filtro_precio_max = (int)($_GET['precio_max'] ?? 0);
$busqueda        = trim($_GET['buscar'] ?? '');

$where = ['1=1'];
$params = [];
$types  = '';

if ($filtro_marca > 0)    { $where[] = 'p.id_marca = ?'; $params[] = $filtro_marca; $types .= 'i'; }
if ($filtro_cat > 0)      { $where[] = 'p.id_categoria = ?'; $params[] = $filtro_cat; $types .= 'i'; }
if ($filtro_precio_max > 0) { $where[] = 'p.precio <= ?'; $params[] = $filtro_precio_max; $types .= 'd'; }
if ($busqueda !== '') {
    $where[] = '(p.nombre LIKE ? OR m.nombre LIKE ? OR p.modelo LIKE ?)';
    $like = '%' . $busqueda . '%';
    $params[] = $like; $params[] = $like; $params[] = $like;
    $types .= 'sss';
}
$where[] = 'p.stock > 0';

$sql = "SELECT p.*, m.nombre AS marca_nombre, c.nombre AS cat_nombre FROM productos p LEFT JOIN marcas m ON p.id_marca = m.id_marca LEFT JOIN categorias c ON p.id_categoria = c.id_categoria WHERE " . implode(' AND ', $where) . " ORDER BY p.id_producto DESC";

if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $productos = $stmt->get_result();
} else {
    $productos = $conn->query($sql);
}

$marcas     = $conn->query("SELECT * FROM marcas ORDER BY nombre");
$categorias = $conn->query("SELECT * FROM categorias ORDER BY nombre");
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-grid" style="color:#ff6600;"></i> Catálogo de Motos</h2>

    <!-- Filters -->
    <form method="GET" class="card p-3 mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Buscar</label>
                <input type="text" name="buscar" class="form-control form-control-sm"
                       value="<?= htmlspecialchars($busqueda) ?>" placeholder="Nombre, marca, modelo...">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Marca</label>
                <select name="marca" class="form-select form-select-sm">
                    <option value="0">Todas las marcas</option>
                    <?php while ($m = $marcas->fetch_assoc()): ?>
                        <option value="<?= $m['id_marca'] ?>" <?= $filtro_marca == $m['id_marca'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($m['nombre']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Categoría</label>
                <select name="categoria" class="form-select form-select-sm">
                    <option value="0">Todas</option>
                    <?php while ($c = $categorias->fetch_assoc()): ?>
                        <option value="<?= $c['id_categoria'] ?>" <?= $filtro_cat == $c['id_categoria'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nombre']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Precio máximo (S/)</label>
                <input type="number" name="precio_max" class="form-control form-control-sm"
                       value="<?= $filtro_precio_max ?: '' ?>" placeholder="Sin límite" min="0">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="bi bi-search"></i> Filtrar
                </button>
            </div>
            <div class="col-md-1">
                <a href="catalogo.php" class="btn btn-outline-secondary btn-sm w-100">
                    <i class="bi bi-x-circle"></i>
                </a>
            </div>
        </div>
    </form>

    <!-- Products Grid -->
    <div class="row g-4">
        <?php
        $count = 0;
        while ($p = $productos->fetch_assoc()):
            $count++;
            $img = $p['imagen'] ? '../assets/uploads/' . htmlspecialchars($p['imagen']) : '';
        ?>
        <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card product-card h-100">
                <img src="<?= $img ?: 'https://placehold.co/400x220/1a1a2e/ff6600?text=Moto' ?>"
                     class="card-img-top" alt="<?= htmlspecialchars($p['nombre']) ?>"
                     onerror="this.src='https://placehold.co/400x220/1a1a2e/ff6600?text=Moto'"
                     style="height:200px;object-fit:cover;">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start">
                        <small class="text-muted"><?= htmlspecialchars($p['marca_nombre'] ?? '') ?></small>
                        <?php if ($p['cat_nombre']): ?>
                            <span class="badge bg-secondary small"><?= htmlspecialchars($p['cat_nombre']) ?></span>
                        <?php endif; ?>
                    </div>
                    <h6 class="card-title fw-bold mt-1 mb-1"><?= htmlspecialchars($p['nombre']) ?></h6>
                    <?php if ($p['cilindrada']): ?>
                        <small class="text-muted"><i class="bi bi-gear"></i> <?= htmlspecialchars($p['cilindrada']) ?></small>
                    <?php endif; ?>
                    <p class="price-tag mt-2 mb-1">S/ <?= number_format($p['precio'], 2) ?></p>
                    <small class="text-<?= $p['stock'] > 0 ? 'success' : 'danger' ?> mb-2">
                        <i class="bi bi-circle-fill" style="font-size:8px;"></i>
                        <?= $p['stock'] > 0 ? 'En stock (' . $p['stock'] . ')' : 'Agotado' ?>
                    </small>
                    <a href="detalle.php?id=<?= $p['id_producto'] ?>" class="btn btn-primary btn-sm mt-auto">
                        <i class="bi bi-eye"></i> Ver detalle
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>

        <?php if ($count === 0): ?>
        <div class="col-12 text-center py-5">
            <i class="bi bi-search fs-1 text-muted"></i>
            <p class="text-muted mt-3">No se encontraron productos con los filtros aplicados.</p>
            <a href="catalogo.php" class="btn btn-outline-primary">Ver todos</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
