<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Job.php';
require_once __DIR__ . '/../../models/Category.php';
require_once __DIR__ . '/../../helpers/Session.php';
require_once __DIR__ . '/../../helpers/functions.php';

Session:: start();

$jobModel = new Job();
$categoryModel = new Category();

// Get filters from query string
$filters = [];
if (! empty($_GET['search'])) {
    $filters['search'] = sanitize($_GET['search']);
}
if (!empty($_GET['location'])) {
    $filters['location'] = sanitize($_GET['location']);
}
if (!empty($_GET['category'])) {
    $filters['category_id'] = (int)$_GET['category'];
}
if (!empty($_GET['job_type'])) {
    $filters['job_type'] = sanitize($_GET['job_type']);
}
if (!empty($_GET['experience_level'])) {
    $filters['experience_level'] = sanitize($_GET['experience_level']);
}
if (isset($_GET['remote'])) {
    $filters['is_remote'] = 1;
}

$jobs = $jobModel->getAll($filters);
$categories = $categoryModel->getActive();

$pageTitle = 'Find Jobs';
include_once __DIR__ . '/../layouts/header.php';
include_once __DIR__ . '/../layouts/navbar.php';
?>

<div class="container my-5">
    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-md-3">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-filter"></i> Filters</h5>
                </div>
                <div class="card-body">
                    <form action="" method="GET">
                        <!-- Search -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Keywords</label>
                            <input type="text" class="form-control" name="search" 
                                   value="<?php echo e($_GET['search'] ?? ''); ?>" 
                                   placeholder="Job title or keyword">
                        </div>
                        
                        <!-- Location -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Location</label>
                            <input type="text" class="form-control" name="location" 
                                   value="<?php echo e($_GET['location'] ?? ''); ?>" 
                                   placeholder="City or state">
                        </div>
                        
                        <!-- Category -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Category</label>
                            <select class="form-select" name="category">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                            <?php echo (isset($_GET['category']) && $_GET['category'] == $category['id']) ? 'selected' : ''; ?>>
                                        <?php echo e($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <!-- Job Type -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Job Type</label>
                            <select class="form-select" name="job_type">
                                <option value="">All Types</option>
                                <option value="full-time" <?php echo (isset($_GET['job_type']) && $_GET['job_type'] == 'full-time') ? 'selected' : ''; ?>>Full Time</option>
                                <option value="part-time" <?php echo (isset($_GET['job_type']) && $_GET['job_type'] == 'part-time') ? 'selected' : ''; ?>>Part Time</option>
                                <option value="contract" <?php echo (isset($_GET['job_type']) && $_GET['job_type'] == 'contract') ? 'selected' : ''; ?>>Contract</option>
                                <option value="freelance" <?php echo (isset($_GET['job_type']) && $_GET['job_type'] == 'freelance') ? 'selected' : ''; ?>>Freelance</option>
                                <option value="internship" <?php echo (isset($_GET['job_type']) && $_GET['job_type'] == 'internship') ? 'selected' : ''; ?>>Internship</option>
                            </select>
                        </div>
                        
                        <!-- Experience Level -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Experience Level</label>
                            <select class="form-select" name="experience_level">
                                <option value="">All Levels</option>
                                <option value="entry" <?php echo (isset($_GET['experience_level']) && $_GET['experience_level'] == 'entry') ? 'selected' : ''; ?>>Entry Level</option>
                                <option value="mid" <?php echo (isset($_GET['experience_level']) && $_GET['experience_level'] == 'mid') ? 'selected' : ''; ?>>Mid Level</option>
                                <option value="senior" <?php echo (isset($_GET['experience_level']) && $_GET['experience_level'] == 'senior') ? 'selected' : ''; ?>>Senior</option>
                                <option value="executive" <?php echo (isset($_GET['experience_level']) && $_GET['experience_level'] == 'executive') ? 'selected' : ''; ?>>Executive</option>
                            </select>
                        </div>
                        
                        <!-- Remote -->
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remote" id="remote" 
                                       <?php echo isset($_GET['remote']) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="remote">
                                    Remote Only
                                </label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-search"></i> Apply Filters
                        </button>
                        <a href="<?php echo APP_URL; ?>/views/jobs/index.php" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-redo"></i> Clear Filters
                        </a>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Jobs List -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3><?php echo count($jobs); ?> Jobs Found</h3>
            </div>
            
            <?php if (empty($jobs)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> No jobs found matching your criteria.  Try adjusting your filters.
                </div>
            <?php else: ?>
                <?php foreach ($jobs as $job): ?>
                    <div class="card mb-3 hover-shadow">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-2 text-center">
                                    <?php if ($job['company_logo']): ?>
                                        <img src="<?php echo APP_URL; ?>/public/uploads/logos/<?php echo e($job['company_logo']); ?>" 
                                             alt="Company Logo" class="img-fluid rounded" style="max-width: 80px;">
                                    <?php else: ?>
                                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center mx-auto" 
                                             style="width: 80px; height: 80px;">
                                            <i class="fas fa-building text-white fa-2x"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-7">
                                    <h5 class="card-title mb-2">
                                        <a href="<?php echo APP_URL; ?>/views/jobs/detail.php?id=<?php echo $job['id']; ?>" 
                                           class="text-decoration-none text-dark">
                                            <?php echo e($job['title']); ?>
                                        </a>
                                    </h5>
                                    <p class="text-muted mb-2">
                                        <i class="fas fa-building"></i> <?php echo e($job['company_name']); ?>
                                    </p>
                                    <p class="mb-2">
                                        <i class="fas fa-map-marker-alt text-muted"></i> <?php echo e($job['location']); ?>
                                        <?php if ($job['salary_min'] && $job['salary_max']): ?>
                                            <span class="ms-3">
                                                <i class="fas fa-dollar-sign text-muted"></i> 
                                                <?php echo formatCurrency($job['salary_min']); ?> - <?php echo formatCurrency($job['salary_max']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <span class="badge bg-primary"><?php echo e(ucfirst($job['job_type'])); ?></span>
                                        <span class="badge bg-secondary"><?php echo e(ucfirst($job['experience_level'])); ?></span>
                                        <span class="badge bg-info"><?php echo e($job['category_name']); ?></span>
                                        <?php if ($job['is_remote']): ?>
                                            <span class="badge bg-success">Remote</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="col-md-3 text-end">
                                    <p class="text-muted small mb-2">
                                        <i class="far fa-clock"></i> <?php echo timeAgo($job['created_at']); ?>
                                    </p>
                                    <a href="<?php echo APP_URL; ?>/views/jobs/detail.php?id=<?php echo $job['id']; ?>" 
                                       class="btn btn-primary w-100">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>