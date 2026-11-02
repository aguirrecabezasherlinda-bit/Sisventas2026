<?php include __DIR__ . '/../../layouts/admin_header.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><?= htmlspecialchars($pageTitle) ?></h1>
        <a href="/admin/usuarios/nuevo" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Usuario
        </a>
    </div>

    <?php if (isset($usuarios) && count($usuarios) > 0): ?>
    <div class="card">
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellidos</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Rol</th>
                        <th>Activo</th>
                        <th>Fecha Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?= htmlspecialchars($usuario['id']) ?></td>
                        <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                        <td><?= htmlspecialchars($usuario['apellidos']) ?></td>
                        <td><?= htmlspecialchars($usuario['email']) ?></td>
                        <td><?= htmlspecialchars($usuario['telefono']) ?></td>
                        <td>
                            <span class="badge bg-<?= $usuario['rol_nombre'] === 'admin' ? 'danger' : 'info' ?>">
                                <?= htmlspecialchars($usuario['rol_nombre'] ?? 'Sin rol') ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?= $usuario['activo'] ? 'success' : 'secondary' ?>">
                                <?= $usuario['activo'] ? 'Sí' : 'No' ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($usuario['fecha_registro']) ?></td>
                        <td>
                            <a href="/admin/usuarios/editar/<?= $usuario['id'] ?>" 
                               class="btn btn-sm btn-warning" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="/admin/usuarios/eliminar/<?= $usuario['id'] ?>" 
                               class="btn btn-sm btn-danger" title="Eliminar"
                               onclick="return confirm('¿Estás seguro de eliminar este usuario?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php else: ?>
    <div class="alert alert-info">
        No hay usuarios registrados.
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../layouts/admin_footer.php'; ?>