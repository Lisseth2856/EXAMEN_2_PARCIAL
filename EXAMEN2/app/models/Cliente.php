<?php
class Cliente {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getAll() {
        $sql = "SELECT * FROM clientes ORDER BY id DESC";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM clientes WHERE id=$id";
        $result = $this->db->query($sql);
        return $result->fetch_assoc();
    }

    public function create($nombre, $telefono) {
        $sql = "INSERT INTO clientes (nombre, telefono)
                VALUES ('$nombre', '$telefono')";
        return $this->db->query($sql);
    }

    public function update($id, $nombre, $telefono) {
        $sql = "UPDATE clientes SET nombre='$nombre', telefono='$telefono'
                WHERE id=$id";
        return $this->db->query($sql);
    }
}
?>
