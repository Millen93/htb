<?php

class Message
{
    private $db;
    private $table = 'messages';

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (sender_id, receiver_id, content) 
                VALUES (:sender_id, :receiver_id, :content)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function read($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE message_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE message_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function getAllMessages()
    {
        $sql = "SELECT m.*, s.username as sender_name, r.username as receiver_name 
                FROM {$this->table} m
                JOIN users s ON m.sender_id = s.user_id
                JOIN users r ON m.receiver_id = r.user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }



    public function getChatsByUserId($user_id)
    {
        $sql = "SELECT DISTINCT 
                    CASE 
                        WHEN m.sender_id = :user_id THEN m.receiver_id 
                        ELSE m.sender_id 
                    END as chat_user_id,
                    u.username
                FROM {$this->table} m
                JOIN users u ON u.user_id = CASE 
                    WHEN m.sender_id = :user_id THEN m.receiver_id 
                    ELSE m.sender_id 
                END
                WHERE m.sender_id = :user_id OR m.receiver_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $user_id]);
        $chats = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($chats as &$chat) {
            $chat['messages'] = $this->getMessagesBetweenUsers($user_id, $chat['chat_user_id']);
        }

        return $chats;
    }

    public function getMessagesBetweenUsers($user1_id, $user2_id)
    {
        $sql = "SELECT m.*, s.username as sender_name, r.username as receiver_name 
                FROM {$this->table} m
                JOIN users s ON m.sender_id = s.user_id
                JOIN users r ON m.receiver_id = r.user_id
                WHERE (m.sender_id = :user1_id AND m.receiver_id = :user2_id) 
                   OR (m.sender_id = :user2_id AND m.receiver_id = :user1_id)
                ORDER BY m.sent_at ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user1_id' => $user1_id, 'user2_id' => $user2_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUsersWithoutChat($user_id)
    {
        $sql = "SELECT u.user_id, u.username 
                FROM users u
                WHERE u.user_id != :user_id
                AND u.user_id NOT IN (
                    SELECT CASE 
                        WHEN m.sender_id = :user_id THEN m.receiver_id 
                        ELSE m.sender_id 
                    END as chat_user_id
                    FROM {$this->table} m
                    WHERE m.sender_id = :user_id OR m.receiver_id = :user_id
                )";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecentMessages($user_id, $limit = 5)
    {
        $user_id = (int)$user_id;
        $limit = (int)$limit;
        $sql = "SELECT m.*, s.username as sender_name, r.username as receiver_name 
                FROM {$this->table} m
                JOIN users s ON m.sender_id = s.user_id
                JOIN users r ON m.receiver_id = r.user_id
                WHERE m.sender_id = :user_id OR m.receiver_id = :user_id
                ORDER BY m.sent_at DESC
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
