<?php require __DIR__ . '/../../layouts/header.php'; ?>
<div class="row">
  <div class="col-md-5 mb-4">
    <div class="card p-3">
      <h4 class="mb-3">Mi Perfil</h4>
      <form action="<?= BASE_URL ?>/perfil/actualizar" method="POST">
        <div class="form-group">
          <label>Rol</label>
          <input type="text" class="form-control" value="<?= htmlspecialchars($usuario['rol_nombre'] ?? '') ?>" disabled>
        </div>
        <div class="form-group">
          <label for="nombre">Nombre</label>
          <input type="text" class="form-control" name="nombre" id="nombre" maxlength="40" value="<?= htmlspecialchars($usuario['nombre'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="apellidos">Apellidos</label>
          <input type="text" class="form-control" name="apellidos" id="apellidos" maxlength="80" value="<?= htmlspecialchars($usuario['apellidos'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" class="form-control" name="email" id="email" maxlength="150" value="<?= htmlspecialchars($usuario['email'] ?? '') ?>" required>
        </div>
        <div class="form-group">
          <label for="telefono">Teléfono</label>
          <input type="text" class="form-control" name="telefono" id="telefono" maxlength="20" value="<?= htmlspecialchars($usuario['telefono'] ?? '') ?>">
        </div>
        <button type="submit" class="btn btn-success">Actualizar Perfil</button>
      </form>
    </div>
  </div>

  <div class="col-md-7 mb-4">
    <div class="card p-3">
      <h4 class="mb-3">Mis Compras</h4>
      <?php if (empty($ventas)): ?>
        <div class="alert alert-info mb-0">No tienes compras registradas.</div>
      <?php else: ?>
        <?php
        $cols = array_values(array_diff(array_keys($ventas[0]), ['usuario_id']));
        ?>
        <div class="table-responsive">
          <table class="table table-bordered">
            <thead>
              <tr>
                <?php foreach ($cols as $col): ?>
                  <th><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $col))) ?></th>
                <?php endforeach; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($ventas as $v): ?>
                <tr>
                  <?php foreach ($cols as $col): ?>
                    <td><?= htmlspecialchars((string)($v[$col] ?? '-')) ?></td>
                  <?php endforeach; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
