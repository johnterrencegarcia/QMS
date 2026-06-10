<?php
require_once __DIR__ . '/db.php';

$branches = $pdo->query('SELECT * FROM branches ORDER BY name')->fetchAll();
$branch_id = isset($_GET['branch_id']) ? (int)$_GET['branch_id'] : null;
if (!$branch_id && !empty($branches)) {
    $branch_id = $branches[0]['id'];
}

$branchName = 'All Branches';
if ($branch_id) {
    $branchStmt = $pdo->prepare('SELECT * FROM branches WHERE id = ?');
    $branchStmt->execute([$branch_id]);
    $branch = $branchStmt->fetch();
    if ($branch) {
        $branchName = $branch['name'];
    }
}

$called = [];
$waitingCount = 0;
$nextList = [];
if ($branch_id) {
    $calledStmt = $pdo->prepare('SELECT ticket, status FROM queues WHERE branch_id = ? AND status = "called" ORDER BY called_at DESC LIMIT 1');
    $calledStmt->execute([$branch_id]);
    $called = $calledStmt->fetchAll();

    $waitingStmt = $pdo->prepare('SELECT COUNT(*) FROM queues WHERE branch_id = ? AND status = "waiting"');
    $waitingStmt->execute([$branch_id]);
    $waitingCount = (int)$waitingStmt->fetchColumn();

    $nextStmt = $pdo->prepare('SELECT ticket, status FROM queues WHERE branch_id = ? AND status = "waiting" ORDER BY number ASC LIMIT 5');
    $nextStmt->execute([$branch_id]);
    $nextList = $nextStmt->fetchAll();
}

if (isset($_GET['ajax']) && $_GET['ajax']) {
    if ($called) {
        echo '<div class="ticket">' . htmlspecialchars($called[0]['ticket']) . '</div>';
        echo '<div class="status">Now serving</div>';
    } else {
        echo '<div class="ticket">--</div>';
        echo '<div class="status">No ticket called</div>';
    }
    echo '<div class="status">Waiting: ' . htmlspecialchars((string)$waitingCount) . '</div>';
    if ($nextList) {
        echo '<div class="next-list"><strong>Next:</strong>';
        foreach ($nextList as $item) {
            echo '<div>' . htmlspecialchars($item['ticket']) . '</div>';
        }
        echo '</div>';
    }
    exit;
}

header('Content-Type: text/html; charset=utf-8');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Public Display | QMS</title>
  <style>
    body{font-family: Arial,Helvetica,sans-serif; background:#0d1117; color:#f5f5f5; margin:0;}
    .page{display:flex;min-height:100vh;align-items:center;justify-content:center;padding:2rem;}
    .panel{max-width:900px;width:100%;}
    .header{display:flex;justify-content:space-between;align-items:center;margin-bottom:2rem;}
    .header h1{font-size:2.4rem;margin:0;}
    .selector select{padding:.75rem 1rem;font-size:1rem;border-radius:.5rem;border:1px solid #2c2f36;background:#111;color:#f5f5f5;}
    .ticket{font-size:5rem;font-weight:800;letter-spacing:.08em;margin:0.5rem 0;}
    .status{font-size:1.3rem;opacity:.85;margin-bottom:1rem;}
    .next-list{margin-top:1.5rem;font-size:1.1rem;}
    .next-list div{margin:0.3rem 0;}
    .box{background:#12151d;border:1px solid #1f2630;border-radius:1rem;padding:2rem;}
    .label{color:#63c0df;text-transform:uppercase;letter-spacing:.18em;font-size:.85rem;margin-bottom:.75rem;}
  </style>
  <script>
    function refresh() {
      var branch = document.getElementById('branch_id').value;
      fetch('display.php?ajax=1&branch_id=' + encodeURIComponent(branch)).then(function(r){ return r.text(); }).then(function(html){ document.getElementById('liveContent').innerHTML = html; });
    }
    function onBranchChange() {
      var branch = document.getElementById('branch_id').value;
      window.location = 'display.php?branch_id=' + encodeURIComponent(branch);
    }
    setInterval(refresh, 3000);
    window.addEventListener('load', refresh);
  </script>
</head>
<body>
  <div class="page">
    <div class="panel">
      <div class="header">
        <div>
          <div class="label">Public Display</div>
          <h1>Now Serving — <?php echo htmlspecialchars($branchName); ?></h1>
        </div>
        <div class="selector">
          <label for="branch_id" class="visually-hidden">Branch</label>
          <select id="branch_id" name="branch_id" onchange="onBranchChange()">
            <?php foreach ($branches as $branch): ?>
              <option value="<?php echo (int)$branch['id']; ?>" <?php echo $branch['id'] === $branch_id ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($branch['name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="box">
        <div id="liveContent">
          <div class="ticket"><?php echo $called ? htmlspecialchars($called[0]['ticket']) : '--'; ?></div>
          <div class="status"><?php echo $called ? 'Now serving' : 'No ticket called'; ?></div>
          <div class="status">Waiting: <?php echo htmlspecialchars((string)$waitingCount); ?></div>
          <?php if ($nextList): ?>
            <div class="next-list"><strong>Next:</strong>
              <?php foreach ($nextList as $item): ?>
                <div><?php echo htmlspecialchars($item['ticket']); ?></div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
