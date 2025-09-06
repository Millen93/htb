<?php

class Assignment
{
    private $db;
    private $table = 'assignments';

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (course_id, title, description, attachment_name, due_date) 
                VALUES (:course_id, :title, :description, :attachment_name, :due_date)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function read($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE assignment_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data)
    {
        $data['id'] = $id;
        $sql = "UPDATE {$this->table} SET course_id = :course_id, title = :title, description = :description, 
                attachment_name = :attachment_name, due_date = :due_date WHERE assignment_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id, $lecturer_id)
    {
        $sql = "DELETE FROM {$this->table} WHERE assignment_id = :id AND course_id IN (SELECT course_id FROM courses WHERE lecturer_id = :lecturer_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id, 'lecturer_id' => $lecturer_id]);
    }

    public function getAssignmentsByLecturer($lecturer_id, $course_id = null)
    {
        $sql = "
            SELECT 
                a.*,
                c.course_code,
                c.course_name,
                COUNT(DISTINCT s.submission_id) as submission_count,
                COUNT(DISTINCT e.student_id) as total_students
            FROM {$this->table} a
            JOIN courses c ON a.course_id = c.course_id
            LEFT JOIN submissions s ON a.assignment_id = s.assignment_id
            LEFT JOIN enrollments e ON c.course_id = e.course_id
            WHERE c.lecturer_id = :lecturer_id
        ";
        if ($course_id !== null) {
            $sql .= " AND c.course_id = :course_id";
        }
        $sql .= " GROUP BY a.assignment_id ORDER BY a.due_date DESC";

        $stmt = $this->db->prepare($sql);
        $params = ['lecturer_id' => $lecturer_id];
        if ($course_id !== null) {
            $params['course_id'] = $course_id;
        }
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAssignmentsByCourse($lecturer_id, $course_id = null)
    {
        $sql = "SELECT assignment_id, title FROM {$this->table} WHERE course_id ";
        $sql .= ($course_id !== null) ? "= :course_id" : "IN (SELECT course_id FROM courses WHERE lecturer_id = :lecturer_id)";

        $stmt = $this->db->prepare($sql);
        $params = ($course_id !== null) ? ['course_id' => $course_id] : ['lecturer_id' => $lecturer_id];
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUpcomingAssignments($student_id, $course_id = null)
    {
        $sql = "SELECT a.*, c.course_name 
                FROM {$this->table} a
                JOIN courses c ON a.course_id = c.course_id
                JOIN enrollments e ON c.course_id = e.course_id
                WHERE e.student_id = :student_id";

        if ($course_id !== null) {
            $sql .= " AND c.course_id = :course_id";
        }

        $sql .= " ORDER BY a.due_date ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':student_id', $student_id, PDO::PARAM_INT);
        if ($course_id !== null) {
            $stmt->bindValue(':course_id', $course_id, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
