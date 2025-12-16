<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Application.php';
require_once __DIR__ . '/../models/Job.php';
require_once __DIR__ . '/../models/Company.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/functions.php';

class ApplicationController
{
    private $applicationModel;
    private $jobModel;

    public function __construct()
    {
        Session::start();
        $this->applicationModel = new Application();
        $this->jobModel = new Job();
    }

    /**
     * Apply for a job
     */
    public function apply()
    {
        requireRole('jobseeker');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL);
        }

        $jobId  = (int)($_POST['job_id'] ?? 0);
        $userId = Session::getUserId();
        $coverLetter = sanitize($_POST['cover_letter'] ?? '');

        $errors = [];

        $job = $this->jobModel->findById($jobId);
        if (!$job || $job['status'] !== 'active') {
            $errors[] = 'Job is no longer available.';
        }

        if ($this->applicationModel->hasApplied($jobId, $userId)) {
            $errors[] = 'You have already applied for this job.';
        }

        if (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Resume is required.';
        }

        if (!empty($errors)) {
            Session::setFlash('errors', $errors);
            redirect(APP_URL . '/views/jobs/detail.php?id=' . $jobId);
        }

        $upload = uploadFile(
            $_FILES['resume'],
            RESUME_UPLOAD_PATH,
            ALLOWED_RESUME_TYPES,
            MAX_RESUME_SIZE
        );

        if (!$upload['success']) {
            Session::setFlash('errors', [$upload['message']]);
            redirect(APP_URL . '/views/jobs/detail.php?id=' . $jobId);
        }

        if ($this->applicationModel->create([
            'job_id' => $jobId,
            'user_id' => $userId,
            'cover_letter' => $coverLetter,
            'resume_path' => $upload['filename']
        ])) {
            Database::getInstance()->query(
                "UPDATE jobs SET applications_count = applications_count + 1 WHERE id = :id",
                ['id' => $jobId]
            );

            Session::setFlash('success', 'Application submitted successfully!');
        } else {
            Session::setFlash('errors', ['Failed to submit application.']);
        }

        redirect(APP_URL . '/views/jobs/detail.php?id=' . $jobId);
    }

    /**
     * Update application status (Company)
     */
    public function updateStatus()
    {
        requireRole('company');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL);
        }

        $applicationId = (int)($_POST['application_id'] ?? 0);
        $status = sanitize($_POST['status'] ?? '');
        $notes  = sanitize($_POST['notes'] ?? '');

        $application = $this->applicationModel->findById($applicationId);
        if (!$application) {
            Session::setFlash('error', 'Application not found.');
            redirect(APP_URL . '/views/dashboard/company.php');
        }

        $company = (new Company())->findByUserId(Session::getUserId());
        if (!$company || $application['company_id'] !== $company['id']) {
            Session::setFlash('error', 'Unauthorized access.');
            redirect(APP_URL . '/views/dashboard/company.php');
        }

        $this->applicationModel->updateStatus($applicationId, $status, $notes);
        Session::setFlash('success', 'Application status updated.');

        redirect(APP_URL . '/views/applications/view.php?job_id=' . $application['job_id']);
    }

    /**
     * Withdraw application
     */
    public function withdraw()
    {
        requireRole('jobseeker');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(APP_URL);
        }

        $applicationId = (int)($_POST['application_id'] ?? 0);
        $userId = Session::getUserId();

        $application = $this->applicationModel->findById($applicationId);
        if (!$application || $application['user_id'] !== $userId) {
            Session::setFlash('error', 'Unauthorized access.');
            redirect(APP_URL . '/views/dashboard/jobseeker.php');
        }

        $this->applicationModel->delete($applicationId);
        Database::getInstance()->query(
            "UPDATE jobs SET applications_count = applications_count - 1 WHERE id = :id",
            ['id' => $application['job_id']]
        );

        Session::setFlash('success', 'Application withdrawn successfully.');
        redirect(APP_URL . '/views/dashboard/jobseeker.php');
    }
}

/**
 * Router
 */
if (isset($_GET['action'])) {
    $controller = new ApplicationController();

    match ($_GET['action']) {
        'apply' => $controller->apply(),
        'update-status' => $controller->updateStatus(),
        'withdraw' => $controller->withdraw(),
        default => redirect(APP_URL),
    };
}
