<?php include __DIR__ . '/../../layouts/header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?= htmlspecialchars($pageTitle) ?></h1>
        <a href="/admin/usuarios" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver
        </a>
    </div>

    <?php if (isset($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <form action="/admin/usuarios/actualizar/<?= $usuario['id'] ?>" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nombre" class="form-label">Nombre *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="<?= htmlspecialchars($usuario['nombre']) ?>" 
                               required maxlength="100">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="apellidos" class="form-label">Apellidos *</label>
                        <input type="text" class="form-control" id="apellidos" name="apellidos" value="<?= htmlspecialchars($usuario['apellidos']) ?>"required maxlength="100">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required maxlength="150">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="tel" class="form-control" id="telefono" name="telefono" value="<?= htmlspecialchars($usuario['telefono']) ?>" maxlength="20">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="password" class="form-label">
                            Contraseña 
                            <small class="text-muted">(dejar vacío para no cambiar)</small>
                        </label>
                        <input type="password" class="form-control" id="password" name="password" minlength="6">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="rol_id" class="form-label">Rol *</label>
                        <select class="form-select" id="rol_id" name="rol_id" required>
                            <?php foreach ($roles as $rol): ?><option value="<?= $rol['id'] ?>" <?= $usuario['rol_id'] == $rol['id'] ? 'selected' : '' ?>> <?= htmlspecialchars($rol['nombre']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label d-block">Estado</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" id="activo" name="activo" value="<?= $usuario['activo'] ? 'checked' : '' ?>><label class="form-check-label" for="activo"><?= $usuario['activo'] ? 'Activo' : 'Inactivo' ?>
                            </label>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Actualizar </button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../layouts/footer.php'; ?>