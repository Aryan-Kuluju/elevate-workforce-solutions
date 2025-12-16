<?php
require_once __DIR__ . '/../../helpers/Session.php';
Session::start();
$isLoggedIn = Session::isLoggedIn();
$userType = Session::getUserType();
$username = Session::getUsername();
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="<?php echo APP_URL; ?>/index.php">
            <i class="fas fa-briefcase"></i> <?php echo APP_NAME; ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo APP_URL; ?>/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo APP_URL; ?>/views/jobs/index.php">Find Jobs</a>
                </li>
                <?php if ($isLoggedIn && $userType === 'company'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo APP_URL; ?>/views/jobs/create.php">Post a Job</a>
                </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <?php if ($isLoggedIn): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> <?php echo e($username); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if ($userType === 'admin'): ?>
                                <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/views/admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                            <?php elseif ($userType === 'company'): ?>
                                <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/views/dashboard/company.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                                <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/views/company/profile.php"><i class="fas fa-building"></i> Company Profile</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/views/dashboard/jobseeker.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/controllers/AuthController.php?action=logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo APP_URL; ?>/views/auth/login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-light text-primary ms-2" href="<?php echo APP_URL; ?>/views/auth/register.php">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>