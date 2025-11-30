<h2>Imágenes de todos los usuarios</h2>
<?php foreach ($images as $img): ?>
<div>
<img src="/uploads/<?= $img['filename'] ?>" width="120">
<p>ID usuario: <?= $img['user_id'] ?></p>
</div>
<?php endforeach; ?>