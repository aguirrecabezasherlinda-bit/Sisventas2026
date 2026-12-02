<?php require __DIR__ . '/../../layouts/header.php'; ?>
<div class="card p-3">
  <h3 class="mb-3">Categorías</h3>
  <?php if (empty($categorias)): ?>
    <div class="alert alert-info mb-0">No hay categorías disponibles.</div>
  <?php else: ?>
    <div class="row">
      <?php foreach ($categorias as $categoria): ?>
        <div class="col-md-4 mb-3">
          <div class="card h-100">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= htmlspecialchars($categoria['nombre']) ?></h5>
              <p class="card-text text-muted flex-grow-1"><?= htmlspecialchars($categoria['descripcion'] ?? '') ?></p>
              <div class="d-flex justify-content-between align-items-center">
                <span class="badge badge-secondary"><?= (int)$categoria['total_productos'] ?> productos</span>
                <a href="<?= BASE_URL ?>/tienda/productos?categoria=<?= (int)$categoria['id'] ?>" class="btn btn-outline-primary btn-sm">Ver productos</a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
