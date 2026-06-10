<?php
require_once __DIR__ . '/db.php';

$branches = $pdo->query('SELECT * FROM branches ORDER BY name')->fetchAll();
$branch_id = isset($_GET['branch_id']) ? (int)$_GET['branch_id'] : null;
$counter_id = isset($_GET['counter_id']) ? (int)$_GET['counter_id'] : null;

if (!$branch_id && !empty($branches)) {
    $branch_id = $branches[0]['id'];
}

$counters = [];
if ($branch_id) {
    $counterStmt = $pdo->prepare('SELECT * FROM counters WHERE branch_id = ? ORDER BY name');
    $counterStmt->execute([$branch_id]);
    $counters = $counterStmt->fetchAll();
}

if (!$counter_id && !empty($counters)) {
    $counter_id = $counters[0]['id'];
}

$action = $_GET['action'] ?? null;
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($action && $id) {
    if ($action === 'call') {
        $pdo->beginTransaction();
        try {
            $u = $pdo->prepare('UPDATE queues SET status = "called", called_at = NOW() WHERE id = ? AND status = "waiting"');
            $u->execute([$id]);
            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
        }
    } elseif ($action === 'serve') {
        $u = $pdo->prepare('UPDATE queues SET status = "served", served_at = NOW() WHERE id = ?');
        $u->execute([$id]);
    } elseif ($action === 'skip') {
        $u = $pdo->prepare('UPDATE queues SET status = "skipped" WHERE id = ?');
        $u->execute([$id]);
    }
    header('Location: staff.php?branch_id=' . urlencode($branch_id) . '&counter_id=' . urlencode($counter_id));
    exit;
}

$waitingList = [];
$calledList = [];
$branchName = 'Unknown';
$counterName = 'Unassigned';

if ($branch_id) {
    $branchStmt = $pdo->prepare('SELECT * FROM branches WHERE id = ?');
    $branchStmt->execute([$branch_id]);
    $branch = $branchStmt->fetch();
    if ($branch) {
        $branchName = $branch['name'];
    }

    $waiting = $pdo->prepare('SELECT q.*, s.name AS service_name FROM queues q JOIN services s ON q.service_id = s.id WHERE q.branch_id = ? AND q.status = "waiting" ORDER BY q.number ASC LIMIT 20');
    $waiting->execute([$branch_id]);
    $waitingList = $waiting->fetchAll();

    $called = $pdo->prepare('SELECT q.*, s.name AS service_name FROM queues q JOIN services s ON q.service_id = s.id WHERE q.branch_id = ? AND q.status = "called" ORDER BY q.called_at DESC LIMIT 20');
    $called->execute([$branch_id]);
    $calledList = $called->fetchAll();
}

if ($counter_id) {
    foreach ($counters as $counter) {
        if ($counter['id'] === $counter_id) {
            $counterName = $counter['name'];
            break;
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Staff Panel | QMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="h3 mb-0">Staff Control Panel</h1>
        <p class="text-muted mb-0">Branch: <?php echo htmlspecialchars($branchName); ?> · Counter: <?php echo htmlspecialchars($counterName); ?></p>
      </div>
      <a href="index.php" class="btn btn-outline-secondary">Back to Home</a>
    </div>

    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <form method="get" class="row g-3">
          <div class="col-md-6">
            <label for="branch_id" class="form-label">Branch</label>
            <select id="branch_id" name="branch_id" class="form-select" onchange="this.form.submit()">
              <?php foreach ($branches as $branch): ?>
                <option value="<?php echo (int)$branch['id']; ?>" <?php echo $branch['id'] === $branch_id ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($branch['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label for="counter_id" class="form-label">Counter</label>
            <select id="counter_id" name="counter_id" class="form-select" onchange="this.form.submit()">
              <?php foreach ($counters as $counter): ?>
                <option value="<?php echo (int)$counter['id']; ?>" <?php echo $counter['id'] === $counter_id ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($counter['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </form>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-lg-6">
        <div class="card shadow-sm">
          <div class="card-header">
            <h2 class="h5 mb-0">Waiting Tickets</h2>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Ticket</th>
                    <th>Service</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($waitingList): ?>
                    <?php foreach ($waitingList as $q): ?>
                      <tr>
                        <td><?php echo htmlspecialchars($q['ticket']); ?></td>
                        <td><?php echo htmlspecialchars($q['service_name']); ?></td>
                        <td>
                          <a class="btn btn-sm btn-success" href="?action=call&id=<?php echo $q['id']; ?>&branch_id=<?php echo urlencode($branch_id); ?>&counter_id=<?php echo urlencode($counter_id); ?>">Call</a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="3" class="text-center text-muted py-4">No waiting tickets.</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card shadow-sm">
          <div class="card-header">
            <h2 class="h5 mb-0">Called Tickets</h2>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover mb-0">
                <thead class="table-light">
                  <tr>
                    <th>Ticket</th>
                    <th>Service</th>
                    <th>Time</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($calledList): ?>
                    <?php foreach ($calledList as $q): ?>
                      <tr>
                        <td><?php echo htmlspecialchars($q['ticket']); ?></td>
                        <td><?php echo htmlspecialchars($q['service_name']); ?></td>
                        <td><?php echo htmlspecialchars($q['called_at']); ?></td>
                        <td>
                          <a class="btn btn-sm btn-primary" href="?action=serve&id=<?php echo $q['id']; ?>&branch_id=<?php echo urlencode($branch_id); ?>&counter_id=<?php echo urlencode($counter_id); ?>">Serve</a>
                          <a class="btn btn-sm btn-warning" href="?action=skip&id=<?php echo $q['id']; ?>&branch_id=<?php echo urlencode($branch_id); ?>&counter_id=<?php echo urlencode($counter_id); ?>">Skip</a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="4" class="text-center text-muted py-4">No called tickets.</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
