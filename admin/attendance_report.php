<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','teacher']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$students = $pdo->query('SELECT id, admission_no, full_name FROM students WHERE status="Active"')->fetchAll();
$selected_student = intval($_GET['student_id'] ?? 0);
$selected_month = $_GET['month'] ?? date('Y-m');

if ($selected_student) {
    $stmt = $pdo->prepare('SELECT s.*, c.name AS class_name FROM students s LEFT JOIN classes c ON s.class_id=c.id WHERE s.id = :id');
    $stmt->execute([':id'=>$selected_student]);
    $student = $stmt->fetch();

    // Get attendance for the month
    $stmt = $pdo->prepare('SELECT * FROM student_attendance WHERE student_id = :sid AND DATE_FORMAT(attendance_date, "%Y-%m") = :m ORDER BY attendance_date');
    $stmt->execute([':sid'=>$selected_student, ':m'=>$selected_month]);
    $attendance = $stmt->fetchAll();

    $summary = ['Present'=>0, 'Absent'=>0, 'Leave'=>0, 'Late'=>0];
    foreach ($attendance as $a) {
        $summary[$a['status']]++;
    }
}

?>
<h3>Monthly Attendance Report</h3>
<div class="row mb-3">
  <div class="col-md-4">
    <select id="student_select" class="form-select">
      <option value="">Select student</option>
      <?php foreach ($students as $s): ?>
        <option value="<?=$s['id']?>" <?=$s['id']==$selected_student?'selected':''?>><?=htmlspecialchars($s['admission_no'].' - '.$s['full_name'])?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-4">
    <input type="month" id="month_select" class="form-control" value="<?=htmlspecialchars($selected_month)?>">
  </div>
</div>

<?php if ($selected_student): ?>
<div class="card mb-3">
  <div class="card-body">
    <h5><?=htmlspecialchars($student['full_name'])?></h5>
    <p>Admission: <?=htmlspecialchars($student['admission_no'])?>, Class: <?=htmlspecialchars($student['class_name'])?>, Month: <?=htmlspecialchars($selected_month)?></p>
  </div>
</div>

<h4>Summary</h4>
<div class="row">
  <div class="col-md-3"><div class="card"><div class="card-body"><h6>Present</h6><p class="fs-4"><?=$summary['Present']?></p></div></div></div>
  <div class="col-md-3"><div class="card"><div class="card-body"><h6>Absent</h6><p class="fs-4"><?=$summary['Absent']?></p></div></div></div>
  <div class="col-md-3"><div class="card"><div class="card-body"><h6>Leave</h6><p class="fs-4"><?=$summary['Leave']?></p></div></div></div>
  <div class="col-md-3"><div class="card"><div class="card-body"><h6>Late</h6><p class="fs-4"><?=$summary['Late']?></p></div></div></div>
</div>

<h4 class="mt-4">Detailed Attendance</h4>
<table class="table">
  <thead><tr><th>Date</th><th>Status</th></tr></thead>
  <tbody>
  <?php foreach ($attendance as $a): ?>
    <tr><td><?=htmlspecialchars($a['attendance_date'])?></td><td><span class="badge <?=($a['status']=='Present'?'bg-success':($a['status']=='Absent'?'bg-danger':'bg-warning'))?>'"><?=htmlspecialchars($a['status'])?></span></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php endif; ?>

<script>
document.getElementById('student_select').addEventListener('change', function() {
  const month = document.getElementById('month_select').value;
  if (this.value) window.location = '?student_id=' + this.value + '&month=' + month;
});
document.getElementById('month_select').addEventListener('change', function() {
  const sid = document.getElementById('student_select').value;
  if (sid) window.location = '?student_id=' + sid + '&month=' + this.value;
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
