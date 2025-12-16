<?php
require_once __DIR__ .  '/../config/config.php';
require_once __DIR__ .  '/../config/database.php';
require_once __DIR__ .  '/../models/Company.php';
require_once __DIR__ .  '/../helpers/Session.php';
require_once __DIR__ .  '/../helpers/functions.php';

/**
 * Company Controller
 */
class CompanyController {
    private $companyModel;
    
    public function __construct() {
        Session::start();
        $this->companyModel = new Company();
    }
    
    /**
     * Update company profile
     */
    public function updateProfile() {
        requireRole('company');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = Session::getUserId();
            $company = $this->companyModel->findByUserId($userId);
            
            $companyName = sanitize($_POST['company_name']);
            $companyDescription = sanitize($_POST['company_description']);
            $industry = sanitize($_POST['industry']);
            $companySize = sanitize($_POST['company_size']);
            $website = sanitize($_POST['website']);
            $address = sanitize($_POST['address']);
            $city = sanitize($_POST['city']);
            $state = sanitize($_POST['state']);
            $country = sanitize($_POST['country']);
            $postalCode = sanitize($_POST['postal_code']);
            $foundedYear = ! empty($_POST['founded_year']) ? (int)$_POST['founded_year'] : null;
            
            $errors = [];
            
            // Validation
            if (empty($companyName)) {
                $errors[] = 'Company name is required';
            }
            
            // Handle logo upload
            $logoFile = null;
            if (isset($_FILES['company_logo']) && $_FILES['company_logo']['error'] === UPLOAD_ERR_OK) {
                $uploadResult = uploadFile(
                    $_FILES['company_logo'],
                    LOGO_UPLOAD_PATH,
                    ALLOWED_IMAGE_TYPES,
                    MAX_LOGO_SIZE
                );
                
                if ($uploadResult['success']) {
                    $logoFile = $uploadResult['filename'];
                } else {
                    $errors[] = $uploadResult['message'];
                }
            }
            
            if (empty($errors)) {
                $companyData = [
                    'company_name' => $companyName,
                    'company_description' => $companyDescription,
                    'industry' => $industry,
                    'company_size' => $companySize,
                    'website' => $website,
                    'address' => $address,
                    'city' => $city,
                    'state' => $state,
                    'country' => $country,
                    'postal_code' => $postalCode,
                    'founded_year' => $foundedYear
                ];
                
                if ($logoFile) {
                    $companyData['company_logo'] = $logoFile;
                }
                
                if ($company) {
                    // Update existing company
                    if ($this->companyModel->update($company['id'], $companyData)) {
                        Session:: setFlash('success', 'Company profile updated successfully!');
                    } else {
                        $errors[] = 'Failed to update profile.  Please try again.';
                    }
                } else {
                    // Create new company profile
                    $companyData['user_id'] = $userId;
                    if ($this->companyModel->create($companyData)) {
                        Session::setFlash('success', 'Company profile created successfully! ');
                    } else {
                        $errors[] = 'Failed to create profile. Please try again.';
                    }
                }
                
                if (empty($errors)) {
                    redirect(APP_URL . '/views/company/profile.php');
                }
            }
            
            Session::setFlash('errors', $errors);
            Session::setFlash('old', $_POST);
        }
    }
}

// Handle requests
if (isset($_GET['action'])) {
    $controller = new CompanyController();
    $action = $_GET['action'];
    
    switch ($action) {
        case 'update-profile':
            $controller->updateProfile();
            break;
    }
}
?>