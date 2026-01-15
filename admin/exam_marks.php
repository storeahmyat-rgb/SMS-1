<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$exam_id = intval($_GET['exam_id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM exams WHERE id = :id');
$stmt->execute([':id'=>$exam_id]);
$exam = $stmt->fetch();
if (!$exam) { echo 'Exam not found'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id']);
    $subject_id = intval($_POST['subject_id']);
    $marks = floatval($_POST['marks']);
    $total = floatval($_POST['total'] ?? 100);
    $grade = '';
    $pct = $total ? ($marks / $total) * 100 : 0;
    if ($pct >= 90) $grade = 'A+';
    elseif ($pct >= 80) $grade = 'A';
    elseif ($pct >= 70) $grade = 'B';
    elseif ($pct >= 60) $grade = 'C';
    elseif ($pct >= 50) $grade = 'D';
    else $grade = 'F';
    $ins = $pdo->prepare('INSERT INTO results (exam_id, student_id, subject_id, marks_obtained, total_marks, grade, created_at) VALUES (:e, :s, :su, :m, :t, :g, NOW())');
    $ins->execute([':e'=>$exam_id, ':s'=>$student_id, ':su'=>$subject_id, ':m'=>$marks, ':t'=>$total, ':g'=>$grade]);
}

$students = $pdo->query('SELECT id, admission_no, full_name FROM students WHERE status="Active" LIMIT 200')->fetchAll();
$subjects = $pdo->query('SELECT * FROM subjects')->fetchAll();

?>
<h3>Enter Marks - <?=htmlspecialchars($exam['name'])?></h3>
<form method="post" class="row g-3">
  <div class="col-md-3">
    <select name="student_id" class="form-select" required>
      <option>Select Student</option>
      <?php foreach ($students as $s): ?><option value="<?=$s['id']?>"><?=htmlspecialchars($s['admission_no'].' - '.$s['full_name'])?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <select name="subject_id" class="form-select" required>
      <option>Select Subject</option>
      <?php foreach ($subjects as $su): ?><option value="<?=$su['id']?>"><?=htmlspecialchars($su['name'])?></option><?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2">
    <input type="number" step="0.01" name="marks" class="form-control" placeholder="Marks obtained" required>
  </div>
  <div class="col-md-2">
    <input type="number" step="0.01" name="total" class="form-control" placeholder="Total" value="100">
  </div>
  <div class="col-md-2">
    <button class="btn btn-primary">Save Marks</button>
  </div>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
