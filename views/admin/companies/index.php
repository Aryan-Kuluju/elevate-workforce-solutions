<?php
require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ .  '/../../../config/database.php';
require_once __DIR__ . '/../../../models/Company.php';
require_once __DIR__ . '/../../../helpers/Session.php';
require_once __DIR__ . '/../../../helpers/functions.php';

requireRole('admin');

$companyModel = new Company();
$companies = $companyModel->getAll();

$pageTitle = 'Manage Companies';
include_once __DIR__ . '/../../layouts/header.php';
include_once __DIR__ . '/../../layouts/navbar.php';

$success = Session:: getFlash('success');
$error = Session::getFlash('error');
?>

<div class="container-fluid my-5">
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
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-building"></i> Manage Companies</h2>
        <a href="<?php echo APP_URL; ?>/views/admin/dashboard.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
    
    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Logo</th>
                            <th>Company Name</th>
                            <th>Industry</th>
                            <th>Size</th>
                            <th>Contact</th>
                            <th>Verification Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($companies as $company): ?>
                            <tr>
                                <td><?php echo $company['id']; ?></td>
                                <td>
                                    <?php if ($company['company_logo']): ?>
                                        <img src="<?php echo APP_URL; ?>/public/uploads/logos/<?php echo e($company['company_logo']); ?>" 
                                             alt="Logo" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center" 
                                             style="width: 40px; height: 40px;">
                                            <i class="fas fa-building text-white"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo e($company['company_name']); ?></strong>
                                    <?php if ($company['website']): ?>
                                        <br><small><a href="<?php echo e($company['website']); ?>" target="_blank" class="text-muted">
                                            <i class="fas fa-external-link-alt"></i> Website
                                        </a></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($company['industry']); ?></td>
                                <td><?php echo e($company['company_size']); ?></td>
                                <td>
                                    <small>
                                        <?php echo e($company['email']); ?><br>
                                        <?php if ($company['phone']): ?>
                                            <?php echo e($company['phone']); ?>
                                        <?php endif; ?>
                                    </small>
                                </td>
                                <td>
                                    <?php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'verified' => 'success',
                                        'rejected' => 'danger'
                                    ];
                                    $statusColor = $statusColors[$company['verification_status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $statusColor; ?>">
                                        <?php echo e(ucfirst($company['verification_status'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                                data-bs-toggle="dropdown">
                                            Actions
                                        </button>
                                        <ul class="dropdown-menu">
                                            <?php if ($company['verification_status'] !== 'verified'): ?>
                                                <li><a class="dropdown-item" href="#" 
                                                       onclick="updateVerification(<?php echo $company['id']; ?>, 'verified')">
                                                    <i class="fas fa-check text-success"></i> Verify
                                                </a></li>
                                            <?php endif; ?>
                                            <?php if ($company['verification_status'] !== 'rejected'): ?>
                                                <li><a class="dropdown-item" href="#" 
                                                       onclick="updateVerification(<?php echo $company['id']; ?>, 'rejected')">
                                                    <i class="fas fa-times text-danger"></i> Reject
                                                </a></li>
                                            <?php endif; ?>
                                            <?php if ($company['verification_status'] !== 'pending'): ?>
                                                <li><a class="dropdown-item" href="#" 
                                                       onclick="updateVerification(<?php echo $company['id']; ?>, 'pending')">
                                                    <i class="fas fa-clock text-warning"></i> Set Pending
                                                </a></li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function updateVerification(companyId, status) {
    if (confirm('Are you sure you want to change the verification status to ' + status + '?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo APP_URL; ?>/controllers/AdminController.php?action=update-company-verification';
        
        const companyIdInput = document.createElement('input');
        companyIdInput.type = 'hidden';
        companyIdInput.name = 'company_id';
        companyIdInput.value = companyId;
        
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'verification_status';
        statusInput.value = status;
        
        form.appendChild(companyIdInput);
        form.appendChild(statusInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include_once __DIR__ . '/../../layouts/footer.php'; ?>