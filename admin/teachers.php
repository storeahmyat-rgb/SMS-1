<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','teacher']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$stmt = $pdo->query('SELECT * FROM teachers ORDER BY id DESC LIMIT 200');
$teachers = $stmt->fetchAll();

?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Teachers</h3>
  <a class="btn btn-primary" href="/admin/teacher_add.php">Add Teacher</a>
</div>
<table class="table table-striped">
  <thead><tr><th>#</th><th>Teacher ID</th><th>Name</th><th>CNIC</th><th>Qualification</th><th>Salary</th><th>Status</th><th>Action</th></tr></thead>
  <tbody>
  <?php foreach ($teachers as $t): ?>
    <tr>
      <td><?=htmlspecialchars($t['id'])?></td>
      <td><?=htmlspecialchars($t['teacher_id'])?></td>
      <td><?=htmlspecialchars($t['full_name'])?></td>
      <td><?=htmlspecialchars($t['cnic'])?></td>
      <td><?=htmlspecialchars($t['qualification'])?></td>
      <td><?=htmlspecialchars($t['salary'])?></td>
      <td><?=htmlspecialchars($t['status'])?></td>
      <td><a href="/admin/teacher_edit.php?id=<?=$t['id']?>" class="btn btn-sm btn-warning">Edit</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
