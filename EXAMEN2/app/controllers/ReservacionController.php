<?php
require_once "app/models/Reservacion.php";
require_once "app/models/Cliente.php";
require_once "app/models/Mesa.php";

class ReservacionController {

    public function list() {
        $res = new Reservacion();
        $reservas = $res->getAll();
        require "app/views/reservaciones/list.php";
    }

    public function create() {
        $cliente = new Cliente();
        $mesa = new Mesa();

        $clientes = $cliente->getAll();
        $mesas = $mesa->getAll();

        if (!empty($_POST)) {
            $res = new Reservacion();
            $res->create($_POST['cliente_id'], $_POST['mesa_id'], $_POST['fecha'], $_POST['hora']);
            header("Location: index.php?url=reservaciones/list");
        }

        require "app/views/reservaciones/create.php";
    }

    public function edit($id) {
        $cliente = new Cliente();
        $mesa = new Mesa();

        $clientes = $cliente->getAll();
        $mesas = $mesa->getAll();

        $res = new Reservacion();
        $data = $res->getById($id);

        if (!empty($_POST)) {
            $res->update($id, $_POST['cliente_id'], $_POST['mesa_id'], $_POST['fecha'], $_POST['hora']);
            header("Location: index.php?url=reservaciones/list");
        }

        require "app/views/reservaciones/edit.php";
    }
}
?>
