<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','accountant']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';
$pdo = getPDO();
// Simple attendance-based salary calculation: count present days in month, prorate monthly salary
function calcSalary($teacher_id, $month_year, $pdo) {
    // month_year format YYYY-MM
    [$y, $m] = explode('-', $month_year);
    $start = "$month_year-01";
    $end = date('Y-m-t', strtotime($start));
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM teacher_attendance WHERE teacher_id=:t AND attendance_date BETWEEN :s AND :e AND status="Present"');
    $stmt->execute([':t'=>$teacher_id, ':s'=>$start, ':e'=>$end]);
    $present = $stmt->fetchColumn();
    $daysInMonth = date('t', strtotime($start));
    $teacher = $pdo->prepare('SELECT salary FROM teachers WHERE id=:t'); $teacher->execute([':t'=>$teacher_id]); $row=$teacher->fetch();
    $monthly = floatval($row['salary']);
    // prorate by present days
    $amount = ($monthly / $daysInMonth) * $present;
    return round($amount,2);
}

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['generate'])) {
    $month = $_POST['month'];
    // generate salary records for all teachers
    $teachers = $pdo->query('SELECT id FROM teachers')->fetchAll();
    $ins = $pdo->prepare('INSERT INTO salaries (teacher_id, month_year, amount, paid_status) VALUES (:t, :m, :a, "Unpaid")');
    foreach ($teachers as $t) {
        $amt = calcSalary($t['id'], $month, $pdo);
        $ins->execute([':t'=>$t['id'], ':m'=>$month, ':a'=>$amt]);
    }
    $msg = 'Salaries generated for '.$month;
}

if (isset($_POST['mark_paid'])) {
    $id = intval($_POST['salary_id']);
    $stmt = $pdo->prepare('UPDATE salaries SET paid_status="Paid", paid_on=NOW() WHERE id=:id');
    $stmt->execute([':id'=>$id]);
}

$salaries = $pdo->query('SELECT sa.*, t.full_name FROM salaries sa LEFT JOIN teachers t ON sa.teacher_id=t.id ORDER BY sa.id DESC LIMIT 200')->fetchAll();
$teachers = $pdo->query('SELECT id, full_name FROM teachers')->fetchAll();

?>
<h3>Teacher Salaries</h3>
<?php if (!empty($msg)): ?><div class="alert alert-success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
<form method="post" class="mb-3"><div class="row"><div class="col-md-3"><input type="month" name="month" class="form-control" required></div><div class="col-md-2"><button name="generate" class="btn btn-primary">Generate</button></div></div></form>
<table class="table"><thead><tr><th>#</th><th>Teacher</th><th>Month</th><th>Amount</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach ($salaries as $s): ?>
  <tr><td><?=$s['id']?></td><td><?=htmlspecialchars($s['full_name'])?></td><td><?=htmlspecialchars($s['month_year'])?></td><td><?=htmlspecialchars($s['amount'])?></td><td><?=htmlspecialchars($s['paid_status'])?></td><td><?php if ($s['paid_status']!=='Paid'): ?><form method="post" style="display:inline"><input type="hidden" name="salary_id" value="<?=$s['id']?>"><button name="mark_paid" class="btn btn-sm btn-success">Mark Paid</button></form><?php else: ?>Paid on <?=$s['paid_on']?><?php endif; ?></td></tr>
<?php endforeach; ?></tbody></table>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
