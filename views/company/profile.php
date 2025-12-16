<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Company.php';
require_once __DIR__ . '/../../helpers/Session.php';
require_once __DIR__ . '/../../helpers/functions.php';

requireRole('company');

$companyModel = new Company();
$userId = Session::getUserId();
$company = $companyModel->findByUserId($userId);

$pageTitle = 'Company Profile';
include_once __DIR__ .  '/../layouts/header.php';
include_once __DIR__ .  '/../layouts/navbar.php';

$success = Session::getFlash('success');
$errors = Session::getFlash('errors', []);
$oldData = Session::getFlash('old', $company ??  []);
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="mb-4"><i class="fas fa-building"></i> Company Profile</h2>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?php echo e($success); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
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
                    
                    <?php if ($company && $company['verification_status'] === 'pending'): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-clock"></i> Your company profile is pending verification. 
                        </div>
                    <?php elseif ($company && $company['verification_status'] === 'verified'): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> Your company profile is verified.
                        </div>
                    <?php endif; ?>
                    
                    <form action="<?php echo APP_URL; ?>/controllers/CompanyController.php?action=update-profile" 
                          method="POST" enctype="multipart/form-data">
                        
                        <!-- Company Logo -->
                        <div class="text-center mb-4">
                            <?php if ($company && $company['company_logo']): ?>
                                <img src="<?php echo APP_URL; ?>/public/uploads/logos/<?php echo e($company['company_logo']); ?>" 
                                     alt="Company Logo" class="rounded mb-3" style="max-width: 200px; max-height: 200px;">
                            <?php else: ?>
                                <div class="bg-secondary rounded d-inline-flex align-items-center justify-content-center mb-3" 
                                     style="width: 150px; height: 150px;">
                                    <i class="fas fa-building text-white fa-4x"></i>
                                </div>
                            <?php endif; ?>
                            <div>
                                <label for="company_logo" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-upload"></i> Upload Logo
                                </label>
                                <input type="file" class="d-none" id="company_logo" name="company_logo" 
                                       accept=".jpg,.jpeg,.png,.gif">
                                <small class="d-block text-muted mt-2">JPG, PNG, GIF (Max 2MB)</small>
                            </div>
                        </div>
                        
                        <!-- Basic Information -->
                        <h4 class="mb-3">Basic Information</h4>
                        
                        <div class="mb-3">
                            <label for="company_name" class="form-label">Company Name *</label>
                            <input type="text" class="form-control" id="company_name" name="company_name" 
                                   value="<?php echo e($oldData['company_name'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="company_description" class="form-label">Company Description</label>
                            <textarea class="form-control" id="company_description" name="company_description" 
                                      rows="5"><?php echo e($oldData['company_description'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="industry" class="form-label">Industry</label>
                                <input type="text" class="form-control" id="industry" name="industry" 
                                       value="<?php echo e($oldData['industry'] ?? ''); ?>" 
                                       placeholder="e. g., Technology, Healthcare">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="company_size" class="form-label">Company Size</label>
                                <select class="form-select" id="company_size" name="company_size">
                                    <option value="">Select Size</option>
                                    <option value="1-10" <?php echo (isset($oldData['company_size']) && $oldData['company_size'] == '1-10') ? 'selected' : ''; ?>>1-10 employees</option>
                                    <option value="11-50" <?php echo (isset($oldData['company_size']) && $oldData['company_size'] == '11-50') ? 'selected' : ''; ?>>11-50 employees</option>
                                    <option value="51-200" <?php echo (isset($oldData['company_size']) && $oldData['company_size'] == '51-200') ? 'selected' : ''; ?>>51-200 employees</option>
                                    <option value="201-500" <?php echo (isset($oldData['company_size']) && $oldData['company_size'] == '201-500') ? 'selected' : ''; ?>>201-500 employees</option>
                                    <option value="501-1000" <?php echo (isset($oldData['company_size']) && $oldData['company_size'] == '501-1000') ? 'selected' : ''; ?>>501-1000 employees</option>
                                    <option value="1000+" <?php echo (isset($oldData['company_size']) && $oldData['company_size'] == '1000+') ? 'selected' : ''; ?>>1000+ employees</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="website" class="form-label">Website</label>
                                <input type="url" class="form-control" id="website" name="website" 
                                       value="<?php echo e($oldData['website'] ?? ''); ?>" 
                                       placeholder="https://example.com">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="founded_year" class="form-label">Founded Year</label>
                                <input type="number" class="form-control" id="founded_year" name="founded_year" 
                                       value="<?php echo e($oldData['founded_year'] ?? ''); ?>" 
                                       min="1800" max="<?php echo date('Y'); ?>">
                            </div>
                        </div>
                        
                        <hr class="my-4">
                        
                        <!-- Location -->
                        <h4 class="mb-3">Location</h4>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" class="form-control" id="address" name="address" 
                                   value="<?php echo e($oldData['address'] ?? ''); ?>">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control" id="city" name="city" 
                                       value="<?php echo e($oldData['city'] ??  ''); ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="state" class="form-label">State/Province</label>
                                <input type="text" class="form-control" id="state" name="state" 
                                       value="<?php echo e($oldData['state'] ?? ''); ?>">
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="country" class="form-label">Country</label>
                                <input type="text" class="form-control" id="country" name="country" 
                                       value="<?php echo e($oldData['country'] ?? ''); ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="postal_code" class="form-label">Postal Code</label>
                                <input type="text" class="form-control" id="postal_code" name="postal_code" 
                                       value="<?php echo e($oldData['postal_code'] ??  ''); ?>">
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="<?php echo APP_URL; ?>/views/dashboard/company.php" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Profile
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>