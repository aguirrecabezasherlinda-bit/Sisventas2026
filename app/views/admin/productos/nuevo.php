<?php require __DIR__.'/../../layouts/header.php'; ?>
<div class="card p-3">
    <h3 class="card-header">Registrar Nuevo Producto</h3>
    <form action="<?= BASE_URL ?>/admin/productos/guardar" method="POST">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-group">
                    <label for="categoria">Categoría:</label>
                    <select class="form-control" name="categoria" id="categoria">
                    <?php foreach($categorias as $categoria): ?>
                        <option value="<?= $categoria['id'] ?>"><?= $categoria['nombre'] ?></option>
                    <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="codigo">Código:</label>
                    <input type="text" class="form-control" name="codigo" id="codigo" maxlength="50" style="max-width: 400px;" required>
                </div>
                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" class="form-control" name="nombre" id="nombre" maxlength="150" style="max-width: 500px;" required>
                </div>
                <div class="form-group">
                    <label for="descripcion">Descripción:</label>
                    <input type="text" class="form-control" name="descripcion" id="descripcion" maxlength="500" style="max-width: 700px;" required>
                </div>
                <div class="form-group">
                    <label for="precio">Precio:</label>
                    <input type="number" class="form-control" name="precio" id="precio" min="0" step="0.01" style="max-width: 150px;" required>
                </div>
                <div class="form-group">
                    <label for="stock">Stock:</label>
                    <input type="number" class="form-control" name="stock" id="stock" min="1" style="max-width: 150px;" required value="1">
                </div>
            </div>
        </div>
        <div class="text-center mt-3">
            <a class="btn btn-danger" href="<?= BASE_URL ?>/admin/productos"><i class="fas fa-times"></i> Cancelar</a>
            <button class="btn btn-info" type="reset"><i class="fas fa-trash"></i> Limpiar</button>
            <button class="btn btn-success" type="submit"><i class="fas fa-save"></i> Guardar</button>
        </div>
    </form>
</div>
<?php require __DIR__.'/../../layouts/footer.php'; ?>