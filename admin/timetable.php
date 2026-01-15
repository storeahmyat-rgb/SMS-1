<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','teacher']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';
$pdo = getPDO();
$classes = $pdo->query('SELECT * FROM classes')->fetchAll();
$subjects = $pdo->query('SELECT * FROM subjects')->fetchAll();
$teachers = $pdo->query('SELECT id, full_name FROM teachers')->fetchAll();
$sections = $pdo->query('SELECT * FROM sections')->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['class_id'])) {
    $stmt = $pdo->prepare('INSERT INTO timetable (class_id, section_id, day, period, subject_id, teacher_id, start_time, end_time) VALUES (:c, :s, :d, :p, :sub, :t, :st, :en)');
    $stmt->execute([':c'=>$_POST['class_id'], ':s'=>$_POST['section_id'], ':d'=>$_POST['day'], ':p'=>$_POST['period'], ':sub'=>$_POST['subject_id'], ':t'=>$_POST['teacher_id'], ':st'=>$_POST['start_time'], ':en'=>$_POST['end_time']]);
}
$tt = $pdo->query('SELECT tt.*, c.name AS class_name, sec.name AS section_name, s.name AS subject_name, t.full_name AS teacher_name FROM timetable tt LEFT JOIN classes c ON tt.class_id=c.id LEFT JOIN sections sec ON tt.section_id=sec.id LEFT JOIN subjects s ON tt.subject_id=s.id LEFT JOIN teachers t ON tt.teacher_id=t.id ORDER BY tt.class_id, tt.day, tt.period')->fetchAll();
?>
<h3>Timetable</h3>
<table class="table"><thead><tr><th>Class</th><th>Section</th><th>Day</th><th>Period</th><th>Subject</th><th>Teacher</th><th>Time</th></tr></thead><tbody>
<?php foreach ($tt as $r): ?>
  <tr><td><?=htmlspecialchars($r['class_name'])?></td><td><?=htmlspecialchars($r['section_name'])?></td><td><?=htmlspecialchars($r['day'])?></td><td><?=htmlspecialchars($r['period'])?></td><td><?=htmlspecialchars($r['subject_name'])?></td><td><?=htmlspecialchars($r['teacher_name'])?></td><td><?=htmlspecialchars($r['start_time'].' - '.$r['end_time'])?></td></tr>
<?php endforeach; ?>
</tbody></table>

<h4>Add Timetable Entry</h4>
<form method="post"><div class="row">
  <div class="col-md-2 mb-3"><select class="form-select" name="class_id"><?php foreach ($classes as $c): ?><option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option><?php endforeach; ?></select></div>
  <div class="col-md-2 mb-3"><select class="form-select" name="section_id"><?php foreach ($sections as $s): ?><option value="<?=$s['id']?>"><?=htmlspecialchars($s['name'])?></option><?php endforeach; ?></select></div>
  <div class="col-md-2 mb-3"><select class="form-select" name="day"><option>Monday</option><option>Tuesday</option><option>Wednesday</option><option>Thursday</option><option>Friday</option></select></div>
  <div class="col-md-1 mb-3"><input class="form-control" name="period" placeholder="Period" required></div>
  <div class="col-md-2 mb-3"><select class="form-select" name="subject_id"><?php foreach ($subjects as $s): ?><option value="<?=$s['id']?>"><?=htmlspecialchars($s['name'])?></option><?php endforeach; ?></select></div>
  <div class="col-md-2 mb-3"><select class="form-select" name="teacher_id"><option value="">--</option><?php foreach ($teachers as $t): ?><option value="<?=$t['id']?>"><?=htmlspecialchars($t['full_name'])?></option><?php endforeach; ?></select></div>
  <div class="col-md-12 mb-3 mt-2">Start <input type="time" name="start_time"> End <input type="time" name="end_time"></div>
</div><button class="btn btn-primary">Add</button></form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
