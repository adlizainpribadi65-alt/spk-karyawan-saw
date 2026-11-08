<?php
require_once 'includes/db.php';
checkLogin();

// Handle Actions
$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $name = $_POST['name'];
        $position = $_POST['position'];
        $department = $_POST['department'];
        $stmt = $pdo->prepare("INSERT INTO employees (name, position, department) VALUES (?, ?, ?)");
        $stmt->execute([$name, $position, $department]);
        $message = "Employee added successfully!";
    } elseif (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM employees WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Employee deleted successfully!";
    }
}

// Fetch Employees
$stmt = $pdo->query("SELECT * FROM employees ORDER BY created_at DESC");
$employees = $stmt->fetchAll();

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="fas fa-users-cog me-2 text-primary"></i> Employee Data</h3>
    <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
        <i class="fas fa-plus me-2"></i> Add Employee
    </button>
</div>

<?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
        <i class="fas fa-check-circle me-2"></i> <?= $message ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Name</th>
                        <th>Position</th>
                        <th>Department</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($employees)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No employee records found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($employees as $index => $emp): ?>
                            <tr>
                                <td class="ps-4"><?= $index + 1 ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($emp['name']) ?></td>
                                <td><?= htmlspecialchars($emp['position']) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($emp['department']) ?></span></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-info me-1"><i class="fas fa-edit"></i></button>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Delete this employee?')">
                                        <input type="hidden" name="id" value="<?= $emp['id'] ?>">
                                        <button type="submit" name="delete" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Employee Modal -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title fw-bold">New Employee</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">FULL NAME</label>
                        <input type="text" name="name" class="form-control" required placeholder="John Doe">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">POSITION</label>
                        <input type="text" name="position" class="form-control" required placeholder="Senior Developer">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">DEPARTMENT</label>
                        <input type="text" name="department" class="form-control" required placeholder="IT Department">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light" data-bs-toggle="modal">Cancel</button>
                    <button type="submit" name="add" class="btn btn-primary px-4">Save Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
