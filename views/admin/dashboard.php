<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Admin.php';
require_once __DIR__ . '/../../helpers/Session.php';
require_once __DIR__ . '/../../helpers/functions.php';

requireRole('admin');

$adminModel = new Admin();
$stats = $adminModel->getDashboardStats();
$recentUsers = $adminModel->getRecentUsers(5);
$recentApplications = $adminModel->getRecentApplications(5);

$pageTitle = 'Admin Dashboard';
include_once __DIR__ . '/../layouts/header.php';
include_once __DIR__ . '/../layouts/navbar.php';
?>

<div class="container-fluid my-5">
    <h2 class="mb-4"><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h2>
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Total Users</h6>
                            <h2 class="mb-0"><?php echo $stats['total_users']; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-users fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Total Jobs</h6>
                            <h2 class="mb-0"><?php echo $stats['total_jobs']; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-briefcase fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Total Companies</h6>
                            <h2 class="mb-0"><?php echo $stats['total_companies']; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-building fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-warning text-white shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Applications</h6>
                            <h2 class="mb-0"><?php echo $stats['total_applications']; ?></h2>
                        </div>
                        <div>
                            <i class="fas fa-file-alt fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Additional Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Job Seekers</h6>
                    <h4><?php echo $stats['total_jobseekers']; ?></h4>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Active Jobs</h6>
                    <h4><?php echo $stats['active_jobs']; ?></h4>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Pending Verifications</h6>
                    <h4><?php echo $stats['pending_verifications']; ?></h4>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted mb-1">Categories</h6>
                    <h4><?php echo $stats['total_categories']; ?></h4>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col">
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?php echo APP_URL; ?>/views/admin/users/index.php" class="btn btn-primary">
                            <i class="fas fa-users"></i> Manage Users
                        </a>
                        <a href="<?php echo APP_URL; ?>/views/admin/companies/index.php" class="btn btn-info">
                            <i class="fas fa-building"></i> Manage Companies
                        </a>
                        <a href="<?php echo APP_URL; ?>/views/admin/categories/index.php" class="btn btn-success">
                            <i class="fas fa-tags"></i> Manage Categories
                        </a>
                        <a href="<?php echo APP_URL; ?>/views/jobs/index.php" class="btn btn-secondary">
                            <i class="fas fa-briefcase"></i> View All Jobs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Recent Users -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-user-plus"></i> Recent Users</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Type</th>
                                    <th>Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentUsers as $user): ?>
                                    <tr>
                                        <td><?php echo e($user['full_name']); ?></td>
                                        <td><?php echo e($user['email']); ?></td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?php echo e(ucfirst($user['user_type'])); ?>
                                            </span>
                                        </td>
                                        <td><?php echo formatDate($user['created_at']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Applications -->
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fas fa-file-alt"></i> Recent Applications</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Applicant</th>
                                    <th>Job</th>
                                    <th>Company</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentApplications as $application): ?>
                                    <tr>
                                        <td><?php echo e($application['full_name']); ?></td>
                                        <td><?php echo e(truncate($application['job_title'], 30)); ?></td>
                                        <td><?php echo e($application['company_name']); ?></td>
                                        <td><?php echo formatDate($application['applied_at']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>