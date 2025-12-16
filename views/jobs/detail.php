<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Job.php';
require_once __DIR__ . '/../../models/Application.php';
require_once __DIR__ . '/../../helpers/Session.php';
require_once __DIR__ . '/../../helpers/functions.php';

Session::start();

$jobModel = new Job();
$applicationModel = new Application();

$jobId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$job = $jobModel->findById($jobId);

if (!$job) {
    Session::setFlash('error', 'Job not found');
    redirect(APP_URL . '/views/jobs/index.php');
}

// Increment view count
$jobModel->incrementViews($jobId);

// Check if user already applied
$hasApplied = false;
if (Session::isLoggedIn() && Session::getUserType() === 'jobseeker') {
    $hasApplied = $applicationModel->hasApplied($jobId, Session::getUserId());
}

$pageTitle = $job['title'];
include_once __DIR__ .  '/../layouts/header.php';
include_once __DIR__ .  '/../layouts/navbar.php';

$success = Session::getFlash('success');
$errors = Session::getFlash('errors', []);
?>

<div class="container my-5">
    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e($success); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <!-- Job Details -->
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-start mb-4">
                        <div class="flex-shrink-0">
                            <?php if ($job['company_logo']): ?>
                                <img src="<?php echo APP_URL; ?>/public/uploads/logos/<?php echo e($job['company_logo']); ?>" 
                                     alt="Company Logo" class="rounded" style="width: 100px; height: 100px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-secondary rounded d-flex align-items-center justify-content-center" 
                                     style="width: 100px; height: 100px;">
                                    <i class="fas fa-building text-white fa-3x"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="flex-grow-1 ms-4">
                            <h2 class="mb-2"><?php echo e($job['title']); ?></h2>
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-building"></i> <?php echo e($job['company_name']); ?>
                            </h5>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-primary"><?php echo e(ucfirst($job['job_type'])); ?></span>
                                <span class="badge bg-secondary"><?php echo e(ucfirst($job['experience_level'])); ?></span>
                                <span class="badge bg-info"><?php echo e($job['category_name']); ?></span>
                                <?php if ($job['is_remote']): ?>
                                    <span class="badge bg-success">Remote</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Job Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <i class="fas fa-map-marker-alt text-primary"></i>
                                <strong>Location:</strong> <?php echo e($job['location']); ?>
                            </p>
                            <p class="mb-2">
                                <i class="fas fa-briefcase text-primary"></i>
                                <strong>Job Type:</strong> <?php echo e(ucfirst($job['job_type'])); ?>
                            </p>
                            <p class="mb-2">
                                <i class="fas fa-layer-group text-primary"></i>
                                <strong>Category:</strong> <?php echo e($job['category_name']); ?>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <?php if ($job['salary_min'] && $job['salary_max']): ?>
                                <p class="mb-2">
                                    <i class="fas fa-dollar-sign text-primary"></i>
                                    <strong>Salary:</strong> 
                                    <?php echo formatCurrency($job['salary_min']); ?> - <?php echo formatCurrency($job['salary_max']); ?>
                                </p>
                            <?php endif; ?>
                            <p class="mb-2">
                                <i class="fas fa-users text-primary"></i>
                                <strong>Experience:</strong> <?php echo e(ucfirst($job['experience_level'])); ?>
                            </p>
                            <p class="mb-2">
                                <i class="far fa-clock text-primary"></i>
                                <strong>Posted:</strong> <?php echo timeAgo($job['created_at']); ?>
                            </p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Job Description -->
                    <div class="mb-4">
                        <h4 class="mb-3">Job Description</h4>
                        <div><?php echo nl2br(e($job['description'])); ?></div>
                    </div>
                    
                    <?php if ($job['responsibilities']): ?>
                        <div class="mb-4">
                            <h4 class="mb-3">Responsibilities</h4>
                            <div><?php echo nl2br(e($job['responsibilities'])); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($job['requirements']): ?>
                        <div class="mb-4">
                            <h4 class="mb-3">Requirements</h4>
                            <div><?php echo nl2br(e($job['requirements'])); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($job['skills_required']): ?>
                        <div class="mb-4">
                            <h4 class="mb-3">Required Skills</h4>
                            <div><?php echo nl2br(e($job['skills_required'])); ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($job['benefits']): ?>
                        <div class="mb-4">
                            <h4 class="mb-3">Benefits</h4>
                            <div><?php echo nl2br(e($job['benefits'])); ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Application Sidebar -->
        <div class="col-md-4">
            <div class="card shadow-sm sticky-top" style="top: 20px;">
                <div class="card-body">
                    <?php if (! Session::isLoggedIn()): ?>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i> Please login to apply for this job. 
                        </div>
                        <a href="<?php echo APP_URL; ?>/views/auth/login.php" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-sign-in-alt"></i> Login to Apply
                        </a>
                        <a href="<?php echo APP_URL; ?>/views/auth/register.php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    <?php elseif (Session::getUserType() !== 'jobseeker'): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> Only job seekers can apply for jobs.
                        </div>
                    <?php elseif ($hasApplied): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> You have already applied for this job. 
                        </div>
                        <a href="<?php echo APP_URL; ?>/views/dashboard/jobseeker. php" class="btn btn-outline-primary w-100">
                            <i class="fas fa-tachometer-alt"></i> View Applications
                        </a>
                    <?php else: ?>
                        <h5 class="mb-3">Apply for this Job</h5>
                        <form action="<?php echo APP_URL; ?>/controllers/ApplicationController.php? action=apply" 
                              method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                            
                            <div class="mb-3">
                                <label for="resume" class="form-label">Upload Resume *</label>
                                <input type="file" class="form-control" id="resume" name="resume" 
                                       accept=".pdf,.doc,.docx" required>
                                <small class="text-muted">PDF, DOC, DOCX (Max 5MB)</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="cover_letter" class="form-label">Cover Letter</label>
                                <textarea class="form-control" id="cover_letter" name="cover_letter" 
                                          rows="5" placeholder="Tell us why you're a great fit for this role..."></textarea>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane"></i> Submit Application
                            </button>
                        </form>
                    <?php endif; ?>
                    
                    <hr class="my-4">
                    
                    <!-- Job Stats -->
                    <div class="text-center">
                        <p class="text-muted mb-2">
                            <i class="fas fa-eye"></i> <?php echo $job['views']; ?> Views
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-file-alt"></i> <?php echo $job['applications_count']; ?> Applications
                        </p>
                        <?php if ($job['application_deadline']): ?>
                            <p class="text-muted mb-0">
                                <i class="fas fa-calendar-alt"></i> Deadline:  <?php echo formatDate($job['application_deadline']); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ .  '/../layouts/footer.php'; ?>