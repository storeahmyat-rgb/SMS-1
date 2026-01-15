<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','accountant']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$students = $pdo->query('SELECT id, admission_no, full_name FROM students WHERE status="Active"')->fetchAll();
$fees = $pdo->query('SELECT * FROM fees')->fetchAll();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id']);
    $fee_id = intval($_POST['fee_id']);
    $amount = floatval($_POST['amount']);
    $method = $_POST['method'] ?? 'Cash';
    $note = $_POST['note'] ?? '';
    $stmt = $pdo->prepare('INSERT INTO fee_payments (student_id, fee_id, amount, paid_on, paid_by, payment_method, note) VALUES (:sid, :fid, :amt, NOW(), :pb, :m, :n)');
    $stmt->execute([':sid'=>$student_id, ':fid'=>$fee_id, ':amt'=>$amount, ':pb'=>$_SESSION['user_id'], ':m'=>$method, ':n'=>$note]);
    $payment_id = $pdo->lastInsertId();
    $msg = 'Payment recorded.';
}

?>
<h3>Collect Fee</h3>
<?php if ($msg): ?><div class="alert alert-success"><?=htmlspecialchars($msg)?> <a href="/admin/fee_receipt.php?id=<?=$payment_id?>" target="_blank">View Receipt</a></div><?php endif; ?>
<form method="post">
  <div class="row">
    <div class="col-md-4 mb-3">
      <select name="student_id" class="form-select" required>
        <option value="">Select student</option>
        <?php foreach ($students as $s): ?><option value="<?=$s['id']?>"><?=htmlspecialchars($s['admission_no'].' - '.$s['full_name'])?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3 mb-3">
      <select name="fee_id" class="form-select">
        <option value="0">Custom Amount</option>
        <?php foreach ($fees as $f): ?><option value="<?=$f['id']?>"><?=htmlspecialchars($f['name'].' ('.$f['amount'].')')?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2 mb-3"><input name="amount" class="form-control" placeholder="Amount" required></div>
    <div class="col-md-3 mb-3"><select name="method" class="form-select"><option>Cash</option><option>Bank</option><option>Card</option></select></div>
    <div class="col-md-12 mb-3"><textarea name="note" class="form-control" placeholder="Note (optional)"></textarea></div>
  </div>
  <button class="btn btn-primary">Receive Payment</button>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
