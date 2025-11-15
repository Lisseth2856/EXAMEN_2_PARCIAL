<h1>Actualizar Mesa</h1>

<form method="POST">
    <label>Número de Mesa:</label><br>
    <input type="number" name="numero_mesa" value="<?= $data['numero_mesa'] ?>" required><br><br>

    <label>Capacidad:</label><br>
    <input type="number" name="capacidad" value="<?= $data['capacidad'] ?>" required><br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="../../../index.php?url=mesas/list">Volver</a>