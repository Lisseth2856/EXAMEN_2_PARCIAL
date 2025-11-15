<?php
class Database {
    public static function connect() {
        $db = new mysqli("localhost", "root", "CHINA2856", "restaurante_db");
        $db->set_charset("utf8");
        return $db;
    }
}
?>