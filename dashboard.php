<?php
require_once 'includes/db.php';
checkLogin();

// Fetch summary data
$stmt = $pdo->query("SELECT COUNT(*) as total_employees FROM employees");
$total_employees = $stmt->fetch()['total_employees'];

$stmt = $pdo->query("SELECT COUNT(*) as total_criteria FROM criteria");
$total_criteria = $stmt->fetch()['total_criteria'];

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<div class="row mb-5">
    <div class="col-12 mb-4">
        <h2 class="fw-bold">Welcome back, Admin!</h2>
        <p class="text-muted">Here's a quick overview of the performance evaluation status.</p>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm p-3">
            <div class="card-body d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3 me-3">
                    <i class="fas fa-users-cog fa-2x"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold"><?= $total_employees ?></h3>
                    <p class="text-muted mb-0">Total Employees</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm p-3">
            <div class="card-body d-flex align-items-center">
                <div class="bg-info bg-opacity-10 text-info p-3 rounded-3 me-3">
                    <i class="fas fa-tasks fa-2x"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold"><?= $total_criteria ?></h3>
                    <p class="text-muted mb-0">Active Criteria</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm p-3">
            <div class="card-body d-flex align-items-center">
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-3 me-3">
                    <i class="fas fa-check-circle fa-2x"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">Live</h3>
                    <p class="text-muted mb-0">System Status</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="employees.php" class="btn btn-outline-primary w-100 p-3 text-start">
                            <i class="fas fa-plus-circle me-2"></i> Manage Employee Data
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="criteria.php" class="btn btn-outline-info w-100 p-3 text-start">
                            <i class="fas fa-sliders-h me-2"></i> Configure Weight Criteria
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="scores.php" class="btn btn-outline-secondary w-100 p-3 text-start">
                            <i class="fas fa-pen-alt me-2"></i> Input Assessment Scores
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="calculate.php" class="btn btn-primary w-100 p-3 text-start text-white">
                            <i class="fas fa-play-circle me-2"></i> Run SAW Calculation
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold">System Info</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        Method <span class="badge bg-secondary">Simple Additive Weighting</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        Version <span class="badge bg-light text-dark border">v1.2</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        Server Time <span class="text-muted"><?= date('H:i:s') ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
