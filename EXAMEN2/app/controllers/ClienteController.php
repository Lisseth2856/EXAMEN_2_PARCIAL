<?php
require_once "app/models/Cliente.php";

class ClienteController {

    public function list() {
        $cliente = new Cliente();
        $clientes = $cliente->getAll();
        require "app/views/Clientes/list.php";
    }

    public function create() {
        if (!empty($_POST)) {
            $cliente = new Cliente();
            $cliente->create($_POST["nombre"], $_POST["telefono"]);
            header("Location: index.php?url=clientes/list");
        }
        require "app/views/Clientes/create.php";
    }

    public function edit($id) {
        $cliente = new Cliente();
        $data = $cliente->getById($id);

        if (!empty($_POST)) {
            $cliente->update($id, $_POST["nombre"], $_POST["telefono"]);
            header("Location: index.php?url=clientes/list");
        }

        require "app/views/Clientes/edit.php";
    }
}
?>


