<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','teacher']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$classes = $pdo->query('SELECT * FROM classes')->fetchAll();

?>
<h3>Student Attendance</h3>
<div class="row mb-3">
  <div class="col-md-3">
    <label class="form-label">Class</label>
    <select id="class_id" class="form-select">
      <option value="">-- Select --</option>
      <?php foreach ($classes as $c): ?>
        <option value="<?=$c['id']?>"><?=htmlspecialchars($c['name'])?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <label class="form-label">Section</label>
    <select id="section_id" class="form-select"><option value="">--</option></select>
  </div>
  <div class="col-md-3">
    <label class="form-label">Date</label>
    <input type="date" id="att_date" class="form-control" value="<?=date('Y-m-d')?>">
  </div>
  <div class="col-md-3 align-self-end">
    <button id="loadBtn" class="btn btn-primary">Load Students</button>
  </div>
</div>
<div id="attendanceArea"></div>

<script>
document.getElementById('class_id').addEventListener('change', async function(){
  const classId = this.value;
  const res = await fetch('/admin/attendance_ajax.php?action=sections&class_id='+classId);
  const data = await res.json();
  const sel = document.getElementById('section_id'); sel.innerHTML = '<option value="">--</option>';
  data.forEach(s=>{ const o = document.createElement('option'); o.value=s.id; o.textContent=s.name; sel.appendChild(o); });
});

document.getElementById('loadBtn').addEventListener('click', async function(){
  const classId = document.getElementById('class_id').value;
  const sectionId = document.getElementById('section_id').value;
  const date = document.getElementById('att_date').value;
  if (!classId || !date) return alert('Select class and date');
  const res = await fetch('/admin/attendance_ajax.php?action=load&class_id='+classId+'&section_id='+sectionId+'&date='+date);
  const html = await res.text();
  document.getElementById('attendanceArea').innerHTML = html;
});

async function saveAttendance(form){
  const formData = new FormData(form);
  const res = await fetch('/admin/attendance_ajax.php?action=save', {method:'POST', body: formData});
  const data = await res.json();
  if (data.success) alert('Saved'); else alert('Error: '+(data.error||'unknown'));
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
