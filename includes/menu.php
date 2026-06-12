<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Count cart items for logged-in clients
$cart_count = 0;
if (isset($_SESSION['id_usuario']) && isset($_SESSION['id_rol']) && $_SESSION['id_rol'] == 2) {
    require_once __DIR__ . '/../config/conexion.php';
    $uid = $_SESSION['id_usuario'];
    $res = $conn->query("SELECT SUM(dc.cantidad) AS total FROM carrito c JOIN detalle_carrito dc ON c.id_carrito = dc.id_carrito WHERE c.id_usuario = $uid");
    $row = $res->fetch_assoc();
    $cart_count = $row['total'] ?? 0;
}
$base = '/DinocoSports';
?>
<nav class="navbar navbar-expand-lg" style="background:#1a1a2e;">
    <div class="container">
        <a class="navbar-brand" href="<?= $base ?>/index.php">
            <i class="bi bi-speedometer2"></i> Dinoco<span>Sports</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon" style="filter:invert(1);"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>/index.php"><i class="bi bi-house-door"></i> Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>/cliente/catalogo.php"><i class="bi bi-grid"></i> Catálogo</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['id_usuario'])): ?>
                    <?php if ($_SESSION['id_rol'] == 1): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $base ?>/admin/dashboard.php"><i class="bi bi-speedometer"></i> Panel Admin</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= $base ?>/cliente/mis_pedidos.php"><i class="bi bi-box-seam"></i> Mis Pedidos</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="<?= $base ?>/cliente/carrito.php">
                                <i class="bi bi-cart3"></i> Carrito
                                <?php if ($cart_count > 0): ?>
                                    <span class="badge rounded-pill bg-danger cart-badge"><?= $cart_count ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['nombre']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= $base ?>/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/auth/login.php"><i class="bi bi-box-arrow-in-right"></i> Ingresar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-sm" style="background:#ff6600;color:#fff;margin-left:6px;border-radius:6px;padding:6px 14px;" href="<?= $base ?>/auth/registro.php">Registrarse</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
