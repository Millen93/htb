<?php
class Notice
{
    private $db;
    private $table = 'notices';

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create($data, $isadmin = false)
    {
        $sql = "";
        if (!$isadmin) {
            $sql = "INSERT INTO {$this->table} (title, content, reference_link, created_by, approved) 
                VALUES (:title, :content, :reference_link, :created_by, 0)";
        } else {
            $sql = "INSERT INTO {$this->table} (title, content, reference_link, created_by) 
                VALUES (:title, :content, :reference_link, :created_by)";
        }
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function read($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE notice_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data, $currentUserId = null)
    {
        $data['id'] = $id;
        $sql = "UPDATE {$this->table} SET title = :title, content = :content, reference_link = :reference_link WHERE notice_id = :id";

        if ($currentUserId !== null) {
            $data['current_user_id'] = $currentUserId;
            $sql .= " AND created_by = :current_user_id";
        }

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function approveNotice($id)
    {
        $data['id'] = $id;
        $sql = "UPDATE {$this->table} SET approved = 1 WHERE notice_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id, $currentUserId)
    {
        $sql = "DELETE FROM {$this->table} WHERE notice_id = :id AND created_by = :current_user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id, 'current_user_id' => $currentUserId]);
    }

    public function getAllNotices($isadmin = false, $filters = [])
    {
        $sql = "SELECT n.*, u.username as author_name FROM {$this->table} n
                JOIN users u ON n.created_by = u.user_id";

        $conditions = [];
        $params = [];

        if (!$isadmin) {
            $conditions[] = "n.approved = 1";
        }

        if (!empty($filters['search'])) {
            $conditions[] = "(n.title LIKE :search OR n.content LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['author'])) {
            $conditions[] = "n.created_by = :author";
            $params['author'] = $filters['author'];
        }

        if (isset($filters['approved']) && $filters['approved'] !== '') {
            $conditions[] = "n.approved = :approved";
            $params['approved'] = $filters['approved'];
        }

        if ($conditions) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $allowedSorts = [
            'created_at'   => 'n.created_at',
            'title'        => 'n.title',
            'author_name'  => 'u.username',
            'approved'     => 'n.approved',
            'notice_id'    => 'n.notice_id'
        ];

        $sort = $filters['sort'] ?? 'created_at';
        $direction = 'ASC';
        if (isset($filters['direction']) && strtoupper($filters['direction']) === 'DESC') {
            $direction = 'DESC';
        }
        if (!array_key_exists($sort, $allowedSorts)) {
            $sort = 'created_at';
        }

        if (!in_array($direction, ['ASC', 'DESC'])) {
            $direction = 'ASC';
        }
        
        $sql .= " ORDER BY {$allowedSorts[$sort]} {$direction}";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecentNotices($limit = 3)
    {
        $limit = (int)$limit;
        $sql = "SELECT n.*, u.username as author_name FROM {$this->table} n
                JOIN users u ON n.created_by = u.user_id
                WHERE n.approved = 1
                ORDER BY n.created_at DESC
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllAuthors()
    {
        $sql = "SELECT user_id, username FROM users WHERE user_role IN ('lecturer', 'admin')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPendingNoticeByUser($userId)
    {
        $sql = "SELECT * FROM {$this->table} WHERE created_by = :user_id AND approved = 0 LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
