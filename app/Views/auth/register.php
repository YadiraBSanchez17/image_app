<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css'); ?>">
</head>
<body>

<div class="container">
    <h1>Crear cuenta</h1>

    <form method="post" action="<?= base_url('auth/store') ?>">
        <input type="text" name="username" placeholder="Usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>

        <button type="submit">Registrarme</button>
    </form>

    <p style="text-align:center;">
        ¿Ya tienes cuenta? <a href="<?= base_url('login') ?>">Inicia sesión</a>
    </p>
</div>

</body>
</html>

