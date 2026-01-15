<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['section_name'])) {
    $stmt = $pdo->prepare('INSERT INTO sections (class_id, name, created_at) VALUES (:c, :n, NOW())');
    $stmt->execute([':c'=>$_POST['class_id'], ':n'=>$_POST['section_name']]);
    $msg = 'Section created';
}
$classes = $pdo->query('SELECT * FROM classes')->fetchAll();
$sections = $pdo->query('SELECT s.*, c.name AS class_name FROM sections s LEFT JOIN classes c ON s.class_id=c.id ORDER BY s.id')->fetchAll();

?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Sections</h3>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#sectionModal">Add Section</button>
</div>
<table class="table">
  <thead><tr><th>#</th><th>Class</th><th>Section Name</th></tr></thead>
  <tbody>
  <?php foreach ($sections as $s): ?>
    <tr><td><?=htmlspecialchars($s['id'])?></td><td><?=htmlspecialchars($s['class_name'])?></td><td><?=htmlspecialchars($s['name'])?></td></tr>
  <?php endforeach; ?>
  </tbody>
</table>

<div class="modal fade" id="sectionModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post">
        <div class="modal-header"><h5 class="modal-title">Add Section</h5></div>
        <div class="modal-body">
          <select class="form-control mb-3" name="class_id" required>
            <option value="">Select Class</option>
            <?php foreach ($classes as $c): ?><option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option><?php endforeach; ?>
          </select>
          <input class="form-control" name="section_name" placeholder="Section name" required>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button class="btn btn-primary">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
