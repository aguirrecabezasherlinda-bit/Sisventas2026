<?php require __DIR__ . '/../../layouts/header.php'; ?>
<div class="card p-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Detalle de Venta #<?= (int)$venta['id'] ?></h3>
    <a href="<?= BASE_URL ?>/admin/ventas" class="btn btn-secondary btn-sm">Volver</a>
  </div>

  <div class="row mb-3">
    <div class="col-md-6">
      <p class="mb-1"><strong>Cliente:</strong> <?= htmlspecialchars($venta['cliente_nombre'] ?? 'Sin cliente') ?></p>
      <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($venta['cliente_email'] ?? '-') ?></p>
    </div>
    <div class="col-md-6">
      <?php foreach ($venta as $campo => $valor): ?>
        <?php if (!in_array($campo, ['id', 'usuario_id', 'cliente_nombre', 'cliente_email'], true)): ?>
          <p class="mb-1"><strong><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $campo))) ?>:</strong> <?= htmlspecialchars((string)($valor ?? '-')) ?></p>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </div>

  <h5>Productos de la venta</h5>
  <?php if (empty($detalles)): ?>
    <div class="alert alert-info mb-0">No hay detalles registrados para esta venta.</div>
  <?php else: ?>
    <?php
    $ocultarDet = ['producto_id', 'producto_nombre', 'codigo_sku'];
    $colsDet = array_values(array_diff(array_keys($detalles[0]), $ocultarDet));
    ?>
    <div class="table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Nro</th>
            <th>Código</th>
            <th>Producto</th>
            <?php foreach ($colsDet as $col): ?>
              <th><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $col))) ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php $contador = 0; foreach ($detalles as $det): $contador++; ?>
            <tr>
              <td><?= $contador ?></td>
              <td><?= htmlspecialchars($det['codigo_sku'] ?? '-') ?></td>
              <td><?= htmlspecialchars($det['producto_nombre'] ?? '-') ?></td>
              <?php foreach ($colsDet as $col): ?>
                <td><?= htmlspecialchars((string)($det[$col] ?? '-')) ?></td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
