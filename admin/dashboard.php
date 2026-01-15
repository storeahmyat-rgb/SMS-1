<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';

// Redirect based on role
if (isset($_SESSION['role']) && $_SESSION['role'] === 'super_admin') {
    header('Location: /admin/dashboard_enhanced.php');
    exit;
} elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'accountant') {
    header('Location: /admin/income_report.php');
    exit;
} elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'teacher') {
    header('Location: /teacher/dashboard.php');
    exit;
}

requireRole(['super_admin','accountant','teacher']);
$pdo = getPDO();
$counts = [];
$counts['students'] = $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
$counts['teachers'] = $pdo->query('SELECT COUNT(*) FROM teachers')->fetchColumn();
$counts['fees'] = $pdo->query('SELECT COUNT(*) FROM fee_payments')->fetchColumn();

?>
<h1>Dashboard</h1>
<div class="row">
  <div class="col-md-4">
    <div class="card text-white bg-primary mb-3">
      <div class="card-body">
        <h5 class="card-title">Students</h5>
        <p class="card-text"><?=intval($counts['students'])?></p>
        <a href="/admin/students.php" class="btn btn-light btn-sm">View</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-white bg-success mb-3">
      <div class="card-body">
        <h5 class="card-title">Teachers</h5>
        <p class="card-text"><?=intval($counts['teachers'])?></p>
        <a href="/admin/teachers.php" class="btn btn-light btn-sm">View</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card text-white bg-warning mb-3">
      <div class="card-body">
        <h5 class="card-title">Payments</h5>
        <p class="card-text"><?=intval($counts['fees'])?></p>
        <a href="/admin/fee_pay.php" class="btn btn-light btn-sm">Pay</a>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
