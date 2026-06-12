<?php require_once 'includes/header.php'; ?>
<?php require_once 'includes/menu.php'; ?>
<?php require_once 'config/conexion.php'; ?>

<!-- Hero -->
<section class="hero-section">
    <div class="container text-center">
        <h1><i class="bi bi-speedometer2"></i> Dinoco Sports</h1>
        <p class="lead mt-3 mb-4">Las mejores motos al mejor precio. Potencia, estilo y rendimiento.</p>
        <a href="cliente/catalogo.php" class="btn btn-lg" style="background:#ff6600;color:#fff;font-weight:700;border-radius:30px;padding:12px 36px;">
            <i class="bi bi-grid-3x3-gap"></i> Ver Catálogo
        </a>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5">
    <div class="container">
        <h2 class="fw-bold mb-4 text-center">Motos Destacadas</h2>
        <div class="row g-4">
            <?php
            $sql = "SELECT p.*, m.nombre AS marca_nombre FROM productos p LEFT JOIN marcas m ON p.id_marca = m.id_marca WHERE p.stock > 0 ORDER BY p.id_producto DESC LIMIT 8";
            $res = $conn->query($sql);
            while ($p = $res->fetch_assoc()):
                $img = $p['imagen'] ? 'assets/uploads/' . htmlspecialchars($p['imagen']) : 'assets/img/no-image.png';
            ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card product-card h-100">
                    <img src="<?= $img ?>" class="card-img-top" alt="<?= htmlspecialchars($p['nombre']) ?>"
                         onerror="this.src='https://placehold.co/400x220/1a1a2e/ff6600?text=Moto'">
                    <div class="card-body d-flex flex-column">
                        <small class="text-muted"><?= htmlspecialchars($p['marca_nombre'] ?? '') ?></small>
                        <h6 class="card-title fw-bold mt-1"><?= htmlspecialchars($p['nombre']) ?></h6>
                        <p class="price-tag mt-auto">S/ <?= number_format($p['precio'], 2) ?></p>
                        <a href="cliente/detalle.php?id=<?= $p['id_producto'] ?>" class="btn btn-primary btn-sm mt-2 w-100">
                            <i class="bi bi-eye"></i> Ver detalle
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <div class="text-center mt-5">
            <a href="cliente/catalogo.php" class="btn btn-outline-primary btn-lg">Ver todas las motos</a>
        </div>
    </div>
</section>

<!-- Features -->
<section class="py-5" style="background:#1a1a2e;">
    <div class="container">
        <div class="row text-center text-white g-4">
            <div class="col-md-4">
                <i class="bi bi-shield-check fs-1" style="color:#ff6600;"></i>
                <h5 class="mt-3">Garantía Oficial</h5>
                <p class="text-secondary">Todas nuestras motos cuentan con garantía de fábrica.</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-truck fs-1" style="color:#ff6600;"></i>
                <h5 class="mt-3">Envío a todo el país</h5>
                <p class="text-secondary">Delivery disponible en todas las regiones del Perú.</p>
            </div>
            <div class="col-md-4">
                <i class="bi bi-headset fs-1" style="color:#ff6600;"></i>
                <h5 class="mt-3">Soporte 24/7</h5>
                <p class="text-secondary">Atención al cliente disponible todos los días.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
