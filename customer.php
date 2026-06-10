<?php
require_once __DIR__ . '/db.php';

$branches = $pdo->query('SELECT * FROM branches ORDER BY name')->fetchAll();
$branch_id = isset($_REQUEST['branch_id']) ? (int)$_REQUEST['branch_id'] : null;
if (!$branch_id && !empty($branches)) {
    $branch_id = $branches[0]['id'];
}

$services = [];
if ($branch_id) {
    $servicesStmt = $pdo->prepare('SELECT * FROM services WHERE branch_id = ? ORDER BY name');
    $servicesStmt->execute([$branch_id]);
    $services = $servicesStmt->fetchAll();
}

$service_id = isset($_REQUEST['service_id']) ? (int)$_REQUEST['service_id'] : null;
if (!$service_id && !empty($services)) {
    $service_id = $services[0]['id'];
}

$message = '';
$ticketNumber = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $branch_id = isset($_POST['branch_id']) ? (int)$_POST['branch_id'] : $branch_id;
    $service_id = isset($_POST['service_id']) ? (int)$_POST['service_id'] : $service_id;

    $branchStmt = $pdo->prepare('SELECT * FROM branches WHERE id = ?');
    $branchStmt->execute([$branch_id]);
    $branch = $branchStmt->fetch();

    $serviceStmt = $pdo->prepare('SELECT * FROM services WHERE id = ? AND branch_id = ?');
    $serviceStmt->execute([$service_id, $branch_id]);
    $service = $serviceStmt->fetch();

    if (!$branch || !$service) {
        $message = 'Please select a valid branch and service.';
    } else {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('SELECT MAX(number) AS maxnum FROM queues WHERE branch_id = ? AND service_id = ?');
            $stmt->execute([$branch_id, $service_id]);
            $row = $stmt->fetch();
            $next = ($row && $row['maxnum']) ? ($row['maxnum'] + 1) : 1;
            $ticketNumber = $service['prefix'] . '-' . str_pad($next, 3, '0', STR_PAD_LEFT);
            $ins = $pdo->prepare('INSERT INTO queues (branch_id, service_id, number, prefix, ticket) VALUES (?, ?, ?, ?, ?)');
            $ins->execute([$branch_id, $service_id, $next, $service['prefix'], $ticketNumber]);
            $pdo->commit();
            $message = "Ticket issued: $ticketNumber";
        } catch (Exception $e) {
            $pdo->rollBack();
            $message = 'Unable to create ticket. Please try again.';
        }
    }
}

$waitingCount = 0;
if ($branch_id && $service_id) {
    $countStmt = $pdo->prepare('SELECT COUNT(*) FROM queues WHERE branch_id = ? AND service_id = ? AND status = "waiting"');
    $countStmt->execute([$branch_id, $service_id]);
    $waitingCount = (int)$countStmt->fetchColumn();
}

$selectedBranchName = 'Unknown';
foreach ($branches as $branch) {
    if ($branch['id'] === $branch_id) {
        $selectedBranchName = $branch['name'];
        break;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Customer Ticket | QMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h1 class="h3 mb-3">Take a Ticket</h1>

        <?php if ($message): ?>
          <div class="alert alert-<?php echo $ticketNumber ? 'success' : 'warning'; ?>">
            <?php echo htmlspecialchars($message); ?>
          </div>
        <?php endif; ?>

        <form method="post" class="mb-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label for="branch_id" class="form-label">Branch</label>
              <select id="branch_id" name="branch_id" class="form-select" onchange="onBranchChange()">
                <?php foreach ($branches as $branch): ?>
                  <option value="<?php echo (int)$branch['id']; ?>" <?php echo $branch['id'] === $branch_id ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($branch['name']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label for="service_id" class="form-label">Service</label>
              <select id="service_id" name="service_id" class="form-select">
                <?php if ($services): ?>
                  <?php foreach ($services as $service): ?>
                    <option value="<?php echo (int)$service['id']; ?>" <?php echo $service['id'] === $service_id ? 'selected' : ''; ?>>
                      <?php echo htmlspecialchars($service['name'] . ' (' . $service['prefix'] . ')'); ?>
                    </option>
                  <?php endforeach; ?>
                <?php else: ?>
                  <option value="">No services available</option>
                <?php endif; ?>
              </select>
            </div>
          </div>
          <div class="mt-4">
            <button type="submit" class="btn btn-primary">Get Ticket</button>
            <a href="index.php" class="btn btn-link">Back to Home</a>
          </div>
        </form>

        <?php if ($branch_id && $service_id): ?>
          <div class="border rounded p-3 bg-white">
            <p class="mb-1"><strong>Selected branch:</strong> <?php echo htmlspecialchars($selectedBranchName); ?></p>
            <p class="mb-1"><strong>Waiting tickets:</strong> <?php echo $waitingCount; ?></p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <script>
    function onBranchChange() {
      var branchId = document.getElementById('branch_id').value;
      window.location = 'customer.php?branch_id=' + encodeURIComponent(branchId);
    }
  </script>
</body>
</html>
