<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['exam_name'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    $stmt = $pdo->prepare('INSERT INTO exams (name, start_date, end_date, created_at) VALUES (:n, :s, :e, NOW())');
    $stmt->execute([':n'=>$name, ':s'=>$start, ':e'=>$end]);
    $msg = 'Exam created';
}
$exams = $pdo->query('SELECT * FROM exams ORDER BY id DESC LIMIT 50')->fetchAll();

?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Exams</h3>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#examModal">Create Exam</button>
</div>
<?php if ($msg): ?><div class="alert alert-success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
<table class="table">
  <thead><tr><th>#</th><th>Name</th><th>Start Date</th><th>End Date</th><th>Action</th></tr></thead>
  <tbody>
  <?php foreach ($exams as $e): ?>
    <tr>
      <td><?=htmlspecialchars($e['id'])?></td>
      <td><?=htmlspecialchars($e['name'])?></td>
      <td><?=htmlspecialchars($e['start_date'])?></td>
      <td><?=htmlspecialchars($e['end_date'])?></td>
      <td><a href="/admin/exam_marks.php?exam_id=<?=$e['id']?>" class="btn btn-sm btn-info">Enter Marks</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<div class="modal fade" id="examModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header"><h5 class="modal-title">Create Exam</h5></div>
        <div class="modal-body">
          <input class="form-control mb-3" name="exam_name" placeholder="Exam name" required>
          <input type="date" class="form-control mb-3" name="start_date" required>
          <input type="date" class="form-control" name="end_date" required>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
