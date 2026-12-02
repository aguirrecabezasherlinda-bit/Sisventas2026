<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="row justify-content-center mb-4">
    <div class="col-xl-10">
        <div id="carouselExampleCaption" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner" role="listbox">
                <div class="carousel-item active">
                    <img src="<?= BASE_URL ?>/assets/images/media/sm-3.jpg" alt="Tienda Virtual" class="d-block w-100 img-fluid" style="max-height: 360px; object-fit: cover;">
                    <div class="carousel-caption d-none d-md-block">
                        <h3 class="text-white">Bienvenido a la Tienda</h3>
                        <p>Encuentra los mejores productos disponibles en nuestro catálogo.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="<?= BASE_URL ?>/assets/images/media/sm-4.jpg" alt="Categorías" class="d-block w-100 img-fluid" style="max-height: 360px; object-fit: cover;">
                    <div class="carousel-caption d-none d-md-block">
                        <h3 class="text-white">Variedad de Categorías</h3>
                        <p>Explora nuestros productos organizados por categoría.</p>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="<?= BASE_URL ?>/assets/images/media/sm-5.jpg" alt="Ofertas" class="d-block w-100 img-fluid" style="max-height: 360px; object-fit: cover;">
                    <div class="carousel-caption d-none d-md-block">
                        <h3 class="text-white">Productos en Stock</h3>
                        <p>Consulta precios actualizados y disponibilidad inmediata.</p>
                    </div>
                </div>
            </div>
            <a class="carousel-control-prev" href="#carouselExampleCaption" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Anterior</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleCaption" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Siguiente</span>
            </a>
        </div>
    </div>
</div>

<?php if (!empty($categorias)): ?>
<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Categorías</h4>
        <a href="<?= BASE_URL ?>/tienda/categorias" class="btn btn-sm btn-outline-primary">Ver todas</a>
    </div>
    <div class="row">
        <?php foreach ($categorias as $cat): ?>
            <div class="col-md-3 col-sm-6 mb-3">
                <a href="<?= BASE_URL ?>/tienda/productos?categoria=<?= (int)$cat['id'] ?>" class="text-decoration-none">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title mb-1"><?= htmlspecialchars($cat['nombre']) ?></h5>
                            <p class="card-text text-muted small mb-0"><?= htmlspecialchars($cat['descripcion'] ?? '') ?></p>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Productos Recientes</h4>
        <a href="<?= BASE_URL ?>/tienda/productos" class="btn btn-sm btn-outline-primary">Ver catálogo completo</a>
    </div>
    <?php if (empty($productos)): ?>
        <div class="alert alert-info">No hay productos disponibles por el momento.</div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($productos as $producto): ?>
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card h-100">
                        <div class="card-body d-flex flex-column">
                            <span class="badge badge-info align-self-start mb-2"><?= htmlspecialchars($producto['categoria_nombre']) ?></span>
                            <h5 class="card-title"><?= htmlspecialchars($producto['nombre']) ?></h5>
                            <p class="card-text text-muted small flex-grow-1"><?= htmlspecialchars($producto['descripcion'] ?? '') ?></p>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <strong class="text-primary h5 mb-0">S/ <?= number_format((float)$producto['precio_venta'], 2) ?></strong>
                                <small class="text-muted">Stock: <?= (int)$producto['stock_actual'] ?></small>
                            </div>
                            <a href="<?= BASE_URL ?>/tienda/productos/ver/<?= (int)$producto['id'] ?>" class="btn btn-outline-primary btn-sm mt-3">
                                Ver detalle
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
