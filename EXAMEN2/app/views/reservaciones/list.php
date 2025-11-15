<h1>Lista de Reservaciones</h1>

<a href="../../../index.php?url=reservaciones/create">Nueva Reservación</a> |
<a href="../../../menu.php">Volver al menú</a>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Cliente</th>
    <th>Mesa</th>
    <th>Fecha</th>
    <th>Hora</th>
    <th>Acciones</th>
</tr>

<?php if (!empty($reservas)): ?>
    <?php foreach ($reservas as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= $r['cliente'] ?></td>
            <td><?= $r['mesa'] ?></td>
            <td><?= $r['fecha_reserva'] ?></td>
            <td><?= $r['hora_reserva'] ?></td>
            <td>
                <a href="../../../index.php?url=reservaciones/edit/<?= $r['id'] ?>">Actualizar</a>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
<tr><td colspan="6">No hay registros</td></tr>
<?php endif; ?>

</table>