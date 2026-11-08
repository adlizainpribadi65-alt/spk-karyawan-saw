<?php
require_once 'includes/db.php';
checkLogin();

// Handle Actions
$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $name = $_POST['name'];
        $weight = $_POST['weight'];
        $type = $_POST['type'];
        $stmt = $pdo->prepare("INSERT INTO criteria (name, weight, type) VALUES (?, ?, ?)");
        $stmt->execute([$name, $weight, $type]);
        $message = "Criterion added successfully!";
    } elseif (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM criteria WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Criterion deleted successfully!";
    }
}

// Fetch Criteria
$stmt = $pdo->query("SELECT * FROM criteria ORDER BY id ASC");
$criteria = $stmt->fetchAll();

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold"><i class="fas fa-list-check me-2 text-primary"></i> Decision Criteria</h3>
    <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addCriterionModal">
        <i class="fas fa-plus me-2"></i> Add Criterion
    </button>
</div>

<?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
        <i class="fas fa-check-circle me-2"></i> <?= $message ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Criterion Name</th>
                        <th>Weight</th>
                        <th>Type</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($criteria)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No criteria found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($criteria as $index => $crit): ?>
                            <tr>
                                <td class="ps-4"><?= $index + 1 ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($crit['name']) ?></td>
                                <td><?= (float)$crit['weight'] ?></td>
                                <td>
                                    <span class="badge <?= $crit['type'] == 'benefit' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                        <?= strtoupper($crit['type']) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-info me-1"><i class="fas fa-edit"></i></button>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Delete this criterion?')">
                                        <input type="hidden" name="id" value="<?= $crit['id'] ?>">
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

<div class="alert alert-info border-0 shadow-sm">
    <div class="d-flex align-items-center">
        <i class="fas fa-info-circle fa-2x me-3"></i>
        <div>
            <h6 class="mb-1 fw-bold">Understanding Criteria Types</h6>
            <p class="mb-0 small"><strong>Benefit:</strong> The higher the score, the better. <strong>Cost:</strong> The lower the score, the better.</p>
        </div>
    </div>
</div>

<!-- Add Criterion Modal -->
<div class="modal fade" id="addCriterionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title fw-bold">New Assessment Criterion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">CRITERION NAME</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Communication Skills">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">WEIGHT (0.00 - 1.00)</label>
                        <input type="number" step="0.01" name="weight" class="form-control" required placeholder="e.g. 0.25">
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold">TYPE</label>
                        <select name="type" class="form-select" required>
                            <option value="benefit">Benefit</option>
                            <option value="cost">Cost</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add" class="btn btn-primary px-4">Create Criterion</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
