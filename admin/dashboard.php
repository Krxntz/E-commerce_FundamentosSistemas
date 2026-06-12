<?php
require_once '../includes/header.php';
if (!isset($_SESSION['id_usuario']) || $_SESSION['id_rol'] != 1) {
    header('Location: ../auth/login.php'); exit;
}
require_once '../config/conexion.php';

$total_productos = $conn->query("SELECT COUNT(*) AS c FROM productos")->fetch_assoc()['c'];
$total_usuarios  = $conn->query("SELECT COUNT(*) AS c FROM usuarios WHERE id_rol = 2")->fetch_assoc()['c'];
$total_pedidos   = $conn->query("SELECT COUNT(*) AS c FROM pedidos")->fetch_assoc()['c'];
$total_ingresos  = $conn->query("SELECT SUM(total) AS t FROM pedidos WHERE estado != 'Cancelado'")->fetch_assoc()['t'] ?? 0;
$pedidos_recientes = $conn->query("SELECT p.*, u.nombre AS cliente FROM pedidos p JOIN usuarios u ON p.id_usuario = u.id_usuario ORDER BY p.fecha DESC LIMIT 8");
?>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 px-0 sidebar d-none d-md-block">
            <?php include '../includes/sidebar_admin.php'; ?>
        </div>
        <!-- Content -->
        <div class="col-md-10 py-4 px-4">
            <h4 class="fw-bold mb-4"><i class="bi bi-speedometer" style="color:#ff6600;"></i> Dashboard</h4>

            <!-- Stats -->
            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="card stat-card p-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-box-seam fs-2 me-3" style="color:#ff6600;"></i>
                            <div>
                                <div class="fs-4 fw-bold"><?= $total_productos ?></div>
                                <div class="text-muted small">Productos</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card stat-card p-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-people fs-2 me-3" style="color:#ff6600;"></i>
                            <div>
                                <div class="fs-4 fw-bold"><?= $total_usuarios ?></div>
                                <div class="text-muted small">Clientes</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card stat-card p-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-receipt fs-2 me-3" style="color:#ff6600;"></i>
                            <div>
                                <div class="fs-4 fw-bold"><?= $total_pedidos ?></div>
                                <div class="text-muted small">Pedidos</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card stat-card p-3">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-currency-dollar fs-2 me-3" style="color:#ff6600;"></i>
                            <div>
                                <div class="fs-4 fw-bold">S/ <?= number_format($total_ingresos, 2) ?></div>
                                <div class="text-muted small">Ingresos</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="card p-3">
                <h5 class="fw-bold mb-3"><i class="bi bi-clock-history"></i> Pedidos Recientes</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>#</th><th>Cliente</th><th>Fecha</th><th>Total</th><th>Estado</th><th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($ped = $pedidos_recientes->fetch_assoc()): ?>
                            <tr>
                                <td><?= $ped['id_pedido'] ?></td>
                                <td><?= htmlspecialchars($ped['cliente']) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($ped['fecha'])) ?></td>
                                <td>S/ <?= number_format($ped['total'], 2) ?></td>
                                <td>
                                    <?php
                                    $badges = ['Pendiente'=>'warning','Pagado'=>'success','Enviado'=>'info','Entregado'=>'primary','Cancelado'=>'danger'];
                                    $b = $badges[$ped['estado']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?= $b ?>"><?= $ped['estado'] ?></span>
                                </td>
                                <td>
                                    <a href="pedidos.php?ver=<?= $ped['id_pedido'] ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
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
