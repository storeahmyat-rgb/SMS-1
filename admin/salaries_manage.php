<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','accountant']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$teachers = $pdo->query('SELECT id, full_name, salary FROM teachers WHERE status="Active"')->fetchAll();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tid = intval($_POST['teacher_id']);
    $month = $_POST['month_year'];
    $amount = floatval($_POST['amount']);
    $stmt = $pdo->prepare('SELECT id FROM salaries WHERE teacher_id = :t AND month_year = :m');
    $stmt->execute([':t'=>$tid, ':m'=>$month]);
    if ($stmt->fetch()) {
        $upd = $pdo->prepare('UPDATE salaries SET amount=:a, paid_status=:ps, paid_on=NOW() WHERE teacher_id=:t AND month_year=:m');
        $upd->execute([':a'=>$amount, ':ps'=>'Paid', ':t'=>$tid, ':m'=>$month]);
    } else {
        $ins = $pdo->prepare('INSERT INTO salaries (teacher_id, month_year, amount, paid_status, paid_on) VALUES (:t, :m, :a, :ps, NOW())');
        $ins->execute([':t'=>$tid, ':m'=>$month, ':a'=>$amount, ':ps'=>'Paid']);
    }
    $msg = 'Salary recorded';
}
$salaries = $pdo->query('SELECT s.*, t.full_name FROM salaries s LEFT JOIN teachers t ON s.teacher_id=t.id ORDER BY s.id DESC LIMIT 100')->fetchAll();

?>
<h3>Teacher Salaries</h3>
<?php if ($msg): ?><div class="alert alert-success"><?=htmlspecialchars($msg)?></div><?php endif; ?>

<h4 class="mt-4">Pay Salary</h4>
<form method="post" class="row g-3">
  <div class="col-md-3">
    <select name="teacher_id" class="form-select" required>
      <option>Teacher</option>
      <?php foreach ($teachers as $t): ?><option value="<?=$t['id']?>"><?=htmlspecialchars($t['full_name'].' ('.$t['salary'].')')?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <input type="month" name="month_year" class="form-control" required>
  </div>
  <div class="col-md-3">
    <input type="number" step="0.01" name="amount" class="form-control" placeholder="Amount" required>
  </div>
  <div class="col-md-3">
    <button class="btn btn-primary">Record Payment</button>
  </div>
</form>

<h4 class="mt-4">Salary History</h4>
<table class="table">
  <thead><tr><th>#</th><th>Teacher</th><th>Month</th><th>Amount</th><th>Status</th><th>Paid On</th></tr></thead>
  <tbody>
  <?php foreach ($salaries as $s): ?>
    <tr><td><?=htmlspecialchars($s['id'])?></td><td><?=htmlspecialchars($s['full_name'])?></td><td><?=htmlspecialchars($s['month_year'])?></td><td><?=htmlspecialchars($s['amount'])?></td><td><?=htmlspecialchars($s['paid_status'])?></td><td><?=htmlspecialchars($s['paid_on'])?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
