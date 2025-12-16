<?php
require_once __DIR__ . '/../../config/config.php';

$pageTitle = 'Under Maintenance';
include_once __DIR__ . '/../layouts/header.php';
include_once __DIR__ . '/../layouts/navbar.php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="error-template">
                <i class="fas fa-tools fa-5x text-warning mb-4"></i>
                <h2 class="mb-4">We'll be back soon!</h2>
                <p class="text-muted mb-4">
                    Sorry for the inconvenience. We're performing some maintenance at the moment. 
                    We'll be back up shortly! 
                </p>
                <p class="text-muted">
                    <i class="far fa-clock"></i> Expected downtime: 1-2 hours
                </p>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>