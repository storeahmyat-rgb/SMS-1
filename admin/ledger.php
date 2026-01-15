<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','accountant']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$students = $pdo->query('SELECT id, admission_no, full_name FROM students WHERE status="Active"')->fetchAll();
$selected_student = intval($_GET['student_id'] ?? 0);

if ($selected_student) {
    $stmt = $pdo->prepare('SELECT s.*, c.name AS class_name FROM students s LEFT JOIN classes c ON s.class_id=c.id WHERE s.id = :id');
    $stmt->execute([':id'=>$selected_student]);
    $student = $stmt->fetch();

    // Get all fee payments for this student
    $stmt = $pdo->prepare('SELECT fp.*, f.name AS fee_name FROM fee_payments fp LEFT JOIN fees f ON fp.fee_id=f.id WHERE fp.student_id = :sid ORDER BY fp.paid_on DESC');
    $stmt->execute([':sid'=>$selected_student]);
    $payments = $stmt->fetchAll();

    // Calculate totals
    $total_paid = array_reduce($payments, function($carry, $p) { return $carry + floatval($p['amount']); }, 0);
}

?>
<h3>Student Ledger</h3>
<div class="row mb-3">
  <div class="col-md-6">
    <select id="student_select" class="form-select">
      <option value="">Select student</option>
      <?php foreach ($students as $s): ?>
        <option value="<?=$s['id']?>" <?=$s['id']==$selected_student?'selected':''?>><?=htmlspecialchars($s['admission_no'].' - '.$s['full_name'])?></option>
      <?php endforeach; ?>
    </select>
  </div>
</div>

<?php if ($selected_student): ?>
<div class="card mb-3">
  <div class="card-body">
    <h5><?=htmlspecialchars($student['full_name'])?></h5>
    <p>Admission: <?=htmlspecialchars($student['admission_no'])?>, Class: <?=htmlspecialchars($student['class_name'])?></p>
    <p><strong>Total Paid: <?=number_format($total_paid, 2)?></strong></p>
  </div>
</div>

<table class="table">
  <thead><tr><th>#</th><th>Fee</th><th>Amount</th><th>Paid On</th><th>Method</th><th>Note</th></tr></thead>
  <tbody>
  <?php foreach ($payments as $p): ?>
    <tr><td><?=htmlspecialchars($p['id'])?></td><td><?=htmlspecialchars($p['fee_name'])?></td><td><?=htmlspecialchars($p['amount'])?></td><td><?=htmlspecialchars($p['paid_on'])?></td><td><?=htmlspecialchars($p['payment_method'])?></td><td><?=htmlspecialchars($p['note'])?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<script>
document.getElementById('student_select').addEventListener('change', function() {
  if (this.value) window.location = '?student_id=' + this.value;
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
