<?php
require_once 'includes/db.php';
checkLogin();

// Fetch Data for SAW Calculation (Redundant but safe for direct page access)
$criteria = $pdo->query("SELECT * FROM criteria ORDER BY id ASC")->fetchAll();
$employees = $pdo->query("SELECT * FROM employees ORDER BY id ASC")->fetchAll();
$score_data = $pdo->query("SELECT * FROM scores")->fetchAll();
$matrix = [];
foreach ($score_data as $s) { $matrix[$s['employee_id']][$s['criteria_id']] = (float)$s['score']; }

$results = [];
if (!empty($employees) && !empty($criteria)) {
    $extrema = [];
    foreach ($criteria as $crit) {
        $vals = []; foreach ($employees as $emp) { $vals[] = $matrix[$emp['id']][$crit['id']] ?? 0; }
        $extrema[$crit['id']] = ($crit['type'] == 'benefit') ? (!empty($vals) ? max($vals) : 1) : (!empty($vals) ? min($vals) : 1);
    }

    foreach ($employees as $emp) {
        $v_total = 0;
        foreach ($criteria as $crit) {
            $x = $matrix[$emp['id']][$crit['id']] ?? 0;
            $ex = $extrema[$crit['id']];
            $r = ($crit['type'] == 'benefit') ? (($ex != 0) ? ($x / $ex) : 0) : (($x != 0) ? ($ex / $x) : 0);
            $v_total += $r * (float)$crit['weight'];
        }
        $results[] = [
            'name' => $emp['name'],
            'position' => $emp['position'],
            'score' => $v_total
        ];
    }
}

// Sort results descending by score
usort($results, function($a, $b) { return $b['score'] <=> $a['score']; });

require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

<div class="row">
    <div class="col-12 mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h3 class="fw-bold m-0"><i class="fas fa-trophy me-2 text-warning"></i> Ranking Results</h3>
            <p class="text-muted small">Final evaluation leaderboard based on SAW calculations.</p>
        </div>
        <a href="report.php" class="btn btn-outline-dark fw-bold"><i class="fas fa-print me-2"></i> Print Report</a>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Rank</th>
                                <th>Employee Name</th>
                                <th>Position</th>
                                <th class="text-center">Preference Value</th>
                                <th class="text-center">Performance Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results as $index => $res): ?>
                                <tr class="<?= $index == 0 ? 'table-success bg-opacity-10' : '' ?>">
                                    <td class="ps-4">
                                        <?php if ($index == 0): ?>
                                            <span class="badge bg-warning text-dark px-3 py-2"><i class="fas fa-medal me-1"></i> #1</span>
                                        <?php elseif ($index == 1): ?>
                                            <span class="badge bg-secondary text-white px-3 py-2"> #2</span>
                                        <?php elseif ($index == 2): ?>
                                            <span class="badge bg-bronze text-white px-3 py-2" style="background: #cd7f32"> #3</span>
                                        <?php else: ?>
                                            <span class="ps-2 fw-bold text-muted">#<?= $index + 1 ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <h6 class="mb-0 fw-bold"><?= htmlspecialchars($res['name']) ?></h6>
                                    </td>
                                    <td class="small text-muted"><?= htmlspecialchars($res['position']) ?></td>
                                    <td class="text-center">
                                        <span class="fw-bold <?= $index == 0 ? 'text-success fs-5' : 'text-primary' ?>"><?= round($res['score'], 4) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($res['score'] >= 0.8): ?>
                                            <span class="badge bg-success-subtle text-success border border-success border-opacity-25 rounded-pill">Excellent</span>
                                        <?php elseif ($res['score'] >= 0.6): ?>
                                            <span class="badge bg-info-subtle text-info border border-info border-opacity-25 rounded-pill">Good</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-warning border border-warning border-opacity-25 rounded-pill">Fair</span>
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

    <div class="col-lg-4">
        <?php if (!empty($results)): ?>
            <div class="card border-0 shadow-sm bg-primary text-white p-4">
                <div class="card-body text-center py-4">
                    <p class="mb-2 text-uppercase fw-bold opacity-75">Top Performance Winner</p>
                    <i class="fas fa-award fa-4x mb-4 text-warning"></i>
                    <h3 class="fw-bold mb-0"><?= htmlspecialchars($results[0]['name']) ?></h3>
                    <p class="mb-4 opacity-75"><?= htmlspecialchars($results[0]['position']) ?></p>
                    <div class="display-6 fw-bold mb-0"><?= round($results[0]['score'], 4) ?></div>
                    <p class="small opacity-50">Final Score Index</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
