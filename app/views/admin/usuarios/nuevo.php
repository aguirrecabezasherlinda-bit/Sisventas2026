<?php require __DIR__ . '/../../layouts/header.php'; ?>
<div class="card p-3">
    <h3 class="card-header">Registrar Nuevo Usuario</h3>
    <form action="<?= BASE_URL ?>/admin/usuarios/guardar" method="POST">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-group">
                    <label for="rol">Rol:</label>
                    <select class="form-control" name="rol" id="rol" required>
                    <?php foreach ($roles as $rol): ?>
                        <option value="<?= $rol['id'] ?>"><?= htmlspecialchars($rol['nombre']) ?></option>
                    <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" class="form-control" name="nombre" id="nombre" maxlength="40" style="max-width: 500px;" required>
                </div>
                <div class="form-group">
                    <label for="apellidos">Apellidos:</label>
                    <input type="text" class="form-control" name="apellidos" id="apellidos" maxlength="80" style="max-width: 500px;" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" class="form-control" name="email" id="email" maxlength="150" style="max-width: 500px;" required>
                </div>
                <div class="form-group">
                    <label for="telefono">Teléfono:</label>
                    <input type="text" class="form-control" name="telefono" id="telefono" maxlength="20" style="max-width: 300px;">
                </div>
                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" class="form-control" name="password" id="password" minlength="6" style="max-width: 400px;" required>
                </div>
            </div>
        </div>
        <div class="text-center mt-3">
            <a class="btn btn-danger" href="<?= BASE_URL ?>/admin/usuarios"><i class="fas fa-times"></i> Cancelar</a>
            <button class="btn btn-info" type="reset"><i class="fas fa-trash"></i> Limpiar</button>
            <button class="btn btn-success" type="submit"><i class="fas fa-save"></i> Guardar</button>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../../layouts/footer.php'; ?>
