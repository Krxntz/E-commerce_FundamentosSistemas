<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../config/conexion.php';
require_once '../config/mongodb.php';

$id = (int)($_GET['id'] ?? 0);

if ($id === 0) {
    header('Location: catalogo.php');
    exit;
}

$stmt = $conn->prepare("SELECT p.*, m.nombre AS marca_nombre, c.nombre AS cat_nombre FROM productos p LEFT JOIN marcas m ON p.id_marca = m.id_marca LEFT JOIN categorias c ON p.id_categoria = c.id_categoria WHERE p.id_producto = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

if (!$p) { header('Location: catalogo.php'); exit; }

$img = $p['imagen'] ? '../assets/uploads/' . htmlspecialchars($p['imagen']) : '';

// =====================
// COMENTARIOS MONGODB
// =====================

// Nuevo comentario (se permiten varios por usuario)
if (isset($_POST['comentar']) && isset($_SESSION['id_usuario'])) {

    $comentario = trim($_POST['comentario']);
    $calificacion = (int)($_POST['calificacion'] ?? 5);

    if (!empty($comentario)) {

        $dbMongo->comentarios->insertOne([
            'producto_id' => $id,
            'usuario_id' => $_SESSION['id_usuario'],
            'usuario_nombre' => $_SESSION['nombre'] ?? 'Usuario',
            'comentario' => $comentario,
            'calificacion' => $calificacion,
            'fecha' => new MongoDB\BSON\UTCDateTime(),
            'eliminado' => false
        ]);
    }

    header("Location: detalle.php?id=" . $id);
    exit;
}

// Eliminar comentario
if (isset($_POST['eliminar_comentario']) && isset($_SESSION['id_usuario'])) {

    $dbMongo->comentarios->updateOne(
        [
            '_id' => new MongoDB\BSON\ObjectId($_POST['comentario_id']),
            'usuario_id' => $_SESSION['id_usuario']
        ],
        [
            '$set' => [
                'eliminado' => true
            ]
        ]
    );

    header("Location: detalle.php?id=" . $id);
    exit;
}

// Responder comentario
if (isset($_POST['responder']) && isset($_SESSION['id_usuario'])) {

    $respuesta = trim($_POST['respuesta']);

    if (!empty($respuesta)) {

        $dbMongo->comentarios->updateOne(
            [
                '_id' => new MongoDB\BSON\ObjectId($_POST['comentario_id'])
            ],
            [
                '$push' => [
                    'respuestas' => [
                        '_id' => new MongoDB\BSON\ObjectId(),
                        'usuario_id' => $_SESSION['id_usuario'],
                        'usuario_nombre' => $_SESSION['nombre'] ?? 'Usuario',
                        'comentario' => $respuesta,
                        'fecha' => new MongoDB\BSON\UTCDateTime(),
                        'eliminado' => false
                    ]
                ]
            ]
        );
    }

    header("Location: detalle.php?id=" . $id);
    exit;
}

// Eliminar respuesta
if (isset($_POST['eliminar_respuesta']) && isset($_SESSION['id_usuario'])) {

    $dbMongo->comentarios->updateOne(
        [
            '_id' => new MongoDB\BSON\ObjectId($_POST['comentario_id']),
            'respuestas._id' => new MongoDB\BSON\ObjectId($_POST['respuesta_id']),
            'respuestas.usuario_id' => $_SESSION['id_usuario']
        ],
        [
            '$set' => [
                'respuestas.$.eliminado' => true
            ]
        ]
    );

    header("Location: detalle.php?id=" . $id);
    exit;
}

// Obtener comentarios
$comentarios = $dbMongo->comentarios->find(
    ['producto_id' => $id],
    ['sort' => ['fecha' => -1]]
);

// Promedio de calificaciones
$ratingData = $dbMongo->comentarios->aggregate([
    [
        '$match' => [
            'producto_id' => $id,
            'eliminado' => false
        ]
    ],
    [
        '$group' => [
            '_id' => null,
            'promedio' => ['$avg' => '$calificacion'],
            'total' => ['$sum' => 1]
        ]
    ]
])->toArray();

// Agregar al carrito
$msg = ''; $msg_type = 'success';
if (isset($_POST['agregar_carrito'])) {
    if (!isset($_SESSION['id_usuario'])) {
        header('Location: ../auth/login.php'); exit;
    }
    $cantidad = max(1, (int)$_POST['cantidad']);
    $uid = $_SESSION['id_usuario'];

    $res = $conn->query("SELECT id_carrito FROM carrito WHERE id_usuario = $uid ORDER BY fecha DESC LIMIT 1");
    if ($res->num_rows === 0) {
        $conn->query("INSERT INTO carrito (id_usuario) VALUES ($uid)");
        $id_carrito = $conn->insert_id;
    } else {
        $id_carrito = $res->fetch_assoc()['id_carrito'];
    }

    $existe = $conn->query("SELECT id_detalle, cantidad FROM detalle_carrito WHERE id_carrito = $id_carrito AND id_producto = $id");
    if ($existe->num_rows > 0) {
        $det = $existe->fetch_assoc();
        $nueva_cantidad = $det['cantidad'] + $cantidad;
        $conn->query("UPDATE detalle_carrito SET cantidad = $nueva_cantidad WHERE id_detalle = {$det['id_detalle']}");
    } else {
        $conn->query("INSERT INTO detalle_carrito (id_carrito, id_producto, cantidad) VALUES ($id_carrito, $id, $cantidad)");
    }
    $msg = '¡Producto agregado al carrito!';
}

// Related products
$relacionados = $conn->query("SELECT p.*, m.nombre AS marca_nombre FROM productos p LEFT JOIN marcas m ON p.id_marca = m.id_marca WHERE p.id_categoria = {$p['id_categoria']} AND p.id_producto != $id AND p.stock > 0 LIMIT 4");
?>
<?php require_once '../includes/header.php'; ?>
<?php require_once '../includes/menu.php'; ?>

<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="../index.php" style="color:#ff6600;">Inicio</a></li>
            <li class="breadcrumb-item"><a href="catalogo.php" style="color:#ff6600;">Catálogo</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($p['nombre']) ?></li>
        </ol>
    </nav>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $msg_type ?> alert-dismissible fade show">
            <i class="bi bi-cart-check"></i> <?= $msg ?>
            <a href="carrito.php" class="btn btn-sm btn-primary ms-3"><i class="bi bi-cart3"></i> Ver carrito</a>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="card p-3 text-center">
                <img src="<?= $img ?: 'https://placehold.co/500x350/1a1a2e/ff6600?text=Moto' ?>"
                     class="img-fluid rounded" alt="<?= htmlspecialchars($p['nombre']) ?>"
                     style="max-height:380px;object-fit:contain;"
                     onerror="this.src='https://placehold.co/500x350/1a1a2e/ff6600?text=Moto'">
            </div>
        </div>
        <div class="col-md-7">
            <div class="card p-4">
                <small class="text-muted"><?= htmlspecialchars($p['marca_nombre'] ?? '') ?> &bull; <?= htmlspecialchars($p['cat_nombre'] ?? '') ?></small>
                <h2 class="fw-bold mt-1"><?= htmlspecialchars($p['nombre']) ?></h2>

                <div class="d-flex gap-3 mt-2 mb-3 flex-wrap">
                    <?php if ($p['modelo']): ?>
                        <span class="badge bg-light text-dark border"><i class="bi bi-tag"></i> Modelo: <?= htmlspecialchars($p['modelo']) ?></span>
                    <?php endif; ?>
                    <?php if ($p['cilindrada']): ?>
                        <span class="badge bg-light text-dark border"><i class="bi bi-gear"></i> <?= htmlspecialchars($p['cilindrada']) ?></span>
                    <?php endif; ?>
                </div>

                <p class="text-muted"><?= nl2br(htmlspecialchars($p['descripcion'] ?? '')) ?></p>

                <div class="my-3">
                    <span class="price-tag fs-2">S/ <?= number_format($p['precio'], 2) ?></span>
                </div>

                <div class="mb-3">
                    <?php if ($p['stock'] > 0): ?>
                        <span class="badge bg-success"><i class="bi bi-check-circle"></i> En stock (<?= $p['stock'] ?> disponibles)</span>
                    <?php else: ?>
                        <span class="badge bg-danger"><i class="bi bi-x-circle"></i> Agotado</span>
                    <?php endif; ?>
                </div>

                <?php if ($p['stock'] > 0): ?>
                <form method="POST">
                    <div class="d-flex gap-3 align-items-center mb-3">
                        <label class="fw-semibold">Cantidad:</label>
                        <input type="number" name="cantidad" class="form-control" style="width:90px;"
                               value="1" min="1" max="<?= $p['stock'] ?>">
                    </div>
                    <?php if (isset($_SESSION['id_usuario'])): ?>
                        <button type="submit" name="agregar_carrito" class="btn btn-primary btn-lg">
                            <i class="bi bi-cart-plus"></i> Agregar al carrito
                        </button>
                        <a href="carrito.php" class="btn btn-outline-secondary btn-lg ms-2">
                            <i class="bi bi-cart3"></i> Ver carrito
                        </a>
                    <?php else: ?>
                        <a href="../auth/login.php" class="btn btn-primary btn-lg">
                            <i class="bi bi-box-arrow-in-right"></i> Inicia sesión para comprar
                        </a>
                    <?php endif; ?>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if ($relacionados->num_rows > 0): ?>
    <h4 class="fw-bold mt-5 mb-3">Productos relacionados</h4>
    <div class="row g-4">
        <?php while ($rel = $relacionados->fetch_assoc()):
            $rel_img = $rel['imagen'] ? '../assets/uploads/' . htmlspecialchars($rel['imagen']) : '';
        ?>
        <div class="col-sm-6 col-md-3">
            <div class="card product-card h-100">
                <img src="<?= $rel_img ?: 'https://placehold.co/400x220/1a1a2e/ff6600?text=Moto' ?>"
                     class="card-img-top" style="height:160px;object-fit:cover;"
                     onerror="this.src='https://placehold.co/400x220/1a1a2e/ff6600?text=Moto'">
                <div class="card-body">
                    <small class="text-muted"><?= htmlspecialchars($rel['marca_nombre'] ?? '') ?></small>
                    <h6 class="fw-bold mt-1"><?= htmlspecialchars($rel['nombre']) ?></h6>
                    <p class="price-tag mb-2">S/ <?= number_format($rel['precio'], 2) ?></p>
                    <a href="detalle.php?id=<?= $rel['id_producto'] ?>" class="btn btn-outline-primary btn-sm w-100">Ver</a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>

<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h4 class="mb-0">
                <i class="bi bi-chat-dots"></i>
                Comentarios
            </h4>
        </div>

        <div class="card-body">

            <?php if (!empty($ratingData)): ?>
                <div class="alert alert-warning">
                    <h5 class="mb-0">
                        ⭐ <?= number_format($ratingData[0]['promedio'], 1) ?>
                        de 5 estrellas
                        (<?= $ratingData[0]['total'] ?> reseñas)
                    </h5>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['id_usuario'])): ?>
                <form method="POST" class="mb-4">
                    <div class="mb-3">
                        <label class="fw-bold">Calificación</label>
                        <select name="calificacion" class="form-select" required>
                            <option value="5">★★★★★ Excelente</option>
                            <option value="4">★★★★☆ Muy bueno</option>
                            <option value="3">★★★☆☆ Bueno</option>
                            <option value="2">★★☆☆☆ Regular</option>
                            <option value="1">★☆☆☆☆ Malo</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <textarea name="comentario" class="form-control" rows="3"
                                  placeholder="Escribe tu comentario..." required></textarea>
                    </div>

                    <button type="submit" name="comentar" class="btn btn-primary">
                        <i class="bi bi-send"></i> Publicar comentario
                    </button>
                </form>
            <?php else: ?>
                <div class="alert alert-info">
                    Inicia sesión para comentar.
                </div>
            <?php endif; ?>

            <hr>

            <?php
            $hayComentarios = false;

            foreach ($comentarios as $c):
                $eliminado = $c['eliminado'] ?? false;
                $tieneRespuestas = !empty($c['respuestas']);

                if ($eliminado && !$tieneRespuestas) continue;

                $hayComentarios = true;
            ?>

            <div class="border-bottom pb-3 mb-3">

                <?php if (!$eliminado): ?>

                    <h6 class="fw-bold mb-1"><?= htmlspecialchars($c['usuario_nombre']) ?></h6>

                    <?php $rating = $c['calificacion'] ?? 5; ?>

                    <div class="text-warning mb-1">
                        <?php
                        for ($i = 1; $i <= 5; $i++) {
                            echo ($i <= $rating) ? '★' : '☆';
                        }
                        ?>
                    </div>

                    <small class="text-muted">
                        <?= $c['fecha']->toDateTime()->format('d/m/Y H:i') ?>
                    </small>

                    <p class="mt-2"><?= htmlspecialchars($c['comentario']) ?></p>

                    <?php if (isset($_SESSION['id_usuario'])): ?>
                        <button class="btn btn-link btn-sm p-0" data-bs-toggle="collapse"
                                data-bs-target="#resp<?= (string)$c['_id'] ?>">
                            Responder
                        </button>

                        <div class="collapse mt-2" id="resp<?= (string)$c['_id'] ?>">
                            <form method="POST">
                                <input type="hidden" name="comentario_id" value="<?= (string)$c['_id'] ?>">
                                <textarea name="respuesta" class="form-control mb-2" rows="2"
                                          placeholder="Escribe una respuesta..." required></textarea>
                                <button type="submit" name="responder" class="btn btn-primary btn-sm">
                                    Enviar respuesta
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>

                <?php else: ?>

                    <p class="text-muted fst-italic mt-2 mb-1">
                        <i class="bi bi-trash"></i> Este comentario fue eliminado.
                    </p>

                <?php endif; ?>

                <?php if ($tieneRespuestas): ?>
                    <?php foreach ($c['respuestas'] as $r): ?>
                        <?php if ($r['eliminado'] ?? false) continue; ?>
                        <div class="ms-5 mt-3 border-start ps-3">
                            <strong><?= htmlspecialchars($r['usuario_nombre']) ?></strong>
                            <?php if (isset($r['fecha'])): ?>
                                <small class="text-muted ms-2">
                                    <?= $r['fecha']->toDateTime()->format('d/m/Y H:i') ?>
                                </small>
                            <?php endif; ?>
                            <br>
                            <?= htmlspecialchars($r['comentario']) ?>

                            <?php if (isset($_SESSION['id_usuario']) && isset($r['usuario_id'], $r['_id']) && $_SESSION['id_usuario'] == $r['usuario_id']): ?>
                                <form method="POST" class="mt-1">
                                    <input type="hidden" name="comentario_id" value="<?= (string)$c['_id'] ?>">
                                    <input type="hidden" name="respuesta_id" value="<?= (string)$r['_id'] ?>">
                                    <button type="submit" name="eliminar_respuesta" class="btn btn-sm btn-outline-danger">
                                        Eliminar respuesta
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (!$eliminado && isset($_SESSION['id_usuario']) && $_SESSION['id_usuario'] == $c['usuario_id']): ?>
                    <form method="POST" class="mt-2">
                        <input type="hidden" name="comentario_id" value="<?= (string)$c['_id'] ?>">
                        <button type="submit" name="eliminar_comentario" class="btn btn-sm btn-outline-danger">
                            Eliminar comentario
                        </button>
                    </form>
                <?php endif; ?>

            </div>

            <?php endforeach; ?>

            <?php if (!$hayComentarios): ?>
                <p class="text-muted">Aún no hay comentarios para este producto.</p>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>