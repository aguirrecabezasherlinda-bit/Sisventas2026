<?php require __DIR__ . '/../../layouts/header.php'; ?>
<div class="card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0"><?= htmlspecialchars($producto['nombre']) ?></h3>
    <a href="<?= BASE_URL ?>/tienda/productos" class="btn btn-secondary btn-sm">Volver al catálogo</a>
  </div>
  <div class="row">
    <div class="col-md-8">
      <p class="mb-2"><span class="badge badge-info"><?= htmlspecialchars($producto['categoria_nombre']) ?></span></p>
      <p class="text-muted"><strong>Código SKU:</strong> <?= htmlspecialchars($producto['codigo_sku']) ?></p>
      <p><?= nl2br(htmlspecialchars($producto['descripcion'] ?? '')) ?></p>
    </div>
    <div class="col-md-4">
      <div class="card bg-light p-3">
        <p class="mb-2"><strong>Precio:</strong> <span class="h4 text-primary">S/ <?= number_format((float)$producto['precio_venta'], 2) ?></span></p>
        <p class="mb-0">
          <strong>Disponibilidad:</strong>
          <?php if ((int)$producto['stock_actual'] > 0): ?>
            <span class="badge badge-success">En stock (<?= (int)$producto['stock_actual'] ?>)</span>
          <?php else: ?>
            <span class="badge badge-danger">Agotado</span>
          <?php endif; ?>
        </p>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
