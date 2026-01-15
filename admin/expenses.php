<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','accountant']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cat = $_POST['category'];
    $amt = floatval($_POST['amount']);
    $date = $_POST['date'] ?: date('Y-m-d');
    $desc = $_POST['description'];
    $stmt = $pdo->prepare('INSERT INTO expenses (category, amount, expense_date, description, created_at) VALUES (:c, :a, :d, :de, NOW())');
    $stmt->execute([':c'=>$cat, ':a'=>$amt, ':d'=>$date, ':de'=>$desc]);
    $msg = 'Expense recorded';
}
$expenses = $pdo->query('SELECT * FROM expenses ORDER BY expense_date DESC LIMIT 100')->fetchAll();

?>
<h3>School Expenses</h3>
<?php if ($msg): ?><div class="alert alert-success"><?=htmlspecialchars($msg)?></div><?php endif; ?>

<h4 class="mt-4">Add Expense</h4>
<form method="post" class="row g-3">
  <div class="col-md-3"><input class="form-control" name="category" placeholder="Category" required></div>
  <div class="col-md-2"><input type="number" step="0.01" class="form-control" name="amount" placeholder="Amount" required></div>
  <div class="col-md-2"><input type="date" class="form-control" name="date" value="<?=date('Y-m-d')?>"></div>
  <div class="col-md-3"><input class="form-control" name="description" placeholder="Description"></div>
  <div class="col-md-2"><button class="btn btn-primary">Record</button></div>
</form>

<h4 class="mt-4">Expense List</h4>
<table class="table">
  <thead><tr><th>#</th><th>Category</th><th>Amount</th><th>Date</th><th>Description</th></tr></thead>
  <tbody>
  <?php foreach ($expenses as $e): ?>
    <tr><td><?=htmlspecialchars($e['id'])?></td><td><?=htmlspecialchars($e['category'])?></td><td><?=htmlspecialchars($e['amount'])?></td><td><?=htmlspecialchars($e['expense_date'])?></td><td><?=htmlspecialchars($e['description'])?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
