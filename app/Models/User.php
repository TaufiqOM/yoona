<?php

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findByUsername($username) {
        return $this->db->fetchOne("SELECT * FROM users WHERE username = :username", ['username' => $username]);
    }

    public function findById($id) {
        return $this->db->fetchOne("SELECT * FROM users WHERE id = :id", ['id' => $id]);
    }

    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    public function getAll() {
        return $this->db->fetchAll("SELECT * FROM users ORDER BY name ASC");
    }
}
