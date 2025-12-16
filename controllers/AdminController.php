<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Company.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/functions.php';

/**
 * Admin Controller
 */
class AdminController {
    private $userModel;
    private $companyModel;
    private $categoryModel;
    
    public function __construct() {
        Session::start();
        $this->userModel = new User();
        $this->companyModel = new Company();
        $this->categoryModel = new Category();
    }
    
    /**
     * Create category
     */
    public function createCategory() {
        requireRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = sanitize($_POST['name']);
            $description = sanitize($_POST['description']);
            $icon = sanitize($_POST['icon']);
            $status = sanitize($_POST['status']);
            
            $errors = [];
            
            if (empty($name)) {
                $errors[] = 'Category name is required';
            }
            
            if (empty($errors)) {
                $categoryData = [
                    'name' => $name,
                    'description' => $description,
                    'icon' => $icon,
                    'status' => $status
                ];
                
                $categoryId = $this->categoryModel->create($categoryData);
                
                if ($categoryId) {
                    Session::setFlash('success', 'Category created successfully!');
                    redirect(APP_URL . '/views/admin/categories/index.php');
                } else {
                    $errors[] = 'Failed to create category. Please try again.';
                }
            }
            
            Session:: setFlash('errors', $errors);
            Session::setFlash('old', $_POST);
        }
    }
    
    /**
     * Update category
     */
    public function updateCategory() {
        requireRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $categoryId = (int)$_POST['category_id'];
            $name = sanitize($_POST['name']);
            $description = sanitize($_POST['description']);
            $icon = sanitize($_POST['icon']);
            $status = sanitize($_POST['status']);
            
            $errors = [];
            
            if (empty($name)) {
                $errors[] = 'Category name is required';
            }
            
            if (empty($errors)) {
                $categoryData = [
                    'name' => $name,
                    'description' => $description,
                    'icon' => $icon,
                    'status' => $status
                ];
                
                if ($this->categoryModel->update($categoryId, $categoryData)) {
                    Session::setFlash('success', 'Category updated successfully!');
                } else {
                    $errors[] = 'Failed to update category. Please try again.';
                }
            }
            
            if (!empty($errors)) {
                Session::setFlash('errors', $errors);
            }
            
            redirect(APP_URL . '/views/admin/categories/index.php');
        }
    }
    
    /**
     * Delete category
     */
    public function deleteCategory() {
        requireRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $categoryId = (int)$_POST['category_id'];
            
            if ($this->categoryModel->delete($categoryId)) {
                Session::setFlash('success', 'Category deleted successfully!');
            } else {
                Session::setFlash('error', 'Failed to delete category.  It may have associated jobs.');
            }
            
            redirect(APP_URL . '/views/admin/categories/index.php');
        }
    }
    
    /**
     * Update user status
     */
    public function updateUserStatus() {
        requireRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = (int)$_POST['user_id'];
            $status = sanitize($_POST['status']);
            
            if ($this->userModel->update($userId, ['status' => $status])) {
                Session::setFlash('success', 'User status updated successfully!');
            } else {
                Session::setFlash('error', 'Failed to update user status');
            }
            
            redirect(APP_URL . '/views/admin/users/index.php');
        }
    }
    
    /**
     * Update company verification status
     */
    public function updateCompanyVerification() {
        requireRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $companyId = (int)$_POST['company_id'];
            $status = sanitize($_POST['verification_status']);
            
            if ($this->companyModel->updateVerificationStatus($companyId, $status)) {
                Session:: setFlash('success', 'Company verification status updated successfully!');
            } else {
                Session:: setFlash('error', 'Failed to update verification status');
            }
            
            redirect(APP_URL . '/views/admin/companies/index.php');
        }
    }
    
    /**
     * Delete user
     */
    public function deleteUser() {
        requireRole('admin');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = (int)$_POST['user_id'];
            
            // Prevent deleting own account
            if ($userId == Session::getUserId()) {
                Session::setFlash('error', 'You cannot delete your own account');
                redirect(APP_URL . '/views/admin/users/index.php');
            }
            
            if ($this->userModel->delete($userId)) {
                Session:: setFlash('success', 'User deleted successfully!');
            } else {
                Session::setFlash('error', 'Failed to delete user');
            }
            
            redirect(APP_URL .  '/views/admin/users/index.php');
        }
    }
}

// Handle requests
if (isset($_GET['action'])) {
    $controller = new AdminController();
    $action = $_GET['action'];
    
    switch ($action) {
        case 'create-category':
            $controller->createCategory();
            break;
        case 'update-category':
            $controller->updateCategory();
            break;
        case 'delete-category':
            $controller->deleteCategory();
            break;
        case 'update-user-status':
            $controller->updateUserStatus();
            break;
        case 'update-company-verification':
            $controller->updateCompanyVerification();
            break;
        case 'delete-user':
            $controller->deleteUser();
            break;
    }
}
?>