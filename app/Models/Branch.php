<?php

class Branch {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll() {
        return $this->db->fetchAll("SELECT * FROM branches ORDER BY name");
    }

    public function findById($id) {
        return $this->db->fetchOne("SELECT * FROM branches WHERE id = :id", ['id' => $id]);
    }
}
