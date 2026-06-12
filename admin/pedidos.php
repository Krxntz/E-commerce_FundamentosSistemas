<?php
require_once '../includes/header.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header('Location: ../auth/login.php'); exit;
}
require_once '../config/conexion.php';

$msg = ''; $msg_type = 'success';

if (isset($_POST['accion']) && $_POST['accion'] === 'cambiar_estado') {
    $id     = (int)$_POST['id_pedido'];
    $estado = $_POST['estado'];
    $permitidos = ['Pendiente','Pagado','Enviado','Entregado','Cancelado'];
    if (in_array($estado, $permitidos)) {
        $stmt = $conn->prepare("UPDATE pedidos SET estado = ? WHERE id_pedido = ?");
        $stmt->bind_param('si', $estado, $id);
        if ($stmt->execute()) $msg = 'Estado actualizado.';
        else { $msg = 'Error al actualizar.'; $msg_type = 'danger'; }
    }
}

$ver_id = isset($_GET['ver']) ? (int)$_GET['ver'] : 0;
$pedido_detalle = null;
$items_detalle  = [];

if ($ver_id > 0) {
    $pedido_detalle = $conn->query("SELECT p.*, u.nombre AS cliente, u.correo FROM pedidos p JOIN usuarios u ON p.id_usuario = u.id_usuario WHERE p.id_pedido = $ver_id")->fetch_assoc();
    if ($pedido_detalle) {
        $items_res = $conn->query("SELECT dp.*, pr.nombre AS producto_nombre, pr.imagen FROM detalle_pedido dp JOIN productos pr ON dp.id_producto = pr.id_producto WHERE dp.id_pedido = $ver_id");
        while ($i = $items_res->fetch_assoc()) $items_detalle[] = $i;
    }
}

$pedidos = $conn->query("SELECT p.*, u.nombre AS cliente FROM pedidos p JOIN usuarios u ON p.id_usuario = u.id_usuario ORDER BY p.fecha DESC");
$badge_colors = ['Pendiente'=>'warning','Pagado'=>'success','Enviado'=>'info','Entregado'=>'primary','Cancelado'=>'danger'];
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 px-0 sidebar d-none d-md-block">
            <?php include '../includes/sidebar_admin.php'; ?>
        </div>
        <div class="col-md-10 py-4 px-4">
            <h4 class="fw-bold mb-4"><i class="bi bi-receipt" style="color:#ff6600;"></i> Gestión de Pedidos</h4>

            <?php if ($msg): ?>
                <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show">
                    <?= htmlspecialchars($msg) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($pedido_detalle): ?>
            <!-- Detalle del Pedido -->
            <div class="card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-receipt"></i> Pedido #<?= $pedido_detalle['id_pedido'] ?></h5>
                    <a href="pedidos.php" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <strong>Cliente:</strong> <?= htmlspecialchars($pedido_detalle['cliente']) ?><br>
                        <strong>Correo:</strong> <?= htmlspecialchars($pedido_detalle['correo']) ?>
                    </div>
                    <div class="col-md-4">
                        <strong>Fecha:</strong> <?= date('d/m/Y H:i', strtotime($pedido_detalle['fecha'])) ?><br>
                        <strong>Total:</strong> <span class="price-tag">S/ <?= number_format($pedido_detalle['total'], 2) ?></span>
                    </div>
                    <div class="col-md-4">
                        <form method="POST" class="d-flex gap-2 align-items-center">
                            <input type="hidden" name="accion" value="cambiar_estado">
                            <input type="hidden" name="id_pedido" value="<?= $pedido_detalle['id_pedido'] ?>">
                            <select name="estado" class="form-select form-select-sm">
                                <?php foreach (['Pendiente','Pagado','Enviado','Entregado','Cancelado'] as $e): ?>
                                    <option value="<?= $e ?>" <?= $pedido_detalle['estado'] === $e ? 'selected' : '' ?>><?= $e ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Actualizar</button>
                        </form>
                    </div>
                </div>
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr><th>Producto</th><th>Imagen</th><th>Cantidad</th><th>Precio Unit.</th><th>Subtotal</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($items_detalle as $item):
                        $img = $item['imagen'] ? '../assets/uploads/' . htmlspecialchars($item['imagen']) : '';
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($item['producto_nombre']) ?></td>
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
                </table>
            </div>
            <?php endif; ?>

            <!-- All Orders Table -->
            <div class="card p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr><th>#</th><th>Cliente</th><th>Fecha</th><th>Total</th><th>Estado</th><th>Acciones</th></tr>
                        </thead>
                        <tbody>
                        <?php while ($ped = $pedidos->fetch_assoc()):
                            $bc = $badge_colors[$ped['estado']] ?? 'secondary';
                        ?>
                        <tr>
                            <td><?= $ped['id_pedido'] ?></td>
                            <td><?= htmlspecialchars($ped['cliente']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($ped['fecha'])) ?></td>
                            <td>S/ <?= number_format($ped['total'], 2) ?></td>
                            <td><span class="badge bg-<?= $bc ?>"><?= $ped['estado'] ?></span></td>
                            <td>
                                <a href="?ver=<?= $ped['id_pedido'] ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Ver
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
<?php require_once '../includes/footer.php'; ?>
