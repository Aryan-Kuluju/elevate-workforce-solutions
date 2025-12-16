<?php
require_once __DIR__ .  '/../config/config.php';
require_once __DIR__ .  '/../config/database.php';
require_once __DIR__ .  '/../models/User.php';
require_once __DIR__ .  '/../models/Application.php';
require_once __DIR__ . '/../models/Job.php';
require_once __DIR__ . '/../models/Company.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/functions.php';

/**
 * Dashboard Controller
 */
class DashboardController {
    private $userModel;
    private $applicationModel;
    private $jobModel;
    private $companyModel;
    
    public function __construct() {
        Session::start();
        $this->userModel = new User();
        $this->applicationModel = new Application();
        $this->jobModel = new Job();
        $this->companyModel = new Company();
    }
    
    /**
     * Get jobseeker dashboard data
     */
    public function getJobseekerData() {
        requireRole('jobseeker');
        
        $userId = Session::getUserId();
        
        $data = [];
        $data['total_applications'] = $this->applicationModel->count(['user_id' => $userId]);
        $data['pending_applications'] = $this->applicationModel->count([
            'user_id' => $userId,
            'status' => 'pending'
        ]);
        $data['recent_applications'] = $this->applicationModel->getByUser($userId);
        
        return $data;
    }
    
    /**
     * Get company dashboard data
     */
    public function getCompanyData() {
        requireRole('company');
        
        $userId = Session::getUserId();
        $company = $this->companyModel->findByUserId($userId);
        
        if (!$company) {
            return null;
        }
        
        $data = [];
        $data['company'] = $company;
        $data['total_jobs'] = $this->jobModel->count(['company_id' => $company['id']]);
        $data['active_jobs'] = $this->jobModel->getByCompany($company['id'], 'active');
        $data['total_applications'] = $this->applicationModel->count();
        $data['recent_applications'] = $this->applicationModel->getByCompany($company['id']);
        
        return $data;
    }
}
?>