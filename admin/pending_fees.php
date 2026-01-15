<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','accountant']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();

// Find students with unpaid dues
$stmt = $pdo->query('SELECT s.id, s.admission_no, s.full_name, s.class_id, c.name AS class_name, COALESCE(SUM(fp.amount), 0) AS total_paid FROM students s LEFT JOIN classes c ON s.class_id=c.id LEFT JOIN fee_payments fp ON s.id=fp.student_id WHERE s.status="Active" GROUP BY s.id HAVING total_paid < 50000 ORDER BY s.admission_no');
$pending = $stmt->fetchAll();

?>
<h3>Pending Fees Report</h3>
<table class="table">
  <thead><tr><th>#</th><th>Admission No</th><th>Name</th><th>Class</th><th>Total Paid</th><th>Status</th></tr></thead>
  <tbody>
  <?php foreach ($pending as $p): ?>
    <tr>
      <td><?=htmlspecialchars($p['id'])?></td>
      <td><?=htmlspecialchars($p['admission_no'])?></td>
      <td><a href="/admin/ledger.php?student_id=<?=$p['id']?>"><?=htmlspecialchars($p['full_name'])?></a></td>
      <td><?=htmlspecialchars($p['class_name'])?></td>
      <td><?=number_format($p['total_paid'], 2)?></td>
      <td><span class="badge bg-warning">Pending</span></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
