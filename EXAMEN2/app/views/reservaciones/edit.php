<h1>Actualizar Reservación</h1>

<form method="POST">

    <label>Cliente:</label><br>
    <select name="cliente_id" required>
        <?php foreach ($clientes as $c): ?>
            <option value="<?= $c['id'] ?>" 
                <?= ($c['id'] == $data['cliente_id']) ? 'selected' : '' ?>>
                <?= $c['nombre'] ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Mesa:</label><br>
    <select name="mesa_id" required>
        <?php foreach ($mesas as $m): ?>
            <option value="<?= $m['id'] ?>"
                <?= ($m['id'] == $data['mesa_id']) ? 'selected' : '' ?>>
                Mesa <?= $m['numero_mesa'] ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Fecha:</label><br>
    <input type="date" name="fecha"
           value="<?= $data['fecha_reserva'] ?>" required><br><br>

    <label>Hora:</label><br>
    <input type="time" name="hora"
           value="<?= $data['hora_reserva'] ?>" required><br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="../../../index.php?url=reservaciones/list">Volver</a>