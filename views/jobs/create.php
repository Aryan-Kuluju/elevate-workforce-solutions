<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Category.php';
require_once __DIR__ . '/../../helpers/Session.php';
require_once __DIR__ . '/../../helpers/functions.php';

requireRole('company');

$categoryModel = new Category();
$categories = $categoryModel->getActive();

$pageTitle = 'Post a Job';

include_once __DIR__ . '/../layouts/header.php';
include_once __DIR__ . '/../layouts/navbar.php';

$errors  = Session::getFlash('errors', []);
$oldData = Session::getFlash('old', []);
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="mb-4"><i class="fas fa-plus-circle"></i> Post a New Job</h2>

                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger alert-dismissible fade show">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= e($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- ❗ FIXED ACTION URL -->
                    <form action="<?= APP_URL; ?>/controllers/JobController.php?action=create" method="POST">

                        <!-- Basic Information -->
                        <h4 class="mb-3">Basic Information</h4>

                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="title" class="form-label">Job Title *</label>
                                <input type="text" class="form-control" id="title" name="title"
                                       value="<?= e($oldData['title'] ?? ''); ?>" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="category_id" class="form-label">Category *</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category['id']; ?>"
                                            <?= (isset($oldData['category_id']) && (int)$oldData['category_id'] === (int)$category['id']) ? 'selected' : ''; ?>>
                                            <?= e($category['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Job Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="5" required><?= e($oldData['description'] ?? ''); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="responsibilities" class="form-label">Responsibilities</label>
                            <textarea class="form-control" id="responsibilities" name="responsibilities" rows="4"><?= e($oldData['responsibilities'] ?? ''); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="requirements" class="form-label">Requirements</label>
                            <textarea class="form-control" id="requirements" name="requirements" rows="4"><?= e($oldData['requirements'] ?? ''); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="skills_required" class="form-label">Required Skills</label>
                            <textarea class="form-control" id="skills_required" name="skills_required" rows="3"><?= e($oldData['skills_required'] ?? ''); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="benefits" class="form-label">Benefits</label>
                            <textarea class="form-control" id="benefits" name="benefits" rows="3"><?= e($oldData['benefits'] ?? ''); ?></textarea>
                        </div>

                        <hr class="my-4">

                        <!-- Job Details -->
                        <h4 class="mb-3">Job Details</h4>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="job_type" class="form-label">Job Type *</label>
                                <select class="form-select" id="job_type" name="job_type" required>
                                    <option value="">Select Type</option>
                                    <?php
                                    $types = ['full-time','part-time','contract','freelance','internship'];
                                    foreach ($types as $type):
                                    ?>
                                        <option value="<?= $type; ?>" <?= (($oldData['job_type'] ?? '') === $type) ? 'selected' : ''; ?>>
                                            <?= ucfirst(str_replace('-', ' ', $type)); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="experience_level" class="form-label">Experience Level *</label>
                                <select class="form-select" id="experience_level" name="experience_level" required>
                                    <?php
                                    $levels = ['entry','mid','senior','executive'];
                                    foreach ($levels as $level):
                                    ?>
                                        <option value="<?= $level; ?>" <?= (($oldData['experience_level'] ?? '') === $level) ? 'selected' : ''; ?>>
                                            <?= ucfirst($level); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="salary_min" class="form-label">Minimum Salary</label>
                                <input type="number" class="form-control" id="salary_min" name="salary_min"
                                       value="<?= e($oldData['salary_min'] ?? ''); ?>" min="0">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="salary_max" class="form-label">Maximum Salary</label>
                                <input type="number" class="form-control" id="salary_max" name="salary_max"
                                       value="<?= e($oldData['salary_max'] ?? ''); ?>" min="0">
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Location -->
                        <h4 class="mb-3">Location</h4>

                        <?php
                        $fields = ['location','city','state','country'];
                        foreach ($fields as $field):
                        ?>
                            <div class="mb-3">
                                <label for="<?= $field; ?>" class="form-label"><?= ucfirst($field); ?></label>
                                <input type="text" class="form-control" id="<?= $field; ?>" name="<?= $field; ?>"
                                       value="<?= e($oldData[$field] ?? ''); ?>">
                            </div>
                        <?php endforeach; ?>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="is_remote" name="is_remote"
                                   <?= !empty($oldData['is_remote']) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_remote">
                                This is a remote position
                            </label>
                        </div>

                        <hr class="my-4">

                        <!-- Additional -->
                        <h4 class="mb-3">Additional Information</h4>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="application_deadline" class="form-label">Application Deadline</label>
                                <input type="date" class="form-control" id="application_deadline" name="application_deadline"
                                       value="<?= e($oldData['application_deadline'] ?? ''); ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="draft" <?= (($oldData['status'] ?? '') === 'draft') ? 'selected' : ''; ?>>Draft</option>
                                    <option value="active" <?= (($oldData['status'] ?? 'active') === 'active') ? 'selected' : ''; ?>>Active</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="<?= APP_URL; ?>/views/dashboard/company.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check"></i> Post Job
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>
