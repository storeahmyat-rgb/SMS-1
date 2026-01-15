<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';
$pdo = getPDO();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['name'])) {
    $stmt = $pdo->prepare('INSERT INTO classes (name, code, created_at) VALUES (:n, :c, NOW())');
    $stmt->execute([':n'=>$_POST['name'], ':c'=>$_POST['code']]);
}
$classes = $pdo->query('SELECT * FROM classes ORDER BY id DESC')->fetchAll();
?>
<h3>Classes</h3>
<table class="table"><thead><tr><th>#</th><th>Name</th><th>Code</th></tr></thead><tbody>
<?php foreach ($classes as $c): ?>
  <tr><td><?=$c['id']?></td><td><?=htmlspecialchars($c['name'])?></td><td><?=htmlspecialchars($c['code'])?></td></tr>
<?php endforeach; ?>
</tbody></table>
<h4>Add Class</h4>
<form method="post"><div class="row"><div class="col-md-4 mb-3"><input name="name" class="form-control" placeholder="Class name" required></div><div class="col-md-3 mb-3"><input name="code" class="form-control" placeholder="Code"></div></div><button class="btn btn-primary">Add</button></form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
