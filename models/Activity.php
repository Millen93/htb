<?php

class Activity
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getRecentUserRegistrations($limit = 10)
    {
        $limit = (int)$limit;
        $sql = "SELECT * FROM users ORDER BY created_at DESC LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRecentAssignmentSubmissions($limit = 10)
    {
        $limit = (int)$limit;
        $sql = "SELECT * FROM submissions ORDER BY submitted_at DESC LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTotalUsersByRole($role)
    {
        $sql = "SELECT COUNT(*) as total FROM users WHERE user_role = :role";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['role' => $role]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getTotalEnrollments()
    {
        $sql = "SELECT COUNT(*) as total FROM enrollments";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getActiveNotices()
    {
        $sql = "SELECT COUNT(*) as total FROM notices WHERE created_at >= NOW() - INTERVAL 30 DAY";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getActiveCourses()
    {
        $sql = "SELECT COUNT(*) as total FROM courses WHERE created_at >= NOW() - INTERVAL 30 DAY";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function getSystemUsage()
    {
        $cpuUsage = $this->getCpuUsage();
        $ramUsage = memory_get_usage(true) / 1024 / 1024;
        $diskUsage = disk_free_space("/") / disk_total_space("/") * 100;

        return [
            'cpu_usage' => $cpuUsage,
            'ram_usage' => $ramUsage,
            'disk_usage' => $diskUsage
        ];
    }

    private function getCpuUsage()
    {
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $data = getrusage();
            $cpuUsage = ($data["ru_utime.tv_sec"] * 1e6 + $data["ru_utime.tv_usec"]) / 1e6;
        } else {
            $load = sys_getloadavg();
            $cpuUsage = $load[0];
        }
        return $cpuUsage;
    }
}
