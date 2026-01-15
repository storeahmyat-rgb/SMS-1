<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin']);
require_once __DIR__ . '/../includes/db.php';

$exam_id = intval($_GET['exam_id'] ?? 0);
$student_id = intval($_GET['student_id'] ?? 0);

if (!$exam_id || !$student_id) {
    http_response_code(400);
    echo 'Missing exam or student ID';
    exit;
}

$pdo = getPDO();
$stmt = $pdo->prepare('SELECT * FROM exams WHERE id = :id');
$stmt->execute([':id'=>$exam_id]);
$exam = $stmt->fetch();

$stmt = $pdo->prepare('SELECT * FROM students WHERE id = :id');
$stmt->execute([':id'=>$student_id]);
$student = $stmt->fetch();

$stmt = $pdo->prepare('SELECT r.*, su.name AS subject_name FROM results r LEFT JOIN subjects su ON r.subject_id=su.id WHERE exam_id = :e AND student_id = :s');
$stmt->execute([':e'=>$exam_id, ':s'=>$student_id]);
$results = $stmt->fetchAll();

// Check if TCPDF is available
$useTCPDF = file_exists(__DIR__ . '/../vendor/tcpdf/tcpdf.php');
if ($useTCPDF) {
    require_once __DIR__ . '/../vendor/tcpdf/tcpdf.php';
    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', '', 12);
    $html = '<h2>Result Card</h2>';
    $html .= '<p><strong>Exam:</strong> '.htmlspecialchars($exam['name']).'</p>';
    $html .= '<p><strong>Student:</strong> '.htmlspecialchars($student['admission_no'].' - '.$student['full_name']).'</p>';
    $html .= '<table border="1"><tr><th>Subject</th><th>Marks</th><th>Total</th><th>Grade</th></tr>';
    foreach ($results as $r) {
        $html .= '<tr><td>'.htmlspecialchars($r['subject_name']).'</td><td>'.htmlspecialchars($r['marks_obtained']).'</td><td>'.htmlspecialchars($r['total_marks']).'</td><td>'.htmlspecialchars($r['grade']).'</td></tr>';
    }
    $html .= '</table>';
    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Output('result_card_'.$student_id.'.pdf', 'I');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>
<h2>Result Card</h2>
<p><strong>Exam:</strong> <?=htmlspecialchars($exam['name'])?></p>
<p><strong>Student:</strong> <?=htmlspecialchars($student['admission_no'].' - '.$student['full_name'])?></p>
<table class="table">
  <thead><tr><th>Subject</th><th>Marks</th><th>Total</th><th>Grade</th></tr></thead>
  <tbody>
  <?php foreach ($results as $r): ?>
    <tr><td><?=htmlspecialchars($r['subject_name'])?></td><td><?=htmlspecialchars($r['marks_obtained'])?></td><td><?=htmlspecialchars($r['total_marks'])?></td><td><?=htmlspecialchars($r['grade'])?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>
<p><em>To enable PDF export, install TCPDF in /vendor/tcpdf/</em></p>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
