<!DOCTYPE html>
<html>
<head>
    <title>Administración de Imágenes</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css'); ?>">
    <?= $this->include('partials/navbar') ?>

</head>
<body>

<div class="container" style="max-width:800px;">
    <h1>Administración de Imágenes</h1>

    <?php if (empty($images)): ?>
        <p style="text-align:center;">No hay imágenes subidas.</p>
    <?php endif; ?>

    <div class="gallery-grid">
        <?php foreach ($images as $img): ?>
            <div class="gallery-item">
                <img src="<?= base_url('uploads/' . $img['user_id'] . '/' . $img['filename']) ?>" width="200">
                <p>Usuario: <?= $img['username'] ?></p>

                <form action="<?= base_url('admin/deleteImage/' . $img['id']) ?>" method="post">
                    <button type="submit" onclick="return confirm('¿Eliminar esta imagen?')">Eliminar</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>

    <p><a href="<?= base_url('gallery') ?>">Volver a Galería</a></p>
    <p><a href="<?= base_url('admin/users') ?>">Administrar Usuarios</a></p>
</div>

</body>
</html>
