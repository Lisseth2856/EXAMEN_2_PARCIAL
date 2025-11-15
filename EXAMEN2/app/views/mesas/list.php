<h1>Lista de Mesas</h1>

<a href="../../../index.php?url=mesas/create">Nueva Mesa</a> |
<a href="../../../menu.php">Volver al menú</a>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Número de Mesa</th>
    <th>Capacidad</th>
    <th>Acciones</th>
</tr>

<?php if (!empty($mesas)): ?>
    <?php foreach ($mesas as $m): ?>
        <tr>
            <td><?= $m['id'] ?></td>
            <td><?= $m['numero_mesa'] ?></td>
            <td><?= $m['capacidad'] ?></td>
            <td>
                <a href="../../../index.php?url=mesas/edit/<?= $m['id'] ?>">Actualizar</a>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
<tr><td colspan="4">No hay registros</td></tr>
<?php endif; ?>

</table>
