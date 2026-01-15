<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();

// Get statistics
$stats = [];
$stats['students'] = $pdo->query('SELECT COUNT(*) FROM students WHERE status="Active"')->fetchColumn();
$stats['teachers'] = $pdo->query('SELECT COUNT(*) FROM teachers WHERE status="Active"')->fetchColumn();
$stats['classes'] = $pdo->query('SELECT COUNT(*) FROM classes')->fetchColumn();
$stats['sections'] = $pdo->query('SELECT COUNT(*) FROM sections')->fetchColumn();

// Financial data
$stats['income'] = $pdo->query('SELECT COALESCE(SUM(amount), 0) FROM fee_payments WHERE MONTH(paid_on)=MONTH(NOW()) AND YEAR(paid_on)=YEAR(NOW())')->fetchColumn() ?? 0;
$stats['salaries'] = $pdo->query('SELECT COALESCE(SUM(amount), 0) FROM salaries WHERE paid_status="Paid" AND MONTH(paid_on)=MONTH(NOW()) AND YEAR(paid_on)=YEAR(NOW())')->fetchColumn() ?? 0;

// Class-wise student count
$class_stats = $pdo->query('SELECT c.name, COUNT(s.id) as count FROM classes c LEFT JOIN students s ON c.id=s.class_id GROUP BY c.id ORDER BY c.name')->fetchAll();

?>
<h1>Admin Dashboard</h1>
<div class="row mb-4">
  <div class="col-md-3">
    <div class="card text-white bg-primary">
      <div class="card-body">
        <h5 class="card-title">Students</h5>
        <p class="card-text fs-4"><?=intval($stats['students'])?></p>
        <a href="/admin/students.php" class="btn btn-light btn-sm">Manage</a>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white bg-success">
      <div class="card-body">
        <h5 class="card-title">Teachers</h5>
        <p class="card-text fs-4"><?=intval($stats['teachers'])?></p>
        <a href="/admin/teachers.php" class="btn btn-light btn-sm">Manage</a>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white bg-warning">
      <div class="card-body">
        <h5 class="card-title">Classes</h5>
        <p class="card-text fs-4"><?=intval($stats['classes'])?></p>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card text-white bg-info">
      <div class="card-body">
        <h5 class="card-title">Sections</h5>
        <p class="card-text fs-4"><?=intval($stats['sections'])?></p>
      </div>
    </div>
  </div>
</div>

<div class="row mb-4">
  <div class="col-md-6">
    <div class="card text-white bg-success">
      <div class="card-body">
        <h5 class="card-title">This Month's Income</h5>
        <p class="card-text fs-5"><?=number_format($stats['income'], 2)?></p>
        <a href="/admin/income_report.php" class="btn btn-light btn-sm">View Report</a>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card text-white bg-danger">
      <div class="card-body">
        <h5 class="card-title">This Month's Salaries</h5>
        <p class="card-text fs-5"><?=number_format($stats['salaries'], 2)?></p>
        <a href="/admin/salaries_manage.php" class="btn btn-light btn-sm">View Salaries</a>
      </div>
    </div>
  </div>
</div>

<h4>Quick Links</h4>
<div class="list-group">
  <a href="/admin/attendance.php" class="list-group-item list-group-item-action">Student Attendance</a>
  <a href="/admin/fees.php" class="list-group-item list-group-item-action">Fee Management</a>
  <a href="/admin/fee_pay.php" class="list-group-item list-group-item-action">Collect Fees</a>
  <a href="/admin/pending_fees.php" class="list-group-item list-group-item-action">Pending Fees</a>
  <a href="/admin/exams.php" class="list-group-item list-group-item-action">Exams & Results</a>
  <a href="/admin/profitloss.php" class="list-group-item list-group-item-action">Profit & Loss</a>
  <a href="/admin/biometric_import.php" class="list-group-item list-group-item-action">Biometric Import</a>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
