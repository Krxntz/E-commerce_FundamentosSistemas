<?php
$base = '/DinocoSports';
$current = basename($_SERVER['PHP_SELF']);
?>
<div class="p-3">
    <div class="text-center mb-4">
        <i class="bi bi-speedometer2 fs-2" style="color:#ff6600;"></i>
        <div class="text-white fw-bold mt-1">Admin Panel</div>
        <small class="text-secondary"><?= htmlspecialchars($_SESSION['nombre']) ?></small>
    </div>
    <div class="sidebar-heading">Principal</div>
    <nav class="nav flex-column">
        <a class="nav-link <?= $current === 'dashboard.php' ? 'active' : '' ?>" href="<?= $base ?>/admin/dashboard.php">
            <i class="bi bi-speedometer"></i> Dashboard
        </a>
    </nav>
    <div class="sidebar-heading">Catálogo</div>
    <nav class="nav flex-column">
        <a class="nav-link <?= $current === 'productos.php' ? 'active' : '' ?>" href="<?= $base ?>/admin/productos.php">
            <i class="bi bi-bicycle"></i> Productos
        </a>
        <a class="nav-link <?= $current === 'marcas.php' ? 'active' : '' ?>" href="<?= $base ?>/admin/marcas.php">
            <i class="bi bi-tag"></i> Marcas
        </a>
        <a class="nav-link <?= $current === 'categorias.php' ? 'active' : '' ?>" href="<?= $base ?>/admin/categorias.php">
            <i class="bi bi-grid"></i> Categorías
        </a>
    </nav>
    <div class="sidebar-heading">Ventas</div>
    <nav class="nav flex-column">
        <a class="nav-link <?= $current === 'pedidos.php' ? 'active' : '' ?>" href="<?= $base ?>/admin/pedidos.php">
            <i class="bi bi-receipt"></i> Pedidos
        </a>
        <a class="nav-link <?= $current === 'usuarios.php' ? 'active' : '' ?>" href="<?= $base ?>/admin/usuarios.php">
            <i class="bi bi-people"></i> Usuarios
        </a>
    </nav>
    <div class="sidebar-heading">Sesión</div>
    <nav class="nav flex-column">
        <a class="nav-link" href="<?= $base ?>/auth/logout.php"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a>
    </nav>
</div>
