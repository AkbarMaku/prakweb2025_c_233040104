<?php

class User_model {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    // Get all users
    public function getAllUsers() {
        $this->db->query("SELECT * FROM users ORDER BY id DESC");
        return $this->db->resultSet();
    }

    // Get user by ID
    public function getUserById($id) {
        $this->db->query("SELECT * FROM users WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Create new user
    public function createUser($data) {
        $this->db->query("INSERT INTO users (name, email) VALUES (:name, :email)");
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        
        if($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    // Update user
    public function updateUser($data) {
        $this->db->query("UPDATE users SET name = :name, email = :email WHERE id = :id");
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        
        if($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    // Delete user
    public function deleteUser($id) {
        $this->db->query("DELETE FROM users WHERE id = :id");
        $this->db->bind(':id', $id);
        
        if($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
}