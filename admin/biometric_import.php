<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','teacher']);
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

$pdo = getPDO();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];
    if (!is_uploaded_file($file)) { $msg = 'Invalid file'; }
    else {
        try {
            $pdo->beginTransaction();
            $handle = fopen($file, 'r');
            $header = fgetcsv($handle);
            $count = 0;
            while (($row = fgetcsv($handle)) !== false) {
                // Expected format: device_user_id, mapped_type (student/teacher), mapped_id, timestamp
                if (count($row) >= 4) {
                    $stmt = $pdo->prepare('INSERT INTO biometric_logs (device_user_id, mapped_type, mapped_id, timestamp, raw_data) VALUES (:du, :mt, :mid, :ts, :rd)');
                    $stmt->execute([':du'=>$row[0], ':mt'=>$row[1], ':mid'=>$row[2], ':ts'=>$row[3], ':rd'=>implode('|', $row)]);
                    $count++;
                }
            }
            fclose($handle);
            $pdo->commit();
            $msg = "Imported $count biometric records";
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $msg = 'Error: '.$e->getMessage();
        }
    }
}

?>
<h3>Biometric CSV Import</h3>
<?php if ($msg): ?><div class="alert alert-info"><?=htmlspecialchars($msg)?></div><?php endif; ?>

<div class="card mb-4">
  <div class="card-body">
    <h5>CSV Format</h5>
    <pre>device_user_id,mapped_type,mapped_id,timestamp
12345,student,5,2024-01-15 09:30:00
12346,teacher,3,2024-01-15 09:35:00</pre>
  </div>
</div>

<form method="post" enctype="multipart/form-data">
  <div class="mb-3">
    <label class="form-label">Upload CSV File</label>
    <input type="file" name="csv_file" class="form-control" accept=".csv" required>
  </div>
  <button class="btn btn-primary">Import</button>
</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
