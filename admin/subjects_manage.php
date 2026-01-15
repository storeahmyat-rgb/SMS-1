<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subject_name'])) {
    $stmt = $pdo->prepare('INSERT INTO subjects (name, code, created_at) VALUES (:n, :c, NOW())');
    $stmt->execute([':n'=>$_POST['subject_name'], ':c'=>$_POST['code']]);
    $msg = 'Subject created';
}
$subjects = $pdo->query('SELECT * FROM subjects ORDER BY id')->fetchAll();

?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Subjects</h3>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#subjectModal">Add Subject</button>
</div>
<table class="table">
  <thead><tr><th>#</th><th>Name</th><th>Code</th></tr></thead>
  <tbody>
  <?php foreach ($subjects as $s): ?>
    <tr><td><?=htmlspecialchars($s['id'])?></td><td><?=htmlspecialchars($s['name'])?></td><td><?=htmlspecialchars($s['code'])?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>

<div class="modal fade" id="subjectModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header"><h5 class="modal-title">Add Subject</h5></div>
        <div class="modal-body">
          <input class="form-control mb-3" name="subject_name" placeholder="Subject name" required>
          <input class="form-control" name="code" placeholder="Code">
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
