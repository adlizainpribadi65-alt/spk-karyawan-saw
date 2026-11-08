<!-- Sidebar -->
<nav id="sidebar" class="bg-dark text-white shadow-sm h-100">
    <div class="sidebar-header">
        <h4 class="mb-0 text-primary">DSS SAW</h4>
    </div>
    <ul class="list-unstyled components">
        <li class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
            <a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
        </li>
        <li class="<?= basename($_SERVER['PHP_SELF']) == 'employees.php' ? 'active' : '' ?>">
            <a href="employees.php"><i class="fas fa-users"></i> Employees</a>
        </li>
        <li class="<?= basename($_SERVER['PHP_SELF']) == 'criteria.php' ? 'active' : '' ?>">
            <a href="criteria.php"><i class="fas fa-list-alt"></i> Criteria</a>
        </li>
        <li class="<?= basename($_SERVER['PHP_SELF']) == 'scores.php' ? 'active' : '' ?>">
            <a href="scores.php"><i class="fas fa-edit"></i> Score Input</a>
        </li>
        <li class="<?= basename($_SERVER['PHP_SELF']) == 'calculate.php' ? 'active' : '' ?>">
            <a href="calculate.php"><i class="fas fa-calculator"></i> Calculation</a>
        </li>
        <li class="<?= basename($_SERVER['PHP_SELF']) == 'ranking.php' ? 'active' : '' ?>">
            <a href="ranking.php"><i class="fas fa-trophy"></i> Results</a>
        </li>
        <li class="<?= basename($_SERVER['PHP_SELF']) == 'report.php' ? 'active' : '' ?>">
            <a href="report.php"><i class="fas fa-file-pdf"></i> Reports</a>
        </li>
        <li class="mt-5">
            <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </li>
    </ul>
</nav>

<!-- Page Content -->
<div id="content" class="w-100">
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-0 shadow-sm rounded-3">
        <div class="container-fluid">
            <button type="button" id="sidebarCollapse" class="btn btn-outline-primary btn-sm rounded-circle me-3">
                <i class="fas fa-bars"></i>
            </button>
            <span class="navbar-brand mb-0 h5 fw-bold text-dark">Employee Assessment System</span>
            <div class="ms-auto d-flex align-items-center">
                <span class="me-3 text-muted small"><i class="fas fa-user-circle me-1"></i> Admin</span>
            </div>
        </div>
    </nav>
