<?php
class Reservacion {
    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getAll() {
        $sql = "SELECT r.id, c.nombre AS cliente, 
                       m.numero_mesa AS mesa,
                       r.fecha_reserva, r.hora_reserva
                FROM reservaciones r
                INNER JOIN clientes c ON r.cliente_id = c.id
                INNER JOIN mesas m ON r.mesa_id = m.id
                ORDER BY r.id DESC";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM reservaciones WHERE id=$id";
        $result = $this->db->query($sql);
        return $result->fetch_assoc();
    }

    public function create($cliente_id, $mesa_id, $fecha, $hora) {
        $sql = "INSERT INTO reservaciones 
                (cliente_id, mesa_id, fecha_reserva, hora_reserva)
                VALUES ($cliente_id, $mesa_id, '$fecha', '$hora')";
        return $this->db->query($sql);
    }

    public function update($id, $cliente_id, $mesa_id, $fecha, $hora) {
        $sql = "UPDATE reservaciones
                SET cliente_id=$cliente_id,
                    mesa_id=$mesa_id,
                    fecha_reserva='$fecha',
                    hora_reserva='$hora'
                WHERE id=$id";
        return $this->db->query($sql);
    }
}
?>
