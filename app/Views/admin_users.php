<h2>Usuarios</h2>
<table border="1">
<tr><th>ID</th><th>Usuario</th><th>Rol</th><th>Acciones</th></tr>
<?php foreach ($users as $u): ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= $u['username'] ?></td>
<td><?= $u['role'] ?></td>
<td><a href="/admin/deleteUser/<?= $u['id'] ?>">Eliminar</a></td>
</tr>
<?php endforeach; ?>
</table>