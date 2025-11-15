<?php
class Mesa {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getAll() {
        $sql = "SELECT * FROM mesas ORDER BY id DESC";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM mesas WHERE id=$id";
        $result = $this->db->query($sql);
        return $result->fetch_assoc();
    }

    public function create($numero_mesa, $capacidad) {
        $sql = "INSERT INTO mesas (numero_mesa, capacidad)
                VALUES ($numero_mesa, $capacidad)";
        return $this->db->query($sql);
    }

    public function update($id, $numero_mesa, $capacidad) {
        $sql = "UPDATE mesas
                SET numero_mesa=$numero_mesa, capacidad=$capacidad
                WHERE id=$id";
        return $this->db->query($sql);
    }
}
?>