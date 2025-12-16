<?php
require_once __DIR__ . '/../../../config/config.php';
require_once __DIR__ .  '/../../../config/database.php';
require_once __DIR__ . '/../../../models/User.php';
require_once __DIR__ . '/../../../helpers/Session.php';
require_once __DIR__ . '/../../../helpers/functions.php';

requireRole('admin');

$userModel = new User();
$users = $userModel->getAll();

$pageTitle = 'Manage Users';
include_once __DIR__ . '/../../layouts/header.php';
include_once __DIR__ . '/../../layouts/navbar.php';

$success = Session::getFlash('success');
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
        <h2><i class="fas fa-users"></i> Manage Users</h2>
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
                            <th>Name</th>
                            <th>Email</th>
                            <th>Username</th>
                            <th>User Type</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo e($user['full_name']); ?></td>
                                <td><?php echo e($user['email']); ?></td>
                                <td><?php echo e($user['username']); ?></td>
                                <td>
                                    <?php
                                    $typeColors = [
                                        'admin' => 'danger',
                                        'company' => 'primary',
                                        'jobseeker' => 'info'
                                    ];
                                    $typeColor = $typeColors[$user['user_type']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $typeColor; ?>">
                                        <?php echo e(ucfirst($user['user_type'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $statusColors = [
                                        'active' => 'success',
                                        'inactive' => 'secondary',
                                        'suspended' => 'danger'
                                    ];
                                    $statusColor = $statusColors[$user['status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $statusColor; ?>">
                                        <?php echo e(ucfirst($user['status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo formatDate($user['created_at']); ?></td>
                                <td>
                                    <?php if ($user['user_type'] !== 'admin'): ?>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                                    data-bs-toggle="dropdown">
                                                Actions
                                            </button>
                                            <ul class="dropdown-menu">
                                                <?php if ($user['status'] === 'active'): ?>
                                                    <li><a class="dropdown-item" href="#" 
                                                           onclick="updateUserStatus(<?php echo $user['id']; ?>, 'suspended')">
                                                        <i class="fas fa-ban text-warning"></i> Suspend
                                                    </a></li>
                                                <?php else: ?>
                                                    <li><a class="dropdown-item" href="#" 
                                                           onclick="updateUserStatus(<?php echo $user['id']; ?>, 'active')">
                                                        <i class="fas fa-check text-success"></i> Activate
                                                    </a></li>
                                                <?php endif; ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" href="#" 
                                                       onclick="deleteUser(<?php echo $user['id']; ?>)">
                                                    <i class="fas fa-trash text-danger"></i> Delete
                                                </a></li>
                                            </ul>
                                        </div>
                                    <?php endif; ?>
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
function updateUserStatus(userId, status) {
    if (confirm('Are you sure you want to change this user\'s status to ' + status + '?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?php echo APP_URL; ?>/controllers/AdminController.php?action=update-user-status';
        
        const userIdInput = document.createElement('input');
        userIdInput. type = 'hidden';
        userIdInput.name = 'user_id';
        userIdInput.value = userId;
        
        const statusInput = document. createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = status;
        
        form.appendChild(userIdInput);
        form.appendChild(statusInput);
        
        document.body. appendChild(form);
        form.submit();
    }
}

function deleteUser(userId) {
    if (confirm('Are you sure you want to delete this user?  This action cannot be undone.')) {
        const form = document. createElement('form');
        form.method = 'POST';
        form.action = '<?php echo APP_URL; ?>/controllers/AdminController.php?action=delete-user';
        
        const userIdInput = document.createElement('input');
        userIdInput. type = 'hidden';
        userIdInput.name = 'user_id';
        userIdInput.value = userId;
        
        form.appendChild(userIdInput);
        
        document. body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include_once __DIR__ . '/../../layouts/footer.php'; ?>