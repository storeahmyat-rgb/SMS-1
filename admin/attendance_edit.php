<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','teacher']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$stmt = $pdo->query('SELECT ae.*, sa.student_id, sa.attendance_date, u.username AS editor FROM attendance_edits ae JOIN student_attendance sa ON ae.attendance_id=sa.id JOIN users u ON ae.edited_by = u.id ORDER BY ae.edited_at DESC LIMIT 200');
$edits = $stmt->fetchAll();

?>
<h3>Attendance Edit Log</h3>
<table class="table">
  <thead><tr><th>#</th><th>Student Attendance ID</th><th>Old</th><th>New</th><th>Edited By</th><th>When</th><th>Reason</th></tr></thead>
  <tbody>
  <?php foreach ($edits as $e): ?>
    <tr>
      <td><?=htmlspecialchars($e['id'])?></td>
      <td><?=htmlspecialchars($e['attendance_id'])?> (student: <?=htmlspecialchars($e['student_id'])?>, date: <?=htmlspecialchars($e['attendance_date'])?>)</td>
      <td><?=htmlspecialchars($e['old_status'])?></td>
      <td><?=htmlspecialchars($e['new_status'])?></td>
      <td><?=htmlspecialchars($e['editor'])?></td>
      <td><?=htmlspecialchars($e['edited_at'])?></td>
      <td><?=htmlspecialchars($e['reason'])?></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
