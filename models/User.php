<?php
require_once __DIR__ . '/Database.php';

/**
 * User Model
 */
class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    /**
     * Create new user
     */
    public function create($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['verification_token'] = generateToken();
        return $this->db->insert('users', $data);
    }
    
    /**
     * Find user by ID
     */
    public function findById($id) {
        $sql = "SELECT * FROM users WHERE id = :id";
        return $this->db->fetchOne($sql, ['id' => $id]);
    }
    
    /**
     * Find user by email
     */
    public function findByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = :email";
        return $this->db->fetchOne($sql, ['email' => $email]);
    }
    
    /**
     * Find user by username
     */
    public function findByUsername($username) {
        $sql = "SELECT * FROM users WHERE username = :username";
        return $this->db->fetchOne($sql, ['username' => $username]);
    }
    
    /**
     * Authenticate user
     */
    public function authenticate($email, $password) {
        $user = $this->findByEmail($email);
        
        if ($user && password_verify($password, $user['password'])) {
            if ($user['status'] === 'active') {
                return $user;
            }
        }
        
        return false;
    }
    
    /**
     * Update user
     */
    public function update($id, $data) {
        return $this->db->update('users', $data, 'id = :id', ['id' => $id]);
    }
    
    /**
     * Delete user
     */
    public function delete($id) {
        return $this->db->delete('users', 'id = :id', ['id' => $id]);
    }
    
    /**
     * Get all users
     */
    public function getAll($userType = null, $status = null) {
        $sql = "SELECT * FROM users WHERE 1=1";
        $params = [];
        
        if ($userType) {
            $sql .= " AND user_type = :user_type";
            $params['user_type'] = $userType;
        }
        
        if ($status) {
            $sql .= " AND status = : status";
            $params['status'] = $status;
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    /**
     * Set reset token
     */
    public function setResetToken($email, $token) {
        $data = [
            'reset_token' => $token,
            'reset_token_expiry' => date('Y-m-d H: i:s', strtotime('+1 hour'))
        ];
        
        return $this->db->update('users', $data, 'email = :email', ['email' => $email]);
    }
    
    /**
     * Verify reset token
     */
    public function verifyResetToken($token) {
        $sql = "SELECT * FROM users WHERE reset_token = :token AND reset_token_expiry > NOW()";
        return $this->db->fetchOne($sql, ['token' => $token]);
    }
    
    /**
     * Reset password
     */
    public function resetPassword($token, $newPassword) {
        $user = $this->verifyResetToken($token);
        
        if ($user) {
            $data = [
                'password' => password_hash($newPassword, PASSWORD_DEFAULT),
                'reset_token' => null,
                'reset_token_expiry' => null
            ];
            
            return $this->db->update('users', $data, 'id = :id', ['id' => $user['id']]);
        }
        
        return false;
    }
    
    /**
     * Verify email
     */
    public function verifyEmail($token) {
        $data = [
            'email_verified' => true,
            'verification_token' => null
        ];
        
        return $this->db->update('users', $data, 'verification_token = :token', ['token' => $token]);
    }
    
    /**
     * Count users by type
     */
    public function countByType($userType) {
        return $this->db->count('users', 'user_type = : user_type', ['user_type' => $userType]);
    }
}
?>