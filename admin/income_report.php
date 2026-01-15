<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','accountant']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();

// Daily and monthly collection
$today = date('Y-m-d');
$month = date('Y-m');

$daily = $pdo->prepare('SELECT COALESCE(SUM(amount), 0) as total FROM fee_payments WHERE DATE(paid_on) = :d');
$daily->execute([':d'=>$today]);
$daily_total = $daily->fetchColumn() ?? 0;

$monthly = $pdo->prepare('SELECT COALESCE(SUM(amount), 0) as total FROM fee_payments WHERE DATE_FORMAT(paid_on, "%Y-%m") = :m');
$monthly->execute([':m'=>$month]);
$monthly_total = $monthly->fetchColumn() ?? 0;

// Class-wise breakdown
$class_wise = $pdo->query('SELECT c.name AS class_name, COALESCE(SUM(fp.amount), 0) AS total FROM classes c LEFT JOIN students s ON c.id=s.class_id LEFT JOIN fee_payments fp ON s.id=fp.student_id WHERE DATE_FORMAT(fp.paid_on, "%Y-%m") = "'.$month.'" OR fp.id IS NULL GROUP BY c.id ORDER BY c.name')->fetchAll();

?>
<h3>Income & Collection Report</h3>
<div class="row mb-3">
  <div class="col-md-4">
    <div class="card text-white bg-success">
      <div class="card-body">
        <h5>Today's Collection</h5>
        <p class="card-text fs-4"><?=number_format($daily_total, 2)?></p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-white bg-info">
      <div class="card-body">
        <h5>This Month's Collection</h5>
        <p class="card-text fs-4"><?=number_format($monthly_total, 2)?></p>
      </div>
    </div>
  </div>
</div>

<h4>Class-wise Collection (<?=htmlspecialchars($month)?>)</h4>
<table class="table">
  <thead><tr><th>Class</th><th>Collection</th></tr></thead>
  <tbody>
  <?php foreach ($class_wise as $cw): ?>
    <tr><td><?=htmlspecialchars($cw['class_name'])?></td><td><?=number_format($cw['total'], 2)?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
