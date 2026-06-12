<?php
require_once '../includes/header.php';
if (!isset($_SESSION['id_usuario'])) { header('Location: ../auth/login.php'); exit; }
require_once '../includes/menu.php';
require_once '../config/conexion.php';

$uid = $_SESSION['id_usuario'];
$msg = ''; $msg_type = 'success';

// Get active cart
$res_cart = $conn->query("SELECT id_carrito FROM carrito WHERE id_usuario = $uid ORDER BY fecha DESC LIMIT 1");
$id_carrito = $res_cart->num_rows > 0 ? $res_cart->fetch_assoc()['id_carrito'] : 0;

// Update quantity
if (isset($_POST['actualizar']) && $id_carrito > 0) {
    $id_detalle = (int)$_POST['id_detalle'];
    $cantidad   = (int)$_POST['cantidad'];
    if ($cantidad <= 0) {
        $conn->query("DELETE FROM detalle_carrito WHERE id_detalle = $id_detalle AND id_carrito = $id_carrito");
        $msg = 'Producto eliminado del carrito.';
    } else {
        $conn->query("UPDATE detalle_carrito SET cantidad = $cantidad WHERE id_detalle = $id_detalle AND id_carrito = $id_carrito");
        $msg = 'Carrito actualizado.';
    }
}

// Delete item
if (isset($_GET['eliminar']) && $id_carrito > 0) {
    $id_det = (int)$_GET['eliminar'];
    $conn->query("DELETE FROM detalle_carrito WHERE id_detalle = $id_det AND id_carrito = $id_carrito");
    $msg = 'Producto eliminado.';
}

// Clear cart
if (isset($_GET['vaciar']) && $id_carrito > 0) {
    $conn->query("DELETE FROM detalle_carrito WHERE id_carrito = $id_carrito");
    $msg = 'Carrito vaciado.';
}

// Get cart items
$items = [];
$total = 0;
if ($id_carrito > 0) {
    $res = $conn->query("SELECT dc.*, p.nombre, p.precio, p.imagen, p.stock FROM detalle_carrito dc JOIN productos p ON dc.id_producto = p.id_producto WHERE dc.id_carrito = $id_carrito");
    while ($row = $res->fetch_assoc()) {
        $items[] = $row;
        $total += $row['precio'] * $row['cantidad'];
    }
}
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-cart3" style="color:#ff6600;"></i> Mi Carrito</h2>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show">
            <?= htmlspecialchars($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($items)): ?>
    <div class="text-center py-5">
        <i class="bi bi-cart-x fs-1 text-muted"></i>
        <p class="text-muted mt-3 fs-5">Tu carrito está vacío.</p>
        <a href="catalogo.php" class="btn btn-primary"><i class="bi bi-grid"></i> Explorar motos</a>
    </div>
    <?php else: ?>
    <div class="row g-4">
        <!-- Items -->
        <div class="col-lg-8">
            <div class="card p-3">
                <?php if (count($items) > 0): ?>
                <div class="d-flex justify-content-end mb-2">
                    <a href="?vaciar=1" class="btn btn-sm btn-outline-danger"
                       onclick="return confirm('¿Vaciar todo el carrito?')">
                        <i class="bi bi-trash"></i> Vaciar carrito
                    </a>
                </div>
                <?php endif; ?>

                <?php foreach ($items as $item):
                    $img = $item['imagen'] ? '../assets/uploads/' . htmlspecialchars($item['imagen']) : '';
                    $subtotal = $item['precio'] * $item['cantidad'];
                ?>
                <div class="row align-items-center border-bottom py-3 g-3">
                    <div class="col-3 col-md-2">
                        <img src="<?= $img ?: 'https://placehold.co/80x60/1a1a2e/ff6600?text=Moto' ?>"
                             class="img-fluid rounded"
                             style="height:60px;width:80px;object-fit:cover;"
                             onerror="this.src='https://placehold.co/80x60/1a1a2e/ff6600?text=Moto'">
                    </div>
                    <div class="col-9 col-md-4">
                        <h6 class="fw-bold mb-1"><?= htmlspecialchars($item['nombre']) ?></h6>
                        <small class="text-muted">S/ <?= number_format($item['precio'], 2) ?> c/u</small>
                    </div>
                    <div class="col-6 col-md-3">
                        <form method="POST" class="d-flex align-items-center gap-2">
                            <input type="hidden" name="id_detalle" value="<?= $item['id_detalle'] ?>">
                            <input type="number" name="cantidad" class="form-control form-control-sm"
                                   style="width:75px;" value="<?= $item['cantidad'] ?>"
                                   min="0" max="<?= $item['stock'] ?>">
                            <button type="submit" name="actualizar" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                        </form>
                    </div>
                    <div class="col-4 col-md-2 text-center fw-bold price-tag">
                        S/ <?= number_format($subtotal, 2) ?>
                    </div>
                    <div class="col-2 col-md-1 text-center">
                        <a href="?eliminar=<?= $item['id_detalle'] ?>" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Summary -->
        <div class="col-lg-4">
            <div class="card p-4">
                <h5 class="fw-bold mb-3">Resumen de compra</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal (<?= count($items) ?> ítem<?= count($items) > 1 ? 's' : '' ?>)</span>
                    <span>S/ <?= number_format($total, 2) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Envío</span>
                    <span class="text-success">Por coordinar</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5 mb-4">
                    <span>Total</span>
                    <span class="price-tag">S/ <?= number_format($total, 2) ?></span>
                </div>
                <a href="checkout.php" class="btn btn-primary w-100 btn-lg">
                    <i class="bi bi-credit-card"></i> Proceder al pago
                </a>
                <a href="catalogo.php" class="btn btn-outline-secondary w-100 mt-2">
                    <i class="bi bi-arrow-left"></i> Seguir comprando
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
