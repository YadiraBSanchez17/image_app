<?= $this->include('partials/navbar') ?>

<h2>Usuario: <?= esc($user['username']) ?></h2>

<p>Rol: <?= esc($user['role']) ?></p>
<p>Creado: <?= esc($user['created_at'] ?? '') ?></p>

<h3>Imágenes del usuario</h3>
<?php if (empty($images)): ?>
  <p>No tiene imágenes.</p>
<?php else: ?>
  <div class="gallery-grid">
    <?php foreach($images as $img): ?>
      <div class="thumb">
        <img src="<?= base_url('uploads/'.$img['user_id'].'/'.$img['filename']) ?>" alt="" style="height:120px;object-fit:cover;">
        <div style="margin-top:8px;">
          <form action="<?= base_url('admin/image/delete/'.$img['id']) ?>" method="post" onsubmit="return confirm('Eliminar imagen?');">
            <button type="submit" class="delete-btn">Eliminar</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<p><a href="<?= base_url('admin/users') ?>">Volver a usuarios</a></p>

<?= view('partials/footer') ?>
