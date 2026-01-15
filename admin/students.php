<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','teacher','accountant']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$stmt = $pdo->query('SELECT s.*, c.name AS class_name, sec.name AS section_name FROM students s LEFT JOIN classes c ON s.class_id=c.id LEFT JOIN sections sec ON s.section_id=sec.id ORDER BY s.id DESC LIMIT 200');
$students = $stmt->fetchAll();

?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Students</h3>
  <a class="btn btn-primary" href="/admin/student_add.php">Add Student</a>
</div>
<table class="table table-striped">
  <thead><tr><th>#</th><th>Admission No</th><th>Name</th><th>Class</th><th>Section</th><th>Status</th></tr></thead>
  <tbody>
  <?php foreach ($students as $s): ?>
    <tr>
      <td><?=htmlspecialchars($s['id'])?></td>
      <td><?=htmlspecialchars($s['admission_no'])?></td>
      <td><?=htmlspecialchars($s['full_name'])?></td>
      <td><?=htmlspecialchars($s['class_name'])?></td>
      <td><?=htmlspecialchars($s['section_name'])?></td>
      <td><?=htmlspecialchars($s['status'])?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
