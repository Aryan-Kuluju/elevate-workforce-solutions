<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Application.php';
require_once __DIR__ . '/../../models/Job.php';
require_once __DIR__ . '/../../models/Company.php';
require_once __DIR__ . '/../../helpers/Session.php';
require_once __DIR__ . '/../../helpers/functions.php';

requireRole('company');

$applicationModel = new Application();
$jobModel = new Job();
$companyModel = new Company();

$userId = Session::getUserId();
$company = $companyModel->findByUserId($userId);

$jobId = isset($_GET['job_id']) ? (int)$_GET['job_id'] : 0;

if ($jobId) {
    $job = $jobModel->findById($jobId);
    
    if (!$job || $job['company_id'] != $company['id']) {
        Session::setFlash('error', 'Unauthorized access');
        redirect(APP_URL . '/views/dashboard/company.php');
    }
    
    $applications = $applicationModel->getByJob($jobId);
} else {
    $applications = $applicationModel->getByCompany($company['id']);
}

$pageTitle = 'Applications';
include_once __DIR__ .  '/../layouts/header.php';
include_once __DIR__ .  '/../layouts/navbar.php';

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
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2><i class="fas fa-file-alt"></i> Applications</h2>
            <?php if ($jobId && isset($job)): ?>
                <p class="text-muted mb-0">For:  <?php echo e($job['title']); ?></p>
            <?php endif; ?>
        </div>
        <a href="<?php echo APP_URL; ?>/views/dashboard/company.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
    
    <div class="card shadow">
        <div class="card-body">
            <?php if (empty($applications)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                    <h5 class="text-muted">No applications received yet</h5>
                </div>
            <?php else:  ?>
                <!-- Filter Tabs -->
                <ul class="nav nav-tabs mb-4" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#all">
                            All (<?php echo count($applications); ?>)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#pending">
                            Pending (<?php echo count(array_filter($applications, fn($a) => $a['status'] === 'pending')); ?>)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#shortlisted">
                            Shortlisted (<?php echo count(array_filter($applications, fn($a) => $a['status'] === 'shortlisted')); ?>)
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#interview">
                            Interview (<?php echo count(array_filter($applications, fn($a) => $a['status'] === 'interview')); ?>)
                        </a>
                    </li>
                </ul>
                
                <div class="tab-content">
                    <!-- All Applications -->
                    <div class="tab-pane fade show active" id="all">
                        <?php echo renderApplicationsTable($applications); ?>
                    </div>
                    
                    <!-- Pending Applications -->
                    <div class="tab-pane fade" id="pending">
                        <?php 
                        $pendingApps = array_filter($applications, fn($a) => $a['status'] === 'pending');
                        echo renderApplicationsTable($pendingApps); 
                        ?>
                    </div>
                    
                    <!-- Shortlisted Applications -->
                    <div class="tab-pane fade" id="shortlisted">
                        <?php 
                        $shortlistedApps = array_filter($applications, fn($a) => $a['status'] === 'shortlisted');
                        echo renderApplicationsTable($shortlistedApps); 
                        ?>
                    </div>
                    
                    <!-- Interview Applications -->
                    <div class="tab-pane fade" id="interview">
                        <?php 
                        $interviewApps = array_filter($applications, fn($a) => $a['status'] === 'interview');
                        echo renderApplicationsTable($interviewApps); 
                        ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Application Detail Modal -->
<div class="modal fade" id="applicationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Application Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="applicationModalBody">
                <!-- Content loaded via JavaScript -->
            </div>
        </div>
    </div>
</div>

<?php
function renderApplicationsTable($applications) {
    if (empty($applications)) {
        return '<p class="text-muted text-center py-3">No applications found</p>';
    }
    
    ob_start();
    ?>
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
                <?php foreach ($applications as $application): ?>
                    <tr>
                        <td>
                            <strong><?php echo e($application['full_name']); ?></strong><br>
                            <small class="text-muted">
                                <i class="fas fa-envelope"></i> <?php echo e($application['email']); ?><br>
                                <?php if ($application['phone']): ?>
                                    <i class="fas fa-phone"></i> <?php echo e($application['phone']); ?>
                                <?php endif; ?>
                            </small>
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
                            <div class="btn-group" role="group">
                                <?php if ($application['resume_path']): ?>
                                    <a href="<?php echo APP_URL; ?>/public/uploads/resumes/<?php echo e($application['resume_path']); ?>" 
                                       target="_blank" class="btn btn-sm btn-outline-primary" title="View Resume">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                <?php endif; ?>
                                
                                <button type="button" class="btn btn-sm btn-outline-info" 
                                        onclick="viewApplication(<?php echo $application['id']; ?>)" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                            data-bs-toggle="dropdown">
                                        <i class="fas fa-cog"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $application['id']; ?>, 'reviewed')">
                                            <i class="fas fa-eye text-info"></i> Mark as Reviewed
                                        </a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $application['id']; ?>, 'shortlisted')">
                                            <i class="fas fa-star text-primary"></i> Shortlist
                                        </a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $application['id']; ?>, 'interview')">
                                            <i class="fas fa-calendar text-success"></i> Schedule Interview
                                        </a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $application['id']; ?>, 'accepted')">
                                            <i class="fas fa-check text-success"></i> Accept
                                        </a></li>
                                        <li><a class="dropdown-item" href="#" onclick="updateStatus(<?php echo $application['id']; ?>, 'rejected')">
                                            <i class="fas fa-times text-danger"></i> Reject
                                        </a></li>
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
    return ob_get_clean();
}
?>

<<script>
function updateStatus(applicationId, status) {
    if (!confirm('Update status to ' + status + '?')) return;

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '<?php echo APP_URL; ?>/controllers/ApplicationController.php?action=update-status';

    const fields = {
        application_id: applicationId,
        status: status,
        notes: 'Status updated to ' + status
    };

    for (const name in fields) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = fields[name];
        form.appendChild(input);
    }

    document.body.appendChild(form);
    form.submit();
}
</script>


<?php include_once __DIR__ .  '/../layouts/footer.php'; ?>