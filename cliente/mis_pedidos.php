<?php
require_once '../includes/header.php';
if (!isset($_SESSION['id_usuario'])) { header('Location: ../auth/login.php'); exit; }
require_once '../includes/menu.php';
require_once '../config/conexion.php';

$uid = $_SESSION['id_usuario'];
$nuevo_pedido = isset($_GET['nuevo']) ? (int)$_GET['nuevo'] : 0;

$pedidos = $conn->query("SELECT * FROM pedidos WHERE id_usuario = $uid ORDER BY fecha DESC");
$badge_colors = ['Pendiente'=>'warning','Pagado'=>'success','Enviado'=>'info','Entregado'=>'primary','Cancelado'=>'danger'];

// Get details for a specific order
$ver_id = isset($_GET['ver']) ? (int)$_GET['ver'] : ($nuevo_pedido ?: 0);
$pedido_detalle = null;
$items_detalle  = [];

if ($ver_id > 0) {
    $pedido_detalle = $conn->query("SELECT * FROM pedidos WHERE id_pedido = $ver_id AND id_usuario = $uid")->fetch_assoc();
    if ($pedido_detalle) {
        $res = $conn->query("SELECT dp.*, p.nombre, p.imagen FROM detalle_pedido dp JOIN productos p ON dp.id_producto = p.id_producto WHERE dp.id_pedido = $ver_id");
        while ($r = $res->fetch_assoc()) $items_detalle[] = $r;
    }
}
?>

<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-box-seam" style="color:#ff6600;"></i> Mis Pedidos</h2>

    <?php if ($nuevo_pedido): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill"></i>
        <strong>¡Pedido #<?= $nuevo_pedido ?> realizado con éxito!</strong> Nos pondremos en contacto pronto.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <?php if ($pedidos->num_rows === 0): ?>
        <div class="text-center py-5">
            <i class="bi bi-box fs-1 text-muted"></i>
            <p class="text-muted mt-3">Aún no tienes pedidos.</p>
            <a href="catalogo.php" class="btn btn-primary"><i class="bi bi-grid"></i> Explorar motos</a>
        </div>
    <?php else: ?>

    <?php if ($pedido_detalle): ?>
    <!-- Order Detail -->
    <div class="card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-receipt"></i> Pedido #<?= $pedido_detalle['id_pedido'] ?>
            </h5>
            <div class="d-flex gap-2 align-items-center">
                <?php $bc = $badge_colors[$pedido_detalle['estado']] ?? 'secondary'; ?>
                <span class="badge bg-<?= $bc ?> fs-6"><?= $pedido_detalle['estado'] ?></span>
                <a href="mis_pedidos.php" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>
        </div>
        <p class="text-muted mb-3">
            <i class="bi bi-calendar"></i> <?= date('d/m/Y H:i', strtotime($pedido_detalle['fecha'])) ?>
        </p>
        <table class="table align-middle">
            <thead>
                <tr><th>Producto</th><th>Imagen</th><th>Cantidad</th><th>Precio unit.</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
            <?php foreach ($items_detalle as $item):
                $img = $item['imagen'] ? '../assets/uploads/' . htmlspecialchars($item['imagen']) : '';
            ?>
            <tr>
                <td class="fw-semibold"><?= htmlspecialchars($item['nombre']) ?></td>
                <td>
                    <img src="<?= $img ?: 'https://placehold.co/60x40/1a1a2e/ff6600?text=Moto' ?>"
                         style="height:40px;width:60px;object-fit:cover;border-radius:4px;"
                         onerror="this.src='https://placehold.co/60x40/1a1a2e/ff6600?text=Moto'">
                </td>
                <td><?= $item['cantidad'] ?></td>
                <td>S/ <?= number_format($item['precio'], 2) ?></td>
                <td>S/ <?= number_format($item['precio'] * $item['cantidad'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-end fw-bold">Total:</td>
                    <td class="fw-bold price-tag">S/ <?= number_format($pedido_detalle['total'], 2) ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
    <?php endif; ?>

    <!-- Orders List -->
    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>#</th><th>Fecha</th><th>Total</th><th>Estado</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                <?php while ($ped = $pedidos->fetch_assoc()):
                    $bc = $badge_colors[$ped['estado']] ?? 'secondary';
                ?>
                <tr class="<?= $ped['id_pedido'] == $ver_id ? 'table-active' : '' ?>">
                    <td>#<?= $ped['id_pedido'] ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($ped['fecha'])) ?></td>
                    <td class="fw-bold">S/ <?= number_format($ped['total'], 2) ?></td>
                    <td><span class="badge bg-<?= $bc ?>"><?= $ped['estado'] ?></span></td>
                    <td>
                        <a href="?ver=<?= $ped['id_pedido'] ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> Ver detalle
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
