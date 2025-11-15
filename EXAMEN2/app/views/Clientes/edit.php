<h1>Actualizar Cliente</h1>

<form method="POST">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" value="<?= $data['nombre'] ?>" required><br><br>

    <label>Teléfono:</label><br>
    <input type="text" name="telefono" value="<?= $data['telefono'] ?>"><br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="../../../index.php?url=clientes/list">Volver</a>