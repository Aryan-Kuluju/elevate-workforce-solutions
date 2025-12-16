<?php
require_once __DIR__ . '/Database.php';

/**
 * Admin Model
 */
class Admin {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Get dashboard statistics
     */
    public function getDashboardStats() {
        $stats = [];
        
        // Total users
        $stats['total_users'] = $this->db->count('users');
        $stats['total_jobseekers'] = $this->db->count('users', 'user_type = :type', ['type' => 'jobseeker']);
        $stats['total_companies'] = $this->db->count('users', 'user_type = :type', ['type' => 'company']);
        
        // Total jobs
        $stats['total_jobs'] = $this->db->count('jobs');
        $stats['active_jobs'] = $this->db->count('jobs', 'status = :status', ['status' => 'active']);
        
        // Total applications
        $stats['total_applications'] = $this->db->count('applications');
        $stats['pending_applications'] = $this->db->count('applications', 'status = :status', ['status' => 'pending']);
        
        // Total categories
        $stats['total_categories'] = $this->db->count('categories');
        
        // Pending company verifications
        $stats['pending_verifications'] = $this->db->count('companies', 'verification_status = :status', ['status' => 'pending']);
        
        return $stats;
    }
    
    /**
     * Get recent users
     */
    public function getRecentUsers($limit = 10) {
        $sql = "SELECT * FROM users ORDER BY created_at DESC LIMIT :limit";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get recent applications
     */
    public function getRecentApplications($limit = 10) {
        $sql = "SELECT a.*, j.title as job_title, u.full_name, c.company_name 
                FROM applications a 
                JOIN jobs j ON a.job_id = j.id 
                JOIN users u ON a.user_id = u.id 
                JOIN companies c ON j.company_id = c.id 
                ORDER BY a.applied_at DESC 
                LIMIT :limit";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get activity logs
     */
    public function getActivityLogs($limit = 50) {
        $sql = "SELECT al.*, u.username 
                FROM activity_logs al 
                LEFT JOIN users u ON al.user_id = u.id 
                ORDER BY al.created_at DESC 
                LIMIT :limit";
        
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Log activity
     */
    public function logActivity($userId, $action, $description, $ipAddress = null, $userAgent = null) {
        $data = [
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
            'ip_address' => $ipAddress ?: $_SERVER['REMOTE_ADDR'],
            'user_agent' => $userAgent ?: $_SERVER['HTTP_USER_AGENT']
        ];
        
        return $this->db->insert('activity_logs', $data);
    }
}
?>