<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'])) { header('Location: ../auth/login.php'); exit; }

require_once '../config/conexion.php';

$uid = $_SESSION['id_usuario'];

// Get cart
$res_cart = $conn->query("SELECT id_carrito FROM carrito WHERE id_usuario = $uid ORDER BY fecha DESC LIMIT 1");
if ($res_cart->num_rows === 0) { header('Location: carrito.php'); exit; }
$id_carrito = $res_cart->fetch_assoc()['id_carrito'];

$items = [];
$total = 0;
$res_items = $conn->query("SELECT dc.*, p.nombre, p.precio, p.stock, p.imagen FROM detalle_carrito dc JOIN productos p ON dc.id_producto = p.id_producto WHERE dc.id_carrito = $id_carrito");
while ($row = $res_items->fetch_assoc()) {
    $items[] = $row;
    $total += $row['precio'] * $row['cantidad'];
}

if (empty($items)) { header('Location: carrito.php'); exit; }

$errores = [];
$msg_exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate stock
    foreach ($items as $item) {
        if ($item['cantidad'] > $item['stock']) {
            $errores[] = "Stock insuficiente para: {$item['nombre']} (disponible: {$item['stock']})";
        }
    }

    if (empty($errores)) {
        // Create order
        $stmt = $conn->prepare("INSERT INTO pedidos (id_usuario, total, estado) VALUES (?, ?, 'Pendiente')");
        $stmt->bind_param('id', $uid, $total);
        $stmt->execute();
        $id_pedido = $conn->insert_id;

        // Create order details & update stock
        foreach ($items as $item) {
            $stmt2 = $conn->prepare("INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param('iiid', $id_pedido, $item['id_producto'], $item['cantidad'], $item['precio']);
            $stmt2->execute();

            // Decrease stock
            $nuevo_stock = $item['stock'] - $item['cantidad'];
            $conn->query("UPDATE productos SET stock = $nuevo_stock WHERE id_producto = {$item['id_producto']}");
        }

        // Clear cart
        $conn->query("DELETE FROM detalle_carrito WHERE id_carrito = $id_carrito");

        // Redirect to orders
        $_SESSION['pedido_exitoso'] = $id_pedido;
        header('Location: mis_pedidos.php?nuevo=' . $id_pedido);
        exit;
    }
}
?>
<?php require_once '../includes/header.php'; ?>
<?php require_once '../includes/menu.php'; ?>

<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-credit-card" style="color:#ff6600;"></i> Finalizar Pedido</h2>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger">
            <strong>No se pudo completar el pedido:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($errores as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Order Summary -->
        <div class="col-lg-7">
            <div class="card p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-list-check"></i> Resumen de tu pedido</h5>
                <?php foreach ($items as $item):
                    $img = $item['imagen'] ? '../assets/uploads/' . htmlspecialchars($item['imagen']) : '';
                ?>
                <div class="d-flex align-items-center border-bottom py-2 gap-3">
                    <img src="<?= $img ?: 'https://placehold.co/70x50/1a1a2e/ff6600?text=Moto' ?>"
                         style="height:50px;width:70px;object-fit:cover;border-radius:6px;"
                         onerror="this.src='https://placehold.co/70x50/1a1a2e/ff6600?text=Moto'">
                    <div class="flex-grow-1">
                        <div class="fw-semibold"><?= htmlspecialchars($item['nombre']) ?></div>
                        <small class="text-muted">Cantidad: <?= $item['cantidad'] ?> &bull; S/ <?= number_format($item['precio'], 2) ?> c/u</small>
                    </div>
                    <div class="fw-bold price-tag">S/ <?= number_format($item['precio'] * $item['cantidad'], 2) ?></div>
                </div>
                <?php endforeach; ?>

                <div class="d-flex justify-content-between mt-3 fw-bold fs-5">
                    <span>Total a pagar:</span>
                    <span class="price-tag">S/ <?= number_format($total, 2) ?></span>
                </div>
            </div>
        </div>

        <!-- Confirm -->
        <div class="col-lg-5">
            <div class="card p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-person-check"></i> Datos del cliente</h5>
                <div class="mb-3 p-3 bg-light rounded">
                    <div><strong>Nombre:</strong> <?= htmlspecialchars($_SESSION['nombre']) ?></div>
                    <div><strong>Correo:</strong> <?= htmlspecialchars($_SESSION['correo']) ?></div>
                </div>

                <div class="alert alert-info small">
                    <i class="bi bi-info-circle"></i>
                    Al confirmar el pedido, nuestro equipo se pondrá en contacto contigo para coordinar el pago y la entrega.
                </div>

                <form method="POST">
                    <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold">
                        <i class="bi bi-check-circle"></i> Confirmar Pedido
                    </button>
                    <a href="carrito.php" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="bi bi-arrow-left"></i> Volver al carrito
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>