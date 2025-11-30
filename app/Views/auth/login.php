<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css'); ?>">
</head>
<body>

<div class="container">
    <h1>Iniciar sesión</h1>

    <form method="post" action="<?= base_url('auth/doLogin') ?>">
        <input type="text" name="username" placeholder="Usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Entrar</button>
    </form>

    <p style="text-align:center;">
        ¿No tienes cuenta? <a href="<?= base_url('register') ?>">Registrarme</a>
    </p>
</div>

</body>
</html>


