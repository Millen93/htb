<?php
class Submission
{
    private $db;
    private $table = 'submissions';

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (assignment_id, student_id, submission_title, attachment_name, mark_given) 
                VALUES (:assignment_id, :student_id, :submission_title, :attachment_name, :mark_given)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function read($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE submission_id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function readByAssignmentAndStudent($assignment_id, $student_id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE assignment_id = :assignment_id AND student_id = :student_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['assignment_id' => $assignment_id, 'student_id' => $student_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data)
    {
        $data['id'] = $id;
        $sql = "UPDATE {$this->table} SET assignment_id = :assignment_id, student_id = :student_id, 
                submission_title = :submission_title, attachment_name = :attachment_name, mark_given = :mark_given 
                WHERE submission_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE submission_id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function updateGrade($submission_id, $mark_given, $lecturer_id)
    {
        $sql = "
            UPDATE {$this->table} s
            JOIN assignments a ON s.assignment_id = a.assignment_id
            JOIN courses c ON a.course_id = c.course_id
            SET s.mark_given = :mark_given
            WHERE s.submission_id = :submission_id AND c.lecturer_id = :lecturer_id
        ";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['mark_given' => $mark_given, 'submission_id' => $submission_id, 'lecturer_id' => $lecturer_id]);
    }

    public function updateGradeWithInput($submission_id, $mark_given)
    {
        $sql = "UPDATE {$this->table} SET mark_given = :mark_given WHERE submission_id = :submission_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['mark_given' => $mark_given, 'submission_id' => $submission_id]);
    }

    public function getSubmissionsByLecturer($lecturer_id, $course_id = null, $assignment_id = null, $status = null)
    {
        $lecturer_id = (int)$lecturer_id;
        if ($course_id !== null) $course_id = (int)$course_id;
        if ($assignment_id !== null) $assignment_id = (int)$assignment_id;

        $sql = "
            SELECT 
                s.*,
                a.title as assignment_title,
                a.due_date,
                c.course_code,
                c.course_name,
                u.full_name as student_name,
                u.email as student_email
            FROM {$this->table} s
            JOIN assignments a ON s.assignment_id = a.assignment_id
            JOIN courses c ON a.course_id = c.course_id
            JOIN users u ON s.student_id = u.user_id
            WHERE c.lecturer_id = :lecturer_id
        ";
        $params = ['lecturer_id' => $lecturer_id];

        if ($course_id !== null) {
            $sql .= " AND c.course_id = :course_id";
            $params['course_id'] = $course_id;
        }

        if ($assignment_id !== null) {
            $sql .= " AND a.assignment_id = :assignment_id";
            $params['assignment_id'] = $assignment_id;
        }

        if ($status === 'graded') {
            $sql .= " AND s.mark_given IS NOT NULL AND s.mark_given <> '0'";
        } elseif ($status === 'ungraded') {
            $sql .= " AND s.mark_given IS NULL";
        }

        $sql .= " ORDER BY s.submitted_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSubmissionDetails($submission_id, $lecturer_id)
    {
        $sql = "
            SELECT 
                s.*,
                a.title as assignment_title,
                a.description as assignment_description,
                a.due_date,
                c.course_code,
                c.course_name,
                u.full_name as student_name,
                u.email as student_email,
                u.user_id as student_number
            FROM {$this->table} s
            JOIN assignments a ON s.assignment_id = a.assignment_id
            JOIN courses c ON a.course_id = c.course_id
            JOIN users u ON s.student_id = u.user_id
            WHERE s.submission_id = :submission_id AND c.lecturer_id = :lecturer_id
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['submission_id' => $submission_id, 'lecturer_id' => $lecturer_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function isStudentEnrolledInCourse($assignment_id, $student_id)
    {
        $sql = "
            SELECT COUNT(*) 
            FROM enrollments e
            JOIN assignments a ON e.course_id = a.course_id
            WHERE a.assignment_id = :assignment_id AND e.student_id = :student_id
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['assignment_id' => $assignment_id, 'student_id' => $student_id]);
        return $stmt->fetchColumn() > 0;
    }
}
