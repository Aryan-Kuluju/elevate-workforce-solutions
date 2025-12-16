<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Application.php';
require_once __DIR__ . '/../../helpers/Session.php';
require_once __DIR__ . '/../../helpers/functions.php';

requireRole('jobseeker');

$applicationModel = new Application();
$userId = Session::getUserId();

$applications = $applicationModel->getByUser($userId);
$totalApplications = count($applications);
$pendingApplications = count(array_filter($applications, function($app) {
    return $app['status'] === 'pending';
}));

$pageTitle = 'Job Seeker Dashboard';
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
            <h2><i class="fas fa-tachometer-alt"></i> Dashboard</h2>
            <p class="text-muted">Welcome back, <?php echo e(Session:: get('full_name')); ?>!</p>
        </div>
        <div class="col text-end">
            <a href="<?php echo APP_URL; ?>/views/jobs/index.php" class="btn btn-primary">
                <i class="fas fa-search"></i> Find Jobs
            </a>
        </div>
    </div>
    
    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-primary text-white shadow">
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
        
        <div class="col-md-6">
            <div class="card bg-warning text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Pending Applications</h6>
                            <h2 class="mb-0"><?php echo $pendingApplications; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-clock fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- My Applications -->
    <div class="card shadow">
        <div class="card-header bg-white">
            <h4 class="mb-0"><i class="fas fa-list"></i> My Applications</h4>
        </div>
        <div class="card-body">
            <?php if (empty($applications)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No applications yet</h5>
                    <p class="text-muted">Start applying for jobs to see your applications here</p>
                    <a href="<?php echo APP_URL; ?>/views/jobs/index.php" class="btn btn-primary">
                        <i class="fas fa-search"></i> Browse Jobs
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Job Title</th>
                                <th>Company</th>
                                <th>Applied Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applications as $application): ?>
                                <tr>
                                    <td>
                                        <a href="<?php echo APP_URL; ?>/views/jobs/detail.php?id=<?php echo $application['job_id']; ?>">
                                            <?php echo e($application['job_title']); ?>
                                        </a>
                                        <br>
                                        <small class="text-muted">
                                            <span class="badge bg-secondary"><?php echo e(ucfirst($application['job_type'])); ?></span>
                                        </small>
                                    </td>
                                    <td>
                                        <?php if ($application['company_logo']): ?>
                                            <img src="<?php echo APP_URL; ?>/public/uploads/logos/<?php echo e($application['company_logo']); ?>" 
                                                 alt="Logo" class="rounded me-2" style="width: 30px; height: 30px; object-fit: cover;">
                                        <?php endif; ?>
                                        <?php echo e($application['company_name']); ?>
                                    </td>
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
                                        
                                        <?php if ($application['status'] === 'pending'): ?>
                                            <form action="<?php echo APP_URL; ?>/controllers/ApplicationController.php? action=withdraw" 
                                                  method="POST" class="d-inline" 
                                                  onsubmit="return confirm('Are you sure you want to withdraw this application?');">
                                                <input type="hidden" name="application_id" value="<?php echo $application['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Withdraw Application">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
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