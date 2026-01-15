<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','teacher']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        ':teacher_id'=>$_POST['teacher_id'] ?: null,
        ':full_name'=>$_POST['full_name'],
        ':cnic'=>$_POST['cnic'],
        ':qualification'=>$_POST['qualification'],
        ':contact'=>$_POST['contact'],
        ':salary'=>$_POST['salary'] ?: 0,
        ':joining_date'=>$_POST['joining_date'],
        ':status'=>$_POST['status']
    ];
    $stmt = $pdo->prepare('INSERT INTO teachers (teacher_id, full_name, cnic, qualification, contact, salary, joining_date, status, created_at) VALUES (:teacher_id, :full_name, :cnic, :qualification, :contact, :salary, :joining_date, :status, NOW())');
    $stmt->execute($data);
    $msg = 'Teacher added successfully.';
}

?>
<h3>Add Teacher</h3>
<?php if ($msg): ?><div class="alert alert-success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
<form method="post">
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Teacher ID</label>
      <input class="form-control" name="teacher_id">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Full Name</label>
      <input class="form-control" name="full_name" required>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">CNIC</label>
      <input class="form-control" name="cnic">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Qualification</label>
      <input class="form-control" name="qualification">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Contact</label>
      <input class="form-control" name="contact">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Salary</label>
      <input type="number" step="0.01" class="form-control" name="salary">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Joining Date</label>
      <input type="date" class="form-control" name="joining_date">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select"><option>Active</option><option>Left</option></select>
    </div>
  </div>
  <button class="btn btn-success">Save</button>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
