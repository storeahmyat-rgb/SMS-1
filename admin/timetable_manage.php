<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO timetable (class_id, section_id, day, period, subject_id, teacher_id, start_time, end_time) VALUES (:c, :s, :d, :p, :su, :t, :st, :et)');
    $stmt->execute([':c'=>$_POST['class_id'], ':s'=>$_POST['section_id'], ':d'=>$_POST['day'], ':p'=>$_POST['period'], ':su'=>$_POST['subject_id'], ':t'=>$_POST['teacher_id'], ':st'=>$_POST['start_time'], ':et'=>$_POST['end_time']]);
    $msg = 'Timetable entry added';
}
$classes = $pdo->query('SELECT * FROM classes')->fetchAll();
$sections = $pdo->query('SELECT * FROM sections')->fetchAll();
$subjects = $pdo->query('SELECT * FROM subjects')->fetchAll();
$teachers = $pdo->query('SELECT id, full_name FROM teachers')->fetchAll();
$timetable = $pdo->query('SELECT t.*, c.name AS class_name, sec.name AS section_name, su.name AS subject_name, te.full_name AS teacher_name FROM timetable t LEFT JOIN classes c ON t.class_id=c.id LEFT JOIN sections sec ON t.section_id=sec.id LEFT JOIN subjects su ON t.subject_id=su.id LEFT JOIN teachers te ON t.teacher_id=te.id ORDER BY t.id LIMIT 100')->fetchAll();

?>
<h3>Timetable</h3>
<?php if ($msg): ?><div class="alert alert-success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
<table class="table">
  <thead><tr><th>#</th><th>Class</th><th>Section</th><th>Day</th><th>Period</th><th>Subject</th><th>Teacher</th><th>Time</th></tr></thead>
  <tbody>
  <?php foreach ($timetable as $t): ?>
    <tr><td><?=htmlspecialchars($t['id'])?></td><td><?=htmlspecialchars($t['class_name'])?></td><td><?=htmlspecialchars($t['section_name'])?></td><td><?=htmlspecialchars($t['day'])?></td><td><?=htmlspecialchars($t['period'])?></td><td><?=htmlspecialchars($t['subject_name'])?></td><td><?=htmlspecialchars($t['teacher_name'])?></td><td><?=htmlspecialchars($t['start_time'].' - '.$t['end_time'])?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>

<h4>Add Timetable Entry</h4>
<form method="post" class="row g-3">
  <div class="col-md-2">
    <select name="class_id" class="form-select" required>
      <option>Class</option>
      <?php foreach ($classes as $c): ?><option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2">
    <select name="section_id" class="form-select" required>
      <option>Section</option>
      <?php foreach ($sections as $s): ?><option value="<?=$s['id']?>"><?=htmlspecialchars($s['name'])?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-1">
    <select name="day" class="form-select" required>
      <option>Mon</option><option>Tuesday</option><option>Wednesday</option><option>Thursday</option><option>Friday</option><option>Saturday</option>
    </select>
  </div>
  <div class="col-md-1"><input type="number" name="period" class="form-control" placeholder="Period" required></div>
  <div class="col-md-2">
    <select name="subject_id" class="form-select" required>
      <option>Subject</option>
      <?php foreach ($subjects as $su): ?><option value="<?=$su['id']?>"><?=htmlspecialchars($su['name'])?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2">
    <select name="teacher_id" class="form-select">
      <option value="">Teacher</option>
      <?php foreach ($teachers as $te): ?><option value="<?=$te['id']?>"><?=htmlspecialchars($te['full_name'])?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-1"><input type="time" name="start_time" class="form-control" required></div>
  <div class="col-md-1"><input type="time" name="end_time" class="form-control" required></div>
  <div class="col-md-1"><button class="btn btn-primary">Save</button></div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
