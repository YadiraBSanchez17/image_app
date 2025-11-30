<div class="navbar">
    <div class="nav-left">
        <a href="<?= base_url('gallery') ?>">Galería</a>

        <?php if(session('role') === 'admin'): ?>
            <a href="<?= base_url('admin/users') ?>">Usuarios</a>
            <a href="<?= base_url('admin/images') ?>">Imágenes</a>
        <?php endif; ?>
    </div>

    <div class="nav-right">
        <span>Hola, <?= session('username') ?></span>
        <a href="<?= base_url('logout') ?>" class="logout-btn">Cerrar sesión</a>
    </div>
</div>
