<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Job.php';
require_once __DIR__ . '/../models/Company.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/functions.php';

/**
 * Job Controller
 */
class JobController
{
    private $jobModel;
    private $companyModel;
    private $categoryModel;

    public function __construct()
    {
        Session::start();
        $this->jobModel = new Job();
        $this->companyModel = new Company();
        $this->categoryModel = new Category();
    }

    /**
     * Create new job
     */
    public function create()
    {
        requireRole('company');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/views/jobs/create.php');
        }

        $userId = Session::getUserId();
        $company = $this->companyModel->findByUserId($userId);

        if (!$company) {
            Session::setFlash('error', 'Please complete your company profile first.');
            redirect(APP_URL . '/views/company/profile.php');
        }

        // Sanitize input
        $data = [
            'title' => sanitize($_POST['title'] ?? ''),
            'category_id' => (int)($_POST['category_id'] ?? 0),
            'description' => sanitize($_POST['description'] ?? ''),
            'requirements' => sanitize($_POST['requirements'] ?? ''),
            'responsibilities' => sanitize($_POST['responsibilities'] ?? ''),
            'job_type' => sanitize($_POST['job_type'] ?? ''),
            'experience_level' => sanitize($_POST['experience_level'] ?? ''),
            'salary_min' => !empty($_POST['salary_min']) ? (float)$_POST['salary_min'] : null,
            'salary_max' => !empty($_POST['salary_max']) ? (float)$_POST['salary_max'] : null,
            'location' => sanitize($_POST['location'] ?? ''),
            'city' => sanitize($_POST['city'] ?? ''),
            'state' => sanitize($_POST['state'] ?? ''),
            'country' => sanitize($_POST['country'] ?? ''),
            'is_remote' => isset($_POST['is_remote']) ? 1 : 0,
            'skills_required' => sanitize($_POST['skills_required'] ?? ''),
            'benefits' => sanitize($_POST['benefits'] ?? ''),
            'application_deadline' => !empty($_POST['application_deadline']) ? $_POST['application_deadline'] : null,
            'status' => sanitize($_POST['status'] ?? 'draft')
        ];

        $errors = [];

        // Validation
        if ($data['title'] === '') {
            $errors[] = 'Job title is required.';
        }

        if ($data['category_id'] === 0) {
            $errors[] = 'Category is required.';
        }

        if ($data['description'] === '') {
            $errors[] = 'Job description is required.';
        }

        if ($data['job_type'] === '') {
            $errors[] = 'Job type is required.';
        }

        if ($data['experience_level'] === '') {
            $errors[] = 'Experience level is required.';
        }

        if (!empty($errors)) {
            Session::setFlash('errors', $errors);
            Session::setFlash('old', $_POST);
            redirect(APP_URL . '/views/jobs/create.php');
        }

        $data['company_id'] = $company['id'];

        if ($this->jobModel->create($data)) {
            Session::setFlash('success', 'Job posted successfully!');
            redirect(APP_URL . '/views/dashboard/company.php');
        }

        Session::setFlash('errors', ['Failed to create job. Please try again.']);
        Session::setFlash('old', $_POST);
        redirect(APP_URL . '/views/jobs/create.php');
    }

    /**
     * Update job
     */
    public function update()
    {
        requireRole('company');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/views/dashboard/company.php');
        }

        $jobId = (int)($_POST['job_id'] ?? 0);
        $userId = Session::getUserId();
        $company = $this->companyModel->findByUserId($userId);

        $job = $this->jobModel->findById($jobId);

        if (!$job || !$company || $job['company_id'] !== $company['id']) {
            Session::setFlash('error', 'Unauthorized access.');
            redirect(APP_URL . '/views/dashboard/company.php');
        }

        $data = [
            'category_id' => (int)($_POST['category_id'] ?? 0),
            'title' => sanitize($_POST['title'] ?? ''),
            'description' => sanitize($_POST['description'] ?? ''),
            'requirements' => sanitize($_POST['requirements'] ?? ''),
            'responsibilities' => sanitize($_POST['responsibilities'] ?? ''),
            'job_type' => sanitize($_POST['job_type'] ?? ''),
            'experience_level' => sanitize($_POST['experience_level'] ?? ''),
            'salary_min' => !empty($_POST['salary_min']) ? (float)$_POST['salary_min'] : null,
            'salary_max' => !empty($_POST['salary_max']) ? (float)$_POST['salary_max'] : null,
            'location' => sanitize($_POST['location'] ?? ''),
            'city' => sanitize($_POST['city'] ?? ''),
            'state' => sanitize($_POST['state'] ?? ''),
            'country' => sanitize($_POST['country'] ?? ''),
            'is_remote' => isset($_POST['is_remote']) ? 1 : 0,
            'skills_required' => sanitize($_POST['skills_required'] ?? ''),
            'benefits' => sanitize($_POST['benefits'] ?? ''),
            'application_deadline' => !empty($_POST['application_deadline']) ? $_POST['application_deadline'] : null,
            'status' => sanitize($_POST['status'] ?? 'draft')
        ];

        if ($data['title'] === '') {
            Session::setFlash('errors', ['Job title is required.']);
            Session::setFlash('old', $_POST);
            redirect(APP_URL . '/views/jobs/edit.php?id=' . $jobId);
        }

        if ($this->jobModel->update($jobId, $data)) {
            Session::setFlash('success', 'Job updated successfully!');
            redirect(APP_URL . '/views/dashboard/company.php');
        }

        Session::setFlash('errors', ['Failed to update job.']);
        redirect(APP_URL . '/views/jobs/edit.php?id=' . $jobId);
    }

    /**
     * Delete job
     */
    public function delete()
    {
        requireRole('company');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL . '/views/dashboard/company.php');
        }

        $jobId = (int)($_POST['job_id'] ?? 0);
        $userId = Session::getUserId();
        $company = $this->companyModel->findByUserId($userId);
        $job = $this->jobModel->findById($jobId);

        if (!$job || !$company || $job['company_id'] !== $company['id']) {
            Session::setFlash('error', 'Unauthorized access.');
            redirect(APP_URL . '/views/dashboard/company.php');
        }

        if ($this->jobModel->delete($jobId)) {
            Session::setFlash('success', 'Job deleted successfully!');
        } else {
            Session::setFlash('error', 'Failed to delete job.');
        }

        redirect(APP_URL . '/views/dashboard/company.php');
    }
}

/**
 * Handle requests
 */
if (isset($_GET['action'])) {
    $controller = new JobController();

    switch ($_GET['action']) {
        case 'create':
            $controller->create();
            break;
        case 'update':
            $controller->update();
            break;
        case 'delete':
            $controller->delete();
            break;
        default:
            redirect(APP_URL);
    }
}
