<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Job.php';
require_once __DIR__ . '/../../models/Category.php';
require_once __DIR__ . '/../../models/Company.php';
require_once __DIR__ . '/../../helpers/Session.php';
require_once __DIR__ . '/../../helpers/functions.php';

requireRole('company');

$jobModel = new Job();
$categoryModel = new Category();
$companyModel = new Company();

$jobId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$job = $jobModel->findById($jobId);

if (!$job) {
    Session::setFlash('error', 'Job not found');
    redirect(APP_URL . '/views/dashboard/company.php');
}

// Verify job belongs to company
$userId = Session::getUserId();
$company = $companyModel->findByUserId($userId);

if (!$company || $job['company_id'] != $company['id']) {
    Session::setFlash('error', 'Unauthorized access');
    redirect(APP_URL . '/views/dashboard/company. php');
}

$categories = $categoryModel->getActive();

$pageTitle = 'Edit Job';
include_once __DIR__ .  '/../layouts/header. php';
include_once __DIR__ . '/../layouts/navbar. php';

$errors = Session:: getFlash('errors', []);
$oldData = Session::getFlash('old', $job);
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="mb-4"><i class="fas fa-edit"></i> Edit Job</h2>
                    
                    <?php if (! empty($errors)): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form action="<?php echo APP_URL; ?>/controllers/JobController. php? action=update" method="POST">
                        <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                        
                        <!-- Basic Information -->
                        <h4 class="mb-3">Basic Information</h4>
                        
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="title" class="form-label">Job Title *</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo e($oldData['title']); ?>" required>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="category_id" class="form-label">Category *</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>" 
                                                <?php echo ($oldData['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                            <?php echo e($category['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Job Description *</label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="5" required><?php echo e($oldData['description']); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="responsibilities" class="form-label">Responsibilities</label>
                            <textarea class="form-control" id="responsibilities" name="responsibilities" 
                                      rows="4"><?php echo e($oldData['responsibilities']); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="requirements" class="form-label">Requirements</label>
                            <textarea class="form-control" id="requirements" name="requirements" 
                                      rows="4"><?php echo e($oldData['requirements']); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="skills_required" class="form-label">Required Skills</label>
                            <textarea class="form-control" id="skills_required" name="skills_required" 
                                      rows="3"><?php echo e($oldData['skills_required']); ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="benefits" class="form-label">Benefits</label>
                            <textarea class="form-control" id="benefits" name="benefits" 
                                      rows="3"><?php echo e($oldData['benefits']); ?></textarea>
                        </div>
                        
                        <hr class="my-4">
                        
                        <!-- Job Details -->
                        <h4 class="mb-3">Job Details</h4>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="job_type" class="form-label">Job Type *</label>
                                <select class="form-select" id="job_type" name="job_type" required>
                                    <option value="full-time" <?php echo ($oldData['job_type'] == 'full-time') ? 'selected' : ''; ?>>Full Time</option>
                                    <option value="part-time" <?php echo ($oldData['job_type'] == 'part-time') ? 'selected' : ''; ?>>Part Time</option>
                                    <option value="contract" <?php echo ($oldData['job_type'] == 'contract') ? 'selected' : ''; ?>>Contract</option>
                                    <option value="freelance" <?php echo ($oldData['job_type'] == 'freelance') ? 'selected' : ''; ?>>Freelance</option>
                                    <option value="internship" <?php echo ($oldData['job_type'] == 'internship') ? 'selected' : ''; ?>>Internship</option>
                                </select>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="experience_level" class="form-label">Experience Level *</label>
                                <select class="form-select" id="experience_level" name="experience_level" required>
                                    <option value="entry" <?php echo ($oldData['experience_level'] == 'entry') ? 'selected' : ''; ?>>Entry Level</option>
                                    <option value="mid" <?php echo ($oldData['experience_level'] == 'mid') ? 'selected' : ''; ?>>Mid Level</option>
                                    <option value="senior" <?php echo ($oldData['experience_level'] == 'senior') ? 'selected' : ''; ?>>Senior</option>
                                    <option value="executive" <?php echo ($oldData['experience_level'] == 'executive') ? 'selected' : ''; ?>>Executive</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="salary_min" class="form-label">Minimum Salary</label>
                                <input type="number" class="form-control" id="salary_min" name="salary_min" 
                                       value="<?php echo e($oldData['salary_min']); ?>" min="0">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="salary_max" class="form-label">Maximum Salary</label>
                                <input type="number" class="form-control" id="salary_max" name="salary_max" 
                                       value="<?php echo e($oldData['salary_max']); ?>" min="0">
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <!-- Location -->
                        <h4 class="mb-3">Location</h4>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="location" name="location" 
                                       value="<?php echo e($oldData['location']); ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control" id="city" name="city" 
                                       value="<?php echo e($oldData['city']); ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="state" class="form-label">State</label>
                                <input type="text" class="form-control" id="state" name="state" 
                                       value="<?php echo e($oldData['state']); ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="country" class="form-label">Country</label>
                                <input type="text" class="form-control" id="country" name="country" 
                                       value="<?php echo e($oldData['country']); ?>">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_remote" name="is_remote" 
                                       <?php echo $oldData['is_remote'] ?  'checked' : ''; ? >>
                                <label class="form-check-label" for="is_remote">
                                    This is a remote position
                                </label>
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <!-- Additional Information -->
                        <h4 class="mb-3">Additional Information</h4>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="application_deadline" class="form-label">Application Deadline</label>
                                <input type="date" class="form-control" id="application_deadline" name="application_deadline" 
                                       value="<?php echo e($oldData['application_deadline']); ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="draft" <?php echo ($oldData['status'] == 'draft') ? 'selected' : ''; ?>>Draft</option>
                                    <option value="active" <?php echo ($oldData['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                                    <option value="closed" <?php echo ($oldData['status'] == 'closed') ? 'selected' : ''; ? >>Closed</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="<?php echo APP_URL; ? >/views/dashboard/company.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>