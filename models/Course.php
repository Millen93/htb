<?php
class Course
{
    private $db;
    private $table = 'courses';

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (lecturer_id, course_name, course_description, course_code, credits) 
                VALUES (:lecturer_id, :course_name, :course_description, :course_code, :credits)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function read($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE course_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data)
    {
        $data['id'] = $id;
        $sql = "UPDATE {$this->table} SET lecturer_id = :lecturer_id, course_name = :course_name, 
                course_description = :course_description, course_code = :course_code, credits = :credits WHERE course_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE course_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function getAllCourses()
    {
        $sql = "SELECT c.*, l.username as lecturer_name FROM {$this->table} c 
                JOIN users l ON c.lecturer_id = l.user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllLecturers()
    {
        $sql = "SELECT user_id, username FROM users WHERE user_role = 'lecturer'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCoursesByLecturer($lecturer_id)
    {
        $sql = "
            SELECT 
                c.*,
                COUNT(DISTINCT e.student_id) as enrolled_students,
                COUNT(DISTINCT a.assignment_id) as total_assignments,
                COUNT(DISTINCT s.submission_id) as total_submissions
            FROM {$this->table} c
            LEFT JOIN enrollments e ON c.course_id = e.course_id
            LEFT JOIN assignments a ON c.course_id = a.course_id
            LEFT JOIN submissions s ON a.assignment_id = s.assignment_id
            WHERE c.lecturer_id = :lecturer_id
            GROUP BY c.course_id
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['lecturer_id' => $lecturer_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUpcomingAssignments($lecturer_id)
    {
        $sql = "
            SELECT 
                a.*,
                c.course_code,
                COUNT(s.submission_id) as submission_count
            FROM assignments a
            JOIN courses c ON a.course_id = c.course_id
            LEFT JOIN submissions s ON a.assignment_id = s.assignment_id
            WHERE c.lecturer_id = :lecturer_id AND a.due_date >= CURDATE()
            GROUP BY a.assignment_id
            ORDER BY a.due_date ASC
            LIMIT 5
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['lecturer_id' => $lecturer_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    public function getCourseDetails($course_id)
    {
        $sql = "SELECT c.*, u.full_name as lecturer_name, COUNT(a.assignment_id) as assignment_count
                FROM {$this->table} c
                JOIN users u ON c.lecturer_id = u.user_id
                LEFT JOIN assignments a ON c.course_id = a.course_id
                WHERE c.course_id = :course_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['course_id' => $course_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function isStudentEnrolledInCourse($course_id, $student_id)
    {
        $sql = "
            SELECT COUNT(*) 
            FROM enrollments 
            WHERE course_id = :course_id AND student_id = :student_id
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['course_id' => $course_id, 'student_id' => $student_id]);
        return $stmt->fetchColumn() > 0;
    }
}
