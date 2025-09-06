<?php

class User
{
    private $db;
    private $table = 'users';

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (username, password_hash, full_name, email, dob, address, user_role) 
                VALUES (:username, :password_hash, :full_name, :email, :dob, :address, :user_role)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function read($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByUsernameAndPassword($username, $password_hash)
    {
        $sql = "SELECT * FROM {$this->table} WHERE username = :username AND password_hash = :password_hash";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => $username, 'password_hash' => $password_hash]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data)
    {
        $data['id'] = $id;
        $sql = "UPDATE {$this->table} SET username = :username, password_hash = :password_hash, full_name = :full_name, 
                email = :email, dob = :dob, address = :address, user_role = :user_role WHERE user_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE user_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function getUsersWithPagination($limit, $offset)
    {
        $limit = (int)$limit;
        $offset = (int)$offset;
        $sql = "SELECT * FROM {$this->table} LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalUsers()
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getByUsername($username)
    {
        $sql = "SELECT * FROM {$this->table} WHERE username = :username";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function verifyPassword($username, $hashed_password)
    {
        $sql = "SELECT * FROM {$this->table} WHERE username = :username AND password_hash = :password";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => $username, 'password' => $hashed_password]);
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    public function updatePassword($user_id, $hashed_password)
    {
        $sql = "UPDATE {$this->table} SET password_hash = :password WHERE user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['password' => $hashed_password, 'user_id' => $user_id]);
    }
}
