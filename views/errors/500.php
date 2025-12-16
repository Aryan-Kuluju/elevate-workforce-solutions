<?php
require_once __DIR__ . '/../../config/config.php';

$pageTitle = '500 - Internal Server Error';
include_once __DIR__ . '/../layouts/header. php';
include_once __DIR__ . '/../layouts/navbar. php';
?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div class="error-template">
                <h1 class="display-1 text-danger">500</h1>
                <h2 class="mb-4">Internal Server Error</h2>
                <p class="text-muted mb-4">
                    Sorry, something went wrong on our end. 
                    We're working to fix the problem. Please try again later.
                </p>
                <div class="error-actions">
                    <a href="<?php echo APP_URL; ?>/index.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-home"></i> Go to Homepage
                    </a>
                    <a href="javascript:history.back()" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-arrow-left"></i> Go Back
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once __DIR__ . '/../layouts/footer.php'; ?>