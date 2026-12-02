<?php require __DIR__ . '/../layouts/header.php'; ?>

<h3 class="mb-4">PANEL DE CONTROL</h3>

<div class="row">
  <?php if (\Core\Auth::esAdmin()): ?>
    <div class="col-md-3">
      <a href="<?= BASE_URL ?>/admin/productos" class="text-decoration-none">
        <div class="card text-center">
          <div class="card-body">
            <h5 class="card-title">Productos</h5>
            <p class="display-5 mb-0"><?= (int)($totalProductos ?? 0) ?></p>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-3">
      <a href="<?= BASE_URL ?>/admin/categorias" class="text-decoration-none">
        <div class="card text-center">
          <div class="card-body">
            <h5 class="card-title">Categorías</h5>
            <p class="display-5 mb-0"><?= (int)($totalCategorias ?? 0) ?></p>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-3">
      <a href="<?= BASE_URL ?>/admin/usuarios" class="text-decoration-none">
        <div class="card text-center">
          <div class="card-body">
            <h5 class="card-title">Usuarios (Clientes: <?= (int)($totalClientes ?? 0) ?>)</h5>
            <p class="display-5 mb-0"><?= (int)($totalUsuarios ?? 0) ?></p>
          </div>
        </div>
      </a>
    </div>
    <div class="col-md-3">
      <a href="<?= BASE_URL ?>/admin/ventas" class="text-decoration-none">
        <div class="card text-center">
          <div class="card-body">
            <h5 class="card-title">Ventas</h5>
            <p class="display-5 mb-0"><?= (int)($totalVentas ?? 0) ?></p>
          </div>
        </div>
      </a>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
