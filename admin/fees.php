<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','accountant']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fee_name'])) {
    $stmt = $pdo->prepare('INSERT INTO fees (name, description, amount, fee_type, created_at) VALUES (:n, :d, :a, :t, NOW())');
    $stmt->execute([':n'=>$_POST['fee_name'], ':d'=>$_POST['description'], ':a'=>$_POST['amount'], ':t'=>$_POST['fee_type']]);
    $msg = 'Fee created';
}
$fees = $pdo->query('SELECT * FROM fees ORDER BY id DESC')->fetchAll();

?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Fee Structure</h3>
  <a class="btn btn-success" href="/admin/fee_pay.php">Collect Fee</a>
</div>
<?php if (!empty($msg)): ?><div class="alert alert-success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
<table class="table">
  <thead><tr><th>#</th><th>Name</th><th>Type</th><th>Amount</th></tr></thead>
  <tbody>
  <?php foreach ($fees as $f): ?>
    <tr>
      <td><?=htmlspecialchars($f['id'])?></td>
      <td><?=htmlspecialchars($f['name'])?></td>
      <td><?=htmlspecialchars($f['fee_type'])?></td>
      <td><?=htmlspecialchars($f['amount'])?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<h4>Add Fee</h4>
<form method="post">
  <div class="row">
    <div class="col-md-4 mb-3"><input class="form-control" name="fee_name" placeholder="Fee name" required></div>
    <div class="col-md-2 mb-3"><input class="form-control" name="amount" placeholder="Amount" required></div>
    <div class="col-md-3 mb-3">
      <select name="fee_type" class="form-select"><option>Monthly</option><option>Admission</option><option>Exam</option><option>Transport</option><option>Other</option></select>
    </div>
    <div class="col-md-12 mb-3"><textarea class="form-control" name="description" placeholder="Description"></textarea></div>
  </div>
  <button class="btn btn-primary">Save Fee</button>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
