<?php
require_once 'includes/db.php';
checkLogin();

// Handle Score Input
$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_score'])) {
    $emp_id = $_POST['employee_id'];
    $crit_id = $_POST['criteria_id'];
    $score = $_POST['score'];

    $stmt = $pdo->prepare("INSERT INTO scores (employee_id, criteria_id, score) 
                           VALUES (?, ?, ?) 
                           ON DUPLICATE KEY UPDATE score = VALUES(score)");
    $stmt->execute([$emp_id, $crit_id, $score]);
    $message = "Score updated successfully!";
}

// Fetch Data for Dropdowns
$employees = $pdo->query("SELECT id, name FROM employees")->fetchAll();
$criteria = $pdo->query("SELECT id, name FROM criteria")->fetchAll();

// Fetch Existing Scores
$stmt = $pdo->query("SELECT s.*, e.name as emp_name, c.name as crit_name 
                     FROM scores s 
                     JOIN employees e ON s.employee_id = e.id 
                     JOIN criteria c ON s.criteria_id = c.id 
                     ORDER BY e.name ASC, c.id ASC");
$all_scores = $stmt->fetchAll();

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold"><i class="fas fa-pen-nib me-2 text-primary"></i> Input Score</h5>
            </div>
            <div class="card-body p-4">
                <?php if ($message): ?>
                    <div class="alert alert-success border-0 small mb-4"><?= $message ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Select Employee</label>
                        <select name="employee_id" class="form-select border-light bg-light" required>
                            <option value="">-- Choose --</option>
                            <?php foreach ($employees as $emp): ?>
                                <option value="<?= $emp['id'] ?>"><?= htmlspecialchars($emp['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted text-uppercase">Select Criterion</label>
                        <select name="criteria_id" class="form-select border-light bg-light" required>
                            <option value="">-- Choose --</option>
                            <?php foreach ($criteria as $crit): ?>
                                <option value="<?= $crit['id'] ?>"><?= htmlspecialchars($crit['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted text-uppercase">Numeric Score</label>
                        <input type="number" step="0.01" name="score" class="form-control border-light bg-light" required placeholder="0-100">
                    </div>
                    <button type="submit" name="save_score" class="btn btn-primary w-100 py-2 fw-bold">
                        Update Score
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 border-0">
                <h5 class="mb-0 fw-bold"><i class="fas fa-table me-2 text-primary"></i> Score Ledger</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Employee</th>
                                <th>Criterion</th>
                                <th>Score</th>
                                <th class="text-end pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($all_scores)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">No scores recorded yet.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($all_scores as $s): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold"><?= htmlspecialchars($s['emp_name']) ?></td>
                                        <td><?= htmlspecialchars($s['crit_name']) ?></td>
                                        <td><span class="fw-bold text-primary"><?= (float)$s['score'] ?></span></td>
                                        <td class="text-end pe-4">
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-10 rounded-pill">Recorded</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
