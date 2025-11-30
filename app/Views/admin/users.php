<!DOCTYPE html>
<html>
<head>
    <title>Administrar Usuarios</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css'); ?>">
    <?= $this->include('partials/navbar') ?>

</head>
<body>

<div class="container" style="max-width:800px;">
    <h1>Administración de Usuarios</h1>

    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Creado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= $user['username'] ?></td>
                    <td><?= $user['role'] ?></td>
                    <td><?= $user['created_at'] ?></td>
                    <td>
                        <?php if($user['id'] != session('id')): ?>
                            <form action="<?= base_url('admin/deleteUser/'.$user['id']) ?>" method="post" style="display:inline;">
                                <button type="submit" onclick="return confirm('¿Eliminar este usuario?')">Eliminar</button>
                            </form>
                        <?php else: ?>
                            <span>--</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p><a href="<?= base_url('gallery') ?>">Volver a Galería</a></p>
</div>

</body>
</html>
