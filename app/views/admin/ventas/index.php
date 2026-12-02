<?php require __DIR__ . '/../../layouts/header.php'; ?>
<div class="card p-3">
  <h3>Lista de Ventas</h3>
  <?php if (empty($ventas)): ?>
    <div class="alert alert-info mt-3 mb-0">No hay ventas registradas todavía.</div>
  <?php else: ?>
    <?php
    $ocultar = ['usuario_id', 'cliente_nombre', 'cliente_email'];
    $columnas = array_values(array_diff(array_keys($ventas[0]), $ocultar));
    ?>
    <div class="table-responsive mt-3">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th>Nro</th>
            <th>Cliente</th>
            <?php foreach ($columnas as $col): ?>
              <th><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $col))) ?></th>
            <?php endforeach; ?>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php $contador = 0; foreach ($ventas as $venta): $contador++; ?>
            <tr>
              <td><?= $contador ?></td>
              <td>
                <?= htmlspecialchars($venta['cliente_nombre'] ?? 'Sin cliente') ?>
                <?php if (!empty($venta['cliente_email'])): ?>
                  <br><small class="text-muted"><?= htmlspecialchars($venta['cliente_email']) ?></small>
                <?php endif; ?>
              </td>
              <?php foreach ($columnas as $col): ?>
                <td><?= htmlspecialchars((string)($venta[$col] ?? '-')) ?></td>
              <?php endforeach; ?>
              <td class="p-2">
                <a class="btn btn-outline-primary btn-sm" title="Ver detalle" href="<?= BASE_URL ?>/admin/ventas/ver/<?= (int)$venta['id'] ?>">
                  <i class="fa fa-eye"></i> Detalle
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
