<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Job.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../helpers/Session.php';
require_once __DIR__ . '/../helpers/functions.php';

Session:: start();

$jobModel = new Job();
$categoryModel = new Category();

$recentJobs = $jobModel->getRecent(6);
$categories = $categoryModel->getActive();

$pageTitle = 'Home';
include_once __DIR__ . '/layouts/header.php';
include_once __DIR__ . '/layouts/navbar.php';
?>

<!-- Hero Section -->
<div class="bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="display-4 fw-bold mb-4">Find Your Dream Job Today</h1>
                <p class="lead mb-4">Connect with top employers and discover opportunities that match your skills and ambitions. </p>
                <a href="<?php echo APP_URL; ?>/views/jobs/index.php" class="btn btn-light btn-lg">
                    <i class="fas fa-search"></i> Browse Jobs
                </a>
            </div>
            <div class="col-md-6">
                <img src="<?php echo APP_URL; ?>/public/images/hero. svg" alt="Hero" class="img-fluid" 
                     onerror="this.style.display='none'">
            </div>
        </div>
    </div>
</div>

<!-- Search Section -->
<div class="container my-5">
    <div class="card shadow">
        <div class="card-body p-4">
            <form action="<?php echo APP_URL; ?>/views/jobs/index.php" method="GET">
                <div class="row g-3">
                    <div class="col-md-5">
                        <input type="text" class="form-control form-control-lg" name="search" 
                               placeholder="Job title, keywords, or company">
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control form-control-lg" name="location" 
                               placeholder="City, state, or zip code">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-search"></i> Search Jobs
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Categories Section -->
<div class="container my-5">
    <h2 class="text-center mb-4">Popular Categories</h2>
    <div class="row g-4">
        <?php foreach (array_slice($categories, 0, 8) as $category): ?>
            <div class="col-md-3 col-sm-6">
                <a href="<?php echo APP_URL; ?>/views/jobs/index.php?category=<?php echo $category['id']; ?>" 
                   class="text-decoration-none">
                    <div class="card h-100 text-center hover-shadow">
                        <div class="card-body">
                            <i class="fas <?php echo e($category['icon']); ?> fa-3x text-primary mb-3"></i>
                            <h5 class="card-title"><?php echo e($category['name']); ?></h5>
                            <p class="text-muted"><?php echo $category['job_count']; ?> Jobs</p>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Recent Jobs Section -->
<div class="container my-5">
    <h2 class="text-center mb-4">Recent Job Openings</h2>
    <div class="row g-4">
        <?php foreach ($recentJobs as $job): ?>
            <div class="col-md-6">
                <div class="card h-100 hover-shadow">
                    <div class="card-body">
                        <div class="d-flex align-items-start">
                            <div class="flex-shrink-0">
                                <?php if ($job['company_logo']): ?>
                                    <img src="<?php echo APP_URL; ?>/public/uploads/logos/<?php echo e($job['company_logo']); ?>" 
                                         alt="Company Logo" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-secondary rounded d-flex align-items-center justify-content-center" 
                                         style="width: 60px; height: 60px;">
                                        <i class="fas fa-building text-white fa-2x"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="card-title mb-1">
                                    <a href="<?php echo APP_URL; ?>/views/jobs/detail.php?id=<?php echo $job['id']; ?>" 
                                       class="text-decoration-none text-dark">
                                        <?php echo e($job['title']); ?>
                                    </a>
                                </h5>
                                <p class="text-muted mb-2">
                                    <i class="fas fa-building"></i> <?php echo e($job['company_name']); ?>
                                </p>
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    <span class="badge bg-primary"><?php echo e(ucfirst($job['job_type'])); ?></span>
                                    <span class="badge bg-secondary"><?php echo e(ucfirst($job['experience_level'])); ?></span>
                                    <?php if ($job['is_remote']): ?>
                                        <span class="badge bg-success">Remote</span>
                                    <?php endif; ?>
                                </div>
                                <p class="text-muted mb-0">
                                    <i class="fas fa-map-marker-alt"></i> <?php echo e($job['location']); ?>
                                    <span class="ms-3"><i class="far fa-clock"></i> <?php echo timeAgo($job['created_at']); ?></span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="text-center mt-4">
        <a href="<?php echo APP_URL; ?>/views/jobs/index.php" class="btn btn-primary btn-lg">
            View All Jobs <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>

<!-- Features Section -->
<div class="bg-light py-5">
    <div class="container">
        <h2 class="text-center mb-5">Why Choose Us?</h2>
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-briefcase fa-4x text-primary"></i>
                </div>
                <h4>Thousands of Jobs</h4>
                <p class="text-muted">Access a wide range of job opportunities from top companies across various industries.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-user-check fa-4x text-primary"></i>
                </div>
                <h4>Easy Application</h4>
                <p class="text-muted">Apply to multiple jobs with just a few clicks using your profile and saved resume.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-shield-alt fa-4x text-primary"></i>
                </div>
                <h4>Verified Employers</h4>
                <p class="text-muted">All companies are verified to ensure you're applying to legitimate opportunities.</p>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/layouts/footer.php'; ?>