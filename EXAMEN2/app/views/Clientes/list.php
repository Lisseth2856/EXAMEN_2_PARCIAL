<h1>Lista de Clientes</h1>

<a href="../../../index.php?url=clientes/create">Nuevo Cliente</a> |
<a href="../../../menu.php">Volver al menú</a>

<table border="1" cellpadding="8" cellspacing="0">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Teléfono</th>
    <th>Acciones</th>
</tr>

<?php if (!empty($clientes)): ?>
    <?php foreach ($clientes as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= $c['nombre'] ?></td>
            <td><?= $c['telefono'] ?></td>
            <td>
                <a href="../../../index.php?url=clientes/edit/<?= $c['id'] ?>">Actualizar</a>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr><td colspan="4">No hay registros</td></tr>
<?php endif; ?>

</table>