<!DOCTYPE html>
<html>
<head>
    <title>Galería</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css'); ?>">
    <?= $this->include('partials/navbar') ?>
</head>
<body>

<div class="container" style="max-width:800px;">
    <h1>Mis imágenes</h1>

    <form action="<?= base_url('gallery/upload') ?>" method="post" enctype="multipart/form-data">
        <input type="file" name="image" required>
        <button type="submit">Subir imagen</button>
    </form>
    <h2>Galería</h2>

    <?php if (empty($images)): ?>
        <p style="text-align:center;">Todavía no subes imágenes.</p>
    <?php endif; ?>

    <div class="gallery-grid">

        <?php foreach ($images as $img): ?>
        <div class="gallery-item">
            <img src="<?= base_url('uploads/' . $img['user_id'] . '/' . $img['filename']) ?>">

            <a href="<?= base_url('gallery/delete/' . $img['id']) ?>"
                onclick="return confirm('¿Eliminar esta imagen?');">
                <button class="delete-btn">Eliminar</button>
            </a>
        </div>

        <?php endforeach; ?>

    </div>

</div>

</body>
</html>
