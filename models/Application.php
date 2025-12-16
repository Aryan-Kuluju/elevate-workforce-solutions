<?php
require_once __DIR__ . '/Database.php';

/**
 * Application Model
 */
class Application {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Create new application
     */
    public function create($data) {
        return $this->db->insert('applications', $data);
    }
    
    /**
     * Find application by ID
     */
    public function findById($id) {
        $sql = "SELECT a.*, j.title as job_title, j.company_id,
                u.full_name, u.email, u.phone,
                c.company_name 
                FROM applications a 
                JOIN jobs j ON a.job_id = j.id 
                JOIN users u ON a.user_id = u.id 
                JOIN companies c ON j.company_id = c.id 
                WHERE a.id = :id";
        return $this->db->fetchOne($sql, ['id' => $id]);
    }
    
    /**
     * Check if user already applied
     */
    public function hasApplied($jobId, $userId) {
        $sql = "SELECT id FROM applications WHERE job_id = : job_id AND user_id = :user_id";
        $result = $this->db->fetchOne($sql, ['job_id' => $jobId, 'user_id' => $userId]);
        return $result !== null;
    }
    
    /**
     * Update application
     */
    public function update($id, $data) {
        return $this->db->update('applications', $data, 'id = :id', ['id' => $id]);
    }
    
    /**
     * Delete application
     */
    public function delete($id) {
        return $this->db->delete('applications', 'id = :id', ['id' => $id]);
    }
    
    /**
     * Get applications by job
     */
    public function getByJob($jobId, $status = null) {
        $sql = "SELECT a.*, u.full_name, u.email, u.phone, u.profile_image 
                FROM applications a 
                JOIN users u ON a.user_id = u.id 
                WHERE a.job_id = :job_id";
        
        $params = ['job_id' => $jobId];
        
        if ($status) {
            $sql .= " AND a.status = :status";
            $params['status'] = $status;
        }
        
        $sql .= " ORDER BY a.applied_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get applications by user
     */
    public function getByUser($userId, $status = null) {
        $sql = "SELECT a.*, j.title as job_title, j.job_type, j.location,
                c.company_name, c.company_logo 
                FROM applications a 
                JOIN jobs j ON a.job_id = j.id 
                JOIN companies c ON j.company_id = c.id 
                WHERE a.user_id = :user_id";
        
        $params = ['user_id' => $userId];
        
        if ($status) {
            $sql .= " AND a.status = : status";
            $params['status'] = $status;
        }
        
        $sql .= " ORDER BY a.applied_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Get applications by company
     */
    public function getByCompany($companyId, $status = null) {
        $sql = "SELECT a.*, j.title as job_title, 
                u.full_name, u.email, u.phone 
                FROM applications a 
                JOIN jobs j ON a.job_id = j.id 
                JOIN users u ON a.user_id = u.id 
                WHERE j.company_id = :company_id";
        
        $params = ['company_id' => $companyId];
        
        if ($status) {
            $sql .= " AND a.status = :status";
            $params['status'] = $status;
        }
        
        $sql .= " ORDER BY a.applied_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Update application status
     */
    public function updateStatus($id, $status, $notes = null) {
        $data = ['status' => $status];
        
        if ($notes) {
            $data['notes'] = $notes;
        }
        
        return $this->db->update('applications', $data, 'id = :id', ['id' => $id]);
    }
    
    /**
     * Count applications
     */
    public function count($filters = []) {
        $sql = "SELECT COUNT(*) as count FROM applications WHERE 1=1";
        $params = [];
        
        if (!empty($filters['job_id'])) {
            $sql .= " AND job_id = :job_id";
            $params['job_id'] = $filters['job_id'];
        }
        
        if (!empty($filters['user_id'])) {
            $sql .= " AND user_id = :user_id";
            $params['user_id'] = $filters['user_id'];
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND status = :status";
            $params['status'] = $filters['status'];
        }
        
        $result = $this->db->fetchOne($sql, $params);
        return $result ? (int)$result['count'] : 0;
    }
}
?>