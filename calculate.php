<?php
require_once 'includes/db.php';
checkLogin();

// Fetch all criteria and employees
$criteria = $pdo->query("SELECT * FROM criteria ORDER BY id ASC")->fetchAll();
$employees = $pdo->query("SELECT * FROM employees ORDER BY id ASC")->fetchAll();

// Fetch all scores
$score_data = $pdo->query("SELECT * FROM scores")->fetchAll();
$matrix = [];
foreach ($score_data as $s) {
    $matrix[$s['employee_id']][$s['criteria_id']] = (float)$s['score'];
}

// Logic to check if all data is complete
$is_complete = true;
foreach ($employees as $emp) {
    foreach ($criteria as $crit) {
        if (!isset($matrix[$emp['id']][$crit['id']])) {
            $is_complete = false;
        }
    }
}

// SAW Calculation Logic
$normalized_matrix = [];
$preferences = [];

if ($is_complete && !empty($employees) && !empty($criteria)) {
    // 1. Calculate Max/Min for each criterion
    $extrema = []; // stores max or min depending on type
    foreach ($criteria as $crit) {
        $vals = [];
        foreach ($employees as $emp) {
            $vals[] = $matrix[$emp['id']][$crit['id']] ?? 0;
        }
        if ($crit['type'] == 'benefit') {
            $extrema[$crit['id']] = !empty($vals) ? max($vals) : 1;
        } else {
            $extrema[$crit['id']] = !empty($vals) ? min($vals) : 1;
        }
    }

    // 2. Normalization Matrix & 3. Preference Calculation
    foreach ($employees as $emp) {
        $v_total = 0;
        foreach ($criteria as $crit) {
            $x = $matrix[$emp['id']][$crit['id']] ?? 0;
            $ex = $extrema[$crit['id']];
            
            // Normalize
            if ($crit['type'] == 'benefit') {
                $r = ($ex != 0) ? ($x / $ex) : 0;
            } else {
                $r = ($x != 0) ? ($ex / $x) : 0;
            }
            $normalized_matrix[$emp['id']][$crit['id']] = $r;
            
            // Preference (Score x Weight)
            $v_total += $r * (float)$crit['weight'];
        }
        $preferences[$emp['id']] = $v_total;
    }
}

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<div class="row">
    <div class="col-12 mb-4">
        <h3 class="fw-bold"><i class="fas fa-calculator me-2 text-primary"></i> SAW Method Processor</h3>
        <p class="text-muted small">Simple Additive Weighting automates multi-criteria decision making.</p>
    </div>

    <?php if (!$is_complete): ?>
        <div class="col-12">
            <div class="alert alert-warning border-0 shadow-sm p-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                    <div>
                        <h5 class="fw-bold mb-1">Incomplete Assessment Data</h5>
                        <p class="mb-0">Please ensure all employees have been assigned scores for every assessment criterion before running the calculation. Go to <a href="scores.php">Score Input</a> to complete the matrix.</p>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- 1. Decision Matrix -->
        <div class="col-12 mb-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">[1] Preliminary Decision Matrix ($X$)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr class="bg-light">
                                    <th class="ps-4">Alternative</th>
                                    <?php foreach ($criteria as $crit): ?>
                                        <th class="text-center"><?= htmlspecialchars($crit['name']) ?></th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($employees as $emp): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold"><?= htmlspecialchars($emp['name']) ?></td>
                                        <?php foreach ($criteria as $crit): ?>
                                            <td class="text-center"><?= $matrix[$emp['id']][$crit['id']] ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Normalization Results -->
        <div class="col-12 mb-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">[2] Normalized Performance Matrix ($R$)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr class="bg-light">
                                    <th class="ps-4">Alternative</th>
                                    <?php foreach ($criteria as $crit): ?>
                                        <th class="text-center"><?= htmlspecialchars($crit['name']) ?> ($C_{<?= $crit['id'] ?>}$)</th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($employees as $emp): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold"><?= htmlspecialchars($emp['name']) ?></td>
                                        <?php foreach ($criteria as $crit): ?>
                                            <td class="text-center text-primary fw-bold"><?= round($normalized_matrix[$emp['id']][$crit['id']], 4) ?></td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Preference Values -->
        <div class="col-md-6 mb-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">[3] Calculated Preference Values ($V$)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr class="bg-light">
                                    <th class="ps-4">Alternative</th>
                                    <th class="text-center">Preference Score</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($employees as $emp): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold"><?= htmlspecialchars($emp['name']) ?></td>
                                        <td class="text-center"><span class="badge bg-primary fs-6"><?= round($preferences[$emp['id']], 4) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-3 text-end">
                    <a href="ranking.php" class="btn btn-primary fw-bold px-4 shadow-sm"><i class="fas fa-trophy me-2"></i> View Leaderboard</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>
