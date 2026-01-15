<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','teacher']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$id = intval($_GET['id'] ?? 0);
$msg = '';
$stmt = $pdo->prepare('SELECT * FROM teachers WHERE id = :id');
$stmt->execute([':id'=>$id]);
$t = $stmt->fetch();

if (!$t) { echo 'Not found'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $upd = $pdo->prepare('UPDATE teachers SET full_name=:n, cnic=:c, qualification=:q, contact=:co, salary=:s, joining_date=:j, status=:st WHERE id=:id');
    $upd->execute([':n'=>$_POST['full_name'], ':c'=>$_POST['cnic'], ':q'=>$_POST['qualification'], ':co'=>$_POST['contact'], ':s'=>$_POST['salary'], ':j'=>$_POST['joining_date'], ':st'=>$_POST['status'], ':id'=>$id]);
    $msg = 'Updated';
    $stmt->execute([':id'=>$id]);
    $t = $stmt->fetch();
}

?>
<h3>Edit Teacher</h3>
<?php if ($msg): ?><div class="alert alert-success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
<form method="post">
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Full Name</label>
      <input class="form-control" name="full_name" value="<?=htmlspecialchars($t['full_name'])?>" required>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">CNIC</label>
      <input class="form-control" name="cnic" value="<?=htmlspecialchars($t['cnic'])?>" >
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Qualification</label>
      <input class="form-control" name="qualification" value="<?=htmlspecialchars($t['qualification'])?>" >
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Contact</label>
      <input class="form-control" name="contact" value="<?=htmlspecialchars($t['contact'])?>" >
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Salary</label>
      <input type="number" step="0.01" class="form-control" name="salary" value="<?=htmlspecialchars($t['salary'])?>" >
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Joining Date</label>
      <input type="date" class="form-control" name="joining_date" value="<?=htmlspecialchars($t['joining_date'])?>" >
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select"><option <?=$t['status']=='Active'?'selected':''?>>Active</option><option <?=$t['status']=='Left'?'selected':''?>>Left</option></select>
    </div>
  </div>
  <button class="btn btn-success">Save</button>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
