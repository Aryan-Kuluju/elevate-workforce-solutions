<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Job.php';
require_once __DIR__ . '/../../models/Company.php';
require_once __DIR__ . '/../../models/Application.php';
require_once __DIR__ . '/../../helpers/Session.php';
require_once __DIR__ . '/../../helpers/functions.php';

requireRole('company');

$jobModel = new Job();
$companyModel = new Company();
$applicationModel = new Application();

$userId = Session::getUserId();
$company = $companyModel->findByUserId($userId);

if (!$company) {
    Session::setFlash('error', 'Please complete your company profile first');
    redirect(APP_URL . '/views/company/profile.php');
}

$jobs = $jobModel->getByCompany($company['id']);
$applications = $applicationModel->getByCompany($company['id']);

$totalJobs = count($jobs);
$activeJobs = count(array_filter($jobs, function($job) {
    return $job['status'] === 'active';
}));
$totalApplications = count($applications);

$pageTitle = 'Company Dashboard';
include_once __DIR__ . '/../layouts/header.php';
include_once __DIR__ . '/../layouts/navbar.php';

$success = Session::getFlash('success');
$error = Session::getFlash('error');
?>

<div class="container my-5">
    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e($success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo e($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="row mb-4">
        <div class="col">
            <h2><i class="fas fa-tachometer-alt"></i> Company Dashboard</h2>
            <p class="text-muted">Welcome back, <?php echo e($company['company_name']); ?>!</p>
        </div>
        <div class="col text-end">
            <a href="<?php echo APP_URL; ?>/views/company/profile.php" class="btn btn-outline-primary me-2">
                <i class="fas fa-building"></i> Company Profile
            </a>
            <a href="<?php echo APP_URL; ?>/views/jobs/create.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Post New Job
            </a>
        </div>
    </div>
    
    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Total Jobs</h6>
                            <h2 class="mb-0"><?php echo $totalJobs; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-briefcase fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Active Jobs</h6>
                            <h2 class="mb-0"><?php echo $activeJobs; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-check-circle fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Total Applications</h6>
                            <h2 class="mb-0"><?php echo $totalApplications; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-file-alt fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Jobs Table -->
    <div class="card shadow mb-4">
        <div class="card-header bg-white">
            <h4 class="mb-0"><i class="fas fa-briefcase"></i> My Job Posts</h4>
        </div>
        <div class="card-body">
            <?php if (empty($jobs)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-briefcase fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No jobs posted yet</h5>
                    <p class="text-muted">Start by posting your first job</p>
                    <a href="<?php echo APP_URL; ?>/views/jobs/create.php" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Post a Job
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Job Title</th>
                                <th>Category</th>
                                <th>Applications</th>
                                <th>Views</th>
                                <th>Posted Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jobs as $job): ?>
                                <tr>
                                    <td>
                                        <a href="<?php echo APP_URL; ?>/views/jobs/detail.php?id=<?php echo $job['id']; ?>">
                                            <?php echo e($job['title']); ?>
                                        </a>
                                        <br>
                                        <small class="text-muted">
                                            <span class="badge bg-secondary"><?php echo e(ucfirst($job['job_type'])); ?></span>
                                            <?php if ($job['is_remote']): ?>
                                                <span class="badge bg-success">Remote</span>
                                            <?php endif; ?>
                                        </small>
                                    </td>
                                    <td><?php echo e($job['category_name']); ?></td>
                                    <td>
                                        <?php
                                        $jobApplications = array_filter($applications, function($app) use ($job) {
                                            return $app['job_id'] == $job['id'];
                                        });
                                        ?>
                                        <span class="badge bg-info"><?php echo count($jobApplications); ?></span>
                                    </td>
                                    <td><?php echo $job['views']; ?></td>
                                    <td><?php echo formatDate($job['created_at']); ?></td>
                                    <td>
                                        <?php
                                        $statusColors = [
                                            'draft' => 'secondary',
                                            'active' => 'success',
                                            'closed' => 'danger',
                                            'expired' => 'warning'
                                        ];
                                        $statusColor = $statusColors[$job['status']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?php echo $statusColor; ?>">
                                            <?php echo e(ucfirst($job['status'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?php echo APP_URL; ?>/views/jobs/edit.php?id=<?php echo $job['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?php echo APP_URL; ?>/views/applications/view.php?job_id=<?php echo $job['id']; ?>" 
                                           class="btn btn-sm btn-outline-info" title="View Applications">
                                            <i class="fas fa-file-alt"></i>
                                        </a>
                                        <form action="<?php echo APP_URL; ?>/controllers/JobController.php?action=delete" 
                                              method="POST" class="d-inline" 
                                              onsubmit="return confirm('Are you sure you want to delete this job?');">
                                            <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Recent Applications -->
    <div class="card shadow">
        <div class="card-header bg-white">
            <h4 class="mb-0"><i class="fas fa-file-alt"></i> Recent Applications</h4>
        </div>
        <div class="card-body">
            <?php if (empty($applications)): ?>
                <p class="text-muted text-center py-3">No applications received yet</p>
            <?php else:  ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Applicant</th>
                                <th>Job</th>
                                <th>Applied Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_slice($applications, 0, 10) as $application): ?>
                                <tr>
                                    <td>
                                        <?php echo e($application['full_name']); ?>
                                        <br>
                                        <small class="text-muted"><?php echo e($application['email']); ?></small>
                                    </td>
                                    <td><?php echo e($application['job_title']); ?></td>
                                    <td><?php echo formatDate($application['applied_at']); ?></td>
                                    <td>
                                        <?php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'reviewed' => 'info',
                                            'shortlisted' => 'primary',
                                            'interview' => 'success',
                                            'rejected' => 'danger',
                                            'accepted' => 'success'
                                        ];
                                        $statusColor = $statusColors[$application['status']] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?php echo $statusColor; ?>">
                                            <?php echo e(ucfirst($application['status'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($application['resume_path']): ?>
                                            <a href="<?php echo APP_URL; ?>/public/uploads/resumes/<?php echo e($application['resume_path']); ?>" 
                                               target="_blank" class="btn btn-sm btn-outline-primary" title="View Resume">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>