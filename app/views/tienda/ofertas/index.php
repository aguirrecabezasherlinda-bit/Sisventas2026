<?php require __DIR__ . '/../../layouts/header.php'; ?>
<div class="card p-3">
  <h3 class="mb-3">Productos Disponibles</h3>
  <?php if (empty($productos)): ?>
    <div class="alert alert-info mb-0">No hay productos disponibles en stock en este momento.</div>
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
                <small class="text-success">Stock: <?= (int)$producto['stock_actual'] ?></small>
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
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
