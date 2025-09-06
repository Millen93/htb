<?php
class Enrollment
{
    private $db;
    private $table = 'enrollments';

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (student_id, course_id) 
                VALUES (:student_id, :course_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function read($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE enrollment_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE enrollment_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function getAllEnrollments()
    {
        $sql = "SELECT e.enrollment_id, e.student_id, e.course_id, u.full_name as student_name, u.email as student_email, 
                       c.course_name, c.course_code, e.enrolled_at
                FROM enrollments e
                JOIN users u ON e.student_id = u.user_id
                JOIN courses c ON e.course_id = c.course_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllEnrollmentsByLecturer($lecturer_id)
    {
        $sql = "SELECT e.enrollment_id, e.student_id, e.course_id, u.full_name as student_name, u.email as student_email, 
                       c.course_name, c.course_code, e.enrolled_at
                FROM enrollments e
                JOIN users u ON e.student_id = u.user_id
                JOIN courses c ON e.course_id = c.course_id
                WHERE c.lecturer_id = :lecturer_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['lecturer_id' => $lecturer_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllEnrollmentsByStudent($student_id)
    {
        $sql = "SELECT e.enrollment_id, e.student_id, e.course_id, u.full_name as student_name, u.email as student_email, 
                       c.course_name, c.course_code, e.enrolled_at
                FROM enrollments e
                JOIN users u ON e.student_id = u.user_id
                JOIN courses c ON e.course_id = c.course_id
                WHERE e.student_id = :student_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['student_id' => $student_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
