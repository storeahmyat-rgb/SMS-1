<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';
$pdo = getPDO();
$classes = $pdo->query('SELECT * FROM classes')->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['name'])) {
    $stmt = $pdo->prepare('INSERT INTO sections (class_id, name, created_at) VALUES (:c, :n, NOW())');
    $stmt->execute([':c'=>$_POST['class_id'], ':n'=>$_POST['name']]);
}
$sections = $pdo->query('SELECT sec.*, c.name AS class_name FROM sections sec LEFT JOIN classes c ON sec.class_id=c.id ORDER BY sec.id DESC')->fetchAll();
?>
<h3>Sections</h3>
<table class="table"><thead><tr><th>#</th><th>Class</th><th>Name</th></tr></thead><tbody>
<?php foreach ($sections as $s): ?>
  <tr><td><?=$s['id']?></td><td><?=htmlspecialchars($s['class_name'])?></td><td><?=htmlspecialchars($s['name'])?></td></tr>
<?php endforeach; ?>
</tbody></table>
<h4>Add Section</h4>
<form method="post"><div class="row">
  <div class="col-md-3 mb-3"><select name="class_id" class="form-select"><?php foreach ($classes as $c): ?><option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option><?php endforeach; ?></select></div>
  <div class="col-md-3 mb-3"><input name="name" class="form-control" placeholder="Section name" required></div>
</div><button class="btn btn-primary">Add</button></form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
