<?php
require_once __DIR__ . '/Database.php';

/**
 * Company Model
 */
class Company {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Create new company
     */
    public function create($data) {
        return $this->db->insert('companies', $data);
    }
    
    /**
     * Find company by ID
     */
    public function findById($id) {
        $sql = "SELECT c.*, u.email, u.phone, u.username 
                FROM companies c 
                JOIN users u ON c.user_id = u.id 
                WHERE c.id = :id";
        return $this->db->fetchOne($sql, ['id' => $id]);
    }
    
    /**
     * Find company by user ID
     */
    public function findByUserId($userId) {
        $sql = "SELECT * FROM companies WHERE user_id = : user_id";
        return $this->db->fetchOne($sql, ['user_id' => $userId]);
    }
    
    /**
     * Update company
     */
    public function update($id, $data) {
        return $this->db->update('companies', $data, 'id = :id', ['id' => $id]);
    }
    
    /**
     * Delete company
     */
    public function delete($id) {
        return $this->db->delete('companies', 'id = :id', ['id' => $id]);
    }
    
    /**
     * Get all companies
     */
    public function getAll($status = null) {
        $sql = "SELECT c.*, u.email, u. phone 
                FROM companies c 
                JOIN users u ON c.user_id = u.id 
                WHERE 1=1";
        $params = [];
        
        if ($status) {
            $sql .= " AND c.verification_status = :status";
            $params['status'] = $status;
        }
        
        $sql .= " ORDER BY c.created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Update verification status
     */
    public function updateVerificationStatus($id, $status) {
        $data = ['verification_status' => $status];
        return $this->db->update('companies', $data, 'id = :id', ['id' => $id]);
    }
    
    /**
     * Count companies
     */
    public function count($status = null) {
        if ($status) {
            return $this->db->count('companies', 'verification_status = :status', ['status' => $status]);
        }
        return $this->db->count('companies');
    }
}
?>