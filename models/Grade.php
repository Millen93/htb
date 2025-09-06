<?php

class Grade
{
    private $db;
    private $table = 'grades';

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (course_id, student_id, grade, semester) 
                VALUES (:course_id, :student_id, :grade, :semester)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function read($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE grade_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE grade_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function getGradesByStudent($student_id, $course_id = null)
    {
        $sql = "SELECT g.*, c.course_name 
                FROM {$this->table} g
                JOIN courses c ON g.course_id = c.course_id
                WHERE g.student_id = :student_id";

        if ($course_id !== null) {
            $sql .= " AND g.course_id = :course_id";
        }

        $sql .= " ORDER BY g.graded_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':student_id', $student_id, PDO::PARAM_INT);
        if ($course_id !== null) {
            $stmt->bindValue(':course_id', $course_id, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
