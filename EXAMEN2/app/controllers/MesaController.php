<?php
require_once "app/models/Mesa.php";

class MesaController {

    public function list() {
        $mesa = new Mesa();
        $mesas = $mesa->getAll();
        require "app/views/mesas/list.php";
    }

    public function create() {
        if (!empty($_POST)) {
            $mesa = new Mesa();
            $mesa->create($_POST["numero_mesa"], $_POST["capacidad"]);
            header("Location: index.php?url=mesas/list");
        }
        require "app/views/mesas/create.php";
    }

    public function edit($id) {
        $mesa = new Mesa();
        $data = $mesa->getById($id);

        if (!empty($_POST)) {
            $mesa->update($id, $_POST["numero_mesa"], $_POST["capacidad"]);
            header("Location: index.php?url=mesas/list");
        }

        require "app/views/mesas/edit.php";
    }
}
?>
