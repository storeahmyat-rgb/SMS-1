<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','accountant']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();

// Calculate income, salaries, expenses
$income = $pdo->query('SELECT COALESCE(SUM(amount), 0) as total FROM fee_payments')->fetchColumn() ?? 0;
$salaries = $pdo->query('SELECT COALESCE(SUM(amount), 0) as total FROM salaries WHERE paid_status="Paid"')->fetchColumn() ?? 0;
$expenses = $pdo->query('SELECT COALESCE(SUM(amount), 0) as total FROM expenses')->fetchColumn() ?? 0;
$profit = $income - $salaries - $expenses;

?>
<h3>Profit & Loss Report</h3>
<div class="row">
  <div class="col-md-3">
    <div class="card text-white bg-success">
      <div class="card-body">
        <h5>Total Income</h5>
        <p class="card-text fs-4"><?=number_format($income, 2)?></p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white bg-danger">
      <div class="card-body">
        <h5>Total Salaries</h5>
        <p class="card-text fs-4"><?=number_format($salaries, 2)?></p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white bg-warning">
      <div class="card-body">
        <h5>Total Expenses</h5>
        <p class="card-text fs-4"><?=number_format($expenses, 2)?></p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card <?=$profit>=0 ? 'bg-success' : 'bg-danger'?> text-white">
      <div class="card-body">
        <h5><?=$profit>=0 ? 'Net Profit' : 'Net Loss'?></h5>
        <p class="card-text fs-4"><?=number_format(abs($profit), 2)?></p>
      </div>
    </div>
  </div>
</div>

<h4 class="mt-4">Summary</h4>
<p><strong>Income:</strong> <?=number_format($income, 2)?></p>
<p><strong>Expenses (Salaries + Other):</strong> <?=number_format($salaries + $expenses, 2)?></p>
<p><strong>Net:</strong> <?=number_format($profit, 2)?></p>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
