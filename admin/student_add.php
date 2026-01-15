<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','teacher','accountant']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$classes = $pdo->query('SELECT * FROM classes')->fetchAll();
$sections = $pdo->query('SELECT * FROM sections')->fetchAll();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        ':admission_no'=>$_POST['admission_no'] ?: null,
        ':full_name'=>$_POST['full_name'],
        ':father_name'=>$_POST['father_name'],
        ':b_form'=>$_POST['b_form'],
        ':class_id'=>$_POST['class_id'] ?: null,
        ':section_id'=>$_POST['section_id'] ?: null,
        ':roll_no'=>$_POST['roll_no'],
        ':gender'=>$_POST['gender'],
        ':dob'=>$_POST['dob'] ?: null,
        ':contact'=>$_POST['contact'],
        ':address'=>$_POST['address'],
        ':admission_date'=>$_POST['admission_date'] ?: null,
        ':status'=>$_POST['status']
    ];
    $stmt = $pdo->prepare('INSERT INTO students (admission_no, full_name, father_name, b_form, class_id, section_id, roll_no, gender, dob, contact, address, admission_date, status, created_at) VALUES (:admission_no, :full_name, :father_name, :b_form, :class_id, :section_id, :roll_no, :gender, :dob, :contact, :address, :admission_date, :status, NOW())');
    $stmt->execute($data);
    $msg = 'Student added successfully.';
}

?>
<h3>Add Student</h3>
<?php if ($msg): ?><div class="alert alert-success"><?=htmlspecialchars($msg)?></div><?php endif; ?>
<form method="post">
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Admission No</label>
      <input class="form-control" name="admission_no">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Full Name</label>
      <input class="form-control" name="full_name" required>
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Father Name</label>
      <input class="form-control" name="father_name">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">B-Form / CNIC</label>
      <input class="form-control" name="b_form">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Class</label>
      <select name="class_id" class="form-select">
        <option value="">--</option>
        <?php foreach ($classes as $c): ?>
          <option value="<?=htmlspecialchars($c['id'])?>"><?=htmlspecialchars($c['name'])?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Section</label>
      <select name="section_id" class="form-select">
        <option value="">--</option>
        <?php foreach ($sections as $s): ?>
          <option value="<?=htmlspecialchars($s['id'])?>"><?=htmlspecialchars($s['name'])?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Roll No</label>
      <input class="form-control" name="roll_no">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Gender</label>
      <select name="gender" class="form-select">
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
      </select>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">DOB</label>
      <input type="date" class="form-control" name="dob">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Contact</label>
      <input class="form-control" name="contact">
    </div>
    <div class="col-md-12 mb-3">
      <label class="form-label">Address</label>
      <textarea class="form-control" name="address"></textarea>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Admission Date</label>
      <input type="date" class="form-control" name="admission_date">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option value="Active">Active</option>
        <option value="Left">Left</option>
      </select>
    </div>
  </div>
  <button class="btn btn-success">Save</button>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
